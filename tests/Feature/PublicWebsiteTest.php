<?php

namespace Tests\Feature;

use App\Models\FrontNews;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_can_browse_the_university_site_without_accessing_admin_pages(): void
    {
        $this->withoutVite();

        foreach (['about', 'study', 'admissions', 'campus', 'research', 'news', 'contact'] as $page) {
            $this->get(route('university.'.$page))->assertOk();
        }

        $this->get(route('university.study', ['q' => 'BUSINESS', 'level' => 'postgraduate']))
            ->assertOk()
            ->assertSeeText('Business & Management')
            ->assertDontSeeText('Computer Science & AI');

        $this->get(route('university.programme', 'business'))
            ->assertOk()
            ->assertSeeText('Business strategy');
        $this->get(route('university.programme', 'unknown'))->assertNotFound();
        $this->get(route('admissions.index'))->assertRedirect(route('login'));
        $this->get(route('frontweb.news.index'))->assertRedirect(route('login'));
    }

    public function test_public_news_only_shows_currently_published_active_stories(): void
    {
        $this->withoutVite();

        foreach ([
            'published' => ['is_published' => true, 'published_at' => now()->subDay()],
            'draft' => ['is_published' => false, 'published_at' => now()->subDay()],
            'scheduled' => ['is_published' => true, 'published_at' => now()->addDay()],
            'inactive' => ['is_published' => true, 'published_at' => now()->subDay(), 'status' => 'inactive'],
            'removed' => ['is_published' => true, 'published_at' => now()->subDay()],
        ] as $slug => $attributes) {
            $story = FrontNews::create([
                ...$attributes,
                'slug' => $slug,
                'title' => ucfirst($slug).' news fixture',
                'body' => 'University announcement fixture',
            ]);

            if ($slug === 'removed') {
                $story->delete();
            }
        }

        $list = $this->get(route('university.news'))->assertOk()->assertSeeText('Published news fixture');
        $this->get(route('university.story', 'published'))->assertOk()->assertSeeText('University announcement fixture');

        foreach (['draft', 'scheduled', 'inactive', 'removed'] as $slug) {
            $list->assertDontSeeText(ucfirst($slug).' news fixture');
            $this->get(route('university.story', $slug))->assertNotFound();
        }
    }
}
