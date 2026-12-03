<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class MakeupSeeder extends Seeder
{
    public function run(): void
    {
        // Recuperiamo la categoria Makeup dal database
        $makeupCategory = Category::where('slug', 'makeup')->first();

        // --- BLUSH YVES SAINT LAURENT ---

        $blushYslConfigs = [
            ['name' => 'YSL Make Me Blush - N.06', 'slug' => 'ysl-make-me-blush-06', 'file' => 'BlushYSLn06.png', 'sku' => 'YSL-BLUSH-06', 'shade' => 'N. 06'],
            ['name' => 'YSL Make Me Blush - N.37', 'slug' => 'ysl-make-me-blush-37', 'file' => 'BlushYSLn37.png', 'sku' => 'YSL-BLUSH-37', 'shade' => 'N. 37'],
            ['name' => 'YSL Make Me Blush - N.42', 'slug' => 'ysl-make-me-blush-42', 'file' => 'BlushYSLn42.png', 'sku' => 'YSL-BLUSH-42', 'shade' => 'N. 42'],
            ['name' => 'YSL Make Me Blush - N.44', 'slug' => 'ysl-make-me-blush-44', 'file' => 'BlushYSLn44.png', 'sku' => 'YSL-BLUSH-44', 'shade' => 'N. 44'],
            ['name' => 'YSL Make Me Blush - N.54', 'slug' => 'ysl-make-me-blush-54', 'file' => 'BlushYSLn54.png', 'sku' => 'YSL-BLUSH-54', 'shade' => 'N. 54'],
            ['name' => 'YSL Make Me Blush - N.87', 'slug' => 'ysl-make-me-blush-87', 'file' => 'BlushYSLn87.png', 'sku' => 'YSL-BLUSH-87', 'shade' => 'N. 87'],
            ['name' => 'YSL Make Me Blush - N.93', 'slug' => 'ysl-make-me-blush-93', 'file' => 'BlushYSn93.png', 'sku' => 'YSL-BLUSH-93', 'shade' => 'N. 93'],
        ];

        foreach ($blushYslConfigs as $config) {
            $product = new Product();
            $product->category_id = $makeupCategory->id;
            $product->name = $config['name'];
            $product->slug = $config['slug'];
            $product->description = 'Blush liquido a lunga tenuta con finitura radiosa e naturale di Yves Saint Laurent.';
            $product->brand = 'Yves Saint Laurent';
            $product->img_path = 'imgMakeup/' . $config['file'];
            $product->is_active = true;
            $product->save();

            $variant = new ProductVariant();
            $variant->product_id = $product->id;
            $variant->sku = $config['sku'];
            $variant->price = '45.00';
            $variant->stock_quantity = 25;
            $variant->attributes = ['colore' => $config['shade']];
            $variant->img_path = 'imgMakeup/' . $config['file'];
            $variant->save();
        }


        // --- CIPRIE HUDA BEAUTY ---

        $cipriaHudaConfigs = [
            ['name' => 'Easy Bake Powder - Banana Bread', 'slug' => 'huda-easy-bake-banana-bread', 'file' => 'CipriaHudaBananaBread.png', 'sku' => 'HUDA-POWDER-BB', 'shade' => 'Banana Bread'],
            ['name' => 'Easy Bake Powder - Blondie', 'slug' => 'huda-easy-bake-blondie', 'file' => 'CipriaHudaBlondie.png', 'sku' => 'HUDA-POWDER-BLOND', 'shade' => 'Blondie'],
            ['name' => 'Easy Bake Powder - Cherry Blossom Cake', 'slug' => 'huda-easy-bake-cherry-blossom', 'file' => 'CipriaHudaCherryBlossomCake.png', 'sku' => 'HUDA-POWDER-CBC', 'shade' => 'Cherry Blossom Cake'],
            ['name' => 'Easy Bake Powder - Kunafa', 'slug' => 'huda-easy-bake-kunafa', 'file' => 'CipriaHudaKunafa.png', 'sku' => 'HUDA-POWDER-KUNAFA', 'shade' => 'Kunafa'],
            ['name' => 'Easy Bake Powder - Matcha Cupcake', 'slug' => 'huda-easy-bake-matcha-cupcake', 'file' => 'CipriaHudaMatchaCupcake.png', 'sku' => 'HUDA-POWDER-MC', 'shade' => 'Matcha Cupcake'],
            ['name' => 'Easy Bake Powder - Matcha Milk Cake', 'slug' => 'huda-easy-bake-matcha-milk-cake', 'file' => 'CipriaHudaMatchaMilkCake.png', 'sku' => 'HUDA-POWDER-MMC', 'shade' => 'Matcha Milk Cake'],
            ['name' => 'Easy Bake Powder - Pound Cake', 'slug' => 'huda-easy-bake-pound-cake', 'file' => 'CipriaHudaPoundCake.png', 'sku' => 'HUDA-POWDER-PC', 'shade' => 'Pound Cake'],
        ];

        foreach ($cipriaHudaConfigs as $config) {
            $product = new Product();
            $product->category_id = $makeupCategory->id;
            $product->name = $config['name'];
            $product->slug = $config['slug'];
            $product->description = 'Cipria in polvere libera ultra-fine per fissare il trucco e opacizzare l’incarnato.';
            $product->brand = 'Huda Beauty';
            $product->img_path = 'imgMakeup/' . $config['file'];
            $product->is_active = true;
            $product->save();

            $variant = new ProductVariant();
            $variant->product_id = $product->id;
            $variant->sku = $config['sku'];
            $variant->price = '42.00';
            $variant->stock_quantity = 35;
            $variant->attributes = ['colore' => $config['shade']];
            $variant->img_path = 'imgMakeup/' . $config['file'];
            $variant->save();
        }


        // --- SPRAY FISSANTE CHARLOTTE TILBURY ---
        $charlotte = new Product();
        $charlotte->category_id = $makeupCategory->id;
        $charlotte->name = 'Airbrush Flawless Setting Spray Matte';
        $charlotte->slug = 'charlotte-airbrush-setting-spray-matte';
        $charlotte->description = 'Spray fissante e opacizzante a lunga tenuta per un effetto levigato e perfetto.';
        $charlotte->brand = 'Charlotte Tilbury';
        $charlotte->img_path = 'imgMakeup/FissanteCharlotte.png';
        $charlotte->is_active = true;
        $charlotte->save();

        $varCharlotte = new ProductVariant();
        $varCharlotte->product_id = $charlotte->id;
        $varCharlotte->sku = 'CT-SPRAY-MATTE';
        $varCharlotte->price = '36.00';
        $varCharlotte->stock_quantity = 40;
        $varCharlotte->attributes = ['volume' => '100ml'];
        $varCharlotte->img_path = 'imgMakeup/FissanteCharlotte.png';
        $varCharlotte->save();


        // --- ROSSETTI AUDRER BEAUTY ---

        $audrerConfigs = [
            ['name' => 'Audrer Lipstick - N.01', 'slug' => 'audrer-lipstick-01', 'file' => 'rossettoAudrer01.png', 'sku' => 'AUDRER-LIP-01', 'shade' => 'N. 01'],
            ['name' => 'Audrer Lipstick - N.02', 'slug' => 'audrer-lipstick-02', 'file' => 'rossettoAudrer02.png', 'sku' => 'AUDRER-LIP-02', 'shade' => 'N. 02'],
            ['name' => 'Audrer Lipstick - N.03', 'slug' => 'audrer-lipstick-03', 'file' => 'rossettoAudrer03.png', 'sku' => 'AUDRER-LIP-03', 'shade' => 'N. 03'],
            ['name' => 'Audrer Lipstick - N.04', 'slug' => 'audrer-lipstick-04', 'file' => 'rossettoAudrer04.png', 'sku' => 'AUDRER-LIP-04', 'shade' => 'N. 04'],
            ['name' => 'Audrer Lipstick - N.05', 'slug' => 'audrer-lipstick-05', 'file' => 'rossettoAudrer05.png', 'sku' => 'AUDRER-LIP-05', 'shade' => 'N. 05'],
            ['name' => 'Audrer Lipstick - N.06', 'slug' => 'audrer-lipstick-06', 'file' => 'rossettoAudrer06.png', 'sku' => 'AUDRER-LIP-06', 'shade' => 'N. 06'],
            ['name' => 'Audrer Lipstick - N.07', 'slug' => 'audrer-lipstick-07', 'file' => 'rossettoAudrer07.png', 'sku' => 'AUDRER-LIP-07', 'shade' => 'N. 07'],
        ];

        foreach ($audrerConfigs as $config) {
            $product = new Product();
            $product->category_id = $makeupCategory->id;
            $product->name = $config['name'];
            $product->slug = $config['slug'];
            $product->description = 'Rossetto cremoso e confortevole dal colore intenso e definizione impeccabile.';
            $product->brand = 'Audrer Beauty';
            $product->img_path = 'imgMakeup/' . $config['file'];
            $product->is_active = true;
            $product->save();

            $variant = new ProductVariant();
            $variant->product_id = $product->id;
            $variant->sku = $config['sku'];
            $variant->price = '28.00';
            $variant->stock_quantity = 30;
            $variant->attributes = ['colore' => $config['shade']];
            $variant->img_path = 'imgMakeup/' . $config['file'];
            $variant->save();
        }


        // --- ROSSETTI NABLA ---

        $nablaConfigs = [
            ['name' => 'Nabla Sublime Lipstick - Ardor', 'slug' => 'nabla-sublime-ardor', 'file' => 'rossettoNablaArdor.png', 'sku' => 'NABLA-LIP-ARDOR', 'shade' => 'Ardor'],
            ['name' => 'Nabla Sublime Lipstick - Dea', 'slug' => 'nabla-sublime-dea', 'file' => 'rossettoNablaDea.png', 'sku' => 'NABLA-LIP-DEA', 'shade' => 'Dea'],
            ['name' => 'Nabla Sublime Lipstick - Libido', 'slug' => 'nabla-sublime-libido', 'file' => 'rossettoNablaLibido.png', 'sku' => 'NABLA-LIP-LIBIDO', 'shade' => 'Libido'],
            ['name' => 'Nabla Sublime Lipstick - Lunar', 'slug' => 'nabla-sublime-lunar', 'file' => 'rossettoNablaLunar.png', 'sku' => 'NABLA-LIP-LUNAR', 'shade' => 'Lunar'],
            ['name' => 'Nabla Sublime Lipstick - Luz', 'slug' => 'nabla-sublime-luz', 'file' => 'rossettoNablaLuz.png', 'sku' => 'NABLA-LIP-LUZ', 'shade' => 'Luz'],
            ['name' => 'Nabla Sublime Lipstick - Solstice', 'slug' => 'nabla-sublime-solstice', 'file' => 'rossettoNablaSolstice.png', 'sku' => 'NABLA-LIP-SOLSTICE', 'shade' => 'Solstice'],
            ['name' => 'Nabla Sublime Lipstick - Sublime', 'slug' => 'nabla-sublime-sublime', 'file' => 'rossettoNablaSublime.png', 'sku' => 'NABLA-LIP-SUBLIME', 'shade' => 'Sublime'],
        ];

        foreach ($nablaConfigs as $config) {
            $product = new Product();
            $product->category_id = $makeupCategory->id;
            $product->name = $config['name'];
            $product->slug = $config['slug'];
            $product->description = 'Rossetto luminoso dal finish elegante e idratante firmato Nabla.';
            $product->brand = 'Nabla';
            $product->img_path = 'imgMakeup/' . $config['file'];
            $product->is_active = true;
            $product->save();

            $variant = new ProductVariant();
            $variant->product_id = $product->id;
            $variant->sku = $config['sku'];
            $variant->price = '25.00';
            $variant->stock_quantity = 30;
            $variant->attributes = ['colore' => $config['shade']];
            $variant->img_path = 'imgMakeup/' . $config['file'];
            $variant->save();
        }
    }
}