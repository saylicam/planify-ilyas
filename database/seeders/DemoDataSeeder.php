<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $hqId = DB::table('sites')->updateOrInsert(['name' => 'HQ'], ['name' => 'HQ', 'updated_at' => now(), 'created_at' => now()]);
        $storeId = DB::table('sites')->updateOrInsert(['name' => 'Store'], ['name' => 'Store', 'updated_at' => now(), 'created_at' => now()]);

        $hq    = DB::table('sites')->where('name', 'HQ')->value('id');
        $store = DB::table('sites')->where('name', 'Store')->value('id');

        $w = Carbon::now()->startOfWeek(Carbon::MONDAY);

        $rows = [
            ['site_id'=>$hq,   'role'=>'Front Desk','starts_at'=>$w->copy()->addDays(2)->setTime(10,0), 'ends_at'=>$w->copy()->addDays(2)->setTime(14,0)],
            ['site_id'=>$store,'role'=>'Warehouse', 'starts_at'=>$w->copy()->addDays(3)->setTime(14,0), 'ends_at'=>$w->copy()->addDays(3)->setTime(18,0)],
            ['site_id'=>$hq,   'role'=>'Front Desk','starts_at'=>$w->copy()->addDays(4)->setTime(9,0),  'ends_at'=>$w->copy()->addDays(4)->setTime(13,0)],
        ];

        foreach ($rows as $r) {
            $exists = DB::table('shifts')->where([
                ['site_id', '=', $r['site_id']],
                ['role',    '=', $r['role']],
                ['starts_at','=', $r['starts_at']],
                ['ends_at',  '=', $r['ends_at']],
            ])->exists();

            if (!$exists) {
                DB::table('shifts')->insert([
                    'site_id'    => $r['site_id'],
                    'role'       => $r['role'],
                    'starts_at'  => $r['starts_at'],
                    'ends_at'    => $r['ends_at'],
                    'capacity'   => 2,
                    'status'     => 'published',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
