<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Analgesik & Antipiretik',
                'description' => 'Obat untuk meredakan rasa sakit atau nyeri dan menurunkan demam.',
            ],
            [
                'name' => 'Antibiotik',
                'description' => 'Obat untuk mengobati infeksi bakteri dan menghambat pertumbuhan bakteri.',
            ],
            [
                'name' => 'Antihistamin & Anti Alergi',
                'description' => 'Obat untuk meredakan gejala alergi seperti gatal, bersin, dan ruam.',
            ],
            [
                'name' => 'Vitamin & Suplemen',
                'description' => 'Suplemen nutrisi untuk menjaga daya tahan dan kesehatan tubuh.',
            ],
            [
                'name' => 'Obat Saluran Pencernaan',
                'description' => 'Obat untuk mengatasi masalah lambung, maag, diare, dan sembelit.',
            ],
            [
                'name' => 'Obat Batuk & Flu',
                'description' => 'Obat untuk meredakan batuk kering/berdahak, flu, dan hidung tersumbat.',
            ],
            [
                'name' => 'Antiseptik & Desinfektan',
                'description' => 'Cairan atau salep pembersih luka luar untuk mencegah infeksi.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
