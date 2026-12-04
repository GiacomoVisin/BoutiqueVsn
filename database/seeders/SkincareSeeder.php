<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class SkincareSeeder extends Seeder
{
    public function run(): void
    {
        // Recuperiamo la categoria Skincare dal database
        $skincareCategory = Category::where('slug', 'skincare')->first();

        // --- PRODOTTO 1: Balsamo Labbra Sephora ---
        $balsamo = new Product();
        $balsamo->category_id = $skincareCategory->id;
        $balsamo->name = 'Moisturizing Lip Balm - Cherry';
        $balsamo->slug = 'sephora-moisturizing-lip-balm-cherry';
        $balsamo->description = 'Balsamo labbra idratante con estratto di ciliegia e 96% di ingredienti di origine naturale.';
        $balsamo->brand = 'Sephora';
        $balsamo->img_path = 'imgSkincare/balsamoLabbra.png';
        $balsamo->is_active = true;
        $balsamo->save();

        $varBalsamo = new ProductVariant();
        $varBalsamo->product_id = $balsamo->id;
        $varBalsamo->sku = 'SEPHORA-LIP-CHERRY';
        $varBalsamo->price = '6.99';
        $varBalsamo->stock_quantity = 40;
        $varBalsamo->attributes = ['peso' => '3.5g'];
        $varBalsamo->img_path = 'imgSkincare/balsamoLabbra.png';
        $varBalsamo->save();


        // --- PRODOTTO 2: Crema Solare Beauty of Joseon ---
        $solare = new Product();
        $solare->category_id = $skincareCategory->id;
        $solare->name = 'Relief Sun: Rice + Probiotics SPF50+ PA++++';
        $solare->slug = 'beauty-of-joseon-relief-sun';
        $solare->description = 'Crema solare biologica leggera e lenitiva con estratto di riso e probiotici.';
        $solare->brand = 'Beauty of Joseon';
        $solare->img_path = 'imgSkincare/cremaSolareJoseon.png';
        $solare->is_active = true;
        $solare->save();

        $varSolare = new ProductVariant();
        $varSolare->product_id = $solare->id;
        $varSolare->sku = 'BOJ-RELIEF-SUN';
        $varSolare->price = '18.50';
        $varSolare->stock_quantity = 35;
        $varSolare->attributes = ['volume' => '50ml'];
        $varSolare->img_path = 'imgSkincare/cremaSolareJoseon.png';
        $varSolare->save();


        // --- PRODOTTO 3: Struccante Occhi Waterproof Sephora ---
        $struccante = new Product();
        $struccante->category_id = $skincareCategory->id;
        $struccante->name = 'Express Waterproof Eye Makeup Remover';
        $struccante->slug = 'sephora-express-waterproof-remover';
        $struccante->description = 'Struccante occhi express waterproof con estratto di fiordaliso per occhi sensibili.';
        $struccante->brand = 'Sephora';
        $struccante->img_path = 'imgSkincare/detergenteStruccante.png';
        $struccante->is_active = true;
        $struccante->save();

        $varStruccante = new ProductVariant();
        $varStruccante->product_id = $struccante->id;
        $varStruccante->sku = 'SEPHORA-REMOVER-50ML';
        $varStruccante->price = '7.99';
        $varStruccante->stock_quantity = 30;
        $varStruccante->attributes = ['volume' => '50ml'];
        $varStruccante->img_path = 'imgSkincare/detergenteStruccante.png';
        $varStruccante->save();


        // --- PRODOTTO 4: Kit Viaggio Sol de Janeiro ---
        $kit = new Product();
        $kit->category_id = $skincareCategory->id;
        $kit->name = 'Brazilian Bum Bum Jet Set';
        $kit->slug = 'sol-de-janeiro-bum-bum-jet-set';
        $kit->description = 'Kit viaggio iconico contenente crema corpo rassodante, docciascia e spray profumato Cheirosa 62.';
        $kit->brand = 'Sol de Janeiro';
        $kit->img_path = 'imgSkincare/kitViaggioSolDeJanerio.png';
        $kit->is_active = true;
        $kit->save();

        $varKit = new ProductVariant();
        $varKit->product_id = $kit->id;
        $varKit->sku = 'SDJ-JETSET-KIT';
        $varKit->price = '32.00';
        $varKit->stock_quantity = 20;
        $varKit->attributes = ['tipo' => 'Travel Kit'];
        $varKit->img_path = 'imgSkincare/kitViaggioSolDeJanerio.png';
        $varKit->save();


        // --- PRODOTTO 5: Olio Struccante Erborian ---
        $olio = new Product();
        $olio->category_id = $skincareCategory->id;
        $olio->name = 'Centella Cleansing Oil';
        $olio->slug = 'erborian-centella-cleansing-oil';
        $olio->description = 'Olio struccante viso lenitivo alla Centella Asiatica per rimuovere il trucco e le impurità.';
        $olio->brand = 'Erborian';
        $olio->img_path = 'imgSkincare/oliovisoErborian.png';
        $olio->is_active = true;
        $olio->save();

        $varOlio = new ProductVariant();
        $varOlio->product_id = $olio->id;
        $varOlio->sku = 'ERBORIAN-CENTELLA-OIL';
        $varOlio->price = '34.00';
        $varOlio->stock_quantity = 25;
        $varOlio->attributes = ['volume' => '180ml'];
        $varOlio->img_path = 'imgSkincare/oliovisoErborian.png';
        $varOlio->save();


        // --- PRODOTTO 6: Patch Occhi Yepoda ---
        $patch = new Product();
        $patch->category_id = $skincareCategory->id;
        $patch->name = 'The Depuff Eyespresso Eye Patches';
        $patch->slug = 'yepoda-depuff-eyespresso-patches';
        $patch->description = 'Patch occhi defaticanti e illuminanti con caffeina e tè verde.';
        $patch->brand = 'Yepoda';
        $patch->img_path = 'imgSkincare/patch.png';
        $patch->is_active = true;
        $patch->save();

        $varPatch = new ProductVariant();
        $varPatch->product_id = $patch->id;
        $varPatch->sku = 'YEPODA-EYE-PATCHES';
        $varPatch->price = '24.50';
        $varPatch->stock_quantity = 30;
        $varPatch->attributes = ['quantità' => '60 patches'];
        $varPatch->img_path = 'imgSkincare/patch.png';
        $varPatch->save();


        // --- PRODOTTO 7: Scrub Corpo Rituals ---
        $scrub = new Product();
        $scrub->category_id = $skincareCategory->id;
        $scrub->name = 'The Ritual of Yozakura Pink Sugar Scrub';
        $scrub->slug = 'rituals-yozakura-pink-sugar-scrub';
        $scrub->description = 'Scrub corpo esfoliante con zucchero rosa, riso nero e ciliegia Yoshino.';
        $scrub->brand = 'Rituals';
        $scrub->img_path = 'imgSkincare/scrubRituals.png';
        $scrub->is_active = true;
        $scrub->save();

        $varScrub = new ProductVariant();
        $varScrub->product_id = $scrub->id;
        $varScrub->sku = 'RITUALS-YOZAKURA-SCRUB';
        $varScrub->price = '19.90';
        $varScrub->stock_quantity = 25;
        $varScrub->attributes = ['peso' => '250g'];
        $varScrub->img_path = 'imgSkincare/scrubRituals.png';
        $varScrub->save();


        // --- PRODOTTO 8: Siero Viso Anua ---
        $siero = new Product();
        $siero->category_id = $skincareCategory->id;
        $siero->name = 'Azelaic Acid 10+ Hyaluron Redness Soothing Serum';
        $slug = 'anua-azelaic-acid-soothing-serum';
        $siero->slug = $slug;
        $siero->description = 'Siero lenitivo per arrossamenti con acido azelaico 10% e acido ialuronico.';
        $siero->brand = 'Anua';
        $siero->img_path = 'imgSkincare/sieroCorpoAnua.png';
        $siero->is_active = true;
        $siero->save();

        $varSiero = new ProductVariant();
        $varSiero->product_id = $siero->id;
        $varSiero->sku = 'ANUA-AZELAIC-SERUM';
        $varSiero->price = '26.00';
        $varSiero->stock_quantity = 30;
        $varSiero->attributes = ['volume' => '30ml'];
        $varSiero->img_path = 'imgSkincare/sieroCorpoAnua.png';
        $varSiero->save();


        // --- PRODOTTO 9: Tonico The Ordinary ---
        $tonico = new Product();
        $tonico->category_id = $skincareCategory->id;
        $tonico->name = 'Glycolic Acid 7% Exfoliating Toner';
        $tonico->slug = 'the-ordinary-glycolic-acid-toner';
        $tonico->description = 'Tonico esfoliante quotidiano con acido glicolico 7% per migliorare la luminosità e la grana della pelle.';
        $tonico->brand = 'The Ordinary';
        $tonico->img_path = 'imgSkincare/tonicoTheOrdinary.png';
        $tonico->is_active = true;
        $tonico->save();

        $varTonico = new ProductVariant();
        $varTonico->product_id = $tonico->id;
        $varTonico->sku = 'TO-GLYCOLIC-TONER';
        $varTonico->price = '14.50';
        $varTonico->stock_quantity = 50;
        $varTonico->attributes = ['volume' => '240ml'];
        $varTonico->img_path = 'imgSkincare/tonicoTheOrdinary.png';
        $varTonico->save();
    }
}