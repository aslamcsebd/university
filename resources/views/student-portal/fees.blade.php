<x-student-portal.layout title="My fees">
    <x-student-portal.table title="Fees and balances" :headers="['Fee', 'Semester', 'Due', 'Net amount', 'Paid', 'Balance', 'Status']" :records="$fees" empty="No fees have been assigned.">
        @foreach ($fees as $record)
            <tr>
                <td>{{ $record->feeType?->name ?? '—' }}</td>
                <td>{{ $record->semester?->name ?? '—' }}</td>
                <td>{{ $record->due_date?->format('d M Y') ?? '—' }}</td>
                <td>{{ number_format($record->net_amount, 2) }}</td>
                <td>{{ number_format($record->paid_amount, 2) }}</td>
                <td>{{ number_format($record->outstanding, 2) }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Payment history" :headers="['Receipt', 'Paid on', 'Amount', 'Method']" :records="$payments" empty="No payments have been recorded.">
        @foreach ($payments as $record)
            <tr>
                <td>{{ $record->receipt_no }}</td>
                <td>{{ $record->paid_at?->format('d M Y') ?? '—' }}</td>
                <td>{{ number_format($record->amount, 2) }}</td>
                <td>{{ \Illuminate\Support\Str::headline($record->payment_method) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
    <x-student-portal.table title="Scholarship applications" :headers="['Scholarship', 'Semester', 'Applied', 'Status']" :records="$scholarships" empty="No scholarship applications were found.">
        @foreach ($scholarships as $record)
            <tr>
                <td>{{ $record->scholarship?->name ?? '—' }}</td>
                <td>{{ $record->semester?->name ?? '—' }}</td>
                <td>{{ $record->created_at?->format('d M Y') ?? '—' }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
        @endforeach
    </x-student-portal.table>
</x-student-portal.layout>
