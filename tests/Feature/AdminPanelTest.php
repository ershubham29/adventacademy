<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Courses\CourseResource;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\GalleryImages\GalleryImageResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Models\Course;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteContentSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_guests_are_sent_to_login(): void
    {
        auth()->logout();
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_screens_render(): void
    {
        Enquiry::create(['student_name' => 'Asha', 'phone' => '9876543210', 'course' => 'Class 9']);

        $urls = [
            '/admin',
            '/admin/settings',
            PageResource::getUrl('index'),
            PageResource::getUrl('create'),
            CourseResource::getUrl('index'),
            CourseResource::getUrl('create'),
            CourseResource::getUrl('edit', ['record' => Course::first()]),
            EnquiryResource::getUrl('index'),
            EnquiryResource::getUrl('view', ['record' => Enquiry::first()]),
            EnquiryResource::getUrl('edit', ['record' => Enquiry::first()]),
            GalleryImageResource::getUrl('index'),
        ];

        foreach (Page::all() as $page) {
            $urls[] = PageResource::getUrl('edit', ['record' => $page]);
        }

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_settings_can_be_saved(): void
    {
        Livewire::test(ManageSettings::class)
            ->assertSet('data.phone', '+917004910439')
            ->set('data.topbar_text', 'New top bar text')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('New top bar text', Setting::get('topbar_text'));
        $this->get('/')->assertSee('New top bar text');
    }

    public function test_page_sections_can_be_edited(): void
    {
        $page = Page::where('slug', 'about')->first();

        Livewire::test(EditPage::class, ['record' => $page->getKey()])
            ->set('data.title', 'About us')
            ->call('save')
            ->assertHasNoErrors();

        $page->refresh();
        $this->assertSame('About us', $page->title);
        $this->assertSame('page_header', $page->blocks[0]['type']);
        $this->assertSame('Knowledge Today • Excellence Tomorrow.', $page->blocks[0]['data']['heading']);
    }
}
