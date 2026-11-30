<x-student-portal.layout title="My student services">
    <x-student-portal.table title="Library loans" :headers="['Book', 'Issued', 'Due', 'Returned', 'Fine', 'Status']" :records="$books" empty="No library loans were found.">
        @foreach ($books as $record)
            <tr>
                <td>{{ $record->book?->title ?? '—' }}</td>
                <td>{{ $record->issue_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->due_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->return_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ number_format($record->fine_amount, 2) }}{{ $record->fine_paid ? ' (paid)' : '' }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Hostel allocations" :headers="['Hostel', 'Room', 'Move in', 'Move out', 'Status']" :records="$hostel" empty="No hostel allocations were found.">
        @foreach ($hostel as $record)
            <tr>
                <td>{{ $record->room?->hostel?->name ?? '—' }}</td>
                <td>{{ $record->room?->room_number ?? '—' }}</td>
                <td>{{ $record->move_in_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->move_out_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Transport allocations" :headers="['Route', 'Stop', 'Pickup', 'Starts', 'Ends', 'Status']" :records="$transport" empty="No transport allocations were found.">
        @foreach ($transport as $record)
            <tr>
                <td>{{ $record->route?->name ?? '—' }}</td>
                <td>{{ $record->stop?->name ?? '—' }}</td>
                <td>{{ $record->stop?->pickup_time ? substr($record->stop->pickup_time, 0, 5) : '—' }}</td>
                <td>{{ $record->start_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->end_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->is_active ? 'Active' : 'Inactive' }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Leave requests" :headers="['Type', 'From', 'To', 'Days', 'Status']" :records="$leave" empty="No leave requests were found.">
        @foreach ($leave as $record)
            <tr>
                <td>{{ $record->leaveType?->name ?? '—' }}</td>
                <td>{{ $record->from_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->to_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ $record->days_count }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Academic documents" :headers="['Document', 'Number', 'Semester', 'Issued']" :records="$documents" empty="No academic documents have been issued.">
        @foreach ($documents as $record)
            <tr>
                <td>{{ ucfirst($record->document_type) }}</td>
                <td>{{ $record->certificate_no ?? '—' }}</td>
                <td>{{ $record->semester?->name ?? '—' }}</td>
                <td>{{ $record->generated_at?->format('d M Y') ?? '—' }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
</x-student-portal.layout>
