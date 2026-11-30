<x-student-portal.layout title="My profile">
    <section aria-label="Student profile" class="rounded-xl border border-gray-200 bg-white p-6">
        <div class="border-b border-gray-200 pb-4">
            <h2 class="text-xl font-semibold">{{ $student->full_name }}</h2>
            <p class="mt-1 text-sm text-gray-600">{{ $student->student_id }}</p>
        </div>
        <dl class="mt-5 grid grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'Program' => $student->program?->name,
                'Department' => $student->program?->department?->name,
                'Batch' => $student->batch?->name,
                'Current semester' => $student->currentSemester?->name,
                'Email' => $student->email,
                'Phone' => $student->phone,
                'Date of birth' => $student->dob?->format('d M Y'),
                'Gender' => $student->gender ? ucfirst($student->gender) : null,
                'Blood group' => $student->blood_group,
                'Address' => $student->address,
                'Guardian' => $student->guardian_name,
                'Guardian phone' => $student->guardian_phone,
                'Guardian relationship' => $student->guardian_relation,
                'Admission date' => $student->admission_date?->format('d M Y'),
                'Student status' => ucfirst($student->status),
            ] as $label => $value)
                <div>
                    <dt class="text-sm text-gray-600">{{ $label }}</dt>
                    <dd class="mt-1 break-words font-medium">{{ $value ?: '—' }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
</x-student-portal.layout>
