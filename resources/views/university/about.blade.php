<x-university.layout title="About SmartU" description="Get to know Smart University and its approach to learning.">
    <x-university.heading title="About Smart University" label="About" intro="A university community shaped by curiosity, collaboration, and different perspectives." photo="campus" />

    <div class="site-container section-space split-content">
        <div class="section-copy">
            <p class="eyebrow">Learning at SmartU</p>
            <h2>Bring ideas into practice.</h2>
            <p>Learning starts with a question. From the classroom to the library and lab, students can build on what they know by testing ideas, discussing them with others, and applying them to real problems.</p>
            <a href="{{ route('university.study') }}" class="text-link">Explore what you can study <span aria-hidden="true">→</span></a>
        </div>
        <x-university.photo name="library" alt="Rows of books lining the shelves of a library" class="split-photo" />
    </div>

    <section class="section-tint">
        <div class="site-container section-space">
            <div class="section-heading"><h2>Get to know SmartU</h2></div>
            <div class="programme-grid">
                <article class="content-card"><h3>Campus life</h3><p>Find out how to get involved and make connections outside class.</p><a class="text-link" href="{{ route('university.campus') }}">Explore campus life →</a></article>
                <article class="content-card"><h3>Research</h3><p>Explore the kinds of questions that connect different fields of study.</p><a class="text-link" href="{{ route('university.research') }}">Explore research →</a></article>
                <article class="content-card"><h3>Admissions</h3><p>Review the information to gather before you apply.</p><a class="text-link" href="{{ route('university.admissions') }}">Plan your application →</a></article>
            </div>
            <p class="fine-print">Campus photography is illustrative.</p>
        </div>
    </section>
</x-university.layout>
