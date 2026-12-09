<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginThrottleTest extends TestCase
{
    public function test_login_route_limits_attempts_to_five_per_minute(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.post'), [])
                ->assertSessionHasErrors(['email', 'mat_khau']);
        }

        $this->post(route('login.post'), [])
            ->assertStatus(429);
    }
}
