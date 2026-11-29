<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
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

        //////////////////////////
        $makeup = new Category();
        $makeup->name = 'Makeup';
        $makeup->slug = 'makeup';
        $makeup->parent_id = null;
        $makeup->save();
        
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