<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SettingMenuUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('setting_menu_user')->insert([
            [
                'id_jenis_user' => 1, // Contoh untuk Admin
                'menu_id' => 1,       // Asosiasi dengan menu ID 1
                'create_by' => 'admin',
                'created_at' => Carbon::now(),
                'delete_mark' => 0,
                'update_by' => null,
                'updated_at' => null,
            ],
        ]);
    }
}
