<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus as Status;
use App\Models\Application;
use App\Models\ApplicationEvent;
use App\Models\User;
use App\Services\Matching\DemoCvMatcher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Creates a demo account with a realistic-looking board,
     * so anyone trying the app can log in and see it working straight away.
     *
     * Login: demo@jobpilot.test / password
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@jobpilot.test',
            'cv_text' => self::DEMO_CV,
        ]);

        $jobs = [
            // [company, role, location, salary, status, days since applied]
            ['Northwind Labs', 'Junior Laravel Developer', 'Remote', '£30k–35k', Status::Wishlist, null],
            ['Brightpath Health', 'Backend Developer (PHP)', 'Manchester', '£38k', Status::Wishlist, null],
            ['Pixel & Pine', 'Full Stack Developer', 'Leeds', null, Status::Wishlist, null],
            ['Cloudharbor', 'Graduate Software Engineer', 'London', '£35k', Status::Applied, 3],
            ['Tidewater Fintech', 'PHP Developer', 'Hybrid · Bristol', '£40k', Status::Applied, 6],
            ['Lumen Retail', 'Web Developer', 'Remote', null, Status::Applied, 12],
            ['Orbit Logistics', 'Laravel Developer', 'Birmingham', '£42k', Status::Interview, 10],
            ['Greenline Energy', 'Junior Backend Engineer', 'Remote', '£33k', Status::Interview, 15],
            ['Atlas Learning', 'Software Developer', 'Edinburgh', '£36k', Status::Offer, 21],
            ['Quarry Games', 'Backend Engineer', 'Guildford', null, Status::Rejected, 30],
        ];

        $positions = [];

        foreach ($jobs as [$company, $role, $location, $salary, $status, $daysAgo]) {
            $application = $user->applications()->create([
                'company' => $company,
                'role' => $role,
                'location' => $location,
                'salary' => $salary,
                'status' => $status,
                'position' => $positions[$status->value] = ($positions[$status->value] ?? -1) + 1,
                'applied_at' => $daysAgo ? now()->subDays($daysAgo) : null,
            ]);

            $this->addTimeline($application, $daysAgo);

            // A few cards come with a job description and a match already run.
            if ($description = self::DEMO_JOB_DESCRIPTIONS[$company] ?? null) {
                $result = (new DemoCvMatcher)->match(self::DEMO_CV, $description, $company, $role);
                $application->forceFill([
                    'job_description' => $description,
                    'match_result' => $result->toArray(),
                    'matched_at' => now(),
                ])->save();
            }
        }
    }

    private const DEMO_CV = <<<'CV'
        Alex Morgan, Junior Web Developer

        SKILLS
        PHP, Laravel, Livewire, JavaScript, HTML, CSS, Tailwind CSS, MySQL, SQLite, Git, GitHub Actions, Pest

        PROJECTS
        JobPilot: job application tracker built with Laravel and Livewire. Kanban board with drag and drop,
        activity timeline, automated tests with Pest and CI on GitHub Actions.

        EDUCATION
        BSc Computer Science. Modules: web development, databases (SQL), software engineering (Agile, Scrum).
        CV;

    private const DEMO_JOB_DESCRIPTIONS = [
        'Orbit Logistics' => 'We are looking for a Laravel Developer to join our team. You will build and maintain PHP applications using Laravel, MySQL and Redis, write REST APIs consumed by our Vue front end, and deploy with Docker. Experience with automated testing (PHPUnit or Pest) and Git is essential. Nice to have: AWS.',
        'Northwind Labs' => 'Junior Laravel Developer (Remote). You will work on our Laravel and Livewire platform, styling with Tailwind CSS and writing tests in Pest. Must know PHP, JavaScript, MySQL and Git. We work in an Agile team.',
        'Cloudharbor' => 'Graduate Software Engineer. Our stack is Python, TypeScript and React on AWS, with PostgreSQL and Kubernetes. You will write automated tests, use Git daily and work in an Agile environment with CI/CD.',
    ];

    /**
     * Give each demo card a believable, backdated history.
     * (Seeders run with model events switched off, so the observer
     * doesn't record these for us; we write them directly instead.)
     */
    private function addTimeline(Application $application, ?int $daysAgo): void
    {
        $path = match ($application->status) {
            Status::Wishlist => [Status::Wishlist],
            Status::Applied => [Status::Wishlist, Status::Applied],
            Status::Interview => [Status::Wishlist, Status::Applied, Status::Interview],
            Status::Offer => [Status::Wishlist, Status::Applied, Status::Interview, Status::Offer],
            Status::Rejected => [Status::Wishlist, Status::Applied, Status::Interview, Status::Rejected],
        };

        // Saved to the wishlist a couple of days before applying,
        // then each later stage spread evenly between applying and today.
        $appliedOn = now()->subDays($daysAgo ?? 0)->setTime(10, 0);
        $application->events()->create([
            'type' => ApplicationEvent::CREATED,
            'to_status' => Status::Wishlist,
            'created_at' => $appliedOn->copy()->subDays(2),
        ]);

        $later = array_slice($path, 1);
        foreach ($later as $i => $stage) {
            $date = $i === 0 ? $appliedOn : $appliedOn->copy()->addDays(intdiv(($daysAgo ?? 0) * $i, count($later)));

            $application->events()->create([
                'type' => ApplicationEvent::MOVED,
                'from_status' => $path[$i],
                'to_status' => $stage,
                'created_at' => $date,
            ]);
        }
    }
}
