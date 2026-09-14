<?php

namespace Database\Seeders;

use App\Models\AcademicRecord;
use App\Models\FinancialRecord;
use App\Models\LmsEngagement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SyntheticStudentSeeder extends Seeder
{
    protected array $departments = [
        'Computer Science'                     => 'CSC',
        'Information Systems'                  => 'IFS',
        'Cyber Security'                       => 'CYS',
        'Software Engineering'                 => 'SWE',
        'Electrical Electronics Engineering'   => 'EEE',
        'Mechanical Engineering'               => 'MEE',
        'Civil Engineering'                    => 'CVE',
        'Industrial Chemistry'                 => 'ICH',
    ];

    protected array $firstNames = [
        'Adebayo', 'Chinedu', 'Emeka', 'Ifeoma', 'Chiamaka', 'Oluwaseun', 'Tobiloba',
        'Ngozi', 'Uche', 'Ayodeji', 'Folake', 'Kelechi', 'Amarachi', 'Babajide',
        'Yetunde', 'Chukwuemeka', 'Fatima', 'Ibrahim', 'Aisha', 'Musa', 'Zainab',
        'Blessing', 'Chidinma', 'Damilola', 'Ebube', 'Femi', 'Grace', 'Halima',
        'Ikenna', 'Joy', 'Kunle', 'Lola', 'Maryam', 'Nnamdi', 'Opeyemi', 'Precious',
        'Rasheed', 'Sade', 'Temitope', 'Umar', 'Victor', 'Wale', 'Yusuf', 'Zara',
    ];

    protected array $lastNames = [
        'Okafor', 'Adeyemi', 'Balogun', 'Eze', 'Okonkwo', 'Bello', 'Afolabi',
        'Nwosu', 'Abubakar', 'Ogundipe', 'Chukwu', 'Yakubu', 'Adewale', 'Okoro',
        'Ibrahim', 'Olawale', 'Nnaji', 'Suleiman', 'Ajayi', 'Obi', 'Musa',
        'Fashola', 'Chukwuma', 'Danjuma', 'Ogunleye', 'Uzoma', 'Aliyu', 'Onwuka',
        'Adekunle', 'Sani', 'Ekwueme', 'Lawal', 'Nwachukwu', 'Yahaya', 'Odunayo',
        'Hassan', 'Igwe', 'Muazu', 'Alabi', 'Umeh',
    ];

    public function run(): void
    {
        $credentials = [];

        $profileCounts = ['low' => 25, 'moderate' => 15, 'high' => 10];
        $usedMatrics = [];

        foreach ($profileCounts as $profile => $count) {
            for ($i = 0; $i < $count; $i++) {
                $credentials[] = $this->createStudent($profile, $usedMatrics);
            }
        }

        $this->writeCredentialsFile($credentials);

        $this->command->info('Created ' . count($credentials) . ' synthetic students.');
        $this->command->info('Login list written to storage/app/synthetic_student_logins.csv');
    }

    protected function createStudent(string $profile, array &$usedMatrics): array
    {
        $faker = fake();

        $firstname = $faker->randomElement($this->firstNames);
        $lastname  = $faker->randomElement($this->lastNames);
        $department = $faker->randomElement(array_keys($this->departments));
        $deptCode = $this->departments[$department];
        $level = $faker->randomElement([100, 200, 300, 400, 500]);
        $year = $faker->numberBetween(18, 24);

        do {
            $number = $faker->numberBetween(1000, 9999);
            $matricNo = "{$deptCode}/{$year}/{$number}";
        } while (in_array($matricNo, $usedMatrics));
        $usedMatrics[] = $matricNo;

        $password = strtolower($lastname);

        $user = User::create([
            'name'       => "{$firstname} {$lastname}",
            'username'   => $matricNo,
            'email'      => null,
            'password'   => Hash::make($password),
            'phone'      => $faker->numerify('080########'),
            'role'       => 'student',
            'department' => $department,
            'is_active'  => true,
        ]);

        $student = Student::create([
            'user_id'        => $user->id,
            'matric_no'      => $matricNo,
            'firstname'      => $firstname,
            'lastname'       => $lastname,
            'department'     => $department,
            'level'          => $level,
            'enrolment_date' => now()->subYears(now()->year - (2000 + $year)),
        ]);

        $this->seedAcademicRecord($student, $profile, $faker);
        $this->seedLmsEngagement($student, $profile, $faker);
        $this->seedFinancialRecord($student, $profile, $faker);

        return [
            'matric_no' => $matricNo,
            'name'      => "{$firstname} {$lastname}",
            'password'  => $password,
            'profile'   => $profile,
        ];
    }

    protected function seedAcademicRecord(Student $student, string $profile, $faker): void
    {
        [$gpaMin, $gpaMax, $attMin, $attMax, $carryMax, $probationChance] = match ($profile) {
            'low'      => [3.5, 5.0, 80, 100, 1, 0.02],
            'moderate' => [2.0, 3.0, 50, 75, 3, 0.15],
            'high'     => [0.5, 1.8, 20, 45, 6, 0.55],
        };

        $gpaCurrent = round($faker->randomFloat(2, $gpaMin, $gpaMax), 2);

        AcademicRecord::create([
            'student_id'       => $student->student_id,
            'semester'         => '2024/2025 2nd',
            'gpa_current'      => $gpaCurrent,
            'gpa_cumulative'   => round(min(5, max(0, $gpaCurrent + $faker->randomFloat(2, -0.3, 0.3))), 2),
            'attendance_pct'   => $faker->randomFloat(2, $attMin, $attMax),
            'units_registered' => $faker->numberBetween(15, 24),
            'carryover_count'  => $faker->numberBetween(0, $carryMax),
            'on_probation'     => $faker->randomFloat(2, 0, 1) < $probationChance,
            'extracted_at'     => now(),
        ]);
    }

    protected function seedLmsEngagement(Student $student, string $profile, $faker): void
    {
        [$loginMin, $loginMax, $lateMin, $lateMax] = match ($profile) {
            'low'      => [10, 20, 0, 10],
            'moderate' => [3, 7, 25, 50],
            'high'     => [0, 2, 55, 90],
        };

        for ($w = 3; $w >= 0; $w--) {
            $submitted = $faker->numberBetween(2, 6);
            $latePct   = $faker->numberBetween($lateMin, $lateMax);
            $late      = (int) round($submitted * ($latePct / 100));

            LmsEngagement::create([
                'student_id'            => $student->student_id,
                'week_start'            => now()->subWeeks($w)->startOfWeek(),
                'logins'                => $faker->numberBetween($loginMin, $loginMax),
                'resources_accessed'    => $faker->numberBetween($loginMin, $loginMax * 2),
                'assignments_submitted' => $submitted,
                'late_submissions'      => $late,
                'forum_posts'           => $faker->numberBetween(0, $profile === 'low' ? 5 : 2),
                'extracted_at'          => now(),
            ]);
        }
    }

    protected function seedFinancialRecord(Student $student, string $profile, $faker): void
    {
        [$feeStatus, $outstandingMin, $outstandingMax, $deferralsMax, $bursaryChance] = match ($profile) {
            'low'      => ['paid', 0, 0, 0, 0.3],
            'moderate' => ['partial', 15000, 60000, 1, 0.15],
            'high'     => ['outstanding', 80000, 250000, 2, 0.05],
        };

        FinancialRecord::create([
            'student_id'         => $student->student_id,
            'semester'           => '2024/2025 2nd',
            'fee_status'         => $feeStatus,
            'outstanding_amount' => $faker->randomFloat(2, $outstandingMin, $outstandingMax),
            'bursary_status'     => $faker->randomFloat(2, 0, 1) < $bursaryChance,
            'deferral_count'     => $faker->numberBetween(0, $deferralsMax),
            'extracted_at'       => now(),
        ]);
    }

    protected function writeCredentialsFile(array $credentials): void
    {
        $handle = fopen(storage_path('app/synthetic_student_logins.csv'), 'w');
        fputcsv($handle, ['Matric No', 'Name', 'Password', 'Risk Profile']);
        foreach ($credentials as $c) {
            fputcsv($handle, [$c['matric_no'], $c['name'], $c['password'], $c['profile']]);
        }
        fclose($handle);
    }
}