<?php

namespace Database\Seeders;

use App\Models\TodoList;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TodoListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        TodoList::create([
            'title' => 'İş tapşırıqları',
            'user_id' => 1,
        ]);

        TodoList::create([
            'title' => 'Şəxsi işlər',
            'user_id' => 1,
        ]);

        /////////// User id si 2 olan istifadeci ucun
        TodoList::create([
            'title' => 'Test',
            'user_id' => 2, 
        ]);
    }
}
