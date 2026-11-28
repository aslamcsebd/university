<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        body { margin: 2rem auto; max-width: 44rem; padding: 0 1rem; color: #172033; font-family: system-ui, sans-serif; }
        article { border: 1px solid #b4becc; border-radius: .5rem; margin: 1rem 0; padding: 1rem; break-inside: avoid; }
        h1, h2, p { margin: 0 0 .5rem; }
        h2 { font-size: 1.1rem; }
        button { padding: .5rem 1rem; font: inherit; }
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: .35rem; text-align: left; border-bottom: 1px solid #d7dce3; font-size: .85rem; }
        @media print { .print-controls { display: none; } body { margin: 0; padding: 0; } }
    </style>
</head>
<body>
    <div class="print-controls">
        <h1>{{ $title }}</h1>
        <button type="button" onclick="window.print()">Print</button>
    </div>
    @php $universityName = \App\Models\Setting::get('general.university_name', config('app.name')); @endphp
    @foreach($students as $student)
        <article>
            <p>{{ $universityName }} · {{ isset($selectedCourse) ? 'Exam Admit Card' : 'Student ID Card' }}</p>
            <h2>{{ $student->full_name }}</h2>
            <p>Student ID {{ $student->student_id }}</p>
            @if($student->program)<p>{{ $student->program->name }}</p>@endif
            @if($student->batch)<p>Batch {{ $student->batch->name }}</p>@endif
            @isset($selectedCourse)
                <p>{{ $selectedCourse->course?->name }} · {{ $selectedCourse->section?->name }} · {{ $semester?->name }}</p>
                <table>
                    <thead><tr><th>Date</th><th>Time</th><th>Room</th></tr></thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                            <tr><td>{{ $schedule->date?->format('d M Y') }}</td><td>{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</td><td>{{ $schedule->room?->name ?? '—' }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @endisset
        </article>
    @endforeach
</body>
</html>
