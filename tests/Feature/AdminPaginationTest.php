<?php

namespace Tests\Feature;

use App\Models\ContentType;
use App\Models\Designation;
use App\Models\Faculty;
use App\Models\Setting;
use App\Models\User;
use App\Support\AdminDisplaySettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_lists_are_newest_first_and_use_the_saved_page_size_without_serial_numbers(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->freezeTime(function () {
            foreach (range(1, 29) as $number) {
                Faculty::create(['name' => sprintf('Sample Faculty %02d', $number), 'short_name' => "SF$number"]);
            }
            Faculty::create(['name' => 'Other Faculty', 'short_name' => 'OF']);
        });

        $this->actingAs($admin)->get('/settings/general')
            ->assertOk()
            ->assertSeeText('Rows per page')
            ->assertViewHas('rowsPerPage', 20);

        $this->get('/faculties?search=Sample&page=2')
            ->assertOk()
            ->assertViewHas('faculties', fn ($page) => $page->perPage() === 20 && $page->count() === 9)
            ->assertSeeInOrder(array_map(fn ($row) => sprintf('>Sample Faculty %02d</td>', $row), range(9, 1)), false)
            ->assertDontSee('>#</th>', false)
            ->assertSeeTextInOrder(['Showing', '21', 'to', '29', 'of', '29', 'results'])
            ->assertSee('search=Sample', false);

        $this->put('/settings/general', [
            'name' => 'Sample University',
            'timezone' => 'UTC',
            'currency' => 'USD',
            'currency_symbol' => '$',
            'rows_per_page' => 10,
        ])->assertSessionHasNoErrors();

        $this->assertSame('10', (string) Setting::get(AdminDisplaySettings::ROWS_PER_PAGE_KEY));
        $this->get('/faculties?search=Sample&page=2')
            ->assertOk()
            ->assertViewHas('faculties', fn ($page) => $page->perPage() === 10 && $page->count() === 10)
            ->assertSeeInOrder(array_map(fn ($row) => sprintf('>Sample Faculty %02d</td>', $row), range(19, 10)), false)
            ->assertDontSee('>#</th>', false);
        $this->get('/departments')
            ->assertOk()
            ->assertViewHas('departments', fn ($page) => $page->perPage() === 10);
        $this->get('/study-materials')
            ->assertOk()
            ->assertViewHas('contents', fn ($page) => $page->perPage() === 10 && $page->currentPage() === 1)
            ->assertViewHas('assignments', fn ($page) => $page === null);
        $this->get('/study-materials?tab=assignments&page=2')
            ->assertOk()
            ->assertViewHas('assignments', fn ($page) => $page->perPage() === 10 && $page->currentPage() === 2);
        $this->get('/news')
            ->assertOk()
            ->assertViewHas('stories', fn ($page) => $page->perPage() === 9);
    }

    public function test_designations_sort_by_creation_date(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        Designation::create(['name' => 'Middle Designation']);
        $this->travel(1)->day();
        Designation::create(['name' => 'Zulu Designation']);
        $this->travel(1)->day();
        Designation::create(['name' => 'Alpha Designation']);

        $this->actingAs($admin)->get('/designations')
            ->assertOk()
            ->assertSeeInOrder(['>Alpha Designation</td>', '>Zulu Designation</td>', '>Middle Designation</td>'], false)
            ->assertDontSee('>#</th>', false);
    }

    public function test_content_types_paginate_independently_of_the_other_lists_and_upload_options(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');
        Setting::set(AdminDisplaySettings::ROWS_PER_PAGE_KEY, 10);

        $this->freezeTime(function () {
            foreach (range(1, 12) as $number) {
                ContentType::create(['name' => sprintf('Sample Type %02d', $number)]);
            }
        });

        $this->actingAs($admin)->get('/study-materials?tab=types')
            ->assertOk()
            ->assertViewHas('types', fn ($page) => $page->perPage() === 10 && $page->first()->name === 'Sample Type 12')
            ->assertSeeText('12 Content Types')
            ->assertSee('tab=types&amp;page=2', false);

        $this->get('/study-materials?tab=types&page=2')
            ->assertOk()
            ->assertViewHas('contents', fn ($page) => $page === null)
            ->assertViewHas('assignments', fn ($page) => $page === null)
            ->assertViewHas('types', fn ($page) => $page->pluck('name')->all() === ['Sample Type 02', 'Sample Type 01'])
            ->assertViewHas('typeOptions', fn ($options) => $options->count() === 12)
            ->assertSeeText('12 Content Types');

        $viewer = User::factory()->create();
        $viewer->syncPermissions(['view.study-materials']);
        $this->actingAs($viewer)->get('/study-materials?tab=types&page=2')
            ->assertOk()
            ->assertViewHas('types', fn ($page) => $page->currentPage() === 2)
            ->assertViewHas('typeOptions', fn ($options) => $options->isEmpty())
            ->assertSeeText('12 Content Types')
            ->assertDontSee('id="material-type"', false);
    }

    public function test_page_size_rejects_unsupported_values_and_requires_settings_access(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');
        $fields = [
            'name' => 'Sample University',
            'timezone' => 'UTC',
            'currency' => 'USD',
            'currency_symbol' => '$',
        ];

        $this->actingAs($admin)->from('/settings/general')
            ->put('/settings/general', $fields + ['rows_per_page' => 100])
            ->assertRedirect('/settings/general')
            ->assertSessionHasErrors('rows_per_page');
        $this->assertDatabaseMissing('settings', ['key' => AdminDisplaySettings::ROWS_PER_PAGE_KEY]);

        $this->actingAs(User::factory()->create())
            ->put('/settings/general', $fields + ['rows_per_page' => 50])
            ->assertForbidden();
        $this->assertDatabaseMissing('settings', ['key' => AdminDisplaySettings::ROWS_PER_PAGE_KEY]);
    }
}
