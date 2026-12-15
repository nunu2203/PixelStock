<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder{
    public function run():void
    {
        foreach (['Lactics','Fruita','Verdura','Snacks','Embutit'] as $categoria){
            Categoria::create(['categoria'=>$categoria]);
        }
    }

}
