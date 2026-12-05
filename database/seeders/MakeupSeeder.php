<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;

class MakeupSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('slug', 'makeup')->first();
        $basePath = 'imgMakeup/';

        // ==========================================
        // 1. CIPRIA HUDA BEAUTY (7 VARIANTI)
        // ==========================================
        $cipriaHuda = new Product();
        $cipriaHuda->category_id = $category->id;
        $cipriaHuda->name = 'Easy Bake Setting Powder';
        $cipriaHuda->slug = 'huda-beauty-easy-bake-setting-powder';
        $cipriaHuda->brand = 'Huda Beauty';
        $cipriaHuda->description = 'Cipria viso compatta e levigante dal finish mat naturale, ideale per fissare il make-up a lungo e minimizzare l\'effetto lucido.';
        $cipriaHuda->img_path = $basePath . 'CipriaHudaCherryBlossomCake.png';
        $cipriaHuda->is_active = true;
        $cipriaHuda->save();

        $variantiCipria = [
            ['sku' => 'HB-CIP-CBC', 'shade' => 'Cherry Blossom Cake', 'prezzo' => 38.00, 'stock' => 15, 'img' => 'CipriaHudaCherryBlossomCake.png'],
            ['sku' => 'HB-CIP-BNB', 'shade' => 'Banana Bread', 'prezzo' => 38.00, 'stock' => 20, 'img' => 'CipriaHudaBananaBread.png'],
            ['sku' => 'HB-CIP-BLD', 'shade' => 'Blondie', 'prezzo' => 38.00, 'stock' => 12, 'img' => 'CipriaHudaBlondie.png'],
            ['sku' => 'HB-CIP-KNF', 'shade' => 'Kunafa', 'prezzo' => 38.00, 'stock' => 10, 'img' => 'CipriaHudaKunafa.png'],
            ['sku' => 'HB-CIP-MCC', 'shade' => 'Matcha Cupcake', 'prezzo' => 38.00, 'stock' => 9, 'img' => 'CipriaHudaMatchaCupcake.png'],
            ['sku' => 'HB-CIP-MMC', 'shade' => 'Matcha Milk Cake', 'prezzo' => 38.00, 'stock' => 14, 'img' => 'CipriaHudaMatchaMilkCake.png'],
            ['sku' => 'HB-CIP-PNC', 'shade' => 'Pound Cake', 'prezzo' => 38.00, 'stock' => 18, 'img' => 'CipriaHudaPoundCake.png'],
        ];

        foreach ($variantiCipria as $item) {
            $var = new ProductVariant();
            $var->product_id = $cipriaHuda->id;
            $var->sku = $item['sku'];
            $var->price = $item['prezzo'];
            $var->stock_quantity = $item['stock'];
            $var->attributes = ['tonalita' => $item['shade']];
            $var->img_path = $basePath . $item['img'];
            $var->save();
        }

        // ==========================================
        // 2. BLUSH YSL MAKE ME BLUSH (7 VARIANTI)
        // ==========================================
        $blushYsl = new Product();
        $blushYsl->category_id = $category->id;
        $blushYsl->name = 'Make Me Blush Powder';
        $blushYsl->slug = 'ysl-make-me-blush-powder';
        $blushYsl->brand = 'Yves Saint Laurent';
        $blushYsl->description = 'Blush in polvere setoso e modulabile dal finish vellutato a lunga tenuta, per ravvivare l\'incarnato con un tocco luminoso.';
        $blushYsl->img_path = $basePath . 'BlushYSLn06.png';
        $blushYsl->is_active = true;
        $blushYsl->save();

        $variantiBlush = [
            ['sku' => 'YSL-BL-06', 'shade' => 'N. 06', 'prezzo' => 49.00, 'stock' => 16, 'img' => 'BlushYSLn06.png'],
            ['sku' => 'YSL-BL-37', 'shade' => 'N. 37', 'prezzo' => 49.00, 'stock' => 11, 'img' => 'BlushYSLn37.png'],
            ['sku' => 'YSL-BL-42', 'shade' => 'N. 42', 'prezzo' => 49.00, 'stock' => 14, 'img' => 'BlushYSLn42.png'],
            ['sku' => 'YSL-BL-44', 'shade' => 'N. 44', 'prezzo' => 49.00, 'stock' => 8, 'img' => 'BlushYSLn44.png'],
            ['sku' => 'YSL-BL-54', 'shade' => 'N. 54', 'prezzo' => 49.00, 'stock' => 13, 'img' => 'BlushYSLn54.png'],
            ['sku' => 'YSL-BL-87', 'shade' => 'N. 87', 'prezzo' => 49.00, 'stock' => 7, 'img' => 'BlushYSLn87.png'],
            ['sku' => 'YSL-BL-93', 'shade' => 'N. 93', 'prezzo' => 49.00, 'stock' => 10, 'img' => 'BlushYSn93.png'],
        ];

        foreach ($variantiBlush as $item) {
            $var = new ProductVariant();
            $var->product_id = $blushYsl->id;
            $var->sku = $item['sku'];
            $var->price = $item['prezzo'];
            $var->stock_quantity = $item['stock'];
            $var->attributes = ['tonalita' => $item['shade']];
            $var->img_path = $basePath . $item['img'];
            $var->save();
        }

        // ==========================================
        // 3. ROSSETTO AUDRER BEAUTY (8 VARIANTI)
        // ==========================================
        $rossettoAudrer = new Product();
        $rossettoAudrer->category_id = $category->id;
        $rossettoAudrer->name = 'Velvet Matte Lipstick';
        $rossettoAudrer->slug = 'audrer-beauty-velvet-matte-lipstick';
        $rossettoAudrer->brand = 'Audrer Beauty';
        $rossettoAudrer->description = 'Rossetto pieno e confortevole dal finish mat vellutato, formulato per donare colore intenso senza seccare le labbra.';
        $rossettoAudrer->img_path = $basePath . 'rossettoAudrer01.png';
        $rossettoAudrer->is_active = true;
        $rossettoAudrer->save();

        $variantiAudrer = [
            ['sku' => 'AUD-LIP-01', 'shade' => '01', 'prezzo' => 27.00, 'stock' => 18, 'img' => 'rossettoAudrer01.png'],
            ['sku' => 'AUD-LIP-02', 'shade' => '02', 'prezzo' => 27.00, 'stock' => 15, 'img' => 'rossettoAudrer02.png'],
            ['sku' => 'AUD-LIP-03', 'shade' => '03', 'prezzo' => 27.00, 'stock' => 12, 'img' => 'rossettoAudrer03.png'],
            ['sku' => 'AUD-LIP-04', 'shade' => '04', 'prezzo' => 27.00, 'stock' => 14, 'img' => 'rossettoAudrer04.png'],
            ['sku' => 'AUD-LIP-05', 'shade' => '05', 'prezzo' => 27.00, 'stock' => 9, 'img' => 'rossettoAudrer05.png'],
            ['sku' => 'AUD-LIP-05-2', 'shade' => '05 Edizione Speciale', 'prezzo' => 27.00, 'stock' => 6, 'img' => 'rossettoAudrer05_2.png'],
            ['sku' => 'AUD-LIP-06', 'shade' => '06', 'prezzo' => 27.00, 'stock' => 11, 'img' => 'rossettoAudrer06.png'],
            ['sku' => 'AUD-LIP-07', 'shade' => '07', 'prezzo' => 27.00, 'stock' => 13, 'img' => 'rossettoAudrer07.png'],
        ];

        foreach ($variantiAudrer as $item) {
            $var = new ProductVariant();
            $var->product_id = $rossettoAudrer->id;
            $var->sku = $item['sku'];
            $var->price = $item['prezzo'];
            $var->stock_quantity = $item['stock'];
            $var->attributes = ['shade' => $item['shade']];
            $var->img_path = $basePath . $item['img'];
            $var->save();
        }

        // ==========================================
        // 4. ROSSETTO NABLA (7 VARIANTI)
        // ==========================================
        $rossettoNabla = new Product();
        $rossettoNabla->category_id = $category->id;
        $rossettoNabla->name = 'Beyond Blurry Lipstick';
        $rossettoNabla->slug = 'nabla-beyond-blurry-lipstick';
        $rossettoNabla->brand = 'NABLA';
        $rossettoNabla->description = 'Rossetto cremoso e levigante dall\'effetto soft-focus che avvolge le labbra con un velo di colore uniforme e confortevole.';
        $rossettoNabla->img_path = $basePath . 'rossettoNablaSublime.png';
        $rossettoNabla->is_active = true;
        $rossettoNabla->save();

        $variantiNabla = [
            ['sku' => 'NAB-LIP-SUB', 'shade' => 'Sublime', 'prezzo' => 24.50, 'stock' => 17, 'img' => 'rossettoNablaSublime.png'],
            ['sku' => 'NAB-LIP-ARD', 'shade' => 'Ardor', 'prezzo' => 24.50, 'stock' => 12, 'img' => 'rossettoNablaArdor.png'],
            ['sku' => 'NAB-LIP-DEA', 'shade' => 'Dea', 'prezzo' => 24.50, 'stock' => 15, 'img' => 'rossettoNablaDea.png'],
            ['sku' => 'NAB-LIP-LIB', 'shade' => 'Libido', 'prezzo' => 24.50, 'stock' => 9, 'img' => 'rossettoNablaLibido.png'],
            ['sku' => 'NAB-LIP-LUN', 'shade' => 'Lunar', 'prezzo' => 24.50, 'stock' => 14, 'img' => 'rossettoNablaLunar.png'],
            ['sku' => 'NAB-LIP-LUZ', 'shade' => 'Luz', 'prezzo' => 24.50, 'stock' => 11, 'img' => 'rossettoNablaLuz.png'],
            ['sku' => 'NAB-LIP-SOL', 'shade' => 'Solstice', 'prezzo' => 24.50, 'stock' => 8, 'img' => 'rossettoNablaSolstice.png'],
        ];

        foreach ($variantiNabla as $item) {
            $var = new ProductVariant();
            $var->product_id = $rossettoNabla->id;
            $var->sku = $item['sku'];
            $var->price = $item['prezzo'];
            $var->stock_quantity = $item['stock'];
            $var->attributes = ['shade' => $item['shade']];
            $var->img_path = $basePath . $item['img'];
            $var->save();
        }

        // ==========================================
        // 5. SPRAY FISSANTE CHARLOTTE TILBURY (1 VARIANTE)
        // ==========================================
        $fissanteCharlotte = new Product();
        $fissanteCharlotte->category_id = $category->id;
        $fissanteCharlotte->name = 'Airbrush Flawless Setting Spray Matte Blur';
        $fissanteCharlotte->slug = 'charlotte-tilbury-airbrush-flawless-setting-spray-matte-blur';
        $fissanteCharlotte->brand = 'Charlotte Tilbury';
        $fissanteCharlotte->description = 'Spray fissante opacizzante ad effetto levigante che fissa il trucco a lungo e riduce visibilmente l\'effetto lucido durante la giornata.';
        $fissanteCharlotte->img_path = $basePath . 'FissanteCharlotte.png';
        $fissanteCharlotte->is_active = true;
        $fissanteCharlotte->save();

        $varFissante = new ProductVariant();
        $varFissante->product_id = $fissanteCharlotte->id;
        $varFissante->sku = 'CT-SET-MAT';
        $varFissante->price = 38.00;
        $varFissante->stock_quantity = 20;
        $varFissante->attributes = ['finish' => 'Matte Blur'];
        $varFissante->img_path = $basePath . 'FissanteCharlotte.png';
        $varFissante->save();
    }
}