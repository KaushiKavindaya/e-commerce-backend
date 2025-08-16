<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // This is the most important part.
        // The `call` method executes other seeder classes.
        // We are telling it to run the ProductSeeder we created.
        $this->call([
            ProductSeeder::class,
            // If you create more seeders in the future (e.g., for Users or Orders),
            // you will add them here, like this:
            // UserSeeder::class,
            // OrderSeeder::class,
        ]);
    }
}
