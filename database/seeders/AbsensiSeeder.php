<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        $statuses = ['H', 'I', 'TK'];

        foreach ($users as $user) {
            $currentDate = $startDate->copy();
            
            while ($currentDate->lte($endDate)) {
                // Lewati Sabtu (6) & Minggu (0)
                if (!$currentDate->isWeekend()) {
                    Absensi::create([
                        'user_id' => $user->id,
                        'tanggal' => $currentDate->format('Y-m-d'),
                        'status' => $statuses[array_rand($statuses)], // Acak H/I/TK
                    ]);
                }
                $currentDate->addDay();
            }
        }
    }
}