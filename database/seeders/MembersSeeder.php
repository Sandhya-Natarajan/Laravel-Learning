<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\support\Str;
use Faker\Factory as Faker;


class MembersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        /* DB::table("members")->insert([
            'name'=>Str::random(10),
            'email'=>Str::random(10).'@gmail.com',
            'address'=>Str::random(10)
        ]); */

        $faker = Faker::create();

        foreach (range(1, 10) as $index) {   // generate 10 fake members
            DB::table('members')->insert([
                'name'    => $faker->name,
                'email'   => $faker->unique()->safeEmail,
                'address' => $faker->address,
            ]);
        }

    }
}
