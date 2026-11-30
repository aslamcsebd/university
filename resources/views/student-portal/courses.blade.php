<x-student-portal.layout title="My courses">
    <x-student-portal.table title="Course registrations" :headers="['Course', 'Semester', 'Credits', 'Registered', 'Status']" :records="$courses" empty="No course registrations were found.">
        @foreach ($courses as $record)
            <tr>
                <td>{{ $record->sessionCourse?->course?->code }} {{ $record->sessionCourse?->course?->name ?? '—' }}</td>
                <td>{{ $record->sessionCourse?->semester?->name ?? '—' }}</td>
                <td>{{ $record->sessionCourse?->course?->credit_hours ?? '—' }}</td>
                <td>{{ $record->enrolled_at?->format('d M Y') ?? '—' }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    @if ($sectionCourses->isNotEmpty() || $sectionCourses->currentPage() > 1)
        <x-student-portal.table title="Section courses" :headers="['Course', 'Semester', 'Section', 'Credits']" :records="$sectionCourses" empty="No section courses were found.">
            @foreach ($sectionCourses as $record)
                <tr>
                    <td>{{ $record->course?->code }} {{ $record->course?->name ?? '—' }}</td>
                    <td>{{ $record->semester?->name ?? '—' }}</td>
                    <td>{{ $record->section?->name ?? '—' }}</td>
                    <td>{{ $record->course?->credit_hours ?? '—' }}</td>
                </tr>
            @endforeach
        </x-student-portal.table>
    @endif
    <x-student-portal.table title="Semester enrollment" :headers="['Semester', 'Section', 'Enrolled', 'Status']" :records="$semesters" empty="No semester enrollments were found.">
        @foreach ($semesters as $record)
            <tr>
                <td>{{ $record->semester?->name ?? '—' }}</td>
                <td>{{ $record->section?->name ?? '—' }}</td>
                <td>{{ $record->enrolled_at?->format('d M Y') ?? '—' }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
</x-student-portal.layout>
