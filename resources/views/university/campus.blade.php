<x-university.layout title="Campus Life" description="Explore student life, study spaces, and support at Smart University.">
    <x-university.heading title="Life beyond the classroom" label="Campus Life" intro="Make time to meet people, explore the campus, and find a routine that works for you." photo="community" />

    <section class="site-container section-space">
        <div class="section-heading"><h2>Make yourself at home.</h2></div>
        <div class="programme-grid">
            <article class="image-card"><x-university.photo name="classroom" alt="Students working together in a study room" sizes="(max-width: 760px) 100vw, 33vw" /><div><h3>Student activities</h3><p>Ask about clubs, student groups, and activities that match your interests.</p></div></article>
            <article class="image-card"><x-university.photo name="library" alt="Shelves with books in a university library" sizes="(max-width: 760px) 100vw, 33vw" /><div><h3>Library and study</h3><p>Find out how to access the library, borrow resources, and find a place to study.</p></div></article>
            <article class="image-card"><x-university.photo name="campus" alt="Academic building viewed from a grassy campus lawn" sizes="(max-width: 760px) 100vw, 33vw" /><div><h3>Student support</h3><p>Ask whom to contact for guidance on settling in, study support, or accommodation.</p></div></article>
        </div>
    </section>

    <section class="section-tint">
        <div class="site-container section-space section-copy">
            <h2>Planning a visit?</h2>
            <p>Ask about visiting the campus, opening hours, and accessibility arrangements before you travel.</p>
            <a class="text-link" href="{{ route('university.contact') }}">Contact the university →</a>
        </div>
    </section>
</x-university.layout>
