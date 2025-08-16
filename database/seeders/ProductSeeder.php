<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear the table first to avoid duplicate data on re-seeding
        DB::table('products')->truncate();
        DB::table('products')->insert([
            [
                'product_code' => 'UP5411',
                'name' => 'Tee Love Orange Color One Shoulder Long Sleeve Crop Top',
                'color' => 'Neon-Orange',
                'main_category' => 'Women',
                'sub_category' => 'Tops',
                'description' => 'Show off your style in this vibrant orange, one-shoulder, long-sleeve crop top. The flattering silhouette and comfortable puff rib material make it a must-have for any fashion-forward wardrobe.',
                'price' => 1795.00,
                'sale_price' => null,
                'stock' => 15,
                'image_url' => 'https://uptownsrilanka.com/wp-content/uploads/2024/04/tee-love-orange-color-one-shoulder-long-sleeve-crop-top-400x500.jpg',
                'gallery_images' => json_encode([
                    'https://uptownsrilanka.com/wp-content/uploads/2024/04/tee-love-orange-color-one-shoulder-long-sleeve-crop-top.jpg',
                    'https://uptownsrilanka.com/wp-content/uploads/2024/04/tee-love-orange-color-one-shoulder-long-sleeve-crop-top-1.jpg',
                    'https://uptownsrilanka.com/wp-content/uploads/2024/04/tee-love-orange-color-one-shoulder-long-sleeve-crop-top-2.jpg'
                ]),
                'sizes' => json_encode(['S', 'M', 'L', 'XL']),
                'created_at' => now(),
                'updated_at' => now()
            ],
            // ... (keep all the other product data from the previous step, or add more detailed ones here) ...
            [
                'product_code' => 'UP5416',
                'name' => 'Tee Love Back Double Knot Sleeveless Crop Top',
                'color' => 'White',
                'main_category' => 'Women',
                'sub_category' => 'Tops',
                'description' => 'A unique sleeveless crop top with a double knot detail at the back.',
                'price' => 1995.00,
                'sale_price' => 1495.00,
                'stock' => 0, // Out of stock
                'image_url' => 'https://uptownsrilanka.com/wp-content/uploads/2023/02/tee-love-back-double-knot-sleeveless-crop-top-400x500.jpg',
                'gallery_images' => json_encode([]),
                'sizes' => json_encode(['S', 'M']),
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'product_code' => 'UP5414',
                'name' => 'Tee Love High Neck short Sleeve Crop Top',
                'color' => 'Magenta',
                'main_category' => 'Women',
                'sub_category' => 'Tops',
                'description' => 'A stylish high neck crop top with short sleeves.',
                'price' => 995.00,
                'sale_price' => null,
                'stock' => 18,
                'image_url' => 'https://uptownsrilanka.com/wp-content/uploads/2023/02/tee-love-high-neck-short-sleeve-crop-top-400x500.jpg',
                'gallery_images' => json_encode([]),
                'sizes' => json_encode(['S', 'M', 'L']),
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
