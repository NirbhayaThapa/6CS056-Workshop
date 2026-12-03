<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
    <div>
<a href="{{ route('students.index') }}"
class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
Students
    </a>
<a href="{{ route('courses.index') }}"
class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
Courses
</a>
</div>
}
