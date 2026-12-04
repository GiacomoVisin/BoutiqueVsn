<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProfumiSeeder extends Seeder
{
    public function run(): void
    {
        // Usiamo firstOrCreate per recuperare la categoria 'profumi' o crearla se manca
        $perfumeCategory = Category::firstOrCreate(
            ['slug' => 'profumi'],
            ['name' => 'Profumi']
        );

        // --- PRODOTTO 1: Dolce & Gabbana - The One ---
        $dgTheOne = new Product();
        $dgTheOne->category_id = $perfumeCategory->id;
        $dgTheOne->name = 'The One Eau de Parfum';
        $dgTheOne->slug = 'dolce-gabbana-the-one-edp';
        $dgTheOne->description = 'Una fragranza orientale floreale calda e sensuale, con note di ambra, vaniglia e pesca.';
        $dgTheOne->brand = 'Dolce & Gabbana';
        $dgTheOne->img_path = 'imgProfumi/D&Gtheone.png';
        $dgTheOne->is_active = true;
        $dgTheOne->save();

        $varDgTheOne = new ProductVariant();
        $varDgTheOne->product_id = $dgTheOne->id;
        $varDgTheOne->sku = 'DG-THEONE-75ML';
        $varDgTheOne->price = '98.00';
        $varDgTheOne->stock_quantity = 25;
        $varDgTheOne->attributes = ['volume' => '75ml'];
        $varDgTheOne->img_path = 'imgProfumi/D&Gtheone.png';
        $varDgTheOne->save();


        // --- PRODOTTO 2: Kayali - Vanilla | 28 ---
        $kayali = new Product();
        $kayali->category_id = $perfumeCategory->id;
        $kayali->name = 'Vanilla | 28';
        $kayali->slug = 'kayali-vanilla-28';
        $kayali->description = 'Un capolavoro avvolgente che unisce vaniglia di Madagascar, orchidea brasiliana e zucchero di canna tonka.';
        $kayali->brand = 'Kayali';
        $kayali->img_path = 'imgProfumi/kayali28.png';
        $kayali->is_active = true;
        $kayali->save();

        $varKayali = new ProductVariant();
        $varKayali->product_id = $kayali->id;
        $varKayali->sku = 'KAYALI-VANILLA-50ML';
        $varKayali->price = '105.00';
        $varKayali->stock_quantity = 20;
        $varKayali->attributes = ['volume' => '50ml'];
        $varKayali->img_path = 'imgProfumi/kayali28.png';
        $varKayali->save();


        // --- PRODOTTO 3: Dior - Sauvage ---
        $sauvage = new Product();
        $sauvage->category_id = $perfumeCategory->id;
        $sauvage->name = 'Sauvage Eau de Parfum';
        $sauvage->slug = 'dior-sauvage-edp';
        $sauvage->description = 'Una fragranza fresca e nobile, caratterizzata da note agrumate di bergamotto di Calabria e un fondo legnoso di ambroxan.';
        $sauvage->brand = 'Dior';
        $sauvage->img_path = 'imgProfumi/sauvage.png';
        $sauvage->is_active = true;
        $sauvage->save();

        $varSauvage = new ProductVariant();
        $varSauvage->product_id = $sauvage->id;
        $varSauvage->sku = 'DIOR-SAUVAGE-100ML';
        $varSauvage->price = '125.00';
        $varSauvage->stock_quantity = 30;
        $varSauvage->attributes = ['volume' => '100ml'];
        $varSauvage->img_path = 'imgProfumi/sauvage.png';
        $varSauvage->save();


        // --- PRODOTTO 4: Sol de Janeiro - Cheirosa 62 ---
        $solDeJaneiro = new Product();
        $solDeJaneiro->category_id = $perfumeCategory->id; // Nota: controlla che la variabile sia $solDeJaneiro (con la D maiuscola come definita)
        $solDeJaneiro->name = 'Cheirosa 62 Perfume Mist';
        $solDeJaneiro->slug = 'sol-de-janeiro-cheirosa-62';
        $solDeJaneiro->description = 'Profumo per capelli e corpo iconico con deliziose note di caramello salato, pistacchio e vaniglia.';
        $solDeJaneiro->brand = 'Sol de Janeiro';
        $solDeJaneiro->img_path = 'imgProfumi/solDeJanerio.png';
        $solDeJaneiro->is_active = true;
        $solDeJaneiro->save();

        $varSol = new ProductVariant();
        $varSol->product_id = $solDeJaneiro->id;
        $varSol->sku = 'SDJ-CH62-90ML';
        $varSol->price = '24.00';
        $varSol->stock_quantity = 50;
        $varSol->attributes = ['volume' => '90ml'];
        $varSol->img_path = 'imgProfumi/solDeJanerio.png';
        $varSol->save();
    }
}