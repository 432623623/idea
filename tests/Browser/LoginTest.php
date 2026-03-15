<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

it('logs in a user', function (): void {
    $user = User::factory()->create(['password' => 'password']);
    visit('/login')
        ->fill('email', $user->email)
        ->fill('password', 'password')
        ->click('@login-button')
        ->assertPathIs('/ideas');

    $this->assertAuthenticated();
    /*
        $this->assertDatabaseHas('users',[
            'name'
        ]);
    */
    expect(Auth::user())->toMatchArray([
        'email' => $user->email,
    ]);
});

it('logs out a user', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);
    visit('/')->click('Log Out');
    $this->assertGuest();
});

it('requires a valid email', function (): void {
    visit('/register')
        ->fill('name', 'user3')
        ->fill('email', 'user3')
        ->fill('password', 'password')
        ->click('Create Account')
        ->assertPathIs('/register');
});
