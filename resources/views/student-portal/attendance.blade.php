<x-student-portal.layout title="My attendance">
    <x-student-portal.table title="Attendance records" :headers="['Date', 'Course', 'Status']" :records="$records" empty="No attendance has been recorded.">
        @foreach ($records as $record)
            <tr>
                <td>{{ $record->date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->sessionCourse?->course?->code }} {{ $record->sessionCourse?->course?->name ?? '—' }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
</x-student-portal.layout>
