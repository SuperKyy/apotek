<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $medicines = [
            [
                'category_name' => 'Analgesik & Antipiretik',
                'name' => 'Paracetamol 500mg',
                'description' => 'Meringankan rasa sakit pada sakit kepala, sakit gigi, dan menurunkan demam.',
            ],
            [
                'category_name' => 'Analgesik & Antipiretik',
                'name' => 'Ibuprofen 400mg',
                'description' => 'Meredakan nyeri ringan hingga sedang dan mengurangi peradangan.',
            ],
            [
                'category_name' => 'Antibiotik',
                'name' => 'Amoxicillin 500mg',
                'description' => 'Antibiotik untuk infeksi saluran pernapasan, saluran kemih, dan infeksi telinga.',
            ],
            [
                'category_name' => 'Antibiotik',
                'name' => 'Cefadroxil 500mg',
                'description' => 'Antibiotik spektrum luas untuk infeksi kulit dan saluran napas.',
            ],
            [
                'category_name' => 'Antihistamin & Anti Alergi',
                'name' => 'Cetirizine 10mg',
                'description' => 'Meredakan gejala rinitis alergi dan urtikaria idiopatik kronis.',
            ],
            [
                'category_name' => 'Antihistamin & Anti Alergi',
                'name' => 'CTM (Chlorpheniramine Maleate) 4mg',
                'description' => 'Antihistamin untuk meredakan reaksi alergi dan gatal-gatal.',
            ],
            [
                'category_name' => 'Vitamin & Suplemen',
                'name' => 'Vitamin C 500mg',
                'description' => 'Membantu memelihara daya tahan tubuh dan mempercepat penyembuhan.',
            ],
            [
                'category_name' => 'Vitamin & Suplemen',
                'name' => 'Vitamin B Complex',
                'description' => 'Membantu metabolisme tubuh dan menjaga kesehatan sistem saraf.',
            ],
            [
                'category_name' => 'Obat Saluran Pencernaan',
                'name' => 'Antasida Doen',
                'description' => 'Mengurangi gejala kelebihan asam lambung, gastritis, dan tukak lambung.',
            ],
            [
                'category_name' => 'Obat Saluran Pencernaan',
                'name' => 'Attapulgite',
                'description' => 'Menyerap racun dan bakteri penyebab diare serta memadatkan feses.',
            ],
            [
                'category_name' => 'Obat Batuk & Flu',
                'name' => 'OBH Sirup 100ml',
                'description' => 'Meredakan batuk berdahak dan mempermudah pengeluaran dahak.',
            ],
            [
                'category_name' => 'Antiseptik & Desinfektan',
                'name' => 'Povidone Iodine 10% 30ml',
                'description' => 'Cairan antiseptik untuk mencegah infeksi pada luka lecet dan luka gores.',
            ],
        ];

        foreach ($medicines as $item) {
            $category = Category::where('name', $item['category_name'])->first();

            if ($category) {
                Medicine::firstOrCreate(
                    [
                        'category_uuid' => $category->uuid,
                        'name' => $item['name'],
                    ],
                    [
                        'description' => $item['description'],
                    ]
                );
            }
        }
    }
}
