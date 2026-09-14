<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * @method void assertSame(mixed $expected, mixed $actual, string $message = '')
 * @method void assertTrue(bool $condition, string $message = '')
 * @method void assertNull(mixed $actual, string $message = '')
 * @method void assertNotNull(mixed $actual, string $message = '')
 */
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /** @var User $user */
    public function test_profile_page_is_displayed(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_password_form_is_rendered_once(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, 'Changer mon mot de passe'));
        $this->assertSame(1, substr_count($html, 'Mettre à jour'));
    }

    public function test_abonnement_page_is_rendered_once(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/abonnement');

        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, 'Activer mon abonnement'));
        $this->assertSame(1, substr_count($html, 'Choisir une offre'));
    }

    public function test_forgot_password_page_is_displayed(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
    }

    public function test_user_can_change_their_password_when_logged_in(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
            'trial_ends_at' => null,
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->post('/profile/password', [
                'current_password' => 'old-password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_profile_information_can_be_updated(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
