<?php

namespace Database\Seeders;

use App\Models\Church;
use App\Models\PrayerRequest;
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

                $leaders = User::factory(2)->create([
                    'role' => 'leader',
                    'church_id' => $church->id,
                    'small_group_id' => $group->id,
                    'bucket' => 'committed',
                ]);

                foreach ($leaders as $leader) {
                    PrayerRequest::factory(rand(1, 2))->create([
                        'user_id' => $leader->id,
                        'small_group_id' => $leader->small_group_id,
                        'church_id' => $leader->church_id,
                    ]);
                }

                $students = User::factory(8)->create([
                    'role' => 'student',
                    'church_id' => $church->id,
                    'small_group_id' => $group->id,
                ]);

                foreach ($students as $student) {
                    PrayerRequest::factory(rand(1, 3))->create([
                        'user_id' => $student->id,
                        'small_group_id' => $student->small_group_id,
                        'church_id' => $student->church_id,
                    ]);
                }
            }
        }
    }
}
