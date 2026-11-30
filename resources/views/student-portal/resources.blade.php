<x-student-portal.layout title="My study resources">
    <x-student-portal.table title="Course materials" :headers="['Material', 'Course', 'File']" :records="$materials" empty="No materials have been published for your courses.">
        @foreach ($materials as $record)
            <tr>
                <td>
                    <div class="font-medium">{{ $record->title }}</div>
                    @if ($record->description)
                        <p class="mt-1 whitespace-pre-line text-gray-600">{{ $record->description }}</p>
                    @endif
                </td>
                <td>{{ $record->sessionCourse?->course?->name ?? '—' }}</td>
                <td>
                    @if ($record->file_path)
                        @access('student-portal.resources.material')
                            <a href="{{ route('student-portal.resources.material', $record->id) }}" class="font-medium text-indigo-700 hover:underline">Download</a>
                        @endaccess
                    @else
                        —
                    @endif
                </td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Assignments" :headers="['Assignment', 'Course', 'Due', 'Max marks', 'File']" :records="$assignments" empty="No assignments have been published for your courses.">
        @foreach ($assignments as $record)
            <tr>
                <td>
                    <div class="font-medium">{{ $record->title }}</div>
                    @if ($record->description)
                        <p class="mt-1 whitespace-pre-line text-gray-600">{{ $record->description }}</p>
                    @endif
                </td>
                <td>{{ $record->sessionCourse?->course?->name ?? '—' }}</td>
                <td>{{ $record->due_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->max_marks ?? '—' }}</td>
                <td>
                    @if ($record->attachment_path)
                        @access('student-portal.resources.assignment')
                            <a href="{{ route('student-portal.resources.assignment', $record->id) }}" class="font-medium text-indigo-700 hover:underline">Download</a>
                        @endaccess
                    @else
                        —
                    @endif
                </td>
            </tr>
        @endforeach
    </x-student-portal.table>
</x-student-portal.layout>
