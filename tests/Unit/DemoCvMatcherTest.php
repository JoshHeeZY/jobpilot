<?php

use App\Services\Matching\DemoCvMatcher;

function demoMatch(string $cv, string $job) {
    return (new DemoCvMatcher)->match($cv, $job, 'Acme', 'Laravel Developer');
}

test('it scores the share of wanted skills that the CV has', function () {
    $result = demoMatch(
        cv: 'I build apps with PHP and Laravel, using Git.',
        job: 'We need PHP, Laravel, Docker and AWS experience.',
    );

    expect($result->score)->toBe(50)
        ->and($result->matchedSkills)->toBe(['PHP', 'Laravel'])
        ->and($result->missingSkills)->toBe(['Docker', 'AWS'])
        ->and($result->engine)->toBe('demo');
});

test('"Java" is not found inside "JavaScript"', function () {
    $result = demoMatch(cv: 'JavaScript developer', job: 'Must know Java.');

    expect($result->matchedSkills)->toBe([])
        ->and($result->missingSkills)->toBe(['Java']);
});

test('different spellings of a skill count as the same skill', function () {
    $result = demoMatch(cv: 'Built front ends in VueJS', job: 'Experience with Vue.js required');

    expect($result->matchedSkills)->toBe(['Vue']);
});

test('ordinary words are not mistaken for skills', function () {
    $result = demoMatch(cv: 'PHP', job: 'You will lead the rest of the team. PHP required.');

    expect($result->matchedSkills)->toBe(['PHP'])
        ->and($result->missingSkills)->toBe([]);
});

test('a job with no recognisable skills has no score', function () {
    expect(demoMatch(cv: 'PHP', job: 'Friendly team, great coffee.')->score)->toBeNull();
});

test('the cover letter mentions the company, role and matching skills', function () {
    $letter = demoMatch(cv: 'PHP and Laravel', job: 'PHP, Laravel and Docker')->coverLetterOpening;

    expect($letter)
        ->toContain('Acme')
        ->toContain('Laravel Developer')
        ->toContain('PHP and Laravel')
        ->toContain('Docker');
});
