<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersAndDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Rôles
            $admin    = Role::firstOrCreate(['name' => 'Admin',   'guard_name' => 'web']);
            $manager  = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
            $employee = Role::firstOrCreate(['name' => 'Employe', 'guard_name' => 'web']);

            // Admin par défaut
            $u = User::updateOrCreate(
                ['email' => 'admin@planify.test'],
                [
                    'name'              => 'Admin',
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $u->syncRoles([$admin]);

            // Sites
            DB::table('sites')->updateOrInsert(['name'=>'HQ'],    ['created_at'=>now(),'updated_at'=>now()]);
            DB::table('sites')->updateOrInsert(['name'=>'Store'], ['created_at'=>now(),'updated_at'=>now()]);
            $hqId    = DB::table('sites')->where('name','HQ')->value('id');
            $storeId = DB::table('sites')->where('name','Store')->value('id');

            // Shifts démo (semaine courante)
            $w = Carbon::now()->startOfWeek(Carbon::MONDAY);
            $rows = [
                ['site_id'=>$hqId,   'role'=>'Front Desk','starts_at'=>$w->copy()->addDays(2)->setTime(10,0), 'ends_at'=>$w->copy()->addDays(2)->setTime(14,0)],
                ['site_id'=>$storeId,'role'=>'Warehouse', 'starts_at'=>$w->copy()->addDays(3)->setTime(14,0), 'ends_at'=>$w->copy()->addDays(3)->setTime(18,0)],
                ['site_id'=>$hqId,   'role'=>'Front Desk','starts_at'=>$w->copy()->addDays(4)->setTime(9,0),  'ends_at'=>$w->copy()->addDays(4)->setTime(13,0)],
            ];

            foreach ($rows as $r) {
                $exists = DB::table('shifts')->where([
                    ['site_id','=',$r['site_id']],
                    ['role','=',$r['role']],
                    ['starts_at','=',$r['starts_at']],
                    ['ends_at','=',$r['ends_at']],
                ])->exists();

                if (!$exists) {
                    DB::table('shifts')->insert([
                        'site_id'    => $r['site_id'],
                        'role'       => $r['role'],
                        'starts_at'  => $r['starts_at'],
                        'ends_at'    => $r['ends_at'],
                        'status'     => 'open',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
