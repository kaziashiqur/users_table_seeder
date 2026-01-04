<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        ini_set('memory_limit', '-1');
        // Disable query log and foreign key checks for speed
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::connection()->disableQueryLog();

        $totalRecords = 2000000;
        $alreadyInserted = 1500000; // Skip first 3000 records
        $remainingRecords = $totalRecords - $alreadyInserted;
        $chunkSize = 1000; // Smaller chunks to avoid memory issues
        $chunks = ceil($remainingRecords / $chunkSize);

        // Pre-hash password once (reuse for all users)
        $hashedPassword = Hash::make('password');

        // Pre-define countries array once
        $countries = [
            ['name' => 'United States', 'code' => 'US', 'dial' => '+1'],
            ['name' => 'United Kingdom', 'code' => 'GB', 'dial' => '+44'],
            ['name' => 'Canada', 'code' => 'CA', 'dial' => '+1'],
            ['name' => 'Australia', 'code' => 'AU', 'dial' => '+61'],
            ['name' => 'India', 'code' => 'IN', 'dial' => '+91'],
            ['name' => 'Germany', 'code' => 'DE', 'dial' => '+49'],
            ['name' => 'France', 'code' => 'FR', 'dial' => '+33'],
            ['name' => 'Bangladesh', 'code' => 'BD', 'dial' => '+880'],
        ];

        echo "Starting to seed remaining " . ($totalRecords - $alreadyInserted) . " users (from record " . ($alreadyInserted + 1) . ")...\n";
        $startTime = microtime(true);

        for ($i = 0; $i < $chunks; $i++) {
            $users = [];

            for ($j = 0; $j < $chunkSize; $j++) {
                $recordNumber = $alreadyInserted + ($i * $chunkSize) + $j + 1;

                if ($recordNumber > $totalRecords) {
                    break;
                }

                // Random country data
                $country = $countries[array_rand($countries)];

                $users[] = [
                    'firstname' => 'User',
                    'lastname' => $recordNumber,
                    'username' => 'user'. $recordNumber,
                    'email' => 'user' . $recordNumber . '@example.com',
                    'password' => $hashedPassword,
                    'country_name' => $country['name'],
                    'country_code' => $country['code'],
                    'dial_code' => $country['dial'],
                    'mobile' => rand(1000000000, 9999999999),
                    'status' => 1,
                    'kv' => 1,
                    'sv' => 1,
                    'ev' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Use raw insert for maximum speed
            DB::table('users')->insert($users);

            $progress = min($alreadyInserted + (($i + 1) * $chunkSize), $totalRecords);
            $elapsed = round(microtime(true) - $startTime, 2);
            echo "Inserted {$progress} / {$totalRecords} users ({$elapsed}s)\n";

            // Clear memory
            unset($users);
        }

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $totalTime = round(microtime(true) - $startTime, 2);
        echo "Seeding completed in {$totalTime} seconds!\n";
    }
}
