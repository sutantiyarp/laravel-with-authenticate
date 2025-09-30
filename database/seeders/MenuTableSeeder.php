<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MenuTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menu')->insert([
            [
                'id_level' => 1,
                'menu_name' => 'Daftar Buku',
                'menu_link' => '/buku',
                'menu_icon' => 'book-list-icon',
                'parent_id' => null,
                'create_by' => 'admin',
                'created_at' => Carbon::now(),
                'delete_mark' => 0,
                'update_by' => null,
                'updated_at' => null,
            ],
        ]);
    }
}
