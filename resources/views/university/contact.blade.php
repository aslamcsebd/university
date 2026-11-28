<x-university.layout title="Contact" description="Find university contact information for admissions, campus visits, and general enquiries.">
    <x-university.heading title="Contact Smart University" label="Contact" intro="Get in touch for information about studying, visiting campus, or working with the university." />

    <div class="site-container section-space article-grid">
        <section class="prose">
            <h2>University contact details</h2>
            @if ($university?->address || $university?->phone || $university?->email)
                <address class="contact-details">
                    @if ($university->address)
                        <p><strong>Address</strong><br>{{ $university->address }}</p>
                    @endif
                    @if ($university->phone)
                        <p><strong>Phone</strong><br><a href="tel:{{ preg_replace('/[^+0-9]/', '', $university->phone) }}">{{ $university->phone }}</a></p>
                    @endif
                    @if (filter_var($university->email, FILTER_VALIDATE_EMAIL))
                        <p><strong>Email</strong><br><a href="mailto:{{ $university->email }}">{{ $university->email }}</a></p>
                    @endif
                </address>
            @else
                <p>Contact details have not yet been published.</p>
            @endif
        </section>
        <aside class="content-card next-steps">
            <h2>Planning to study?</h2>
            <p>Start with the admissions guide for information on qualifications, application steps, and what to confirm before you apply.</p>
            <a class="text-link" href="{{ route('university.admissions') }}">Visit admissions →</a>
        </aside>
    </div>
</x-university.layout>
