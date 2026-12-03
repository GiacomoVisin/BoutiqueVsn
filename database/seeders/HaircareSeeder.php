<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class HaircareSeeder extends Seeder
{
    public function run(): void
    {
        // Recuperiamo la categoria Haircare dal database
        $haircareCategory = Category::where('slug', 'haircare')->first();

        // --- PRODOTTO 1: Olio Gisou ---
        $gisou = new Product();
        $gisou->category_id = $haircareCategory->id;
        $gisou->name = 'Honey Infused Hair Oil';
        $gisou->slug = 'honey-infused-hair-oil';
        $gisou->description = 'Olio per capelli infuso al miele per nutrire, riparare e donare luminosità.';
        $gisou->brand = 'Gisou';
        $gisou->img_path = 'imgHaircare/olioJisou.png';
        $gisou->is_active = true;
        $gisou->save();

        $varianteGisou = new ProductVariant();
        $varianteGisou->product_id = $gisou->id;
        $varianteGisou->sku = 'GISOU-OIL-50ML';
        $varianteGisou->price = '41.00';
        $varianteGisou->stock_quantity = 30;
        $varianteGisou->attributes = ['volume' => '50ml'];
        $varianteGisou->img_path = 'imgHaircare/olioJisou.png';
        $varianteGisou->save();


        // --- PRODOTTO 2: Scrub Cuoio Capelluto The Inkey List ---
        $inkey = new Product();
        $inkey->category_id = $haircareCategory->id;
        $inkey->name = 'Salicylic Acid Exfoliating Scalp Treatment';
        $inkey->slug = 'salicylic-acid-exfoliating-scalp-treatment';
        $inkey->description = 'Siero esfoliante con acido salicilico per cuoio capelluto grasso e con tendenza alla forfora.';
        $inkey->brand = 'The Inkey List';
        $inkey->img_path = 'imgHaircare/ScrubCapelli.png';
        $inkey->is_active = true;
        $inkey->save();

        $varianteInkey = new ProductVariant();
        $varianteInkey->product_id = $inkey->id;
        $varianteInkey->sku = 'INKEY-SCALP-150ML';
        $varianteInkey->price = '16.00';
        $varianteInkey->stock_quantity = 45;
        $varianteInkey->attributes = ['volume' => '150ml'];
        $varianteInkey->img_path = 'imgHaircare/ScrubCapelli.png';
        $varianteInkey->save();


        // --- PRODOTTO 3: Trattamento Fenty Hair ---
        $fenty = new Product();
        $fenty->category_id = $haircareCategory->id;
        $fenty->name = 'The Comeback Kid Instant Damage Repair Treatment';
        $fenty->slug = 'the-comeback-kid-instant-damage-repair-treatment';
        $fenty->description = 'Trattamento riparatore istantaneo per capelli danneggiati.';
        $fenty->brand = 'Fenty Hair';
        $fenty->img_path = 'imgHaircare/ShampooFentyHair.png';
        $fenty->is_active = true;
        $fenty->save();

        $varianteFenty = new ProductVariant();
        $varianteFenty->product_id = $fenty->id;
        $varianteFenty->sku = 'FENTY-COMEBACK-60ML';
        $varianteFenty->price = '24.00';
        $varianteFenty->stock_quantity = 25;
        $varianteFenty->attributes = ['volume' => '60ml'];
        $varianteFenty->img_path = 'imgHaircare/ShampooFentyHair.png';
        $varianteFenty->save();


        // --- PRODOTTO 4: Siero Notturno Kérastase ---
        $kerastase = new Product();
        $kerastase->category_id = $haircareCategory->id;
        $kerastase->name = '8H Magic Night Serum';
        $kerastase->slug = '8h-magic-night-serum';
        $kerastase->description = 'Siero nutritivo da notte con proteine vegetali e niacinamide.';
        $kerastase->brand = 'Kérastase';
        $kerastase->img_path = 'imgHaircare/sieroKerastase.png';
        $kerastase->is_active = true;
        $kerastase->save();

        $varianteKerastase = new ProductVariant();
        $varianteKerastase->product_id = $kerastase->id;
        $varianteKerastase->sku = 'KERA-NIGHT-90ML';
        $varianteKerastase->price = '52.00';
        $varianteKerastase->stock_quantity = 20;
        $varianteKerastase->attributes = ['volume' => '90ml'];
        $varianteKerastase->img_path = 'imgHaircare/sieroKerastase.png';
        $varianteKerastase->save();


        // --- PRODOTTO 5: Termoprotettore GHD ---
        $ghd = new Product();
        $ghd->category_id = $haircareCategory->id;
        $ghd->name = 'Bodyguard Heat Protect Spray';
        $ghd->slug = 'bodyguard-heat-protect-spray';
        $ghd->description = 'Spray termoprotettore per tutti i tipi di capelli.';
        $ghd->brand = 'GHD';
        $ghd->img_path = 'imgHaircare/sprayTermoProtettoreGHD.png';
        $ghd->is_active = true;
        $ghd->save();

        $varianteGhd = new ProductVariant();
        $varianteGhd->product_id = $ghd->id;
        $varianteGhd->sku = 'GHD-BODYGUARD-120ML';
        $varianteGhd->price = '29.00';
        $varianteGhd->stock_quantity = 60;
        $varianteGhd->attributes = ['volume' => '120ml'];
        $varianteGhd->img_path = 'imgHaircare/sprayTermoProtettoreGHD.png';
        $varianteGhd->save();
    }
}