<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeikoProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les catégories Seiko
        $seiko5 = Category::create(['name' => 'Seiko 5 Sports']);
        $prospex = Category::create(['name' => 'Prospex']);
        $presage = Category::create(['name' => 'Presage']);
        $astron = Category::create(['name' => 'Astron']);
        $grandSeiko = Category::create(['name' => 'Grand Seiko']);

        // Produits Seiko 5 Sports
        Product::create([
            'name' => 'Seiko 5 Sports SRPE55K1',
            'description' => 'Montre automatique Seiko 5 Sports avec cadran bleu, boîtier en acier inoxydable de 42.5mm, bracelet en acier, mouvement automatique 4R36, étanche 100m.',
            'price' => 299.00,
            'category_id' => $seiko5->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko 5 Sports SRPD55K1',
            'description' => 'Montre automatique Seiko 5 Sports avec cadran noir, boîtier en acier inoxydable de 42.5mm, bracelet en acier, mouvement automatique 4R36, étanche 100m.',
            'price' => 299.00,
            'category_id' => $seiko5->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko 5 Sports SRPE51K1',
            'description' => 'Montre automatique Seiko 5 Sports avec cadran vert, boîtier en acier inoxydable de 42.5mm, bracelet en acier, mouvement automatique 4R36, étanche 100m.',
            'price' => 299.00,
            'category_id' => $seiko5->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko 5 Sports SRPD63K1',
            'description' => 'Montre automatique Seiko 5 Sports avec cadran bleu marine, boîtier en acier inoxydable de 42.5mm, bracelet en acier, mouvement automatique 4R36, étanche 100m.',
            'price' => 299.00,
            'category_id' => $seiko5->id,
            'image' => null,
        ]);

        // Produits Prospex
        Product::create([
            'name' => 'Seiko Prospex SPB143J1',
            'description' => 'Montre de plongée Prospex avec cadran noir, boîtier en acier inoxydable de 40.5mm, bracelet en acier, mouvement automatique 6R35, étanche 200m, lunette rotative unidirectionnelle.',
            'price' => 1299.00,
            'category_id' => $prospex->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko Prospex SPB213J1',
            'description' => 'Montre de plongée Prospex avec cadran bleu, boîtier en acier inoxydable de 42.7mm, bracelet en acier, mouvement automatique 6R35, étanche 200m, lunette rotative unidirectionnelle.',
            'price' => 1299.00,
            'category_id' => $prospex->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko Prospex SRPE93K1',
            'description' => 'Montre de plongée Prospex PADI avec cadran bleu, boîtier en acier inoxydable de 45mm, bracelet en silicone, mouvement automatique 4R36, étanche 200m.',
            'price' => 599.00,
            'category_id' => $prospex->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko Prospex SRPE99K1',
            'description' => 'Montre de plongée Prospex avec cadran vert, boîtier en acier inoxydable de 45mm, bracelet en silicone, mouvement automatique 4R36, étanche 200m.',
            'price' => 599.00,
            'category_id' => $prospex->id,
            'image' => null,
        ]);

        // Produits Presage
        Product::create([
            'name' => 'Seiko Presage SRPB41J1',
            'description' => 'Montre Presage avec cadran blanc laqué, boîtier en acier inoxydable de 40.5mm, bracelet en cuir, mouvement automatique 4R35, réserve de marche 41h.',
            'price' => 499.00,
            'category_id' => $presage->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko Presage SRPB43J1',
            'description' => 'Montre Presage avec cadran bleu, boîtier en acier inoxydable de 40.5mm, bracelet en cuir, mouvement automatique 4R35, réserve de marche 41h.',
            'price' => 499.00,
            'category_id' => $presage->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko Presage SRPE19J1',
            'description' => 'Montre Presage Cocktail Time avec cadran bleu dégradé, boîtier en acier inoxydable de 40.5mm, bracelet en cuir, mouvement automatique 4R35.',
            'price' => 549.00,
            'category_id' => $presage->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko Presage SRPE15J1',
            'description' => 'Montre Presage Cocktail Time avec cadran vert, boîtier en acier inoxydable de 40.5mm, bracelet en cuir, mouvement automatique 4R35.',
            'price' => 549.00,
            'category_id' => $presage->id,
            'image' => null,
        ]);

        // Produits Astron
        Product::create([
            'name' => 'Seiko Astron SSH093J1',
            'description' => 'Montre Astron GPS Solar avec cadran noir, boîtier en titane de 42.7mm, bracelet en titane, GPS solaire, étanche 100m, réglage automatique du fuseau horaire.',
            'price' => 2499.00,
            'category_id' => $astron->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Seiko Astron SSH095J1',
            'description' => 'Montre Astron GPS Solar avec cadran bleu, boîtier en titane de 42.7mm, bracelet en titane, GPS solaire, étanche 100m, réglage automatique du fuseau horaire.',
            'price' => 2499.00,
            'category_id' => $astron->id,
            'image' => null,
        ]);

        // Produits Grand Seiko
        Product::create([
            'name' => 'Grand Seiko SBGA211',
            'description' => 'Montre Grand Seiko Spring Drive avec cadran blanc, boîtier en acier inoxydable de 41mm, bracelet en acier, mouvement Spring Drive 9R65, étanche 100m.',
            'price' => 5999.00,
            'category_id' => $grandSeiko->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Grand Seiko SBGA413',
            'description' => 'Montre Grand Seiko Spring Drive avec cadran vert, boîtier en titane de 40mm, bracelet en titane, mouvement Spring Drive 9R65, étanche 100m.',
            'price' => 6999.00,
            'category_id' => $grandSeiko->id,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Grand Seiko SBGH271',
            'description' => 'Montre Grand Seiko Hi-Beat avec cadran bleu, boîtier en acier inoxydable de 40mm, bracelet en acier, mouvement automatique 9S85, étanche 100m.',
            'price' => 5499.00,
            'category_id' => $grandSeiko->id,
            'image' => null,
        ]);

        $this->command->info('Produits Seiko créés avec succès!');
    }
}
