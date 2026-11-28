<x-university.layout title="Admissions" description="Learn what to prepare before applying to Smart University.">
    <x-university.heading title="Plan your application" label="Admissions" intro="Find a programme, check its entry requirements, and ask how to submit your application." />

    <section class="site-container section-space">
        <div class="section-heading"><h2>How to apply</h2><a href="{{ route('university.study') }}" class="text-link">Find a programme →</a></div>
        <ol class="programme-grid steps-list">
            <li class="content-card"><h3>Choose what to study</h3><p>Compare programme topics and levels. Ask the university whether your chosen programme is accepting applications.</p></li>
            <li class="content-card"><h3>Check the requirements</h3><p>Confirm deadlines and which documents you need. These may include transcripts, identification, and evidence of English proficiency.</p></li>
            <li class="content-card"><h3>Confirm how to submit</h3><p>Contact the university for the current application process, fees, and expected decision dates.</p><a class="text-link" href="{{ route('university.contact') }}">Contact the university →</a></li>
        </ol>
    </section>

    <section class="section-tint anchor-section" id="international">
        <div class="site-container section-space split-content">
            <x-university.photo name="community" alt="A group of friends sitting together outdoors" class="split-photo" />
            <div class="section-copy">
                <p class="eyebrow">International students</p>
                <h2>Prepare to study abroad.</h2>
                <p>Ask how the university assesses overseas qualifications and which English-language documents it accepts. Check visa requirements with the relevant authorities and plan for accommodation and living costs before travelling.</p>
                <a class="text-link" href="{{ route('university.contact') }}">Ask an admissions question →</a>
            </div>
        </div>
    </section>

    <section class="site-container section-space faq-section">
        <h2>Frequently asked questions</h2>
        <details><summary>Where can I check programme availability and application deadlines?</summary><p>Contact the university to confirm which programmes are open and the deadline for your intended intake.</p></details>
        <details><summary>Can I transfer credits from another institution?</summary><p>Ask the university about its transfer policy. It may request a transcript and descriptions of the modules you completed.</p></details>
        <details><summary>How can I find out about scholarships and fees?</summary><p>Ask the university for current fees, scholarship criteria, and any separate scholarship deadlines.</p></details>
    </section>
</x-university.layout>
