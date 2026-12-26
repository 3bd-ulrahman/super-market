<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia;

test('login page can be rendered', function (): void {
    $this->get(route('login'))
        ->assertSuccessful()
        ->assertInertia(fn (AssertableInertia $page): AssertableInertia => $page
            ->component('Auth/Login')
        );
});

test('user can login with correct credentials', function (): void {
    $password = 'password';
    $user = User::factory()->create([
        'password' => $password,
    ]);

    $response = $this->post(route('login'), [
        'phone' => $user->phone,
        'password' => $password,
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticatedAs($user);
});
