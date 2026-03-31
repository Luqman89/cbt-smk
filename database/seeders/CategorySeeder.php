<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('categories')->insert([
            [
                'name'       => 'Penguasaan Materi',
                'slug'       => 'pengusaan-materi',
                'created_at' => Carbon::now(),
               
            ],
            [
                'name'       => 'Penampilan',
                'slug'       => 'penampilan',
                'created_at' => Carbon::now(),
               
            ],
            [
                'name'       => 'Absensi',
                'slug'       => 'absensi',
                'created_at' => Carbon::now(),
               
            ],
        ]);
    }
}
