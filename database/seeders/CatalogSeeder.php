<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'ropa' => ['Ropa', 'Prendas cómodas para entrenar y moverte.'],
            'suplementos' => ['Suplementos', 'Proteína y básicos para completar tu rutina.'],
            'equipamiento' => ['Equipamiento', 'Material esencial para entrenar en casa o en el gimnasio.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description, 'is_active' => true],
            );
        }

        $products = [
            ['category' => 'ropa', 'name' => 'Camiseta técnica FORJA', 'slug' => 'camiseta-tecnica-forja', 'description' => 'Tejido ligero y transpirable para tus sesiones de fuerza y cardio.', 'price_cents' => 2490, 'stock' => 25],
            ['category' => 'suplementos', 'name' => 'Proteína whey vainilla · 1 kg', 'slug' => 'proteina-whey-vainilla-1kg', 'description' => 'Proteína de suero con sabor suave a vainilla.', 'price_cents' => 3290, 'stock' => 18],
            ['category' => 'equipamiento', 'name' => 'Mancuernas ajustables · 10 kg', 'slug' => 'mancuernas-ajustables-10kg', 'description' => 'Par de mancuernas compactas para entrenamientos en casa.', 'price_cents' => 4990, 'stock' => 12],
            ['category' => 'equipamiento', 'name' => 'Bandas de resistencia · set de 3', 'slug' => 'bandas-resistencia-set-3', 'description' => 'Tres niveles de resistencia para movilidad, activación y fuerza.', 'price_cents' => 1490, 'stock' => 40],
        ];

        foreach ($products as $product) {
            $categoryId = Category::query()->where('slug', $product['category'])->value('id');
            unset($product['category']);

            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [...$product, 'category_id' => $categoryId, 'is_active' => true],
            );
        }
    }
}
