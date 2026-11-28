<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print Student ID Cards</title>
    @vite('resources/css/student-id-card.css')
</head>
<body class="student-id-print">
    <header class="student-id-print__toolbar">
        <h1>Print Student ID Cards</h1>
        <p>Print at 100% scale for standard-size ID cards.</p>
        <div class="student-id-print__actions">
            @access('admissions.id-cards')
                <a href="{{ route('admissions.id-cards') }}">Back to ID Cards</a>
            @endaccess
            <button type="button" onclick="window.print()">Print {{ Str::plural('Card', $students->count()) }}</button>
        </div>
    </header>

    <main class="student-id-print__sheet">
        @foreach($students as $student)
            <x-student-id-card :student="$student" :university="$university" :university-name="$universityName" printing />
        @endforeach
    </main>
</body>
</html>
