<?php

namespace App\Contracts;

use App\Services\Matching\MatchResult;

/**
 * Anything that can compare a CV with a job description.
 *
 * The app only ever talks to this interface, so the matching engine can be
 * swapped (demo keyword matcher today, Claude AI later) by changing one
 * setting, CV_MATCHER in .env, without touching the rest of the code.
 */
interface CvMatcher
{
    public function match(string $cv, string $jobDescription, string $company, string $role): MatchResult;
}
