<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            // Women
            [
                'category' => 'women',
                'name' => 'Robe Élégante Noire',
                'description' => 'Robe élégante parfaite pour toutes les occasions. Coupe moderne et confortable.',
                'price' => 89.99,
                'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400',
                'size' => 'M',
                'color' => 'Noir',
                'stock' => 15
            ],
            [
                'category' => 'women',
                'name' => 'Chemisier Blanc Classique',
                'description' => 'Chemisier blanc intemporel, idéal pour le bureau ou les sorties.',
                'price' => 49.99,
                'image' => 'https://images.unsplash.com/photo-1564257577-f3f1e1c0c9f3?w=400',
                'size' => 'S',
                'color' => 'Blanc',
                'stock' => 20
            ],
            [
                'category' => 'women',
                'name' => 'Pantalon Tailleur Beige',
                'description' => 'Pantalon tailleur élégant et confortable pour un look professionnel.',
                'price' => 69.99,
                'image' => 'https://images.unsplash.com/photo-1594633313593-bab3825d0caf?w=400',
                'size' => 'M',
                'color' => 'Beige',
                'stock' => 12
            ],

            // Girls
            [
                'category' => 'girls',
                'name' => 'Robe à Fleurs pour Fille',
                'description' => 'Adorable robe à motifs floraux, parfaite pour les occasions spéciales.',
                'price' => 39.99,
                'image' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?w=400',
                'size' => '10 ans',
                'color' => 'Rose',
                'stock' => 18
            ],
            [
                'category' => 'girls',
                'name' => 'Jean Décontracté Fille',
                'description' => 'Jean confortable et durable pour le quotidien.',
                'price' => 34.99,
                'image' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=400',
                'size' => '12 ans',
                'color' => 'Bleu',
                'stock' => 25
            ],

            // Sports
            [
                'category' => 'sports',
                'name' => 'Legging Sport Performance',
                'description' => 'Legging haute performance pour vos séances de sport intensives.',
                'price' => 44.99,
                'image' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=400',
                'size' => 'M',
                'color' => 'Noir',
                'stock' => 30
            ],
            [
                'category' => 'sports',
                'name' => 'Brassière Sport Confort',
                'description' => 'Brassière de sport offrant un excellent maintien et confort.',
                'price' => 29.99,
                'image' => 'https://images.unsplash.com/photo-1520716963369-7d3e2d5d3c7f?w=400',
                'size' => 'S',
                'color' => 'Gris',
                'stock' => 22
            ],
            [
                'category' => 'sports',
                'name' => 'T-shirt Sport Respirant',
                'description' => 'T-shirt technique respirant pour vos entraînements.',
                'price' => 24.99,
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400',
                'size' => 'M',
                'color' => 'Blanc',
                'stock' => 28
            ],

            // Accessoires
            [
                'category' => 'accessoires',
                'name' => 'Sac à Main Cuir',
                'description' => 'Élégant sac à main en cuir véritable, spacieux et pratique.',
                'price' => 129.99,
                'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=400',
                'size' => 'Unique',
                'color' => 'Marron',
                'stock' => 10
            ],
            [
                'category' => 'accessoires',
                'name' => 'Écharpe en Soie',
                'description' => 'Écharpe luxueuse en soie, parfaite pour compléter votre tenue.',
                'price' => 39.99,
                'image' => 'https://images.unsplash.com/photo-1601924994987-69e26d50dc26?w=400',
                'size' => 'Unique',
                'color' => 'Multicolore',
                'stock' => 15
            ],
            [
                'category' => 'accessoires',
                'name' => 'Lunettes de Soleil Tendance',
                'description' => 'Lunettes de soleil au design moderne avec protection UV.',
                'price' => 59.99,
                'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=400',
                'size' => 'Unique',
                'color' => 'Noir',
                'stock' => 20
            ],
        ];

        foreach ($products as $productData) {
            $category = $categories->where('slug', $productData['category'])->first();

            if ($category) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'image' => $productData['image'],
                    'size' => $productData['size'],
                    'color' => $productData['color'],
                    'stock' => $productData['stock'],
                ]);
            }
        }
    }
}
