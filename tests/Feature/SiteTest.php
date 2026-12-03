<?php

namespace Tests\Feature;

use App\Models\LearningPath;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Subscriber;
use App\Models\User;
use App\Models\Vacancy;
use App\Models\RoadmapStep;
use Database\Seeders\DemoVacancySeeder;
use Database\Seeders\RoadmapSeeder;
use Database\Seeders\StarterContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([StarterContentSeeder::class, RoadmapSeeder::class, DemoVacancySeeder::class]);
    }

    public function test_public_pages_render(): void
    {
        $urls = [
            route('home'), route('vacancies.index'), route('vacancies.index', ['kategori' => 'developer', 'tanpa_inggris' => 1]),
            route('posts.index'), route('posts.index', ['kategori' => 'cv']), route('paths.index'), route('products.index'),
            route('scam-check'), route('review-cv'), route('sitemap'),
            route('vacancies.show', Vacancy::first()), route('posts.show', Post::first()),
            route('paths.show', LearningPath::first()), route('products.show', Product::first()),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_is_the_seven_step_roadmap(): void
    {
        $this->assertSame(7, RoadmapStep::count());

        $response = $this->get('/')->assertOk()
            ->assertSee('Kenali dirimu')->assertSee('Bertahan dan naik level')
            ->assertSee('Cek level bahasa Inggrismu lewat tes gratis EF SET')
            ->assertSee('Lihat loker remote');

        // Ringkas: tidak ada formulir, pilihan, atau checklist yang harus diisi pengunjung.
        $html = $response->getContent();
        foreach (['<form id="assess', 'type="radio"', 'type="checkbox"', 'data-tab='] as $needle) {
            $this->assertStringNotContainsString($needle, $html);
        }

        // Produk tampil sebagai lapak di step yang ditentukan.
        $step5 = substr($html, strpos($html, 'id="step-5"'), strpos($html, 'id="step-6"') - strpos($html, 'id="step-5"'));
        $this->assertStringContainsString('Starter Kit Lamaran Remote', $step5);

        // Step 1: ebook gratis dan edisi lengkap Rp29.000 berdampingan.
        $step1 = substr($html, strpos($html, 'id="step-1"'), strpos($html, 'id="step-2"') - strpos($html, 'id="step-1"'));
        $this->assertStringContainsString('Ebook Kenali Dirimu (Gratis)', $step1);
        $this->assertStringContainsString('Ebook Kenali Dirimu: Edisi Lengkap', $step1);
        $this->assertStringContainsString('Beli Rp29.000', $step1);
        $this->assertStringContainsString('Ambil gratis', $step1);

        // Step 2: tabel gratis dan ebook Peta Profesi Remote.
        $step2 = substr($html, strpos($html, 'id="step-2"'), strpos($html, 'id="step-3"') - strpos($html, 'id="step-2"'));
        $this->assertStringContainsString('Tabel 8 Profesi Remote (Gratis)', $step2);
        $this->assertStringContainsString('Ebook Peta Profesi Remote', $step2);

        // Step 6: database loker menampilkan tanggal data digenerate.
        $step6 = substr($html, strpos($html, 'id="step-6"'), strpos($html, 'id="step-7"') - strpos($html, 'id="step-6"'));
        $this->assertStringContainsString('Data digenerate 2 Desember 2026', $step6);
        $this->get(route('products.show', 'database-loker-remote'))->assertSee('Data digenerate 2 Desember 2026');
        $this->get(route('products.index'))->assertSee('Data digenerate 2 Desember 2026');
    }

    public function test_every_guide_category_has_articles(): void
    {
        foreach (array_keys(\App\Support\Options::POST_CATEGORIES) as $category) {
            $this->assertGreaterThanOrEqual(2, Post::published()->where('category', $category)->count(), "Kategori {$category} masih kosong");
            $this->get(route('posts.index', ['kategori' => $category]))->assertOk()->assertDontSee('Belum ada tulisan');
        }
    }

    public function test_vacancies_page_lists_data_packs(): void
    {
        // Contoh paket masih draft: belum tampil.
        $this->get(route('vacancies.index'))->assertSee('Database Loker Remote (Excel)')->assertDontSee('Loker IT Desember 2026');

        Product::where('slug', 'loker-it-desember-2026')->update(['is_published' => true]);
        Product::where('slug', 'loker-copywriting-desember-2026')->update(['is_published' => true, 'data_date' => '2026-12-05']);

        $html = $this->get(route('vacancies.index'))->assertSee('Data loker per bidang')->getContent();
        // Data terbaru tampil lebih dulu.
        $this->assertLessThan(strpos($html, 'Loker IT Desember 2026'), strpos($html, 'Loker Copywriting Desember 2026'));

        // Tanpa paket data, bagian ini tidak tampil.
        Product::query()->update(['data_date' => null]);
        $this->get(route('vacancies.index'))->assertDontSee('Data loker per bidang');
    }

    public function test_admin_can_edit_roadmap_step(): void
    {
        $this->actingAs(User::factory()->create());
        $step = RoadmapStep::where('number', 3)->first();

        $this->get(route('admin.roadmap.index'))->assertOk()->assertSee('Skill Development');
        $this->get(route('admin.roadmap.edit', $step))->assertOk()->assertSee('Kuasai Google Workspace, Slack, dan Zoom');

        $this->put(route('admin.roadmap.update', $step), [
            'label' => 'Skill Development', 'title' => 'Bangun skill', 'goal' => 'Tujuan baru', 'output' => 'Rencana belajar',
            'points' => "- Poin satu\nPoin dua\n\nPoin dua", 'is_published' => 1,
        ])->assertRedirect();

        $step->refresh()->load('activities');
        $this->assertSame(['Poin satu', 'Poin dua'], $step->activities->pluck('text')->all());
        $this->get('/')->assertSee('Bangun skill')->assertSee('Poin satu');
    }

    public function test_trust_sections_only_show_real_content(): void
    {
        // Tanpa data asli, bagian testimoni dan surat pendiri tidak tampil.
        $this->get('/')->assertDontSee('Dari yang sudah sampai')->assertDontSee('Kenapa situs ini dibuat');

        $this->actingAs(User::factory()->create());
        $this->post(route('admin.testimonials.store'), ['name' => 'Rina Ayu', 'outcome' => 'CS di startup', 'quote' => 'Akhirnya diterima remote.', 'is_published' => 1])->assertRedirect();
        $this->put(route('admin.settings.update'), ['site_name' => 'Remote Kerja', 'founder_name' => 'Ivan', 'founder_note' => "Paragraf satu.\n\nParagraf dua."])->assertRedirect();

        $this->get('/')
            ->assertSee('Dari yang sudah sampai')->assertSee('Akhirnya diterima remote.')->assertSee('RA')
            ->assertSee('Kenapa situs ini dibuat')->assertSee('<p>Paragraf dua.</p>', false);
    }

    public function test_closed_and_draft_vacancies_are_hidden(): void
    {
        $closed = Vacancy::first();
        $closed->update(['deadline' => now()->subDay()]);
        $draft = Vacancy::skip(1)->first();
        $draft->update(['is_published' => false]);

        $this->get(route('vacancies.index'))->assertDontSee($closed->title)->assertDontSee($draft->title);
        $this->get(route('vacancies.show', $closed))->assertOk()->assertSee('sudah ditutup');
        $this->get(route('vacancies.show', $draft))->assertNotFound();
    }

    public function test_scheduled_post_is_hidden(): void
    {
        $post = Post::first();
        $post->update(['published_at' => now()->addDay()]);

        $this->get(route('posts.index'))->assertDontSee($post->title);
        $this->get(route('posts.show', $post))->assertNotFound();
    }

    public function test_buy_and_apply_redirect_and_count_clicks(): void
    {
        $product = Product::where('slug', 'starter-kit-cv-remote')->first();
        $product->update(['lynk_url' => 'https://lynk.id/contoh/starter-kit']);
        $this->get(route('products.buy', $product))->assertRedirect('https://lynk.id/contoh/starter-kit');
        $this->assertSame(1, $product->fresh()->clicks);

        // Tanpa link produk, jatuh ke link toko di pengaturan.
        Setting::store(['lynk_url' => 'https://lynk.id/contoh']);
        $this->get(route('products.buy', Product::where('slug', 'bank-jawaban-interview')->first()))->assertRedirect('https://lynk.id/contoh');

        $vacancy = Vacancy::first();
        $this->get(route('vacancies.apply', $vacancy))->assertRedirect($vacancy->apply_url);
        $this->assertSame(1, $vacancy->fresh()->clicks);
    }

    public function test_subscribe(): void
    {
        $this->post(route('subscribe'), ['email' => 'Teman@Contoh.com', 'interest' => 'mulai'])->assertRedirect();
        $this->post(route('subscribe'), ['email' => 'teman@contoh.com', 'name' => 'Teman'])->assertRedirect();

        $this->assertSame(1, Subscriber::count());
        $this->assertSame('Teman', Subscriber::first()->name);
        $this->post(route('subscribe'), ['email' => 'bukan-email'])->assertSessionHasErrors('email');
    }

    public function test_markdown_strips_unsafe_html(): void
    {
        $post = Post::first();
        $post->update(['body' => "Halo <script>alert(1)</script>\n\n[klik](javascript:alert(1))"]);

        $this->get(route('posts.show', $post))->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('javascript:alert', false);
    }

    public function test_admin_requires_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_admin_login_and_pages(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);
        $this->post(route('admin.login'), ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post(route('admin.login'), ['email' => $user->email, 'password' => 'rahasia123'])->assertRedirect(route('admin.dashboard'));

        $pages = [
            route('admin.dashboard'), route('admin.vacancies.index'), route('admin.vacancies.create'),
            route('admin.vacancies.create', ['dari' => Vacancy::first()->slug]), route('admin.vacancies.edit', Vacancy::first()),
            route('admin.posts.index'), route('admin.posts.create'), route('admin.posts.edit', Post::first()),
            route('admin.products.index'), route('admin.products.create'), route('admin.products.edit', Product::first()),
            route('admin.paths.index'), route('admin.paths.create'), route('admin.paths.edit', LearningPath::first()),
            route('admin.settings.edit'), route('admin.subscribers.index'), route('admin.subscribers.export'),
            route('admin.testimonials.index'), route('admin.testimonials.create'),
        ];
        foreach ($pages as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_crud(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.vacancies.store'), [
            'title' => 'Customer Support Malam', 'company' => 'PT Uji', 'category' => 'customer-support', 'job_type' => 'full-time',
            'scope' => 'indonesia', 'level' => 'pemula', 'description' => 'Membalas chat.', 'apply_url' => 'https://uji.com/karir',
            'is_published' => 1, 'is_verified' => 1,
        ])->assertRedirect();
        $vacancy = Vacancy::where('company', 'PT Uji')->first();
        $this->assertSame('customer-support-malam', $vacancy->slug);
        $this->assertTrue($vacancy->is_verified);
        $this->get(route('vacancies.show', $vacancy))->assertOk()->assertSee('Customer Support Malam');

        $this->post(route('admin.vacancies.store'), [
            'title' => 'X', 'company' => 'Y', 'category' => 'customer-support', 'job_type' => 'full-time', 'scope' => 'indonesia',
            'level' => 'pemula', 'description' => 'Z', 'apply_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('apply_url');

        $this->post(route('admin.posts.store'), ['title' => 'Tips Baru', 'category' => 'cv', 'body' => '## Halo', 'is_published' => 1])->assertRedirect();
        $this->get(route('posts.show', 'tips-baru'))->assertOk()->assertSee('<h2>Halo</h2>', false);

        $this->post(route('admin.products.store'), [
            'name' => 'Paket Baru', 'price' => 25000, 'features_text' => "- Satu\nDua\n\n", 'is_published' => 1, 'is_featured' => 1,
        ])->assertRedirect();
        $product = Product::where('name', 'Paket Baru')->first();
        $this->assertSame(['Satu', 'Dua'], $product->features);
        $this->assertSame(1, Product::where('is_featured', true)->count());

        $this->post(route('admin.paths.store'), [
            'title' => 'Penerjemah', 'icon' => '🌐', 'summary' => 'Menerjemahkan.', 'difficulty' => 'pemula',
            'steps' => "## Satu\nIsi\n\n## Dua\nIsi", 'is_published' => 1,
        ])->assertRedirect();
        $this->assertCount(2, LearningPath::where('title', 'Penerjemah')->first()->step_list);

        $this->put(route('admin.settings.update'), ['site_name' => 'Nama Baru', 'lynk_url' => 'https://lynk.id/baru'])->assertRedirect();
        $this->get('/')->assertSee('Nama Baru');

        $this->delete(route('admin.vacancies.destroy', $vacancy))->assertRedirect();
        $this->assertNull(Vacancy::find($vacancy->id));
    }
}
