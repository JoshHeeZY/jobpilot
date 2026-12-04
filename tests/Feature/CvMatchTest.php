<?php

use App\Livewire\Board;
use App\Livewire\MyCv;
use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

const JOB_DESCRIPTION = 'We are hiring a Laravel Developer. You will write PHP every day, use Git, and deploy with Docker.';

test('I can save my CV', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/cv')->assertOk()->assertSee('My CV');

    Livewire::actingAs($user)
        ->test(MyCv::class)
        ->set('cvText', 'PHP and Laravel developer')
        ->call('save')
        ->assertSet('saved', true);

    expect($user->fresh()->cv_text)->toBe('PHP and Laravel developer');
});

test('analysing a job saves the description and the match result', function () {
    $user = User::factory()->create(['cv_text' => 'PHP, Laravel and Git']);
    $application = Application::factory()->for($user)->create();

    Livewire::actingAs($user)
        ->test(Board::class)
        ->call('edit', $application->id)
        ->set('job_description', JOB_DESCRIPTION)
        ->call('analyse')
        ->assertHasNoErrors()
        ->assertSee('75%')
        ->assertSee('Docker');

    $application->refresh();
    expect($application->job_description)->toBe(JOB_DESCRIPTION)
        ->and($application->matchResult()->score)->toBe(75)
        ->and($application->matchResult()->missingSkills)->toBe(['Docker'])
        ->and($application->matched_at)->not->toBeNull();
});

test('I need a CV before I can analyse', function () {
    $user = User::factory()->create(['cv_text' => null]);
    $application = Application::factory()->for($user)->create();

    Livewire::actingAs($user)
        ->test(Board::class)
        ->call('edit', $application->id)
        ->set('job_description', JOB_DESCRIPTION)
        ->call('analyse')
        ->assertHasErrors('job_description');

    expect($application->fresh()->match_result)->toBeNull();
});

test('a job description is required to analyse', function () {
    $user = User::factory()->create(['cv_text' => 'PHP']);
    $application = Application::factory()->for($user)->create();

    Livewire::actingAs($user)
        ->test(Board::class)
        ->call('edit', $application->id)
        ->call('analyse')
        ->assertHasErrors(['job_description' => 'required']);
});

test("I can't analyse someone else's application", function () {
    $user = User::factory()->create(['cv_text' => 'PHP']);
    $someoneElses = Application::factory()->create();

    expect(fn () => Livewire::actingAs($user)
        ->test(Board::class)
        ->set('editingId', $someoneElses->id)
        ->set('job_description', JOB_DESCRIPTION)
        ->call('analyse')
    )->toThrow(ModelNotFoundException::class);
});

test('the match score shows on the card', function () {
    $user = User::factory()->create(['cv_text' => 'PHP, Laravel and Git']);
    $application = Application::factory()->for($user)->create(['company' => 'Acme']);

    Livewire::actingAs($user)
        ->test(Board::class)
        ->call('edit', $application->id)
        ->set('job_description', JOB_DESCRIPTION)
        ->call('analyse')
        ->call('cancel')
        ->assertSeeHtml('title="CV match"')
        ->assertSee('75%');
});
