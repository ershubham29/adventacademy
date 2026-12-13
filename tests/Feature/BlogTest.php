<?php

namespace Tests\Feature;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteContentSeeder::class);
    }

    public function test_blog_index_lists_only_published_posts(): void
    {
        Post::factory()->create(['title' => 'How to prepare for board exams']);
        Post::factory()->hidden()->create(['title' => 'Draft post']);
        Post::factory()->scheduled()->create(['title' => 'Next week post']);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('How to prepare for board exams')
            ->assertDontSee('Draft post')
            ->assertDontSee('Next week post');
    }

    public function test_blog_index_shows_empty_message_without_posts(): void
    {
        $this->get('/blog')->assertOk()->assertSee('No posts yet');
    }

    public function test_post_page_has_share_buttons(): void
    {
        $post = Post::factory()->create(['title' => 'Study tips & tricks']);
        $encodedUrl = rawurlencode($post->url());

        $this->assertSame('study-tips-tricks', $post->slug);

        $this->get('/blog/study-tips-tricks')
            ->assertOk()
            ->assertSee('Study tips &amp; tricks', false)
            ->assertSee('data-share', false)
            ->assertSee('https://wa.me/?text='.rawurlencode('Study tips & tricks').'%20'.$encodedUrl, false)
            ->assertSee('https://www.facebook.com/sharer/sharer.php?u='.$encodedUrl, false)
            ->assertSee('https://www.linkedin.com/sharing/share-offsite/?url='.$encodedUrl, false)
            ->assertSee('https://t.me/share/url?url='.$encodedUrl, false)
            ->assertSee('data-share-copy', false)
            ->assertSee('BlogPosting', false);
    }

    public function test_hidden_and_scheduled_posts_return_404(): void
    {
        $hidden = Post::factory()->hidden()->create();
        $scheduled = Post::factory()->scheduled()->create();

        $this->get($hidden->url())->assertNotFound();
        $this->get($scheduled->url())->assertNotFound();
    }

    public function test_duplicate_titles_get_unique_slugs(): void
    {
        $first = Post::factory()->create(['title' => 'Admissions open']);
        $second = Post::factory()->create(['title' => 'Admissions open']);

        $this->assertSame('admissions-open', $first->slug);
        $this->assertSame('admissions-open-2', $second->slug);
    }

    public function test_sitemap_lists_blog_posts(): void
    {
        $post = Post::factory()->create();

        $this->get('/sitemap.xml')->assertSee(route('blog.index'))->assertSee($post->url());
    }

    public function test_admin_can_manage_posts(): void
    {
        $this->actingAs(User::factory()->create());
        $post = Post::factory()->create();

        $this->get(PostResource::getUrl('index'))->assertOk()->assertSee($post->title);
        $this->get(PostResource::getUrl('edit', ['record' => $post]))->assertOk();

        Livewire::test(CreatePost::class)
            ->fillForm(['title' => 'Our toppers of 2026', 'body' => '<p>Congratulations to all students.</p>'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertTrue(Post::where('slug', 'our-toppers-of-2026')->where('is_active', true)->exists());
    }
}
