<?php

namespace Database\Seeders\Imported;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;

class ServiceCategoriesSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['icon' => '💆', 'name' => 'Beauty & Wellness', 'description' => 'Spa, Salon, Massage'],
            ['icon' => '🚗', 'name' => 'Auto & Repair', 'description' => 'Car repair, Detailing'],
            ['icon' => '🏠', 'name' => 'Home Services', 'description' => 'Cleaning, Plumbing, Electrical'],
            ['icon' => '🎓', 'name' => 'Education & Coaching', 'description' => 'Tuition, Training'],
            ['icon' => '🎨', 'name' => 'Creative & Events', 'description' => 'Photography, Event planning'],
            ['icon' => '💻', 'name' => 'IT & Digital', 'description' => 'Web, Software, Marketing'],
        ];

        foreach ($items as $it) {
            $category = ServiceCategory::updateOrCreate(
                ['name' => $it['name']],
                ['icon' => $it['icon'], 'description' => $it['description'], 'status' => 1]
            );

            if ($this->command) {
                $this->command->info('Upserted service category: ' . $category->name);
            }
        }
    }
}
