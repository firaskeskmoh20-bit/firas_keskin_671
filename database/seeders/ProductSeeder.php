<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => [
                    'en' => 'Laptop',
                    'ar' => 'حاسوب محمول',
                ],
                'description' => [
                    'en' => 'A powerful laptop for work and gaming.',
                    'ar' => 'حاسوب محمول قوي للعمل والألعاب.',
                ],
                'price' => 1200.00,
            ],
            [
                'name' => [
                    'en' => 'Wireless Mouse',
                    'ar' => 'فأرة لاسلكية',
                ],
                'description' => [
                    'en' => 'Smooth and responsive wireless mouse.',
                    'ar' => 'فأرة لاسلكية سلسة وسريعة الاستجابة.',
                ],
                'price' => 25.50,
            ],
            [
                'name' => [
                    'en' => 'Headphones',
                    'ar' => 'سماعات رأس',
                ],
                'description' => [
                    'en' => 'Noise‑cancelling over‑ear headphones.',
                    'ar' => 'سماعات رأس عازلة للضوضاء.',
                ],
                'price' => 80.00,
            ],
            [
                'name' => [
                    'en' => 'Smartphone',
                    'ar' => 'هاتف ذكي',
                ],
                'description' => [
                    'en' => 'Latest generation smartphone with OLED display.',
                    'ar' => 'هاتف ذكي من الجيل الجديد بشاشة OLED.',
                ],
                'price' => 999.99,
            ],
            [
                'name' => [
                    'en' => 'Keyboard',
                    'ar' => 'لوحة مفاتيح',
                ],
                'description' => [
                    'en' => 'Mechanical keyboard with RGB lighting.',
                    'ar' => 'لوحة مفاتيح ميكانيكية بإضاءة RGB.',
                ],
                'price' => 45.00,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
