<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $answers = [
            ['answers' => 'Expert', 'score' =>'3'],
            ['answers' => 'Intermediate ', 'score' =>'2'],
            ['answers' => 'Basic ', 'score' =>'1'],
       
        ];

        DB::table('answer_masters')->insert($answers);
    }
}
