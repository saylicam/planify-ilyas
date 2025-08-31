<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RayonsSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('sites')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('sites')->insert([
            ['name' => 'Fruits & Légumes'],
            ['name' => 'Boulangerie'],
            ['name' => 'Surgelés'],
            ['name' => 'Épicerie'],
            ['name' => 'Crèmerie'],
            ['name' => 'Boucherie'],
            ['name' => 'Charcuterie'],
            ['name' => 'Poissonnerie'],
            ['name' => 'Boissons'],
            ['name' => 'Hygiène & Beauté'],
            ['name' => 'Entretien'],
            ['name' => 'Caisse'],
        ]);
    }
}

