<?php

use Illuminate\Support\Facades\Auth;

it('registers a user', function () {
    visit('/register')        
        ->fill('name', 'anon user2')
        ->fill('email', 'user2@mail.com')
        ->fill('password', 'password')
        ->click('Create Account')
        ->assertPathIs('/');

    $this->assertAuthenticated();
/*
    $this->assertDatabaseHas('users',[
        'name'
    ]);
*/
    expect(Auth::user())->toMatchArray([
        'name' => 'anon user2',
        'email' => 'user2@mail.com',
    ]);
});


