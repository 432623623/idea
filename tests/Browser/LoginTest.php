<?php

use Illuminate\Support\Facades\Auth;
use App\Models\User;

/*
it('logs in a user', function () {
    $user = User::factory()->create(['password' => 'password']);
    visit('/login')        
        ->fill('email', $user->email)
        ->fill('password', 'password')
        ->click('@login-button')
        ->assertPathIs('/');

    $this->assertAuthenticated();

    $this->assertDatabaseHas('users',[
        'name'
    ]);

    expect(Auth::user())->toMatchArray([
        'email' => $user->email,
    ]);    
});

it('logs out a user', function(){
    $user = User::factory()->create();
    $this->actingAs($user);
    visit('/')->click('Log Out');
    $this->assertGuest();
});
*/
it('requires a valid email', function(){
    visit('/register')
        ->fill('name', 'user3')
        ->fill('email', 'user3')
        ->fill('password', 'password')        
        ->click('Create Account')
        ->assertPathIs('/register');
});