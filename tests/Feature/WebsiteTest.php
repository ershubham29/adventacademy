<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Setting;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-14 10:00:00');
        $this->seed(SiteContentSeeder::class);
    }

    public function test_every_seeded_page_renders(): void
    {
        $this->get('/')->assertOk()->assertSee('Knowledge today. <em>Excellence</em> tomorrow.', false);

        foreach (['about', 'courses', 'jee-neet', 'smart-classrooms', 'admissions', 'fees-and-refund'] as $slug) {
            $this->get('/'.$slug)->assertOk()->assertSee('<main id="main">', false);
        }
    }

    public function test_old_html_urls_redirect_permanently(): void
    {
        $this->get('/about.html')->assertRedirect('/about')->assertStatus(301);
        $this->get('/index.html')->assertRedirect('/')->assertStatus(301);
    }

    public function test_unpublished_and_unknown_pages_404(): void
    {
        Page::where('slug', 'about')->update(['is_published' => false]);

        $this->get('/about')->assertNotFound();
        $this->get('/does-not-exist')->assertNotFound()->assertSee('Page not found.');
    }

    public function test_time_limited_content_disappears_after_its_date(): void
    {
        $this->get('/courses')->assertSee('CBSE Class 10 Crash Course');
        $this->get('/')->assertSee('class="promo"', false);

        Carbon::setTestNow('2027-02-01 09:00:00');

        $this->get('/courses')->assertDontSee('CBSE Class 10 Crash Course')->assertSee('Class 11 and 12 Science');
        $this->get('/')->assertDontSee('class="promo"', false)->assertDontSee('Class 10 Crash Course</option>', false);
    }

    public function test_settings_drive_contact_details(): void
    {
        Setting::putMany(['phone' => '+919999988888', 'phone_display' => '99999 88888']);

        $this->get('/')->assertSee('tel:+919999988888', false)->assertSee('Call 99999 88888');
    }

    public function test_enquiry_is_saved(): void
    {
        $this->postJson('/enquiry', ['name' => 'Asha', 'phone' => '+91 98765-43210', 'course' => 'Class 9'])
            ->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('enquiries', ['student_name' => 'Asha', 'phone' => '9876543210', 'status' => 'new']);
    }

    public function test_enquiry_rejects_bad_phone_and_ignores_bots(): void
    {
        $this->postJson('/enquiry', ['name' => 'Asha', 'phone' => '12345'])->assertStatus(422);
        $this->postJson('/enquiry', ['name' => 'Bot', 'phone' => '9876543210', 'website' => 'x'])->assertOk();

        $this->assertSame(0, Enquiry::count());
    }

    public function test_sitemap_lists_published_pages(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee(url('/about'))
            ->assertDontSee(url('/fees-and-refund'));
    }

    public function test_course_scope_respects_dates(): void
    {
        $this->assertSame(4, Course::visible()->count());
        Carbon::setTestNow('2027-02-01');
        $this->assertSame(3, Course::visible()->count());
    }
}
