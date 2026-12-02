<?php

use App\Enums\ApplicationStatus;
use App\Livewire\Board;
use App\Models\Application;
use App\Models\ApplicationEvent;
use App\Models\User;
use Livewire\Livewire;

test('adding a job records an "added" event', function () {
    $application = Application::factory()->status(ApplicationStatus::Applied)->create();

    $event = $application->events()->sole();
    expect($event->type)->toBe(ApplicationEvent::CREATED)
        ->and($event->to_status)->toBe(ApplicationStatus::Applied)
        ->and($event->description())->toBe('Added to Applied');
});

test('moving a card records where it came from and where it went', function () {
    $user = User::factory()->create();
    $application = Application::factory()->for($user)->create(); // wishlist

    Livewire::actingAs($user)
        ->test(Board::class)
        ->call('move', $application->id, 'interview', [$application->id]);

    $latest = $application->events()->first();
    expect($application->events()->count())->toBe(2)
        ->and($latest->description())->toBe('Moved from Wishlist to Interview');
});

test('editing details without changing the stage adds nothing to the timeline', function () {
    $application = Application::factory()->create();

    $application->update(['notes' => 'Recruiter called', 'salary' => '£40k']);

    expect($application->events()->count())->toBe(1);
});

test('the timeline appears when I open a card', function () {
    $user = User::factory()->create();
    $application = Application::factory()->for($user)->create();
    $application->update(['status' => ApplicationStatus::Applied]);

    Livewire::actingAs($user)
        ->test(Board::class)
        ->call('edit', $application->id)
        ->assertSee('Activity')
        ->assertSee('Added to Wishlist')
        ->assertSee('Moved from Wishlist to Applied');
});

test('deleting an application deletes its timeline too', function () {
    $application = Application::factory()->create();

    $application->delete();

    expect(ApplicationEvent::count())->toBe(0);
});
