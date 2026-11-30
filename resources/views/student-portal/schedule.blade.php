<x-student-portal.layout title="My schedule">
    <x-student-portal.table title="Weekly classes" :headers="['Day', 'Course', 'Time', 'Room']" :records="$classes" empty="No classes are scheduled for your current courses.">
        @foreach ($classes as $record)
            <tr>
                <td>{{ $record->day_name }}</td>
                <td>{{ $record->sessionCourse?->course?->name ?? '—' }}</td>
                <td>{{ substr($record->start_time, 0, 5) }}–{{ substr($record->end_time, 0, 5) }}</td>
                <td>{{ $record->room?->name ?? '—' }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Upcoming exams" :headers="['Date', 'Course', 'Time', 'Room']" :records="$exams" empty="No upcoming exams have been published for your courses.">
        @foreach ($exams as $record)
            <tr>
                <td>{{ $record->date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->sessionCourse?->course?->name ?? '—' }}</td>
                <td>{{ substr($record->start_time, 0, 5) }}–{{ substr($record->end_time, 0, 5) }}</td>
                <td>{{ $record->room?->name ?? '—' }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
</x-student-portal.layout>
