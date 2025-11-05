<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $totalUsers = 1000000; // adjust as needed
        $chunkSize = 1000;
        $chunks = ceil($totalUsers / $chunkSize);

        DB::connection()->disableQueryLog();

        $roleIds = DB::table('roles')->pluck('id')->toArray();

        if (empty($roleIds)) {
            $this->command->error('No roles found! Please seed roles first.');
            return;
        }

        $this->command->info("Starting to seed {$totalUsers} users in chunks of {$chunkSize}...");
        $this->command->getOutput()->progressStart($chunks);

        $hashedPassword = bcrypt('password');
        $startUserId = DB::table('users')->max('id') ?? 0;

        for ($chunk = 0; $chunk < $chunks; $chunk++) {
            $users = [];
            $modelHasRoles = [];
            $currentChunkSize = min($chunkSize, $totalUsers - ($chunk * $chunkSize));

            for ($i = 0; $i < $currentChunkSize; $i++) {
                $globalIndex = ($chunk * $chunkSize) + $i;

                $users[] = [
                    'name' => 'User ' . $globalIndex,
                    'email' => 'user' . $globalIndex . '@example.com',
                    'email_verified_at' => now(),
                    'password' => $hashedPassword,
                    'remember_token' => Str::random(10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('users')->insert($users);

            for ($i = 0; $i < $currentChunkSize; $i++) {
                $userId = $startUserId + ($chunk * $chunkSize) + $i + 1;
                $roleId = $this->getWeightedRandomRole($roleIds);

                $modelHasRoles[] = [
                    'role_id' => $roleId,
                    'model_type' => 'App\Models\User',
                    'model_id' => $userId,
                ];
            }

            DB::table('model_has_roles')->insert($modelHasRoles);

            $this->command->getOutput()->progressAdvance();

            unset($users, $modelHasRoles);
        }

        $this->command->getOutput()->progressFinish();
        $this->command->info("Successfully seeded {$totalUsers} users with roles!");
    }

    private function getWeightedRandomRole(array $roleIds): int
    {
        $rand = rand(1, 100);

        if ($rand <= 85) {
            return $roleIds[1] ?? $roleIds[0];
        } elseif ($rand <= 95) {
            return $roleIds[2] ?? $roleIds[0];
        } else {
            return $roleIds[0];
        }
    }
}
