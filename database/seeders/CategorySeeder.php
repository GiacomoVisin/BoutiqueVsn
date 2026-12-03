<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        /////////////////////////////////////

        $skincare = new Category();
        $skincare->name = 'Skincare';
        $skincare->slug = 'skincare';
        $skincare->parent_id = null;
        $skincare->save();

        $haircare = new Category();
        $haircare->name = 'Haircare';
        $haircare->slug = 'haircare';
        $haircare->parent_id = null;
        $haircare->save();

        $profumi = new Category();
        $profumi->name = 'Profumi';
        $profumi->slug = 'profumi';
        $profumi->parent_id = null;
        $profumi->save();

        $makeup = new Category();
        $makeup->name = 'Makeup';
        $makeup->slug = 'makeup';
        $makeup->parent_id = null;
        $makeup->save();

        ////////////////////////////////////


        $Detergenti = new Category();
        $Detergenti->name = 'Detergenti';
        $Detergenti->slug = 'detergenti';
        $Detergenti->parent_id = $skincare->id;
        $Detergenti->save();

        $Scrub = new Category();
        $Scrub->name = 'Scrub';
        $Scrub->slug = 'scrub';
        $Scrub->parent_id = $skincare->id;
        $Scrub->save();

        $Tonici = new Category();
        $Tonici->name = 'Tonici';
        $Tonici->slug = 'tonici';
        $Tonici->parent_id = $skincare->id;
        $Tonici->save();

        $Sieri_viso = new Category();
        $Sieri_viso->name = 'Sieri_viso';
        $Sieri_viso->slug = 'sieri_viso';
        $Sieri_viso->parent_id = $skincare->id;
        $Sieri_viso->save();

        $Patch = new Category();
        $Patch->name = 'Patch';
        $Patch->slug = 'patch';
        $Patch->parent_id = $skincare->id;
        $Patch->save();

        $Oli_viso = new Category();
        $Oli_viso->name = 'Oli_viso';
        $Oli_viso->slug = 'oli_viso';
        $Oli_viso->parent_id = $skincare->id;
        $Oli_viso->save();

        $Maschere = new Category();
        $Maschere->name = 'Maschere';
        $Maschere->slug = 'maschere';
        $Maschere->parent_id = $skincare->id;
        $Maschere->save();

        $Creme_solari = new Category();
        $Creme_solari->name = 'Creme_solari';
        $Creme_solari->slug = 'creme_solari';
        $Creme_solari->parent_id = $skincare->id;
        $Creme_solari->save();

        $Balsami_labbra = new Category();
        $Balsami_labbra->name = 'Balsami_labbra';
        $Balsami_labbra->slug = 'balsami_labbra';
        $Balsami_labbra->parent_id = $skincare->id;
        $Balsami_labbra->save();

        $Kit_da_viaggio = new Category();
        $Kit_da_viaggio->name = 'Kit_da_viaggio';
        $Kit_da_viaggio->slug = 'kit_da_viaggio';
        $Kit_da_viaggio->parent_id = $skincare->id;
        $Kit_da_viaggio->save();

        ///////////////////////////

        $Oli_pre_lavaggio = new Category();
        $Oli_pre_lavaggio->name = 'Oli_pre_lavaggio';
        $Oli_pre_lavaggio->slug = 'oli_pre_lavaggio';
        $Oli_pre_lavaggio->parent_id = $haircare->id;
        $Oli_pre_lavaggio->save();

        $Scrub_capelli = new Category();
        $Scrub_capelli->name = 'Scrub_capelli';
        $Scrub_capelli->slug = 'scrub_capelli';
        $Scrub_capelli->parent_id = $haircare->id;
        $Scrub_capelli->save();

        $Shampoo = new Category();
        $Shampoo->name = 'Shampoo';
        $Shampoo->slug = 'shampoo';
        $Shampoo->parent_id = $haircare->id;
        $Shampoo->save();

        $Balsami = new Category();
        $Balsami->name = 'Balsami';
        $Balsami->slug = 'balsami';
        $Balsami->parent_id = $haircare->id;
        $Balsami->save();

        $Sieri = new Category();
        $Sieri->name = 'Sieri';
        $Sieri->slug = 'sieri';
        $Sieri->parent_id = $haircare->id;
        $Sieri->save();

        $TermoProtettori = new Category();
        $TermoProtettori->name = 'TermoProtettori';
        $TermoProtettori->slug = 'termoprotettori';
        $TermoProtettori->parent_id = $haircare->id;
        $TermoProtettori->save();

        //////////////////////////

        $Extrait_de_parfum = new Category();
        $Extrait_de_parfum->name = 'Extrait_de_parfum';
        $Extrait_de_parfum->slug = 'extrait_de_parfum';
        $Extrait_de_parfum->parent_id = $profumi->id;
        $Extrait_de_parfum->save();

        $Eau_de_toilette = new Category();
        $Eau_de_toilette->name = 'Eau_de_toilette';
        $Eau_de_toilette->slug = 'eau_de_toilette';
        $Eau_de_toilette->parent_id = $profumi->id;
        $Eau_de_toilette->save();

        $Eau_de_parfum = new Category();
        $Eau_de_parfum->name = 'Eau_de_parfum';
        $Eau_de_parfum->slug = 'eau_de_parfum';
        $Eau_de_parfum->parent_id = $profumi->id;
        $Eau_de_parfum->save();

        $Acque_profumate = new Category();
        $Acque_profumate->name = 'Acque_profumate';
        $Acque_profumate->slug = 'acque_profumate';
        $Acque_profumate->parent_id = $profumi->id;
        $Acque_profumate->save();

        //////////////////////////

        $rossetti = new Category();
        $rossetti->name = 'Primer';
        $rossetti->slug = 'primer';
        $rossetti->parent_id = $makeup->id;
        $rossetti->save();

        $fondotinta = new Category();
        $fondotinta->name = 'Fondotinta';
        $fondotinta->slug = 'fondotinta';
        $fondotinta->parent_id = $makeup->id;
        $fondotinta->save();

        $fondotinta = new Category();
        $fondotinta->name = 'Correttore';
        $fondotinta->slug = 'correttore';
        $fondotinta->parent_id = $makeup->id;
        $fondotinta->save();

        $fondotinta = new Category();
        $fondotinta->name = 'Cipria';
        $fondotinta->slug = 'cipria';
        $fondotinta->parent_id = $makeup->id;
        $fondotinta->save();

        $fondotinta = new Category();
        $fondotinta->name = 'Eyeliner';
        $fondotinta->slug = 'eyeliner';
        $fondotinta->parent_id = $makeup->id;
        $fondotinta->save();

        $fondotinta = new Category();
        $fondotinta->name = 'Matita';
        $fondotinta->slug = 'matita';
        $fondotinta->parent_id = $makeup->id;
        $fondotinta->save();

        $fondotinta = new Category();
        $fondotinta->name = 'Ombretto';
        $fondotinta->slug = 'ombretto';
        $fondotinta->parent_id = $makeup->id;
        $fondotinta->save();



    }
}