<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run()
    {
        Task::create([
            'title' => 'Layihə sənədini yaz',
            'is_done' => false,
            'list_id' => 1,
        ]);

        Task::create([
            'title' => 'Müştəri ilə görüş',
            'is_done' => true,
            'list_id' => 1,
        ]);

        Task::create([
            'title' => 'Kitab oxu',
            'is_done' => false,
            'list_id' => 2,
        ]);

        Task::create([
            'title' => 'Hədiyyə al',
            'is_done' => false,
            'list_id' => 3,
        ]);
    }
}
