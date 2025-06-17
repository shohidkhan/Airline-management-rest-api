<?php

namespace Database\Seeders;

use App\Models\People;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeopleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        People::insert([
            [
                'name'=>'Shahid Ullah',
                'passport_number'=>'AB849535',
                'dob'=>'1999-04-13',
                'nationality'=>'Bangladesh',
                'type'=>'passenger',
            ],
            [
                'name'=>'Mohin Uddin',
                'passport_number'=>'AB84953599',
                'dob'=>'1999-04-13',
                'nationality'=>'Bangladesh',
                'type'=>'passenger',
            ],
            [
                'name'=>'Rafi farhan',
                'passport_number'=>'AB8495354',
                'dob'=>'1999-04-13',
                'nationality'=>'Bangladesh',
                'type'=>'crew',
            ],
            [
                'name'=>'Fariya Khanom',
                'passport_number'=>'AB849535456756',
                'dob'=>'1999-04-13',
                'nationality'=>'Bangladesh',
                'type'=>'crew',
            ]
        ]);
    }
}
