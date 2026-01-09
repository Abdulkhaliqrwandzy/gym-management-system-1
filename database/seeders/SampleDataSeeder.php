<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Trainer;
use App\Models\Course;
use App\Models\Schedule;
use App\Models\SubscriptionPlan;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\CourseEnrollment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure roles exist (safe for re-runs)
        Role::findOrCreate('admin');
        Role::findOrCreate('trainer');
        Role::findOrCreate('member');

        // Create Subscription Plans
        $this->createSubscriptionPlans();

        // Create Trainers
        $trainers = $this->createTrainers();

        // Create Courses
        $courses = $this->createCourses($trainers);

        // Create Schedules
        $this->createSchedules($courses);

        // Create Members with Memberships
        $members = $this->createMembers();

        // Create Course Enrollments
        $this->createEnrollments($members, $courses);

        // Create Attendance Records
        $this->createAttendance($members);
    }

    private function createSubscriptionPlans(): void
    {
        $plans = [
            ['name' => 'Basic Monthly', 'slug' => 'basic-monthly', 'duration_months' => 1, 'price' => 29.99, 'discount_percentage' => 0, 'features' => ['Gym access', 'Locker room', 'Free parking'], 'is_popular' => false],
            ['name' => 'Premium Monthly', 'slug' => 'premium-monthly', 'duration_months' => 1, 'price' => 49.99, 'discount_percentage' => 0, 'features' => ['Gym access', 'All group classes', 'Locker room', 'Free parking', 'Towel service'], 'is_popular' => true],
            ['name' => 'Basic Quarterly', 'slug' => 'basic-quarterly', 'duration_months' => 3, 'price' => 79.99, 'discount_percentage' => 10, 'features' => ['Gym access', 'Locker room', 'Free parking'], 'is_popular' => false],
            ['name' => 'Premium Quarterly', 'slug' => 'premium-quarterly', 'duration_months' => 3, 'price' => 129.99, 'discount_percentage' => 15, 'features' => ['Gym access', 'All group classes', 'Locker room', 'Free parking', 'Towel service', 'Guest passes'], 'is_popular' => false],
            ['name' => 'Annual VIP', 'slug' => 'annual-vip', 'duration_months' => 12, 'price' => 499.99, 'discount_percentage' => 20, 'features' => ['Unlimited gym access', 'All group classes', 'Personal training', 'Nutrition consultation', 'Locker room', 'Free parking', 'Towel service', 'Guest passes'], 'is_popular' => true],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                [
                    'name' => $plan['name'],
                    'duration_months' => $plan['duration_months'],
                    'price' => $plan['price'],
                    'discount_percentage' => $plan['discount_percentage'],
                    'features' => json_encode($plan['features']),
                    'is_popular' => $plan['is_popular'],
                    'is_active' => true,
                ]
            );
        }
    }

    private function createTrainers(): array
    {
        $trainersData = [
            ['name' => 'John Smith', 'email' => 'john.trainer@gym.com', 'specialty' => 'Strength Training', 'phone' => '555-0101', 'experience_years' => 5],
            ['name' => 'Sarah Johnson', 'email' => 'sarah.trainer@gym.com', 'specialty' => 'Yoga & Pilates', 'phone' => '555-0102', 'experience_years' => 7],
            ['name' => 'Mike Williams', 'email' => 'mike.trainer@gym.com', 'specialty' => 'CrossFit', 'phone' => '555-0103', 'experience_years' => 4],
            ['name' => 'Emily Davis', 'email' => 'emily.trainer@gym.com', 'specialty' => 'Cardio & HIIT', 'phone' => '555-0104', 'experience_years' => 6],
            ['name' => 'David Brown', 'email' => 'david.trainer@gym.com', 'specialty' => 'Boxing & MMA', 'phone' => '555-0105', 'experience_years' => 8],
        ];

        $trainers = [];
        foreach ($trainersData as $data) {
            $trainers[] = Trainer::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'specialty' => $data['specialty'],
                    'experience_years' => $data['experience_years'],
                    'bio' => "Experienced {$data['specialty']} trainer with {$data['experience_years']}+ years of experience.",
                    'certifications' => json_encode(['CPR Certified', 'ACE Certified']),
                    'is_active' => true,
                ]
            );
        }
        return $trainers;
    }

    private function createCourses(array $trainers): array
    {
        $coursesData = [
            ['name' => 'Morning Yoga', 'description' => 'Start your day with relaxing yoga session', 'trainer_index' => 1, 'max_members' => 20, 'price' => 15.00, 'difficulty' => 'beginner'],
            ['name' => 'Power Lifting', 'description' => 'Build strength with compound exercises', 'trainer_index' => 0, 'max_members' => 15, 'price' => 20.00, 'difficulty' => 'advanced'],
            ['name' => 'CrossFit WOD', 'description' => 'High intensity workout of the day', 'trainer_index' => 2, 'max_members' => 12, 'price' => 25.00, 'difficulty' => 'advanced'],
            ['name' => 'HIIT Cardio', 'description' => 'Burn calories with interval training', 'trainer_index' => 3, 'max_members' => 25, 'price' => 18.00, 'difficulty' => 'intermediate'],
            ['name' => 'Boxing Basics', 'description' => 'Learn boxing fundamentals', 'trainer_index' => 4, 'max_members' => 10, 'price' => 22.00, 'difficulty' => 'beginner'],
            ['name' => 'Evening Pilates', 'description' => 'Core strengthening and flexibility', 'trainer_index' => 1, 'max_members' => 18, 'price' => 15.00, 'difficulty' => 'intermediate'],
            ['name' => 'Strength Conditioning', 'description' => 'Full body strength workout', 'trainer_index' => 0, 'max_members' => 15, 'price' => 20.00, 'difficulty' => 'intermediate'],
            ['name' => 'Kickboxing', 'description' => 'Cardio kickboxing for fitness', 'trainer_index' => 4, 'max_members' => 15, 'price' => 22.00, 'difficulty' => 'intermediate'],
        ];

        $courses = [];
        foreach ($coursesData as $data) {
            $slug = Str::slug($data['name']);
            $courses[] = Course::updateOrCreate([
                'slug' => $slug,
            ], [
                'name' => $data['name'],
                'description' => $data['description'],
                'trainer_id' => $trainers[$data['trainer_index']]->id,
                'max_members' => $data['max_members'],
                'price_per_session' => $data['price'],
                'difficulty_level' => $data['difficulty'],
                'current_members' => 0,
                'is_active' => true,
            ]);
        }
        return $courses;
    }

    private function createSchedules(array $courses): void
    {
        $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $times = ['06:00', '08:00', '10:00', '12:00', '17:00', '18:00', '19:00'];

        foreach ($courses as $course) {
            $numSchedules = rand(2, 3);
            $selectedDays = array_rand(array_flip($daysOfWeek), $numSchedules);
            if (!is_array($selectedDays)) {
                $selectedDays = [$selectedDays];
            }

            foreach ($selectedDays as $day) {
                $startTime = $times[array_rand($times)];
                $startDateTime = Carbon::createFromFormat('H:i', $startTime);
                $endDateTime = $startDateTime->copy()->addMinutes(60);

                Schedule::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'day_of_week' => $day,
                        'start_time' => $startTime,
                    ],
                    [
                        'end_time' => $endDateTime->format('H:i'),
                        'is_active' => true,
                    ]
                );
            }
        }
    }

    private function createMembers(): array
    {
        $membersData = [
            'Alice Cooper', 'Bob Martin', 'Carol White', 'Daniel Lee', 'Eva Garcia',
            'Frank Miller', 'Grace Taylor', 'Henry Wilson', 'Ivy Chen', 'Jack Anderson',
            'Karen Thomas', 'Leo Martinez', 'Mia Robinson', 'Noah Clark', 'Olivia Lewis',
        ];

        $members = [];
        $subscriptionPlans = SubscriptionPlan::all();
        $paymentMethods = ['credit_card', 'debit_card', 'cash', 'bank_transfer'];

        foreach ($membersData as $index => $name) {
            $email = strtolower(str_replace(' ', '.', $name)) . '@example.com';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'phone' => '555-' . str_pad($index + 200, 4, '0', STR_PAD_LEFT),
                    'address' => ($index + 100) . ' Member Avenue',
                    'date_of_birth' => Carbon::now()->subYears(rand(20, 50)),
                    'gender' => rand(0, 1) ? 'male' : 'female',
                    'emergency_contact' => '555-8888',
                    'is_active' => true,
                ]
            );
            $user->syncRoles(['member']);
            $members[] = $user;

            // Create membership for 12 out of 15 members
            if ($index < 12) {
                $plan = $subscriptionPlans->random();
                $startDate = Carbon::now()->subDays(rand(1, 60));
                $endDate = $startDate->copy()->addMonths($plan->duration_months);
                $status = $endDate->isPast() ? 'expired' : 'active';
                $paymentMethod = $paymentMethods[array_rand($paymentMethods)];

                $membership = Membership::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'subscription_plan_id' => $plan->id,
                        'start_date' => $startDate,
                    ],
                    [
                        'end_date' => $endDate,
                        'total_price' => $plan->price,
                        'status' => $status,
                        'payment_method' => $paymentMethod,
                        'payment_confirmed' => true,
                        'transaction_id' => 'TXN' . strtoupper(uniqid()),
                    ]
                );

                Payment::firstOrCreate(
                    [
                        'membership_id' => $membership->id,
                        'status' => 'completed',
                    ],
                    [
                        'amount' => $plan->price,
                        'payment_method' => $paymentMethod,
                        'transaction_id' => 'PAY' . strtoupper(uniqid()),
                    ]
                );
            } else {
                // Create pending membership
                $plan = $subscriptionPlans->random();
                $startDate = Carbon::now();
                $membership = Membership::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'subscription_plan_id' => $plan->id,
                        'start_date' => $startDate,
                    ],
                    [
                        'end_date' => Carbon::now()->addMonths($plan->duration_months),
                        'total_price' => $plan->price,
                        'status' => 'pending',
                        'payment_method' => 'pending',
                        'payment_confirmed' => false,
                    ]
                );

                Payment::firstOrCreate(
                    [
                        'membership_id' => $membership->id,
                        'status' => 'pending',
                    ],
                    [
                        'amount' => $plan->price,
                        'payment_method' => 'pending',
                    ]
                );
            }
        }
        return $members;
    }

    private function createEnrollments(array $members, array $courses): void
    {
        foreach ($members as $index => $member) {
            if ($index < 10) {
                $enrollCount = rand(1, 3);
                $selectedCourses = collect($courses)->random(min($enrollCount, count($courses)));

                foreach ($selectedCourses as $course) {
                    $exists = CourseEnrollment::where('user_id', $member->id)
                        ->where('course_id', $course->id)
                        ->exists();

                    if (!$exists) {
                        CourseEnrollment::create([
                            'user_id' => $member->id,
                            'course_id' => $course->id,
                            'enrollment_date' => Carbon::now()->subDays(rand(1, 30)),
                            'status' => 'active',
                        ]);
                    }
                }
            }
        }
    }

    private function createAttendance(array $members): void
    {
        $today = Carbon::today();
        $todayDayOfWeek = strtolower($today->format('l'));
        $todaySchedules = Schedule::where('day_of_week', $todayDayOfWeek)->get();

        foreach ($todaySchedules as $schedule) {
            $enrollments = CourseEnrollment::where('course_id', $schedule->course_id)
                ->where('status', 'active')
                ->get();

            foreach ($enrollments as $enrollment) {
                if (rand(0, 1)) {
                    Attendance::firstOrCreate(
                        [
                            'user_id' => $enrollment->user_id,
                            'schedule_id' => $schedule->id,
                            'attendance_date' => $today,
                        ],
                        [
                            'check_in' => Carbon::now()->subHours(rand(1, 5))->format('H:i:s'),
                            'check_out' => rand(0, 1) ? Carbon::now()->subHours(rand(0, 2))->format('H:i:s') : null,
                            'present' => true,
                            'status' => 'present',
                        ]
                    );
                }
            }
        }
    }
}
