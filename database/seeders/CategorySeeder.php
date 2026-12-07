<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'سگ',
                'slug' => 'dog',
                'sort_order' => 1,
                'children' => [
                    ['name' => 'غذای سگ', 'slug' => 'dog-food'],
                    ['name' => 'تشویقی سگ', 'slug' => 'dog-treats'],
                    ['name' => 'ظرف غذا و آب سگ', 'slug' => 'dog-bowls'],
                    ['name' => 'اسباب‌بازی سگ', 'slug' => 'dog-toys'],
                    ['name' => 'قلاده و لوازم پیاده‌روی', 'slug' => 'dog-collars-leashes'],
                    ['name' => 'جای خواب و باکس سگ', 'slug' => 'dog-beds-carriers'],
                    ['name' => 'بهداشت و نظافت سگ', 'slug' => 'dog-grooming'],
                    ['name' => 'لباس و پوشاک سگ', 'slug' => 'dog-clothing'],
                    ['name' => 'مکمل و ویتامین سگ', 'slug' => 'dog-supplements'],
                ],
            ],
            [
                'name' => 'گربه',
                'slug' => 'cat',
                'sort_order' => 2,
                'children' => [
                    ['name' => 'غذای گربه', 'slug' => 'cat-food'],
                    ['name' => 'تشویقی گربه', 'slug' => 'cat-treats'],
                    ['name' => 'خاک گربه', 'slug' => 'cat-litter'],
                    ['name' => 'ظرف خاک و لوازم جانبی', 'slug' => 'cat-litter-accessories'],
                    ['name' => 'ظرف غذا و آب گربه', 'slug' => 'cat-bowls'],
                    ['name' => 'اسباب‌بازی گربه', 'slug' => 'cat-toys'],
                    ['name' => 'اسکرچر و درخت گربه', 'slug' => 'cat-scratchers'],
                    ['name' => 'باکس و جای خواب گربه', 'slug' => 'cat-beds-carriers'],
                    ['name' => 'بهداشت و نظافت گربه', 'slug' => 'cat-grooming'],
                    ['name' => 'مکمل و ویتامین گربه', 'slug' => 'cat-supplements'],
                ],
            ],
            [
                'name' => 'پرندگان',
                'slug' => 'birds',
                'sort_order' => 3,
                'children' => [
                    ['name' => 'غذای پرندگان', 'slug' => 'bird-food'],
                    ['name' => 'قفس و لوازم قفس', 'slug' => 'bird-cages'],
                    ['name' => 'اسباب‌بازی پرندگان', 'slug' => 'bird-toys'],
                    ['name' => 'ظرف آب و غذا', 'slug' => 'bird-bowls'],
                    ['name' => 'مکمل و ویتامین پرندگان', 'slug' => 'bird-supplements'],
                    ['name' => 'لانه و لوازم نگهداری', 'slug' => 'bird-nests'],
                ],
            ],
            [
                'name' => 'ماهی و آبزیان',
                'slug' => 'fish',
                'sort_order' => 4,
                'children' => [
                    ['name' => 'غذای ماهی', 'slug' => 'fish-food'],
                    ['name' => 'آکواریوم و تنگ', 'slug' => 'aquariums'],
                    ['name' => 'فیلتر و پمپ آب', 'slug' => 'aquarium-filters-pumps'],
                    ['name' => 'بخاری و تجهیزات آکواریوم', 'slug' => 'aquarium-equipment'],
                    ['name' => 'تزئینات آکواریوم', 'slug' => 'aquarium-decorations'],
                    ['name' => 'تست آب و مکمل‌ها', 'slug' => 'aquarium-water-care'],
                ],
            ],
            [
                'name' => 'خرگوش و جوندگان',
                'slug' => 'small-pets',
                'sort_order' => 5,
                'children' => [
                    ['name' => 'غذای خرگوش و جوندگان', 'slug' => 'small-pet-food'],
                    ['name' => 'قفس و لوازم نگهداری', 'slug' => 'small-pet-cages'],
                    ['name' => 'بستر و پوشال', 'slug' => 'small-pet-bedding'],
                    ['name' => 'ظرف غذا و آب', 'slug' => 'small-pet-bowls'],
                    ['name' => 'اسباب‌بازی و سرگرمی', 'slug' => 'small-pet-toys'],
                ],
            ],
            [
                'name' => 'خزندگان',
                'slug' => 'reptiles',
                'sort_order' => 6,
                'children' => [
                    ['name' => 'غذای خزندگان', 'slug' => 'reptile-food'],
                    ['name' => 'تراریوم و محفظه نگهداری', 'slug' => 'terrariums'],
                    ['name' => 'لامپ و تجهیزات گرمایشی', 'slug' => 'reptile-heating'],
                    ['name' => 'لوازم نگهداری خزندگان', 'slug' => 'reptile-accessories'],
                ],
            ],
            [
                'name' => 'بهداشت و سلامت',
                'slug' => 'health-care',
                'sort_order' => 7,
                'children' => [
                    ['name' => 'شامپو و شوینده', 'slug' => 'pet-shampoo'],
                    ['name' => 'لوازم بهداشت دهان و دندان', 'slug' => 'pet-dental-care'],
                    ['name' => 'برس و شانه', 'slug' => 'pet-brushes'],
                    ['name' => 'ضدعفونی و پاک‌کننده', 'slug' => 'pet-cleaners'],
                    ['name' => 'مکمل‌های عمومی', 'slug' => 'pet-general-supplements'],
                ],
            ],
            [
                'name' => 'لوازم عمومی حیوانات',
                'slug' => 'pet-accessories',
                'sort_order' => 8,
                'children' => [
                    ['name' => 'حمل و جابه‌جایی', 'slug' => 'pet-transport'],
                    ['name' => 'لباس و اکسسوری', 'slug' => 'pet-accessories-clothing'],
                    ['name' => 'لوازم سفر', 'slug' => 'pet-travel'],
                    ['name' => 'محصولات آموزشی', 'slug' => 'pet-training'],
                ],
            ],
        ];

        foreach ($categories as $item) {
            $children = $item['children'];

            $parent = Category::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'parent_id' => null,
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach ($children as $index => $child) {
                Category::updateOrCreate(
                    ['slug' => $child['slug']],
                    [
                        'name' => $child['name'],
                        'parent_id' => $parent->id,
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}