<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Link;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\LinkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrCodeLinkManagerTest extends TestCase
{
    use RefreshDatabase;

    // ─────────────────────────────────────────────
    // 1. Guest redirect tests
    // ─────────────────────────────────────────────

    public function test_guest_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_protected_routes(): void
    {
        $this->get(route('links.index'))->assertRedirect(route('login'));
        $this->get(route('links.create'))->assertRedirect(route('login'));
        $this->get(route('categories.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_root_redirects_to_links_index(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/')->assertRedirect(route('links.index'));
    }

    // ─────────────────────────────────────────────
    // 2. Auth flows: register, login, logout
    // ─────────────────────────────────────────────

    public function test_guest_can_see_login_and_register_pages(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk Sekarang');
        $this->get(route('register'))->assertOk()->assertSee('Buat Akun Baru');
    }

    public function test_user_can_register_and_is_redirected_to_links(): void
    {
        $response = $this->post(route('register.store'), [
            'name'                  => 'Budi Santoso',
            'email'                 => 'budi@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('links.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'name' => 'Budi Santoso']);
    }

    public function test_register_validation_rejects_short_password_and_duplicate_email(): void
    {
        User::factory()->create(['email' => 'duplikat@example.com']);

        // Short password
        $this->post(route('register.store'), [
            'name' => 'Test', 'email' => 'new@test.com',
            'password' => 'short', 'password_confirmation' => 'short',
        ])->assertSessionHasErrors(['password']);

        // Duplicate email
        $this->post(route('register.store'), [
            'name' => 'Test', 'email' => 'duplikat@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->post(route('login.attempt'), [
            'email'    => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('links.index'));

        $this->assertAuthenticated();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->post(route('login.attempt'), [
            'email'    => $user->email,
            'password' => 'wrongpassword',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    // ─────────────────────────────────────────────
    // 3. Seeder: 2 users + 20 links
    // ─────────────────────────────────────────────

    public function test_seeders_create_two_users_six_categories_and_twenty_links(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);

        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('links', 20);

        $this->assertDatabaseHas('users', ['email' => 'andi.pratama@qrcode.test']);
        $this->assertDatabaseHas('users', ['email' => 'sari.dewi@qrcode.test']);
    }

    public function test_seed_domain_stripped_of_www_prefix(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);

        $this->assertDatabaseHas('links', ['domain' => 'tokopedia.com']);
        $this->assertDatabaseHas('links', ['domain' => 'behance.net']);
        $this->assertDatabaseHas('links', ['domain' => 'kemenperin.go.id']);
    }

    // ─────────────────────────────────────────────
    // 4. Dashboard: index renders SVG for owner only
    // ─────────────────────────────────────────────

    public function test_links_index_renders_svg_qr_codes_for_logged_in_user(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);
        $andi = User::where('email', 'andi.pratama@qrcode.test')->firstOrFail();

        $response = $this->actingAs($andi)->get(route('links.index'));

        $response->assertOk();
        $response->assertSee('Andi Pratama');
        $response->assertSee('Tokopedia');
        $response->assertSee('<svg', false);
    }

    // ─────────────────────────────────────────────
    // 5. CRUD — Create
    // ─────────────────────────────────────────────

    public function test_authenticated_user_can_create_link_with_auto_domain(): void
    {
        $this->seed(CategorySeeder::class);
        $user     = User::factory()->create();
        $category = Category::where('slug', 'e-commerce')->firstOrFail();

        $this->actingAs($user)->post(route('links.store'), [
            'title'       => 'Lazada Indonesia',
            'original_url' => 'https://www.lazada.co.id/catalog',
            'category_id' => $category->id,
            'description' => 'Marketplace internasional di Asia Tenggara.',
        ])->assertRedirect(route('links.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('links', [
            'user_id'      => $user->id,
            'title'        => 'Lazada Indonesia',
            'domain'       => 'lazada.co.id',
            'original_url' => 'https://www.lazada.co.id/catalog',
        ]);
    }

    public function test_store_rejects_invalid_url(): void
    {
        $this->seed(CategorySeeder::class);
        $user     = User::factory()->create();
        $category = Category::firstOrFail();

        $this->actingAs($user)
            ->from(route('links.create'))
            ->post(route('links.store'), [
                'title'       => 'URL Rusak',
                'original_url' => 'bukan-url-valid',
                'category_id' => $category->id,
            ])
            ->assertRedirect(route('links.create'))
            ->assertSessionHasErrors(['original_url']);

        $this->assertDatabaseCount('links', 0);
    }

    // ─────────────────────────────────────────────
    // 6. Multi-parameter filter
    // ─────────────────────────────────────────────

    public function test_multi_parameter_filter_returns_only_owners_matching_links(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);
        $andi      = User::where('email', 'andi.pratama@qrcode.test')->firstOrFail();
        $ecommerce = Category::where('slug', 'e-commerce')->firstOrFail();

        $response = $this->actingAs($andi)->get(route('links.index', [
            'search'      => 'Tokopedia',
            'category_id' => $ecommerce->id,
            'domain'      => 'tokopedia.com',
        ]));

        $response->assertOk();
        $response->assertSee('Tokopedia');
        // Sari Dewi's links must not appear
        $response->assertDontSee('Behance');
        $response->assertDontSee('Dribbble');
    }

    // ─────────────────────────────────────────────
    // 7. Ownership enforcement (403)
    // ─────────────────────────────────────────────

    public function test_user_cannot_view_edit_or_delete_another_users_link(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);
        $sari     = User::where('email', 'sari.dewi@qrcode.test')->firstOrFail();
        $andiLink = Link::where('user_id', '!=', $sari->id)->firstOrFail();

        $this->actingAs($sari)->get(route('links.show', $andiLink))->assertForbidden();
        $this->actingAs($sari)->get(route('links.edit', $andiLink))->assertForbidden();
        $this->actingAs($sari)->put(route('links.update', $andiLink), [
            'title'       => 'Hacked',
            'original_url' => 'https://evil.com',
            'category_id' => $andiLink->category_id,
        ])->assertForbidden();
        $this->actingAs($sari)->get(route('links.download', $andiLink))->assertForbidden();
        $this->actingAs($sari)->delete(route('links.destroy', $andiLink))->assertForbidden();

        // Confirm record is unchanged
        $this->assertDatabaseHas('links', [
            'id'    => $andiLink->id,
            'title' => $andiLink->title,
        ]);
    }

    public function test_index_does_not_show_other_users_links(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);
        $andi = User::where('email', 'andi.pratama@qrcode.test')->firstOrFail();
        $sari = User::where('email', 'sari.dewi@qrcode.test')->firstOrFail();

        // Log in as Andi: should NOT see Sari's exclusive links
        $response = $this->actingAs($andi)->get(route('links.index'));
        $response->assertOk();
        $response->assertDontSee('Behance');
        $response->assertDontSee('Dribbble');

        // Log in as Sari: should NOT see Andi's exclusive links
        $response2 = $this->actingAs($sari)->get(route('links.index'));
        $response2->assertOk();
        $response2->assertDontSee('Hacker News');
    }

    // ─────────────────────────────────────────────
    // 8. Update & Delete by owner
    // ─────────────────────────────────────────────

    public function test_owner_can_update_own_link_and_domain_is_reextracted(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);
        $andi    = User::where('email', 'andi.pratama@qrcode.test')->firstOrFail();
        $link    = Link::where('user_id', $andi->id)->firstOrFail();
        $edukasi = Category::where('slug', 'edukasi')->firstOrFail();

        $this->actingAs($andi)->put(route('links.update', $link), [
            'title'       => 'Google Scholar',
            'original_url' => 'https://www.scholar.google.com',
            'category_id' => $edukasi->id,
            'description' => 'Mesin pencari karya ilmiah dan jurnal akademis.',
        ])->assertRedirect(route('links.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('links', [
            'id'     => $link->id,
            'title'  => 'Google Scholar',
            'domain' => 'scholar.google.com',
        ]);
    }

    public function test_owner_can_delete_own_link(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);
        $andi = User::where('email', 'andi.pratama@qrcode.test')->firstOrFail();
        $link = Link::where('user_id', $andi->id)->firstOrFail();

        $this->actingAs($andi)
            ->delete(route('links.destroy', $link))
            ->assertRedirect(route('links.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('links', ['id' => $link->id]);
    }

    // ─────────────────────────────────────────────
    // 9. Download QR SVG
    // ─────────────────────────────────────────────

    public function test_owner_can_download_svg_qr_code_with_correct_headers(): void
    {
        $this->seed([CategorySeeder::class, LinkSeeder::class]);
        $andi = User::where('email', 'andi.pratama@qrcode.test')->firstOrFail();
        $link = Link::where('user_id', $andi->id)
            ->where('domain', 'tokopedia.com')
            ->firstOrFail();

        $slug     = \Illuminate\Support\Str::slug($link->title);
        $response = $this->actingAs($andi)->get(route('links.download', $link));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8');
        $response->assertHeader('Content-Disposition', "attachment; filename=\"{$slug}.svg\"");
        $this->assertStringContainsString('<svg', $response->getContent());
    }

    // ─────────────────────────────────────────────
    // 10. Category CRUD
    // ─────────────────────────────────────────────

    public function test_authenticated_user_can_manage_categories(): void
    {
        $user = User::factory()->create();

        // Create
        $this->actingAs($user)->post(route('categories.store'), ['name' => 'Teknologi AI'])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $category = Category::where('slug', 'teknologi-ai')->firstOrFail();

        // Update
        $this->actingAs($user)->put(route('categories.update', $category), ['name' => 'Kecerdasan Buatan'])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'kecerdasan-buatan']);

        // Delete cascades links
        Link::create([
            'user_id'      => $user->id,
            'category_id'  => $category->id,
            'title'        => 'OpenAI',
            'original_url' => 'https://openai.com',
            'domain'       => 'openai.com',
        ]);

        $this->actingAs($user)->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseMissing('links', ['domain' => 'openai.com']);
    }
}
