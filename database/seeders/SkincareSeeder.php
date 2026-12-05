<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class SkincareSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'skincare')->first();
        $basePath = 'imgSkincare/';

        // ==========================================
        // 1. SEPHORA - MOISTURIZING LIP BALM
        // ==========================================
        $balsamoLabbra = new Product();
        $balsamoLabbra->category_id = $category->id;
        $balsamoLabbra->name = 'Moisturizing Lip Balm';
        $balsamoLabbra->slug = 'sephora-moisturizing-lip-balm';
        $balsamoLabbra->brand = 'Sephora Collection';
        $balsamoLabbra->description = 'Balsamo labbra idratante con estratto di ciliegia per nutrire le labbra e lasciarle morbide e protette.';
        $balsamoLabbra->img_path = $basePath . 'balsamoLabbra.png';
        $balsamoLabbra->is_active = true;
        $balsamoLabbra->save();

        $varBalsamoLabbra = new ProductVariant();
        $varBalsamoLabbra->product_id = $balsamoLabbra->id;
        $varBalsamoLabbra->sku = 'SEP-LIP-CHR';
        $varBalsamoLabbra->price = 8.90;
        $varBalsamoLabbra->stock_quantity = 25;
        $varBalsamoLabbra->attributes = ['estratto' => 'Cherry Extract', 'formato' => '3.5 g'];
        $varBalsamoLabbra->img_path = $basePath . 'balsamoLabbra.png';
        $varBalsamoLabbra->save();

        // ==========================================
        // 2. BEAUTY OF JOSEON - RELIEF SUN AQUA-FRESH
        // ==========================================
        $cremaSolareJoseon = new Product();
        $cremaSolareJoseon->category_id = $category->id;
        $cremaSolareJoseon->name = 'Relief Sun Aqua-fresh Rice + B5 SPF50 PA++++';
        $cremaSolareJoseon->slug = 'beauty-of-joseon-relief-sun-aqua-fresh';
        $cremaSolareJoseon->brand = 'Beauty of Joseon';
        $cremaSolareJoseon->description = 'Crema solare leggera a rapido assorbimento con riso e vitamina B5, protezione SPF50 PA++++ senza residui bianchi.';
        $cremaSolareJoseon->img_path = $basePath . 'cremaSolareJoseon.png';
        $cremaSolareJoseon->is_active = true;
        $cremaSolareJoseon->save();

        $varSolareJoseon = new ProductVariant();
        $varSolareJoseon->product_id = $cremaSolareJoseon->id;
        $varSolareJoseon->sku = 'BOJ-SUN-AF50';
        $varSolareJoseon->price = 19.50;
        $varSolareJoseon->stock_quantity = 20;
        $varSolareJoseon->attributes = ['protezione' => 'SPF50 PA++++', 'formula' => 'Rice + B5'];
        $varSolareJoseon->img_path = $basePath . 'cremaSolareJoseon.png';
        $varSolareJoseon->save();

        // ==========================================
        // 3. SEPHORA - EXPRESS WATERPROOF MAKEUP REMOVER
        // ==========================================
        $detergenteStruccante = new Product();
        $detergenteStruccante->category_id = $category->id;
        $detergenteStruccante->name = 'Express Waterproof Makeup Remover';
        $detergenteStruccante->slug = 'sephora-express-waterproof-makeup-remover';
        $detergenteStruccante->brand = 'Sephora Collection';
        $detergenteStruccante->description = 'Struccante bifasico express con estratto di fiordaliso, efficace anche sul trucco waterproof e adatto agli occhi sensibili.';
        $detergenteStruccante->img_path = $basePath . 'detergenteStruccante.png';
        $detergenteStruccante->is_active = true;
        $detergenteStruccante->save();

        $varStruccante = new ProductVariant();
        $varStruccante->product_id = $detergenteStruccante->id;
        $varStruccante->sku = 'SEP-REM-50';
        $varStruccante->price = 11.90;
        $varStruccante->stock_quantity = 22;
        $varStruccante->attributes = ['formato' => '50 ml', 'attivo' => 'Cornflower Extract'];
        $varStruccante->img_path = $basePath . 'detergenteStruccante.png';
        $varStruccante->save();

        // ==========================================
        // 4. SOL DE JANEIRO - BRAZILIAN BUM BUM JET SET
        // ==========================================
        $kitViaggioSol = new Product();
        $kitViaggioSol->category_id = $category->id;
        $kitViaggioSol->name = 'Brazilian Bum Bum Jet Set';
        $kitViaggioSol->slug = 'sol-de-janeiro-brazilian-bum-bum-jet-set';
        $kitViaggioSol->brand = 'Sol de Janeiro';
        $kitViaggioSol->description = 'Cofanetto viaggio con crema corpo Brazilian Bum Bum Cream, bruma profumata Cheirosa 62 e bagnodoccia idratante.';
        $kitViaggioSol->img_path = $basePath . 'kitViaggioSolDeJaneiro.png';
        $kitViaggioSol->is_active = true;
        $kitViaggioSol->save();

        $varKitSol = new ProductVariant();
        $varKitSol->product_id = $kitViaggioSol->id;
        $varKitSol->sku = 'SDJ-SET-JET';
        $varKitSol->price = 34.00;
        $varKitSol->stock_quantity = 12;
        $varKitSol->attributes = ['tipologia' => 'Travel Set', 'fragranza' => 'Cheirosa 62'];
        $varKitSol->img_path = $basePath . 'kitViaggioSolDeJaneiro.png';
        $varKitSol->save();

        // ==========================================
        // 5. ERBORIAN - CENTELLA CLEANSING OIL
        // ==========================================
        $olioVisoErborian = new Product();
        $olioVisoErborian->category_id = $category->id;
        $olioVisoErborian->name = 'Centella Cleansing Oil';
        $olioVisoErborian->slug = 'erborian-centella-cleansing-oil';
        $olioVisoErborian->brand = 'Erborian';
        $olioVisoErborian->description = 'Olio detergente struccante lenitivo con centella asiatica che scioglie trucco e impurità lasciando la pelle elastica e confortevole.';
        $olioVisoErborian->img_path = $basePath . 'oliovisoErborian.png';
        $olioVisoErborian->is_active = true;
        $olioVisoErborian->save();

        $varOlioErborian = new ProductVariant();
        $varOlioErborian->product_id = $olioVisoErborian->id;
        $varOlioErborian->sku = 'ERB-CLN-180';
        $varOlioErborian->price = 29.00;
        $varOlioErborian->stock_quantity = 16;
        $varOlioErborian->attributes = ['formato' => '180 ml', 'attivo' => 'Centella Asiatica'];
        $varOlioErborian->img_path = $basePath . 'oliovisoErborian.png';
        $varOlioErborian->save();

        // ==========================================
        // 6. YEPODA - THE DEPUFF EYESPRESSO EYE PATCHES
        // ==========================================
        $patchOcchi = new Product();
        $patchOcchi->category_id = $category->id;
        $patchOcchi->name = 'The Depuff Eyespresso Eye Patches';
        $patchOcchi->slug = 'yepoda-the-depuff-eyespresso-eye-patches';
        $patchOcchi->brand = 'Yepoda';
        $patchOcchi->description = 'Patch contorno occhi defaticanti con caffeina e tè verde per rinfrescare lo sguardo e ridurre i segni di stanchezza.';
        $patchOcchi->img_path = $basePath . 'patch.png';
        $patchOcchi->is_active = true;
        $patchOcchi->save();

        $varPatch = new ProductVariant();
        $varPatch->product_id = $patchOcchi->id;
        $varPatch->sku = 'YEP-EYE-ESP';
        $varPatch->price = 24.90;
        $varPatch->stock_quantity = 19;
        $varPatch->attributes = ['attivi' => 'Caffeine + Green Tea'];
        $varPatch->img_path = $basePath . 'patch.png';
        $varPatch->save();

        // ==========================================
        // 7. RITUALS - THE RITUAL OF YOZAKURA PINK SUGAR SCRUB
        // ==========================================
        $scrubRituals = new Product();
        $scrubRituals->category_id = $category->id;
        $scrubRituals->name = 'The Ritual of Yozakura Pink Sugar Scrub';
        $scrubRituals->slug = 'rituals-yozakura-pink-sugar-scrub';
        $scrubRituals->brand = 'Rituals';
        $scrubRituals->description = 'Scrub corpo esfoliante allo zucchero con riso nero e ciliegia Yoshino per levigare la pelle e lasciarla profumata.';
        $scrubRituals->img_path = $basePath . 'scrubRituals.png';
        $scrubRituals->is_active = true;
        $scrubRituals->save();

        $varScrubRituals = new ProductVariant();
        $varScrubRituals->product_id = $scrubRituals->id;
        $varScrubRituals->sku = 'RIT-YOZ-SCR';
        $varScrubRituals->price = 22.90;
        $varScrubRituals->stock_quantity = 14;
        $varScrubRituals->attributes = ['note' => 'Black Rice & Yoshino Cherry'];
        $varScrubRituals->img_path = $basePath . 'scrubRituals.png';
        $varScrubRituals->save();

        // ==========================================
        // 8. ANUA - AZELAIC ACID 10+ HYALURON SERUM
        // ==========================================
        $sieroAnua = new Product();
        $sieroAnua->category_id = $category->id;
        $sieroAnua->name = 'Azelaic Acid 10+ Hyaluron Redness Soothing Serum';
        $sieroAnua->slug = 'anua-azelaic-acid-10-hyaluron-serum';
        $sieroAnua->brand = 'Anua';
        $sieroAnua->description = 'Siero lenitivo con acido azelaico e acido ialuronico per calmare i rossori, idratare e uniformare la texture cutanea.';
        $sieroAnua->img_path = $basePath . 'sieroCorpoAnua.png';
        $sieroAnua->is_active = true;
        $sieroAnua->save();

        $varSieroAnua = new ProductVariant();
        $varSieroAnua->product_id = $sieroAnua->id;
        $varSieroAnua->sku = 'ANU-AZL-30';
        $varSieroAnua->price = 21.00;
        $varSieroAnua->stock_quantity = 17;
        $varSieroAnua->attributes = ['formato' => '30 ml', 'attivi' => 'Azelaic Acid 10% + Hyaluron'];
        $varSieroAnua->img_path = $basePath . 'sieroCorpoAnua.png';
        $varSieroAnua->save();

        // ==========================================
        // 9. THE ORDINARY - GLYCOLIC ACID 7% EXFOLIATING TONER
        // ==========================================
        $tonicoOrdinary = new Product();
        $tonicoOrdinary->category_id = $category->id;
        $tonicoOrdinary->name = 'Glycolic Acid 7% Exfoliating Toner';
        $tonicoOrdinary->slug = 'the-ordinary-glycolic-acid-7-exfoliating-toner';
        $tonicoOrdinary->brand = 'The Ordinary';
        $tonicoOrdinary->description = 'Tonico esfoliante quotidiano con acido glicolico al 7% per migliorare la luminosità, il tono e la grana della pelle.';
        $tonicoOrdinary->img_path = $basePath . 'tonicoTheOrdinary.png';
        $tonicoOrdinary->is_active = true;
        $tonicoOrdinary->save();

        $varTonicoOrdinary = new ProductVariant();
        $varTonicoOrdinary->product_id = $tonicoOrdinary->id;
        $varTonicoOrdinary->sku = 'ORD-GLY-7';
        $varTonicoOrdinary->price = 13.50;
        $varTonicoOrdinary->stock_quantity = 23;
        $varTonicoOrdinary->attributes = ['attivo' => 'Glycolic Acid 7%'];
        $varTonicoOrdinary->img_path = $basePath . 'tonicoTheOrdinary.png';
        $varTonicoOrdinary->save();
    }
}