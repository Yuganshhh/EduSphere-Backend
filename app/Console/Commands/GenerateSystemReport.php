<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use App\Models\ClassRoom;

class GenerateSystemReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'school:report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a quick system overview report for SchoolSavvy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🎓 SchoolSavvy System Report');
        $this->newLine();

        $schools = School::count();
        $students = Student::count();
        $users = User::count();
        $classes = ClassRoom::count();

        $this->table(
            ['Metric', 'Count'],
            [
                ['Active Schools', $schools],
                ['Total Students', $students],
                ['Total Users', $users],
                ['Total Classes', $classes],
            ]
        );

        $this->info('✅ System report generated successfully!');
        $this->newLine();
        $this->comment('Tip: Run `php artisan school:report` anytime to check system stats.');
    }
}
