<?php

namespace Tests\Feature;

use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Resources\Courses\Pages\EditCourse;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Filament\Resources\JobOpenings\JobOpeningResource;
use App\Filament\Resources\Notices\NoticeResource;
use App\Filament\Resources\Notices\Pages\CreateNotice;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Models\Banner;
use App\Models\Course;
use App\Models\Event;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\Notice;
use App\Models\Page;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-26 10:00:00');
        $this->seed(SiteContentSeeder::class);
    }

    private function notice(array $attributes = []): Notice
    {
        return Notice::create($attributes + ['title' => 'Unit test 3 results', 'category' => 'result', 'summary' => 'Results for Class 10.', 'published_at' => now()->subDay()]);
    }

    public function test_new_pages_are_seeded_and_render(): void
    {
        foreach (['notices', 'gallery', 'careers'] as $slug) {
            $this->get('/'.$slug)->assertOk();
        }

        $this->assertTrue(collect(Setting::get('nav_items'))->contains('url', '/notices'));
        $this->assertSame(['banners'], collect(Page::where('is_home', true)->first()->blocks)->pluck('type')->intersect(['banners'])->values()->all());
    }

    public function test_seeder_can_run_again_without_duplicating_sections(): void
    {
        $this->seed(SiteContentSeeder::class);

        $types = collect(Page::where('is_home', true)->first()->blocks)->pluck('type');
        $this->assertSame(1, $types->filter(fn ($t) => $t === 'notices')->count());
        $this->assertSame(1, collect(Setting::get('nav_items'))->where('url', '/notices')->count());
    }

    public function test_notice_board_lists_live_notices_only(): void
    {
        $this->notice();
        $this->notice(['title' => 'Holiday on Friday', 'category' => 'notice', 'is_pinned' => true]);
        $this->notice(['title' => 'Scheduled notice', 'published_at' => now()->addDay()]);
        $this->notice(['title' => 'Expired notice', 'expires_at' => now()->subDay()]);
        $this->notice(['title' => 'Draft notice', 'is_active' => false]);

        $this->assertSame(['Holiday on Friday', 'Unit test 3 results'], Notice::visible()->pluck('title')->all());

        $this->get('/')->assertSee('Unit test 3 results')->assertSee('View all notices');
        $this->get('/notices')->assertSee('Holiday on Friday')->assertDontSee('Scheduled notice')->assertDontSee('Expired notice')->assertDontSee('Draft notice');
        $this->get('/notices?category=result')->assertSee('Unit test 3 results')->assertDontSee('Holiday on Friday');
    }

    public function test_notice_detail_page(): void
    {
        $notice = $this->notice(['body' => '<p>Toppers list inside.</p>']);
        $this->assertSame('unit-test-3-results', $notice->slug);
        $this->assertSame('unit-test-3-results-2', $this->notice()->slug);

        $this->get('/notices/unit-test-3-results')->assertOk()->assertSee('Toppers list inside.', false);

        $notice->update(['is_active' => false]);
        $this->get('/notices/unit-test-3-results')->assertNotFound();
    }

    public function test_events_split_into_upcoming_and_past(): void
    {
        Event::create(['title' => 'Annual Science Exhibition', 'starts_on' => '2026-12-12', 'location' => 'Main hall']);
        Event::create(['title' => 'Diwali Celebration', 'starts_on' => '2026-10-30', 'photos' => ['events/a.jpg', 'events/b.jpg']]);

        $this->assertSame(['Annual Science Exhibition'], Event::upcoming()->pluck('title')->all());
        $this->assertSame(['Diwali Celebration'], Event::past()->pluck('title')->all());

        $this->get('/gallery')->assertSee('Annual Science Exhibition')->assertSee('Diwali Celebration')->assertSee('2 photos');
        $this->get('/events/diwali-celebration')->assertOk()->assertSee('data-lightbox', false);
    }

    public function test_team_and_testimonials_show_on_about_page(): void
    {
        TeamMember::create(['name' => 'Dr. Ravi Kumar Singh', 'designation' => 'Founder & Director', 'group' => 'founder']);
        TeamMember::create(['name' => 'Priya Sharma', 'designation' => 'Chemistry Faculty', 'group' => 'teacher', 'bio' => 'Makes organic chemistry simple.']);
        Testimonial::create(['name' => 'Aman', 'type' => 'student', 'detail' => 'Class 12, 2026', 'quote' => 'The weekly tests helped me most.', 'rating' => 5]);

        $this->assertSame('RS', TeamMember::first()->initials());

        $this->get('/about')
            ->assertSee('Founder &amp; Director', false)
            ->assertSee('Makes organic chemistry simple.')
            ->assertSee('Founders')->assertSee('Teachers')
            ->assertSee('The weekly tests helped me most.');
    }

    public function test_banners_respect_their_dates(): void
    {
        Banner::create(['title' => 'Crash course creative', 'image' => 'banners/a.jpg', 'show_until' => '2026-12-31']);
        Banner::create(['title' => 'Old creative', 'image' => 'banners/b.jpg', 'show_until' => '2026-11-01']);

        $this->get('/')->assertSee('Crash course creative')->assertDontSee('Old creative');
    }

    public function test_video_and_instagram_links_are_parsed(): void
    {
        $this->assertSame('dQw4w9WgXcQ', youtube_id('https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10'));
        $this->assertSame('dQw4w9WgXcQ', youtube_id('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', youtube_id('https://youtube.com/shorts/dQw4w9WgXcQ?si=x'));
        $this->assertNull(youtube_id('https://example.com/video'));
        $this->assertSame('https://www.instagram.com/reel/C9abc_12/', instagram_permalink('https://www.instagram.com/reels/C9abc_12/?igsh=xyz'));
        $this->assertNull(instagram_permalink('https://www.instagram.com/advent_academy_official/'));

        $page = Page::where('slug', 'gallery')->first();
        $blocks = collect($page->blocks)->map(function ($b) {
            if ($b['type'] === 'videos') {
                $b['data']['items'] = [['url' => 'https://youtu.be/dQw4w9WgXcQ', 'title' => 'Physics demo']];
            }
            if ($b['type'] === 'instagram') {
                $b['data']['items'] = ['https://www.instagram.com/reel/C9abc_12/'];
            }

            return $b;
        })->all();
        $page->update(['blocks' => $blocks]);

        $this->get('/gallery')
            ->assertSee('data-id="dQw4w9WgXcQ"', false)
            ->assertSee('Physics demo')
            ->assertSee('data-instgrm-permalink="https://www.instagram.com/reel/C9abc_12/', false);
    }

    public function test_job_application_with_cv_is_saved_privately(): void
    {
        Storage::fake('local');
        $opening = JobOpening::create(['title' => 'Chemistry Faculty', 'employment_type' => 'full_time']);

        $this->get('/careers')->assertSee('Chemistry Faculty')->assertSee('Apply for this role');

        $this->post('/careers/apply', [
            'position' => 'Chemistry Faculty',
            'name' => 'Neha Verma',
            'phone' => '+91 98765 43210',
            'email' => 'neha@example.com',
            'resume' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
        ])->assertRedirect()->assertSessionHas('application_sent');

        $application = JobApplication::first();
        $this->assertSame($opening->id, $application->job_opening_id);
        $this->assertSame('9876543210', $application->phone);
        Storage::disk('local')->assertExists($application->resume);

        $application->delete();
        Storage::disk('local')->assertMissing($application->resume);
    }

    public function test_job_application_validation_and_honeypot(): void
    {
        $this->post('/careers/apply', ['position' => 'General application', 'name' => 'Neha', 'phone' => '12345'])->assertSessionHasErrors('phone');
        $this->post('/careers/apply', ['position' => 'General application', 'name' => 'Neha', 'phone' => '9876543210', 'resume' => UploadedFile::fake()->create('cv.exe', 10)])->assertSessionHasErrors('resume');
        $this->post('/careers/apply', ['position' => 'General application', 'name' => 'Bot', 'phone' => '9876543210', 'website' => 'x'])->assertSessionHas('application_sent');

        $this->assertSame(0, JobApplication::count());
    }

    public function test_site_switches_to_hindi_and_remembers_it(): void
    {
        $this->get('/?lang=hi')
            ->assertOk()
            ->assertSee('<html lang="hi-IN">', false)
            ->assertSee('आज का ज्ञान, कल की')
            ->assertSee('सूचनाएँ')
            ->assertCookie('lang', 'hi');

        $this->withCookie('lang', 'hi')->get('/courses')->assertSee('<html lang="hi-IN">', false)->assertSee('कोर्स');
        $this->get('/?lang=en')->assertSee('<html lang="en-IN">', false)->assertSee('Knowledge today.');
    }

    public function test_every_original_page_has_a_hindi_version(): void
    {
        $expected = [
            '/about' => ['हमारे बारे में', 'हमारे मूल्य', 'स्कूल स्तर की पूरी कोचिंग'],
            '/courses' => ['कक्षा 6, 7, 8, 9 और 10', 'सामाजिक विज्ञान', 'पूरा प्लान: गणित', 'JEE और NEET प्रोग्राम'],
            '/jee-neet' => ['JEE मेन और एडवांस्ड', 'NEET UG', 'टेस्ट कितनी बार होते हैं?'],
            '/smart-classrooms' => ['पढ़ाई, जो आँखों से दिखे।', 'कोशिका विभाजन', 'डिजिटल लेसन नोट्स'],
            '/admissions' => ['तीन आसान कदम।', '70049 10439', 'Google Maps पर रास्ता देखें'],
            '/fees-and-refund' => ['फ़ीस और रिफ़ंड नीति।', 'रिफ़ंड नीति'],
        ];

        foreach ($expected as $url => $texts) {
            $response = $this->withCookie('lang', 'hi')->get($url)->assertOk();
            foreach ($texts as $text) {
                $response->assertSee($text);
            }
        }

        $this->withCookie('lang', 'en')->get('/courses')->assertSee('Social Science')->assertDontSee('सामाजिक विज्ञान');
    }

    public function test_hindi_seeding_keeps_translations_edited_in_the_admin(): void
    {
        $about = Page::where('slug', 'about')->first();
        $translations = $about->translations;
        $translations['hi']['blocks'][0]['data']['heading'] = 'संपादित शीर्षक';
        $about->update(['translations' => $translations]);

        $this->seed(SiteContentSeeder::class);

        $this->withCookie('lang', 'hi')->get('/about')->assertSee('संपादित शीर्षक');
    }

    public function test_admin_can_edit_hindi_course_plans(): void
    {
        $this->actingAs(User::factory()->create());
        $course = Course::where('anchor', 'crash')->first();

        Livewire::test(EditCourse::class, ['record' => $course->getRouteKey()])
            ->assertSet('data.translations.hi.subjects', [])
            ->call('save')
            ->assertHasNoErrors();

        $plans = $course->fresh()->translations['hi']['plans'];
        $this->assertSame(['price' => '₹2,999', 'text' => 'गणित + विज्ञान'], $plans[0]);
        $this->assertTrue(array_is_list($plans));
    }

    public function test_hindi_falls_back_to_english_and_can_be_switched_off(): void
    {
        $this->notice(['translations' => ['hi' => ['title' => 'यूनिट टेस्ट 3 के परिणाम', 'summary' => '']]]);

        $this->get('/notices?lang=hi')->assertSee('यूनिट टेस्ट 3 के परिणाम')->assertSee('Results for Class 10.');

        Setting::putMany(['hindi_enabled' => false]);
        $this->get('/notices?lang=hi')->assertSee('<html lang="en-IN">', false)->assertSee('Unit test 3 results')->assertDontSee('हिन्दी');
    }

    public function test_whatsapp_button_popup_and_social_icons_follow_settings(): void
    {
        Setting::putMany(['facebook_url' => 'https://facebook.com/advent', 'youtube_url' => 'https://youtube.com/@advent']);

        $this->get('/about')
            ->assertSee('WhatsApp now')
            ->assertSee('id="enq-popup"', false)
            ->assertSee('id="pop-phone"', false)
            ->assertSee('https://facebook.com/advent')
            ->assertSee('https://youtube.com/@advent');

        Setting::putMany(['popup_enabled' => false, 'whatsapp_button' => false]);
        $this->get('/about')->assertDontSee('id="enq-popup"', false)->assertDontSee('WhatsApp now');
    }

    public function test_sitemap_lists_notices_and_events(): void
    {
        $this->notice();
        Event::create(['title' => 'Science fair', 'starts_on' => '2026-12-12']);

        $this->get('/sitemap.xml')->assertSee(url('/notices/unit-test-3-results'))->assertSee(url('/events/science-fair'))->assertSee(url('/careers'));
    }

    public function test_new_admin_screens_render(): void
    {
        $this->actingAs(User::factory()->create());
        $notice = $this->notice();
        $event = Event::create(['title' => 'Science fair', 'starts_on' => '2026-12-12']);
        $application = JobApplication::create(['position' => 'General application', 'name' => 'Neha', 'phone' => '9876543210']);

        foreach ([
            NoticeResource::getUrl('index'), NoticeResource::getUrl('create'), NoticeResource::getUrl('edit', ['record' => $notice]),
            EventResource::getUrl('index'), EventResource::getUrl('create'), EventResource::getUrl('edit', ['record' => $event]),
            TeamMemberResource::getUrl('index'), TestimonialResource::getUrl('index'), BannerResource::getUrl('index'),
            JobOpeningResource::getUrl('index'), JobApplicationResource::getUrl('index'),
            JobApplicationResource::getUrl('view', ['record' => $application]), JobApplicationResource::getUrl('edit', ['record' => $application]),
            '/admin/settings?tab=hindi-हिन्दी::data::tab',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_can_create_a_notice_with_a_hindi_title(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(CreateNotice::class)
            ->set('data.title', 'Class 9 timetable')
            ->set('data.category', 'class')
            ->set('data.translations.hi.title', 'कक्षा 9 की समय सारणी')
            ->call('create')
            ->assertHasNoErrors();

        $notice = Notice::firstWhere('title', 'Class 9 timetable');
        $this->assertSame('class-9-timetable', $notice->slug);
        $this->assertSame('कक्षा 9 की समय सारणी', $notice->translations['hi']['title']);
        $this->assertTrue($notice->isVisible());
    }

    public function test_copy_english_sections_to_hindi(): void
    {
        $this->actingAs(User::factory()->create());
        $page = Page::where('slug', 'about')->first();

        Livewire::test(EditPage::class, ['record' => $page->getKey()])
            ->callAction('copyToHindi')
            ->assertHasNoErrors();

        $this->assertSame(collect($page->blocks)->pluck('type')->all(), collect($page->fresh()->translations['hi']['blocks'])->pluck('type')->all());
    }
}
