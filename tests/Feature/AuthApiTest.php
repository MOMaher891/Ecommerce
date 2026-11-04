<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\SendEmailVerificationOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_strictly_rejects_non_gmail_addresses(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'John Doe',
            'email' => 'john.doe@yahoo.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_registration_with_valid_gmail_generates_sanctum_token_and_otp(): void
    {
        Notification::fake();

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'John Doe',
            'email' => 'johndoe@gmail.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'phone' => '01012345678',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'is_verified'],
                    'token',
                    'token_type',
                    'requires_verification',
                ],
                'errors',
            ]);

        $this->assertTrue($response->json('status'));
        $this->assertNotEmpty($response->json('data.token'));

        $user = User::where('email', 'johndoe@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->verification_otp);
        $this->assertEquals(6, strlen($user->verification_otp));

        Notification::assertSentTo($user, SendEmailVerificationOtp::class);
    }

    public function test_otp_email_verification_marks_user_as_verified(): void
    {
        $user = User::create([
            'name' => 'Jane Doe',
            'email' => 'janedoe@gmail.com',
            'password' => bcrypt('SecurePass123!'),
            'role' => 'customer',
        ]);
        $otp = $user->generateOtp();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/auth/verify-email', [
            'otp' => $otp,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.is_verified', true);

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_google_authentication_endpoint_returns_token_and_auto_verifies(): void
    {
        $response = $this->postJson('/api/v1/auth/google', [
            'email' => 'alex.fashion@gmail.com',
            'name' => 'Alex Fashion',
            'google_id' => 'google_unique_12345',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.is_verified', true);

        $user = User::where('email', 'alex.fashion@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->email_verified_at);
        $this->assertEquals('google', $user->provider_type);
    }
}
