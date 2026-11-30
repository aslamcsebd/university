<x-student-portal.layout title="My results">
    <x-student-portal.table title="Semester progress" :headers="['Semester', 'GPA', 'CGPA', 'Credits earned']" :records="$summaries" empty="No semester summaries have been published.">
        @foreach ($summaries as $record)
            <tr>
                <td>{{ $record->semester?->name ?? '—' }}</td>
                <td>{{ $record->semester_gpa ?? '—' }}</td>
                <td>{{ $record->cgpa ?? '—' }}</td>
                <td>{{ $record->total_credits_earned }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Published course results" :headers="['Course', 'Semester', 'Marks', 'Grade', 'GPA points', 'Result']" :records="$results" empty="No course results have been published.">
        @foreach ($results as $record)
            <tr>
                <td>{{ $record->sessionCourse?->course?->code }} {{ $record->sessionCourse?->course?->name ?? '—' }}</td>
                <td>{{ $record->semester?->name ?? '—' }}</td>
                <td>{{ $record->obtained_marks }} / {{ $record->total_marks }}</td>
                <td>{{ $record->letter_grade ?? '—' }}</td>
                <td>{{ $record->gpa_point ?? '—' }}</td>
                <td>{{ $record->is_pass ? 'Pass' : 'Fail' }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
</x-student-portal.layout>
