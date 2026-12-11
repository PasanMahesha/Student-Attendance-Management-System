<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Sample data for local development only:
 * php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        $admin = User::firstWhere('email', 'admin@example.com')
            ?? User::factory()->create(['name' => 'A. B. Silva', 'email' => 'admin@example.com', 'password' => 'password']);

        Student::factory(12)->create(['created_by' => $admin->id])->each(function (Student $student, int $i) use ($admin) {
            foreach (range(0, 70, 3 + $i % 4) as $daysAgo) {
                Attendance::create([
                    'student_id' => $student->id,
                    'date' => now()->subDays($daysAgo)->toDateString(),
                    'source' => Attendance::SOURCE_SCAN,
                    'marked_by' => $admin->id,
                ]);
            }

            foreach ([2, 1, 0] as $monthsAgo) {
                if ($monthsAgo === 0 && $i % 2 === 1) {
                    continue;
                }

                $paidOn = now()->subMonthsNoOverflow($monthsAgo)->startOfMonth()->addDays($i % 5);

                if ($paidOn->isFuture()) {
                    $paidOn = now();
                }

                Payment::create([
                    'student_id' => $student->id,
                    'month' => Payment::monthOf($paidOn),
                    'paid_on' => $paidOn->toDateString(),
                    'marked_by' => $admin->id,
                ]);
            }
        });
    }
}
