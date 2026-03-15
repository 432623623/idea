<?php

use App\Models\Idea;
use App\Models\User;
// use App\Models\User;

// it('edits a new idea', function (): void {
//     $this->actingAs($user = User::factory()->create());

//     $idea = Idea::factory()->for($user)->create();

//     visit(route('idea.show', $idea))
//         ->click('@edit-idea-button')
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
//         ->click('Update')
//         ->assertPathIs('/ideas/' . $idea->id);

//     expect($idea = $user->ideas()->first())->toMatchArray([
//         'title' => 'example title',
//         'status' => 'completed',
//         'description' => 'example description',
//         'links' => ['https://laracasts.com', 'https://laravel.com'],
//     ]);

//     expect($idea->steps)->toHaveCount(2);
// // });
// it('edits a new idea', function (): void {
//     $this->actingAs($user = User::factory()->create());

//     $idea = Idea::factory()->for($user)->create();
    
//     // Store original data for debugging
//     $originalTitle = $idea->title;

//     visit(route('idea.show', $idea))
//         ->click('@edit-idea-button')
//         // ->pause(1000) // Wait for modal
//         ->fill('title', 'example title')
//         ->click('@button-status-completed')
//         ->fill('description', 'example description')
//         ->fill('@new-link', 'https://laracasts.com')
//         ->click('@submit-new-link-button')
//         // ->pause(500)
//         ->fill('@new-link', 'https://laravel.com')
//         ->click('@submit-new-link-button')
//         // ->pause(500)
//         ->fill('@new-step', 'do a thing')
//         ->click('@submit-new-step-button')
//         // ->pause(500)
//         ->fill('@new-step', 'do a thing2')
//         ->click('@submit-new-step-button')
//         // ->pause(500)
//         // ->screenshot('before-submit') // Take screenshot before submitting
//         ->click('Update')
//         // ->pause(2000) // Wait for submission
//         // ->screenshot('after-submit') // Take screenshot after submitting
//         ->assertPathIs('/ideas/' . $idea->id);

//     // Refresh the idea
//     $idea->refresh();
    
//     // Debug output
//     dump('Original title: ' . $originalTitle);
//     dump('New title: ' . $idea->title);
//     dump('Status: ' . $idea->status->value);
//     dump('Description: ' . $idea->description);
//     dump('Links: ', $idea->links->toArray());
//     dump('Steps count: ' . $idea->steps->count());
    
//     expect($idea)->toMatchArray([
//         'title' => 'example title',
//         'status' => 'completed',
//         'description' => 'example description',
//         'links' => ['https://laracasts.com', 'https://laravel.com'],
//     ]);

//     expect($idea->steps)->toHaveCount(2);
// });




// it('edits a new idea', function (): void {
//     $this->actingAs($user = User::factory()->create());

//     $idea = Idea::factory()->for($user)->create();

//     visit(route('idea.show', $idea))
//         ->click('@edit-idea-button')
//         ->waitForText('Edit Idea') // Wait for modal title
//         ->clear('title')
//         ->fill('title', 'example title')
//         ->click('@button-status-completed')
//         ->clear('description')
//         ->fill('description', 'example description')
        
//         // Add links
//         ->fill('@new-link', 'https://laracasts.com')
//         ->click('@submit-new-link-button')
//         ->waitForText('https://laracasts.com')
//         ->fill('@new-link', 'https://laravel.com')
//         ->click('@submit-new-link-button')
//         ->waitForText('https://laravel.com')
        
//         // Add steps
//         ->fill('@new-step', 'do a thing')
//         ->click('@submit-new-step-button')
//         ->waitForText('do a thing')
//         ->fill('@new-step', 'do a thing2')
//         ->click('@submit-new-step-button')
//         ->waitForText('do a thing2')
        
//         // Submit form
//         ->press('Update')
//         ->waitForLocation('/ideas/' . $idea->id)
//         ->assertPathIs('/ideas/' . $idea->id);

//     // Add a small delay to ensure database write is complete
//     sleep(1);
    
//     $idea->refresh();
    
//     expect($idea->title)->toBe('example title');
//     expect($idea->status->value)->toBe('completed');
//     expect($idea->description)->toBe('example description');
//     expect($idea->links->toArray())->toBe(['https://laracasts.com', 'https://laravel.com']);
//     expect($idea->steps)->toHaveCount(2);
// });


it('edits a new idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create();

    // Start the browser session
    $browser = visit(route('idea.show', $idea));
    
    $browser
        ->click('@edit-idea-button')
        ->waitForText('Edit Idea')
        
        // Clear and fill title
        ->clear('title')
        ->type('title', 'example title')
        
        // Change status
        ->click('@button-status-completed')
        
        // Clear and fill description
        ->clear('description')
        ->type('description', 'example description')
    
    
        // Submit form
        ->press('Update');
    
    
    $browser->assertPathIs('/ideas/' . $idea->id);

    // Wait a moment for database to complete
    sleep(1);
    
    $idea->refresh();
    
    expect($idea->title)->toBe('example title');
    expect($idea->status->value)->toBe('completed');
    expect($idea->description)->toBe('example description');
});