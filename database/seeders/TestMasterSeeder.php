<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TestMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tests = [
            ['test_name' => 'Complete Blood Count', 'category' => 'Blood'],
            ['test_name' => 'Blood Sugar (Fasting)', 'category' => 'Diabetes'],
            ['test_name' => 'Lipid Profile', 'category' => 'Heart'],
            ['test_name' => 'Thyroid Profile', 'category' => 'Hormone'],
            ['test_name' => 'Liver Function Test', 'category' => 'Liver'],
            ['test_name' => 'Kidney Function Test', 'category' => 'Kidney'],
            []
        ];

        foreach ($tests as $test) {
            DB::table('test_masters')->insert([
                'test_name' => $test['test_name'],
                'slug' => Str::slug($test['test_name']),
                'category' => $test['category'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
