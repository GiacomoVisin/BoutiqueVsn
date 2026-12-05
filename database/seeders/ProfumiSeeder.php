<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class ProfumiSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'profumi')->first();
        $basePath = 'imgProfumi/';

        // ==========================================
        // 1. DOLCE & GABBANA - THE ONE
        // ==========================================
        $dgTheOne = new Product();
        $dgTheOne->category_id = $category->id;
        $dgTheOne->name = 'The One Eau de Parfum';
        $dgTheOne->slug = 'dolce-gabbana-the-one';
        $dgTheOne->brand = 'Dolce & Gabbana';
        $dgTheOne->description = 'Fragranza orientale speziata dal carattere caldo e avvolgente, con note di tabacco, ambra dorata, zenzero e agrumi.';
        $dgTheOne->img_path = $basePath . 'D&Gtheone.png';
        $dgTheOne->is_active = true;
        $dgTheOne->save();

        $varTheOne = new ProductVariant();
        $varTheOne->product_id = $dgTheOne->id;
        $varTheOne->sku = 'DG-ONE-100';
        $varTheOne->price = 98.00;
        $varTheOne->stock_quantity = 14;
        $varTheOne->attributes = ['formato' => '100 ml'];
        $varTheOne->img_path = $basePath . 'D&Gtheone.png';
        $varTheOne->save();

        // ==========================================
        // 2. KAYALI - VANILLA | 28
        // ==========================================
        $kayali28 = new Product();
        $kayali28->category_id = $category->id;
        $kayali28->name = 'Vanilla | 28 Eau de Parfum';
        $kayali28->slug = 'kayali-vanilla-28';
        $kayali28->brand = 'Kayali';
        $kayali28->description = 'Profumo caldo e gourmand che unisce orchidea vanigliata, fava tonka del Brasile, ambra e zucchero di canna.';
        $kayali28->img_path = $basePath . 'kayali28.png';
        $kayali28->is_active = true;
        $kayali28->save();

        $varKayali = new ProductVariant();
        $varKayali->product_id = $kayali28->id;
        $varKayali->sku = 'KAY-V28-50';
        $varKayali->price = 89.00;
        $varKayali->stock_quantity = 16;
        $varKayali->attributes = ['formato' => '50 ml'];
        $varKayali->img_path = $basePath . 'kayali28.png';
        $varKayali->save();

        // ==========================================
        // 3. DIOR - SAUVAGE EAU DE PARFUM
        // ==========================================
        $diorSauvage = new Product();
        $diorSauvage->category_id = $category->id;
        $diorSauvage->name = 'Sauvage Eau de Parfum';
        $diorSauvage->slug = 'dior-sauvage-eau-de-parfum';
        $diorSauvage->brand = 'Dior';
        $diorSauvage->description = 'Composizione fresca e decisa con bergamotto di Calabria, pepe di Sichuan, anice stellato e ambroxan.';
        $diorSauvage->img_path = $basePath . 'sauvage.png';
        $diorSauvage->is_active = true;
        $diorSauvage->save();

        $varSauvage = new ProductVariant();
        $varSauvage->product_id = $diorSauvage->id;
        $varSauvage->sku = 'DIO-SVG-100';
        $varSauvage->price = 115.00;
        $varSauvage->stock_quantity = 12;
        $varSauvage->attributes = ['formato' => '100 ml'];
        $varSauvage->img_path = $basePath . 'sauvage.png';
        $varSauvage->save();

        // ==========================================
        // 4. SOL DE JANEIRO - CHEIROSA 62
        // ==========================================
        $solDeJaneiro = new Product();
        $solDeJaneiro->category_id = $category->id;
        $solDeJaneiro->name = 'Cheirosa 62 Perfume Mist';
        $solDeJaneiro->slug = 'sol-de-janeiro-cheirosa-62-perfume-mist';
        $solDeJaneiro->brand = 'Sol de Janeiro';
        $solDeJaneiro->description = 'Bruma profumata solare per corpo e capelli con note golose di pistacchio, caramello salato e vaniglia.';
        $solDeJaneiro->img_path = $basePath . 'solDeJanerio.png';
        $solDeJaneiro->is_active = true;
        $solDeJaneiro->save();

        $varSol = new ProductVariant();
        $varSol->product_id = $solDeJaneiro->id;
        $varSol->sku = 'SDJ-C62-90';
        $varSol->price = 24.00;
        $varSol->stock_quantity = 25;
        $varSol->attributes = ['formato' => '90 ml'];
        $varSol->img_path = $basePath . 'solDeJanerio.png';
        $varSol->save();
    }
}

?>