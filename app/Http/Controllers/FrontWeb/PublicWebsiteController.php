<?php

namespace App\Http\Controllers\FrontWeb;

use App\Http\Controllers\Controller;
use App\Models\FrontNews;
use App\Models\University;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicWebsiteController extends Controller
{
    public function study(Request $request): View
    {
        $levels = ['undergraduate' => 'Undergraduate', 'postgraduate' => 'Postgraduate'];
        $query = $request->query('q');
        $search = is_string($query) ? Str::limit(trim($query), 100, '') : '';
        $queryLevel = $request->query('level');
        $level = is_string($queryLevel) && isset($levels[$queryLevel]) ? $queryLevel : '';
        $programmes = array_filter(
            config('university-website.programmes'),
            fn (array $programme) => ($level === '' || $programme['level'] === $level)
                && ($search === '' || Str::contains($programme['name'].' '.$programme['school'], $search, ignoreCase: true)),
        );

        return view('university.study', compact('programmes', 'levels', 'search', 'level'));
    }

    public function programme(string $programme): View
    {
        $programme = config("university-website.programmes.{$programme}");
        abort_if($programme === null, 404);

        return view('university.programme', compact('programme'));
    }

    public function news(): View
    {
        $stories = $this->publishedNews()
            ->orderByDesc('published_at')
            ->orderBy('slug')
            ->simplePaginate(9, ['title', 'slug', 'body', 'published_at']);

        return view('university.news', compact('stories'));
    }

    public function story(string $story): View
    {
        $story = $this->publishedNews()
            ->where('slug', $story)
            ->firstOrFail(['title', 'slug', 'body', 'published_at']);

        return view('university.story', compact('story'));
    }

    public function contact(): View
    {
        $university = University::query()->where('status', 'active')->first(['address', 'phone', 'email']);

        return view('university.contact', compact('university'));
    }

    private function publishedNews(): Builder
    {
        return FrontNews::query()
            ->where('status', 'active')
            ->where('is_published', true)
            ->where('published_at', '<=', now());
    }
}
