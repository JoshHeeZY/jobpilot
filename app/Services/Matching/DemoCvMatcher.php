<?php

namespace App\Services\Matching;

use App\Contracts\CvMatcher;

/**
 * Demo matcher: no AI and no API key needed.
 *
 * It looks for well-known tech skills in both texts and compares them.
 * The results are real (based on what's actually in your CV and the job),
 * just much simpler than what an AI model can do: it only knows the skills
 * in the list below and can't understand context or experience levels.
 */
class DemoCvMatcher implements CvMatcher
{
    /**
     * Skill name => the spellings to look for (case-insensitive).
     */
    private const SKILLS = [
        'PHP' => ['php'],
        'Laravel' => ['laravel'],
        'Symfony' => ['symfony'],
        'CakePHP' => ['cakephp'],
        'Livewire' => ['livewire'],
        'JavaScript' => ['javascript', 'js', 'es6'],
        'TypeScript' => ['typescript'],
        'Vue' => ['vue', 'vue.js', 'vuejs'],
        'React' => ['react', 'react.js', 'reactjs'],
        'Node.js' => ['node', 'node.js', 'nodejs'],
        'HTML' => ['html', 'html5'],
        'CSS' => ['css', 'css3'],
        'Tailwind CSS' => ['tailwind', 'tailwindcss'],
        'Python' => ['python'],
        'Java' => ['java'],
        'C#' => ['c#', '.net', 'dotnet'],
        'SQL' => ['sql'],
        'MySQL' => ['mysql', 'mariadb'],
        'PostgreSQL' => ['postgresql', 'postgres'],
        'SQLite' => ['sqlite'],
        'Redis' => ['redis'],
        'REST APIs' => ['restful', 'rest api', 'rest apis'], // not plain "rest" ("the rest of the team")
        'GraphQL' => ['graphql'],
        'Git' => ['git', 'github', 'gitlab'],
        'Docker' => ['docker', 'containers'],
        'Kubernetes' => ['kubernetes', 'k8s'],
        'AWS' => ['aws', 'amazon web services'],
        'Azure' => ['azure'],
        'Linux' => ['linux'],
        'CI/CD' => ['ci/cd', 'ci', 'github actions', 'continuous integration'],
        'Automated testing' => ['phpunit', 'pest', 'unit testing', 'unit tests', 'tdd', 'automated testing', 'automated tests'],
        'Agile' => ['agile', 'scrum', 'kanban'],
    ];

    public function match(string $cv, string $jobDescription, string $company, string $role): MatchResult
    {
        $wanted = $this->findSkills($jobDescription);
        $have = $this->findSkills($cv);

        $matched = array_values(array_intersect($wanted, $have));
        $missing = array_values(array_diff($wanted, $have));

        $score = $wanted === [] ? null : (int) round(count($matched) / count($wanted) * 100);

        return new MatchResult(
            score: $score,
            matchedSkills: $matched,
            missingSkills: $missing,
            coverLetterOpening: $this->coverLetterOpening($company, $role, $matched, $missing),
            engine: 'demo',
        );
    }

    /** @return list<string> the skill names found in the text */
    private function findSkills(string $text): array
    {
        $found = [];

        foreach (self::SKILLS as $skill => $spellings) {
            foreach ($spellings as $spelling) {
                // Match whole words only, so "Java" doesn't match inside "JavaScript".
                $pattern = '/(?<![a-z0-9])'.preg_quote($spelling, '/').'(?![a-z0-9])/i';

                if (preg_match($pattern, $text)) {
                    $found[] = $skill;
                    break;
                }
            }
        }

        return $found;
    }

    private function coverLetterOpening(string $company, string $role, array $matched, array $missing): string
    {
        $opening = "Dear Hiring Team at {$company},\n\nI'm excited to apply for the {$role} role.";

        if ($matched !== []) {
            $opening .= ' I have hands-on experience with '.$this->list(array_slice($matched, 0, 3))
                .', which lines up closely with what you\'re looking for.';
        }

        if ($missing !== []) {
            $opening .= ' I\'m also actively building my skills in '.$this->list(array_slice($missing, 0, 2))
                .', and I learn new tools quickly.';
        }

        return $opening;
    }

    /** ['A', 'B', 'C'] => "A, B and C" */
    private function list(array $items): string
    {
        $last = array_pop($items);

        return $items === [] ? $last : implode(', ', $items).' and '.$last;
    }
}
