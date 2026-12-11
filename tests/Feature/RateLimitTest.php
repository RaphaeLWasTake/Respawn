<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_login_is_rate_limited(): void
    {
        $response = $this->post(route('login.store'), [
            'login' => 'unknown@example.test',
            'password' => 'invalid-password',
        ]);

        $response->assertSessionHasErrors('login');
        $response->assertHeader('X-RateLimit-Limit', '10');
    }

    public function test_public_checkout_is_rate_limited(): void
    {
        $response = $this->post(route('orders.store', 'free-fire'), []);

        $response->assertSessionHasErrors();
        $response->assertHeader('X-RateLimit-Limit', '10');
    }

    public function test_browser_responses_include_security_headers(): void
    {
        $response = $this->get(route('login'))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $policy = $response->headers->get('Content-Security-Policy');
        $this->assertIsString($policy);
        $this->assertStringContainsString("default-src 'self'", $policy);
        $this->assertStringContainsString("script-src 'self'", $policy);
        $this->assertStringContainsString('https://fonts.googleapis.com', $policy);
        $this->assertStringContainsString('https://fonts.gstatic.com', $policy);
        $this->assertStringNotContainsString("'unsafe-inline'", $policy);
        $response->assertHeaderMissing('Content-Security-Policy-Report-Only');
    }
}
