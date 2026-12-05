<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class HaircareSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'haircare')->first();
        $basePath = 'imgHaircare/';

        // ==========================================
        // 1. SEPHORA - HYDRATE BALMY RICH CREAM
        // ==========================================
        $balsamoSephora = new Product();
        $balsamoSephora->category_id = $category->id;
        $balsamoSephora->name = 'Hydrate Balmy Rich Cream';
        $balsamoSephora->slug = 'sephora-hydrate-balmy-rich-cream';
        $balsamoSephora->brand = 'Sephora Collection';
        $balsamoSephora->description = 'Trattamento ricco idratante con lipidi e ceramidi per nutrire in profondità e restituire morbidezza e vitalità.';
        $balsamoSephora->img_path = $basePath . 'balsamoSephora.png';
        $balsamoSephora->is_active = true;
        $balsamoSephora->save();

        $varBalsamo = new ProductVariant();
        $varBalsamo->product_id = $balsamoSephora->id;
        $varBalsamo->sku = 'SEP-HYD-01';
        $varBalsamo->price = 19.90;
        $varBalsamo->stock_quantity = 18;
        $varBalsamo->attributes = ['linea' => 'Lipids + Ceramides'];
        $varBalsamo->img_path = $basePath . 'balsamoSephora.png';
        $varBalsamo->save();

        // ==========================================
        // 2. GISOU - HONEY INFUSED HAIR OIL
        // ==========================================
        $olioGisou = new Product();
        $olioGisou->category_id = $category->id;
        $olioGisou->name = 'Honey Infused Hair Oil';
        $olioGisou->slug = 'gisou-honey-infused-hair-oil';
        $olioGisou->brand = 'Gisou';
        $olioGisou->description = 'Olio per capelli infuso al miele formulato per nutrire, disciplinare il crespo e donare luminosità specchiata.';
        $olioGisou->img_path = $basePath . 'olioJisou.png';
        $olioGisou->is_active = true;
        $olioGisou->save();

        $varOlio = new ProductVariant();
        $varOlio->product_id = $olioGisou->id;
        $varOlio->sku = 'GIS-HON-50';
        $varOlio->price = 46.00;
        $varOlio->stock_quantity = 12;
        $varOlio->attributes = ['formato' => '50 ml'];
        $varOlio->img_path = $basePath . 'olioJisou.png';
        $varOlio->save();

        // ==========================================
        // 3. THE INKEY LIST - SALICYLIC ACID SCALP TREATMENT
        // ==========================================
        $scrubCapelli = new Product();
        $scrubCapelli->category_id = $category->id;
        $scrubCapelli->name = 'Salicylic Acid Exfoliating Scalp Treatment';
        $scrubCapelli->slug = 'the-inkey-list-salicylic-acid-scalp-treatment';
        $scrubCapelli->brand = 'The INKEY List';
        $scrubCapelli->description = 'Trattamento esfoliante per il cuoio capelluto con acido salicilico, ideale per riequilibrare il sebo e purificare la cute.';
        $scrubCapelli->img_path = $basePath . 'ScrubCapelli.png';
        $scrubCapelli->is_active = true;
        $scrubCapelli->save();

        $varScrub = new ProductVariant();
        $varScrub->product_id = $scrubCapelli->id;
        $varScrub->sku = 'TIL-SAL-150';
        $varScrub->price = 16.50;
        $varScrub->stock_quantity = 22;
        $varScrub->attributes = ['formato' => '150 ml'];
        $varScrub->img_path = $basePath . 'ScrubCapelli.png';
        $varScrub->save();

        // ==========================================
        // 4. FENTY HAIR - THE COMEBACK KID
        // ==========================================
        $fentyHair = new Product();
        $fentyHair->category_id = $category->id;
        $fentyHair->name = 'The Comeback Kid Instant Damage Repair Treatment';
        $fentyHair->slug = 'fenty-hair-the-comeback-kid';
        $fentyHair->brand = 'Fenty Hair';
        $fentyHair->description = 'Trattamento riparatore intensivo istantaneo per capelli danneggiati, studiato per rafforzare la fibra e migliorare l\'elasticità.';
        $fentyHair->img_path = $basePath . 'ShampooFentyHair.png';
        $fentyHair->is_active = true;
        $fentyHair->save();

        $varFenty = new ProductVariant();
        $varFenty->product_id = $fentyHair->id;
        $varFenty->sku = 'FNT-CBK-60';
        $varFenty->price = 38.00;
        $varFenty->stock_quantity = 15;
        $varFenty->attributes = ['formato' => '60 ml'];
        $varFenty->img_path = $basePath . 'ShampooFentyHair.png';
        $varFenty->save();

        // ==========================================
        // 5. KÉRASTASE - NUTRITIVE 8H MAGIC NIGHT SERUM
        // ==========================================
        $sieroKerastase = new Product();
        $sieroKerastase->category_id = $category->id;
        $sieroKerastase->name = 'Nutritive 8H Magic Night Serum';
        $sieroKerastase->slug = 'kerastase-nutritive-8h-magic-night-serum';
        $sieroKerastase->brand = 'Kérastase';
        $sieroKerastase->description = 'Siero notte nutriente con proteine vegetali e niacinamide per rigenerare i capelli durante il riposo e renderli setosi al risveglio.';
        $sieroKerastase->img_path = $basePath . 'sieroKerastase.png';
        $sieroKerastase->is_active = true;
        $sieroKerastase->save();

        $varKerastase = new ProductVariant();
        $varKerastase->product_id = $sieroKerastase->id;
        $varKerastase->sku = 'KER-8HN-90';
        $varKerastase->price = 55.00;
        $varKerastase->stock_quantity = 9;
        $varKerastase->attributes = ['formato' => '90 ml'];
        $varKerastase->img_path = $basePath . 'sieroKerastase.png';
        $varKerastase->save();

        // ==========================================
        // 6. GHD - BODYGUARD HEAT PROTECT SPRAY
        // ==========================================
        $sprayGhd = new Product();
        $sprayGhd->category_id = $category->id;
        $sprayGhd->name = 'Bodyguard Heat Protect Spray';
        $sprayGhd->slug = 'ghd-bodyguard-heat-protect-spray';
        $sprayGhd->brand = 'ghd';
        $sprayGhd->description = 'Spray termoprotettore leggero adatto a tutti i tipi di capelli per proteggere dal calore di phon, piastre e arricciacapelli.';
        $sprayGhd->img_path = $basePath . 'sprayTermoProtettoreGHD.png';
        $sprayGhd->is_active = true;
        $sprayGhd->save();

        $varGhd = new ProductVariant();
        $varGhd->product_id = $sprayGhd->id;
        $varGhd->sku = 'GHD-BDG-120';
        $varGhd->price = 26.00;
        $varGhd->stock_quantity = 20;
        $varGhd->attributes = ['formato' => '120 ml'];
        $varGhd->img_path = $basePath . 'sprayTermoProtettoreGHD.png';
        $varGhd->save();
    }
}

?>