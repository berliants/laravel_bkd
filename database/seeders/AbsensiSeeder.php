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
        $statusAcak = ['H', 'I', 'TK'];

        foreach ($users as $user) {
            $currentDate = $startDate->copy();
            
            while ($currentDate->lte($endDate)) {
                // lewati sabtu 6 & minggu 0
                if (!$currentDate->isWeekend()) {
                    Absensi::create([
                        'user_id' => $user->id,
                        'tanggal' => $currentDate->format('Y-m-d'),
                        'status' => $statusAcak[array_rand($statusAcak)], 
                    ]);
                }
                $currentDate->addDay();
            }
        }
    }
}