<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_homepage_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('ReelScreams');
        $response->assertSee(Film::first()->title);
        $response->assertSee('Вибір редакції');
    }

    public function test_filtered_sections_skip_hero_and_show_catalog_controls(): void
    {
        $response = $this->get('/?section=popular');

        $response->assertOk();
        $response->assertDontSee('Вибір редакції');
        $response->assertSee('Пошук і фільтри');
    }

    public function test_login_and_register_pages_open(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_user_can_register_and_is_authenticated(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Critic',
            'email' => 'critic-test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'critic-test@example.com']);
    }

    public function test_seeded_admin_can_login_and_logout(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@reelscreams.local',
            'password' => 'horroradmin',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_authenticated_user_can_open_and_update_profile(): void
    {
        $user = User::whereHas('role', fn ($query) => $query->where('slug', 'member'))->first();

        $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Профіль');

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Updated Critic',
            'birth_year' => 1997,
        ]);

        $response->assertRedirect(route('profile.show'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Critic',
            'birth_year' => 1997,
        ]);
    }

    public function test_film_page_shows_trailer_and_metadata(): void
    {
        $film = Film::first();

        $response = $this->get(route('film.show', $film->id));

        $response->assertOk();
        $response->assertSee($film->title);
        $response->assertSee('Трейлер');
        $response->assertSee('Середні оцінки');
    }

    public function test_authenticated_user_can_add_review_with_category_scores(): void
    {
        $user = User::whereHas('role', fn ($query) => $query->where('slug', 'member'))->first();
        $film = Film::first();

        $response = $this->actingAs($user)->post(route('film.review.store', $film->id), [
            'rating' => 9,
            'rating_atmosphere' => 10,
            'rating_visuals' => 9,
            'rating_acting' => 8,
            'rating_scares' => 7,
            'rating_story' => 9,
            'rating_originality' => 8,
            'verdict' => 'Густо, стильно і памʼятно.',
            'content' => 'Це велика тестова рецензія, яка перевіряє, що форма приймає всі категоріальні оцінки, зберігає їх у базі даних і після редіректу показує на сторінці фільму повну рецензію з додатковими полями.',
        ]);

        $response->assertRedirect(route('film.show', $film->id));
        $this->assertDatabaseHas('reviews', [
            'film_id' => $film->id,
            'user_id' => $user->id,
            'author_name' => $user->name,
            'rating' => 8.5,
            'rating_atmosphere' => 10,
            'rating_visuals' => 9,
        ]);
    }

    public function test_admin_can_delete_reviews(): void
    {
        $admin = User::whereHas('role', fn ($query) => $query->where('slug', 'admin'))->first();
        $review = Review::first();

        $response = $this->actingAs($admin)->delete(route('review.destroy', $review->id));

        $response->assertRedirect(route('film.show', $review->film_id));
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }
}
