<?php

namespace App\Http\Controllers\Communication;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\NoticeCategory;
use App\Models\Event;
use App\Models\Notification;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function noticesIndex(Request $request)
    {
        $query = Notice::with(['category', 'creator'])->latest()->orderByDesc('id');
        if ($request->filled('audience')) { $query->where('audience', $request->audience); }
        if ($request->filled('category')) { $query->where('category_id', $request->category); }
        $notices    = $query->paginate($this->adminRowsPerPage())->withQueryString();
        $categories = NoticeCategory::orderBy('name')->get();
        return view('communication.notices', compact('notices', 'categories'));
    }

    public function categoriesIndex(Request $request)
    {
        $categories = NoticeCategory::withCount('notices')->orderBy('name')->paginate($this->adminRowsPerPage())->withQueryString();
        return view('communicate.notice-categories', compact('categories'));
    }

    public function storeNotice(Request $request)
    {
        $validated = $request->validate([
            'category_id'  => 'nullable|exists:notice_categories,id',
            'title'        => 'required|string|max:500',
            'content'      => 'required|string',
            'audience'     => 'required|in:all,students,staff,teachers,parents',
            'published_at' => 'nullable|date',
            'expires_at'   => 'nullable|date|after:published_at',
            'is_pinned'    => 'boolean',
        ]);
        $validated['is_pinned']   = $request->boolean('is_pinned');
        $validated['published_at'] = $validated['published_at'] ?? now();
        Notice::create($validated);
        return back()->with('success', 'Notice published.');
    }

    public function destroyNotice(Notice $notice)
    {
        $notice->delete();
        return back()->with('success', 'Notice deleted.');
    }

    public function storeCat(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100|unique:notice_categories,name']);
        NoticeCategory::create(['name' => $request->name, 'color' => $request->color ?? '#3b82f6']);
        return back()->with('success', 'Category added.');
    }

    public function updateCat(Request $request, NoticeCategory $category)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:notice_categories,name,' . $category->id,
            'color'       => 'nullable|string|max:7',
            'status'      => 'nullable|in:active,inactive',
            'description' => 'nullable|string',
        ]);
        $category->update($request->only(['name', 'color', 'status', 'description']));
        return back()->with('success', 'Category updated.');
    }

    public function destroyCat(NoticeCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }

    // Events
    public function eventsIndex()
    {
        $events = Event::latest()->orderByDesc('id')->paginate($this->adminRowsPerPage(), [
            'id', 'title', 'start_at', 'end_at', 'location', 'audience', 'is_published', 'status',
        ])->withQueryString();
        return view('communication.events', compact('events'));
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:500',
            'description'  => 'nullable|string',
            'start_at'     => 'required|date',
            'end_at'       => 'required|date|after_or_equal:start_at',
            'location'     => 'nullable|string|max:500',
            'audience'     => 'required|in:all,students,staff,public',
            'is_published' => 'boolean',
        ]);
        $validated['is_published'] = $request->boolean('is_published', true);
        Event::create($validated);
        return to_route('events.index')->with('success', 'Event created.');
    }

    public function destroyEvent(Event $event)
    {
        $event->delete();
        return back()->with('success', 'Event deleted.');
    }

    // Notifications
    public function notificationsIndex()
    {
        $notifications = Notification::where('user_id', auth()->id())->latest('created_at')->orderByDesc('id')->paginate($this->adminRowsPerPage());
        // Mark all as read
        Notification::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);
        return view('communication.notifications', compact('notifications'));
    }
}
