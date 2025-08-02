<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
/** 3-8　10個のダミーデータを挿入のため追加*/
use \App\Models\Person;
/**モデルファクトリの利用のため追加
use App\Models\Author;*/

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //$this->call(AuthorsTableSeeder::class);
        /**モデルファクトリの利用のため追加
        Author::factory(10)->create(); */

        /** 3-8　10個のダミーデータを挿入のため追加*/
        Person::factory(10)->create();
    }
}
