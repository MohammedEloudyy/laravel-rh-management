<?php

namespace Database\Seeders;

use App\Models\Annonce;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnonceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Annonce::create([
            'titre'=>'Vente maison R+2',
            'description'=>'Maison en vente',
            'type'=>'Maison',
            'ville'=>'Fès',
            'superficie'=>120,
            'neuf'=>1,
            'prix'=>1800000
            ]);
    }
}
