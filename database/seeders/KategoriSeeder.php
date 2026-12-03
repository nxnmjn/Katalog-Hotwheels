<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori =  [
            //Sport Car / Supercar
            [
                'nama_kategori' => 'Sport Car / Supercar',
                'deskripsi' => 'Koleksi dicast mobil balap seperti Ferrari, Porsche dan Lamborghini',
            ],
            //JDM / Classic Car
            [
                'nama_kategori' => 'JDM / Classic Car',
                'deskripsi' => 'Koleksi dicast mobil JDM(mobil jepang) dan Classic Car(Retro) seperti Nissan skyline, Mazda RX7 atau Honda nsx',
            ],
            //Motorcycle
            [
                'nama_kategori' => 'Motorcycle',
                'deskripsi' => 'Koleksi dicast kategori motor seperti ducati atau vespa',
            ],
            //Truck / kendaraan besar
            [
                'nama_kategori' => 'Truck / Big Vehicle',
                'deskripsi' => 'Koleksi dicast kendaraan kendaraan besar atau truck seprti mobil kontainer',
            ],
            //Kendaraan Fantasy
            [
                'nama_kategori' => 'Fantasy',
                'deskripsi' => 'Koleksi dicast kendaraan fantasy yang tidak ada didunia nyata',
            ],
        ];

        foreach ($kategori as $item){
            Kategori::firstOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                ['deskripsi' => $item['deskripsi']]
            );
        }
    }
}
