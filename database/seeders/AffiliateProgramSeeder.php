<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AffiliateProgram;

class AffiliateProgramSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Online Programs
        $onlinePrograms = [
            ['name' => 'Kids Online English', 'category' => 'Kids', 'base_price' => 500000, 'commission_rate' => 15.00],
            ['name' => 'Teen Online English', 'category' => 'Teen', 'base_price' => 750000, 'commission_rate' => 18.00],
            ['name' => 'TOEFL Online Preparation', 'category' => 'TOEFL', 'base_price' => 1200000, 'commission_rate' => 20.00],
            ['name' => 'Easy Peasy Online Course', 'category' => 'Easy Peasy', 'base_price' => 400000, 'commission_rate' => 12.00],
            ['name' => 'Private Online Tutoring', 'category' => 'Private', 'base_price' => 2000000, 'commission_rate' => 25.00],
            ['name' => 'General English Online', 'category' => 'General English', 'base_price' => 600000, 'commission_rate' => 15.00],
            ['name' => 'Speaking Booster Online', 'category' => 'Speaking Booster', 'base_price' => 800000, 'commission_rate' => 18.00],
            ['name' => 'Grammar Booster Online', 'category' => 'Grammar Booster', 'base_price' => 700000, 'commission_rate' => 16.00],
        ];

        foreach ($onlinePrograms as $program) {
            AffiliateProgram::create([
                'name' => $program['name'],
                'type' => 'online',
                'category' => $program['category'],
                'branch' => null,
                'base_price' => $program['base_price'],
                'commission_rate' => $program['commission_rate'],
                'description' => 'Online English course delivered via our learning platform.',
                'is_active' => true,
            ]);
        }

        // Offline Programs (Kediri)
        $offlinePrograms = [
            ['name' => '2-Week Intensive Course', 'category' => '2 weeks', 'base_price' => 1500000, 'commission_rate' => 20.00],
            ['name' => '1-Month Complete Course', 'category' => '1 month', 'base_price' => 2500000, 'commission_rate' => 22.00],
            ['name' => '2-Month Comprehensive', 'category' => '2 months', 'base_price' => 4500000, 'commission_rate' => 25.00],
            ['name' => '3-Month Mastery Program', 'category' => '3 months', 'base_price' => 6000000, 'commission_rate' => 25.00],
            ['name' => 'TOEFL Offline Preparation', 'category' => 'TOEFL', 'base_price' => 3000000, 'commission_rate' => 23.00],
            ['name' => 'RPL (Rekayasa Perangkat Lunak)', 'category' => 'RPL', 'base_price' => 5000000, 'commission_rate' => 25.00],
            ['name' => 'Kapal Pesiar Program', 'category' => 'Kapal Pesiar', 'base_price' => 8000000, 'commission_rate' => 25.00],
        ];

        foreach ($offlinePrograms as $program) {
            AffiliateProgram::create([
                'name' => $program['name'],
                'type' => 'offline',
                'category' => $program['category'],
                'branch' => 'Kediri',
                'base_price' => $program['base_price'],
                'commission_rate' => $program['commission_rate'],
                'description' => 'Face-to-face English course at our Kediri campus.',
                'is_active' => true,
            ]);
        }

        // Group Programs
        $groupPrograms = [
            ['name' => 'English Trip Program', 'category' => 'English Trip', 'base_price' => 10000000, 'commission_rate' => 20.00],
            ['name' => 'Special English Day', 'category' => 'Special English Day', 'base_price' => 5000000, 'commission_rate' => 18.00],
            ['name' => 'Tutor Visit Service', 'category' => 'Tutor Visit', 'base_price' => 15000000, 'commission_rate' => 25.00],
        ];

        foreach ($groupPrograms as $program) {
            AffiliateProgram::create([
                'name' => $program['name'],
                'type' => 'group',
                'category' => $program['category'],
                'branch' => null,
                'base_price' => $program['base_price'],
                'commission_rate' => $program['commission_rate'],
                'description' => 'Specialized group program for schools and institutions.',
                'is_active' => true,
            ]);
        }

        // Branch Programs
        $branches = ['Malang', 'Sidoarjo', 'Nganjuk'];
        $branchPrograms = [
            ['name' => 'Cilukba (Pre-school/TK)', 'category' => 'Cilukba', 'base_price' => 800000, 'commission_rate' => 15.00],
            ['name' => 'Hompimpa (SD)', 'category' => 'Hompimpa', 'base_price' => 1000000, 'commission_rate' => 16.00],
            ['name' => 'Hip Hip Hurray (SMP)', 'category' => 'Hip Hip Hurray', 'base_price' => 1200000, 'commission_rate' => 18.00],
            ['name' => 'Insight Out (SMA)', 'category' => 'Insight Out', 'base_price' => 1500000, 'commission_rate' => 20.00],
        ];

        foreach ($branches as $branch) {
            foreach ($branchPrograms as $program) {
                AffiliateProgram::create([
                    'name' => $program['name'] . ' - ' . $branch,
                    'type' => 'branch',
                    'category' => $program['category'],
                    'branch' => $branch,
                    'base_price' => $program['base_price'],
                    'commission_rate' => $program['commission_rate'],
                    'description' => 'Specialized age-appropriate program at our ' . $branch . ' branch.',
                    'is_active' => true,
                ]);
            }
        }
    }
}