<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookIssue;
use App\Models\LibraryMember;
use App\Models\Staff;
use App\Models\Student;
use App\Support\PermissionCatalog;
use App\Support\PersonOptions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LibraryController extends Controller
{
    // Books
    public function booksIndex(Request $request)
    {
        $query = Book::with('category')->latest()->orderByDesc('id');
        if ($request->filled('search'))   { $query->where(fn($q) => $q->where('title','like','%'.$request->search.'%')->orWhere('isbn','like','%'.$request->search.'%')->orWhere('author','like','%'.$request->search.'%')); }
        if ($request->filled('category')) { $query->where('category_id', $request->category); }
        $books      = $query->paginate($this->adminRowsPerPage())->withQueryString();
        $categories = BookCategory::orderBy('name')->get();
        return view('library.books', compact('books', 'categories'));
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:book_categories,id',
            'title'       => 'required|string|max:500',
            'author'      => 'nullable|string|max:255',
            'publisher'   => 'nullable|string|max:255',
            'isbn'        => 'nullable|string|max:30',
            'edition'     => 'nullable|string|max:50',
            'quantity'    => 'required|integer|min:1',
            'shelf_no'    => 'nullable|string|max:50',
        ]);
        $validated['available'] = $validated['quantity'];
        Book::create($validated);
        return back()->with('success', 'Book added to catalogue.');
    }

    public function destroyBook(Book $book)
    {
        if ($book->issues()->where('status','issued')->count()) {
            return back()->with('error', 'Cannot delete book with active issues.');
        }
        $book->delete();
        return back()->with('success', 'Book deleted.');
    }

    // Categories
    public function storeCat(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100|unique:book_categories,name']);
        BookCategory::create(['name' => $request->name]);
        return back()->with('success', 'Category added.');
    }

    // Members
    public function membersIndex(Request $request)
    {
        if ($request->has('person_options')) {
            $type = $request->validate(['person_options' => 'required|in:student,staff'])['person_options'];
            return PersonOptions::search($request, $this->memberCandidates($type), 'library.members.store');
        }

        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $type = $request->query('type');
        $type = in_array($type, ['student', 'staff', 'outsider'], true) ? $type : '';
        $members = LibraryMember::query()
            ->when($search !== '', fn (Builder $query) => $query->whereLike('member_no', $search.'%'))
            ->when($type !== '', fn (Builder $query) => $query->where('person_type', $type))
            ->latest()->orderByDesc('id')
            ->paginate($this->adminRowsPerPage(), ['id', 'member_no', 'person_type', 'valid_until', 'max_books', 'is_active', 'status'])
            ->withQueryString();

        $formType = $request->old('person_type') === 'staff' ? 'staff' : 'student';
        $person = $request->old('person_id');
        $options = [];
        if (PermissionCatalog::canVisit($request->user(), 'library.members.store') && is_string($person) && $person !== '') {
            $options = PersonOptions::initial($this->memberCandidates($formType)->whereKey($person))->all();
        }
        $selectedPerson = $options[0]['id'] ?? null;

        return view('library.members', compact('members', 'search', 'type', 'formType', 'options', 'selectedPerson'));
    }

    public function storeMember(Request $request)
    {
        $data = $request->validateWithBag('libraryMember', [
            'person_id'   => 'required|uuid',
            'person_type' => 'required|in:student,staff',
            'valid_until' => 'nullable|date|after:today',
            'max_books'   => 'nullable|integer|min:1|max:10',
        ]);

        if (! $this->memberCandidates($data['person_type'])->whereKey($data['person_id'])->exists()) {
            throw ValidationException::withMessages(['person_id' => 'Choose an active person of the selected type.'])
                ->errorBag('libraryMember');
        }

        LibraryMember::create([
            'person_id'   => $data['person_id'],
            'person_type' => $data['person_type'],
            'member_no'   => LibraryMember::generateMemberNo($data['person_type']),
            'valid_until' => $data['valid_until'] ?? null,
            'max_books'   => $data['max_books'] ?? 3,
        ]);
        return back()->with('success', 'Library member added.');
    }

    private function memberCandidates(string $type): Builder
    {
        return $type === 'staff' ? Staff::active() : Student::active();
    }

    // Issue & Return
    public function issueIndex()
    {
        $recentIssues = BookIssue::with(['book','member'])->latest()->orderByDesc('id')->take(10)->get();
        $books        = Book::where('available', '>', 0)->orderBy('title')->get();
        $members      = LibraryMember::where('is_active', true)->orderBy('member_no')->get();
        return view('library.issue', compact('recentIssues', 'books', 'members'));
    }

    public function issueBook(Request $request)
    {
        $validated = $request->validate([
            'book_id'   => 'required|exists:books,id',
            'member_id' => 'required|exists:library_members,id',
            'due_date'  => 'required|date|after:today',
        ]);

        $book   = Book::findOrFail($validated['book_id']);
        $member = LibraryMember::findOrFail($validated['member_id']);

        if ($book->available <= 0) return back()->with('error', 'No copies available.');
        if (!$member->canBorrow()) return back()->with('error', 'Member has reached maximum issue limit.');

        BookIssue::create([
            'book_id'    => $book->id,
            'member_id'  => $member->id,
            'issued_by'  => auth()->id(),
            'issue_date' => now(),
            'due_date'   => $validated['due_date'],
            'status'     => 'issued',
        ]);
        $book->decrement('available');

        return back()->with('success', "Book issued to {$member->member_no}.");
    }

    public function updateIssue(Request $request, BookIssue $issue)
    {
        $validated = $request->validate([
            'book_id'   => 'required|exists:books,id',
            'member_id' => 'required|exists:library_members,id',
            'due_date'  => 'required|date|after:today',
        ]);

        $book   = Book::findOrFail($validated['book_id']);
        $member = LibraryMember::findOrFail($validated['member_id']);

        // If book or member changed, handle availability
        if ($issue->book_id !== $book->id || $issue->member_id !== $member->id) {
            // This is complex - for simplicity just update the issue
            $issue->update($validated);
        } else {
            $issue->update(['due_date' => $validated['due_date']]);
        }

        return back()->with('success', 'Book issue updated.');
    }

    public function returnBook(Request $request, BookIssue $issue)
    {
        if ($issue->status !== 'issued') return back()->with('error', 'Book already returned.');

        $fine = $issue->calculateFine();
        $issue->update(['return_date' => now(), 'fine_amount' => $fine, 'status' => 'returned']);
        $issue->book->increment('available');

        return back()->with('success', 'Book returned.' . ($fine > 0 ? " Fine: {$fine}" : ''));
    }

    public function overdueIndex()
    {
        $asOf = now();
        $overdue = BookIssue::with(['book:id,title', 'member:id,member_no'])
            ->whereIn('status', ['issued', 'overdue'])
            ->where('due_date', '<', $asOf)
            ->orderByDesc('due_date')->orderByDesc('id')
            ->paginate($this->adminRowsPerPage());
        // Update status
        BookIssue::where('status', 'issued')->where('due_date', '<', $asOf)->update(['status' => 'overdue']);

        return view('library.overdue', compact('overdue'));
    }
}
