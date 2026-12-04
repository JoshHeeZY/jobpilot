<?php

namespace App\Services\Matching;

/**
 * The result of comparing a CV with a job description.
 * Stored as JSON on the application (see Application::$casts).
 */
final readonly class MatchResult
{
    /**
     * @param  int|null  $score  0–100, or null if the job description had no recognisable skills
     * @param  list<string>  $matchedSkills  skills the job wants that the CV has
     * @param  list<string>  $missingSkills  skills the job wants that the CV doesn't mention
     * @param  string  $coverLetterOpening  a suggested first paragraph
     * @param  string  $engine  which matcher produced this ('demo' or 'claude')
     */
    public function __construct(
        public ?int $score,
        public array $matchedSkills,
        public array $missingSkills,
        public string $coverLetterOpening,
        public string $engine,
    ) {}

    public function toArray(): array
    {
        return [
            'score' => $this->score,
            'matched_skills' => $this->matchedSkills,
            'missing_skills' => $this->missingSkills,
            'cover_letter_opening' => $this->coverLetterOpening,
            'engine' => $this->engine,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            score: $data['score'] ?? null,
            matchedSkills: $data['matched_skills'] ?? [],
            missingSkills: $data['missing_skills'] ?? [],
            coverLetterOpening: $data['cover_letter_opening'] ?? '',
            engine: $data['engine'] ?? 'demo',
        );
    }
}
