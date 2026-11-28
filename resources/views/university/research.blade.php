<x-university.layout title="Research" description="Discover areas of research and inquiry at Smart University.">
    <x-university.heading title="Research and discovery" label="Research" intro="Explore questions that connect academic study with the needs of communities." photo="research" />

    <section class="site-container section-space">
        <div class="section-heading"><h2>Areas of inquiry</h2></div>
        <div class="programme-grid">
            <article class="content-card"><h3>Technology and society</h3><p>How can software and intelligent systems make services more accessible and accountable?</p><a class="text-link" href="{{ route('university.programme', 'computer-science') }}">Explore computing →</a></article>
            <article class="content-card"><h3>Health and wellbeing</h3><p>What factors shape health outcomes, and how can communities improve access to care?</p><a class="text-link" href="{{ route('university.programme', 'health-sciences') }}">Explore health sciences →</a></article>
            <article class="content-card"><h3>Global policy</h3><p>How do institutions and communities respond to problems that cross borders?</p><a class="text-link" href="{{ route('university.programme', 'international-relations') }}">Explore international relations →</a></article>
        </div>
    </section>

    <section class="section-tint">
        <div class="site-container section-space section-copy">
            <h2>Research enquiries</h2>
            <p>Contact the university to ask about supervisors, study opportunities, or potential collaboration.</p>
            <a class="text-link" href="{{ route('university.contact') }}">Make an enquiry →</a>
        </div>
    </section>
</x-university.layout>
