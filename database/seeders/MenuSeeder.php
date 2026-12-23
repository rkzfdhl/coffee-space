<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::insert([
            [
                'name' => 'Americano',
                'description' => 'Espresso dengan air yang menghasilkan cita rasa kopi kuat dan clean.',
                'price' => 18000,
                'image' => 'images/americano.jpg',
                'category' => 'Coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Cafe Latte',
                'description' => 'Perpaduan espresso dan susu lembut dengan rasa yang seimbang.',
                'price' => 22000,
                'image' => 'images/caffe-latte.jpg',
                'category' => 'Coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso dengan susu dan foam lembut untuk rasa kopi yang seimbang.',
                'price' => 22000,
                'image' => 'images/cappuccino.jpg',
                'category' => 'Coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Caramel Macchiato',
                'description' => 'Espresso, susu, dan karamel dengan perpaduan rasa manis dan pahit.',
                'price' => 25000,
                'image' => 'images/caramel-macchiato.jpg',
                'category' => 'Coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Cafe Mocha',
                'description' => 'Kombinasi espresso, cokelat, dan susu dengan rasa creamy.',
                'price' => 24000,
                'image' => 'images/cafe-mocha.jpg',
                'category' => 'Coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Kopi Susu Aren',
                'description' => 'Kopi, susu, dan gula aren dengan cita rasa manis khas Indonesia.',
                'price' => 20000,
                'image' => 'images/kopi-susu-aren.jpg',
                'category' => 'Coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Chocolate',
                'description' => 'Minuman cokelat dengan susu.',
                'price' => 21000,
                'image' => 'images/chocolate.jpg',
                'category' => 'Non-Coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Matcha',
                'description' => 'Minuman dengan teh hijau bubuk halus.',
                'price' => 22000,
                'image' => 'images/matcha.jpg',
                'category' => 'Non-Coffee',
                'is_available' => true,
            ],
        ]);
    }
}
