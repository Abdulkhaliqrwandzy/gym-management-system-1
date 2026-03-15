<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Trainer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreateFullBodyFitnessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Delete all existing courses and related records
        Course::truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Get the first trainer or create one
        $trainer = Trainer::first();
        if (!$trainer) {
            $trainer = Trainer::create([
                'name' => 'Professional certified trainer',
                'specialty' => 'Full Body Training',
                'phone_number' => '+964 (placeholder)',
                'is_active' => true,
            ]);
        }

        // Create the new course
        Course::create([
            'name' => 'Full Body Fitness Program',
            'slug' => 'full-body-fitness-program-' . \Illuminate\Support\Str::random(5),
            'description' => 'Transform your body with our comprehensive Full Body Fitness Program! 💪

Duration: 1 Month
Sessions: 4 days per week
Trainer: Professional certified trainer

What\'s Included:
✅ Strength training for all muscle groups
✅ High-intensity cardio sessions
✅ Weight loss program tailored to your needs
✅ Diet guidance and nutrition planning
✅ Personal progress tracking
✅ Professional certification upon completion

Why Choose Us?
• Expert certified trainers with years of experience
• Modern, fully equipped fitness facility
• Personalized workout plans
• Community support and motivation
• Proven results

Price: 75,000 IQD

Contact Information:
📱 Call: +964 (your number)
📧 Email: info@gymnasium.com
📍 Location: [Your gym location]

Start Your Fitness Journey Today! 🚀',
            'trainer_id' => $trainer->id,
            'max_members' => 20,
            'price_per_session' => 75000,
            'difficulty_level' => 'beginner',
            'image' => null,
            'is_active' => true,
            'current_members' => 0,
        ]);

        echo "✅ Course created successfully!\n";
    }
}
