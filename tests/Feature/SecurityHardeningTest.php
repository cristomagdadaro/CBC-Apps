<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies the security fixes applied 2026-12-14 (assessment findings #1-#9).
 */
class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    /** Finding #3: baseline security headers on every response. */
    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/login');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'geolocation=(), camera=(), microphone=(), browsing-topics=()');
        $response->assertHeaderMissing('X-Powered-By'); // Finding #7 (app layer)
    }

    /** Finding #5: unknown /go/ slugs must not surface a 500 stack trace. */
    public function test_unknown_golink_slug_does_not_500(): void
    {
        $response = $this->get('/go/definitely-not-a-real-slug');

        $this->assertNotEquals(500, $response->status(), 'Unknown slug must fail closed, not 500.');
        $this->assertContains($response->status(), [302, 410, 404]);
    }

    /** Finding #4: /forgot-password must not reveal whether an account exists. */
    public function test_forgot_password_response_is_identical_for_existing_and_missing_users(): void
    {
        $user = User::factory()->create(['email' => 'real-employee@example.com']);

        $missing = $this->postJson('/forgot-password', ['email' => 'nobody@example.com']);
        $existing = $this->postJson('/forgot-password', ['email' => 'real-employee@example.com']);

        $this->assertSame($missing->status(), $existing->status(), 'Status must not differ by account existence.');
        $this->assertSame($missing->json('message'), $existing->json('message'), 'Message must not differ by account existence.');
    }

    /** Finding #9: unconfigured internal sync endpoint must not advertise itself. */
    public function test_internal_ai_context_endpoint_is_404_when_unconfigured(): void
    {
        config(['services.sproutai.internal_sync_token' => null]);

        $response = $this->getJson('/api/internal/ai-context/inventory');

        $response->assertStatus(404);
        $response->assertJsonMissingPath('error');
    }

    /** Finding #6: guest remaining-stocks endpoint must not fatal on undefined method. */
    public function test_guest_inventory_public_endpoints_do_not_500(): void
    {
        foreach ([
            '/api/guest/inventory/items/public?min_remaining=1',
            '/api/guest/inventory/remaining-stocks',
            '/api/guest/inventory/project-codes',
        ] as $uri) {
            $response = $this->getJson($uri);
            $this->assertNotEquals(500, $response->status(), "Endpoint fatalled: {$uri}");
        }
    }
}