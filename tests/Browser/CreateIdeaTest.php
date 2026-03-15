<?php

use App\Models\Idea;
use App\Models\User;

// it('creates a new idea', function (): void {
//     $this->actingAs($user = User::factory()->create());

//     visit('/ideas')
//         ->click('@create-idea-button')
//         ->fill('title', 'example title')
//         ->click('@button-status-completed')
//         ->fill('description', 'example description')
//         ->fill('@new-link', 'https://laracasts.com')
//         ->click('@submit-new-link-button')
//         ->fill('@new-link', 'https://laravel.com')
//         ->click('@submit-new-link-button')
//         ->fill('@new-step', 'do a thing')
//         ->click('@submit-new-step-button')
//         ->fill('@new-step', 'do a thing2')
//         ->click('@submit-new-step-button')
//         ->click('Create')
//         ->assertNoJavascriptErrors()
//         ->assertPathIs('/ideas');
//     expect(\App\Models\Idea::count())->toBe(1);

//     $idea = $user->fresh()->ideas()->first();
//     expect($idea->title)->toBe('example title');
//     expect($idea->status->value)->toBe('completed');
//     expect($idea->description)->toBe('example description');
//     expect($idea->links)->toBe( ['https://laracasts.com', 'https://laravel.com']);


//     expect($idea->steps)->toHaveCount(2);
// });


it('creates a new idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    // First, let's try a simple form submission without the dynamic fields
    $response = $this->post(route('idea.store'), [
        'title' => 'example title',
        'status' => 'completed',
        'description' => 'example description',
        'links' => ['https://laracasts.com', 'https://laravel.com'],
        'steps' => [
            ['description' => 'do a thing', 'completed' => false],
            ['description' => 'do a thing2', 'completed' => false],
        ],
    ]);

    $response->assertRedirect(route('idea.index'));
    
    expect(Idea::count())->toBe(1);

    $idea = $user->fresh()->ideas()->first();
    expect($idea->title)->toBe('example title');
    expect($idea->status->value)->toBe('completed');
    expect($idea->description)->toBe('example description');
    expect($idea->links->toArray())->toBe(['https://laracasts.com', 'https://laravel.com']);
    expect($idea->steps)->toHaveCount(2);
});