<?php

namespace Database\Seeders;

use App\Models\Church;
use App\Models\SmallGroup;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'Dwayne',
            'last_name'  => 'Froese',
            'email'      => 'froese.dwayne@gmail.com',
            'password'   => Hash::make('password'),
            'role'       => 'superadmin',
            'church_id'  => null,
            'bucket'     => 'commissioned',
        ]);

        $church = Church::factory()->create([
            'name' => 'Faith St. Thomas',
            'city' => 'St. Thomas',
        ]);

        User::factory()->create([
            'first_name' => 'Greg',
            'last_name' => 'Barker',
            'email' => 'pastor@faith.com',
            'role' => 'admin',
            'church_id' => $church->id,
            'small_group_id' => null,
            'bucket' => 'commissioned',
        ]);

        $grades = [9, 10, 11, 12];
        $genders = ['Boys', 'Girls'];

        foreach ($grades as $grade) {
            foreach ($genders as $gender) {
                $group = SmallGroup::factory()->create([
                    'church_id' => $church->id,
                    'name' => "Grade {$grade} {$gender}",
                    'gender' => strtolower($gender),
                ]);

                User::factory(2)->create([
                    'role' => 'leader',
                    'church_id' => $church->id,
                    'small_group_id' => $group->id,
                    'bucket' => 'committed',
                ]);

                User::factory(8)->create([
                    'role' => 'student',
                    'church_id' => $church->id,
                    'small_group_id' => $group->id,
                ]);
            }
        }
    }
}
