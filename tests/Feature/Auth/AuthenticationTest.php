<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_without_role_cannot_access_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'unknown']);

        $this->actingAs($user);

        $response = $this->get('/dashboard');

        $response->assertStatus(403);
    }

    public function test_users_can_authenticate_and_are_remembered_when_remember_is_checked(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();

        $rememberCookieName = Auth::guard('web')->getRecallerName();
        $response->assertCookie($rememberCookieName);

        $rememberCookie = collect($response->headers->getCookies())
            ->first(fn ($cookie) => $cookie->getName() === $rememberCookieName);

        $this->assertNotNull($rememberCookie, 'Expected remember_web cookie to be set.');

        $sessionCookieName = config('session.cookie');

        $this->app['session']->invalidate();
        $this->app['session']->forget(Auth::guard('web')->getName());
        Auth::guard('web')->forgetUser();

        $response = $this->withCookie($sessionCookieName, '')
            ->withUnencryptedCookie($rememberCookie->getName(), $rememberCookie->getValue())
            ->get('/dashboard');

        $response->assertStatus(200);
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Auth::guard('web')->viaRemember(), 'Expected authentication to be via remember cookie');
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
