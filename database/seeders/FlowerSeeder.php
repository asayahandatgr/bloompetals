<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Flower;

class FlowerSeeder extends Seeder
{
    public function run(): void
    {
        $flowers = [
            // [
            //     'category_id' => 1, // Buket
            //     'name' => 'Mawar',
            //     'description' => 'Bunga mawar merah segar, cocok untuk hadiah dan ungkapan sayang.',
            //     'price' => 35000,
            //     'image' => 'images/mawar.png',
            //     'stock' => 20,
            //     'is_active' => true,
            // ],
            // [
            //     'category_id' => 1,
            //     'name' => 'Lily',
            //     'description' => 'Melambangkan ketulusan dan kesederhanaan.',
            //     'price' => 30000,
            //     'image' => 'images/lily.png',
            //     'stock' => 15,
            //     'is_active' => true,
            // ],
            // [
            //     'category_id' => 2, // Papan
            //     'name' => 'Tulip',
            //     'description' => 'Bunga cerah yang membawa suasana bahagia.',
            //     'price' => 45000,
            //     'image' => 'images/tulip.png',
            //     'stock' => 10,
            //     'is_active' => true,
            // ],

            [
                'category_id' => 1,
                'name' => 'Buket Lily',
                'description' => 'Bunga lily melambangkan keindahan dan kemurnian, dengan kelopak besar dan aroma khas yang elegan.',
                'price' => 250000,
                'image' => 'images/buketlily.jpg',
                'stock' => 10,
                'is_active' => true,
            ],

[
                'category_id' => 1, // Papan
                'name' => 'Buket Lily Satu Tangkai',
                'description' => 'Buket lily satu tangkai melambangkan kesederhanaan yang elegan dan ketulusan.',
                'price' => 150000,
                'image' => 'images/buketlilysatutangkai.jpg',
                'stock' => 10,
                'is_active' => true,
            ],

            [
                'category_id' => 1,
                'name' => 'Buket Love',
                'description' => 'Buket love bunga mawar melambangkan cinta, romantisme, dan kasih sayang.',
                'price' => 300000,
                'image' => 'images/buketlove.jpg',
                'stock' => 10,
                'event_type' => 'valentine',
                'is_active' => true,
            ],

[
                'category_id' => 1, // Papan
                'name' => 'Buket Mawar Inisial',
                'description' => 'Buket mawar inisial adalah rangkaian mawar yang dibentuk menyerupai huruf tertentu, melambangkan perhatian personal dan makna spesial untuk orang yang dituju.',
                'price' => 750000,
                'image' => 'images/buketmawarinisial .jpg',
                'stock' => 10,
                'is_active' => true,
            ],


            [
                'category_id' => 1,
                'name' => 'Buket Mawar Merah',
                'description' => 'Buket bunga mawar merah melambangkan cinta yang kuat, keberanian, dan romantisme, cocok untuk menyampaikan perasaan mendalam di momen istimewa.',
                'price' => 200000,
                'image' => 'images/buketmawarmerah.jpg',
                'stock' => 10,
                'event_type' => 'valentine',
                'is_active' => true,
            ],


[
                'category_id' => 1, // Papan
                'name' => 'Buket Mawar Merah Satu Tangkai',
                'description' => 'Buket mawar merah satu tangkai melambangkan cinta yang sederhana namun tulus, simbol perhatian kecil dengan makna yang besar.',
                'price' => 300000,
                'image' => 'images/buketmawarmerahsatutangkai.jpg',
                'stock' => 10,
                'is_active' => true,
            ],


            [
                'category_id' => 1,
                'name' => 'Buket Mawar Pink',
                'description' => 'Bunga mawar pink melambangkan kasih sayang, kelembutan, dan rasa kagum, dengan kesan manis dan elegan.',
                'price' => 300000,
                'image' => 'images/buketmawarpink.jpg',
                'stock' => 10,
                'is_active' => true,
            ],


            [
                'category_id' => 1,
                'name' => 'Buket Uang',
                'description' => 'Buket uang adalah rangkaian uang yang disusun kreatif menyerupai buket bunga, melambangkan doa, dukungan, dan harapan baik dengan kesan unik dan modern.',
                'price' => 250000,
                'image' => 'images/buketuang.jpg',
                'stock' => 10,
                'event_type' => 'graduation',
                'is_active' => true,
            ],



[
                'category_id' => 1, // Papan
                'name' => 'Buket Uang Maroon',
                'description' => 'Buket uang maroon menghadirkan kesan elegan dan mewah, melambangkan perhatian, doa, dan apresiasi dengan sentuhan warna yang hangat dan eksklusif.',
                'price' => 300000,
                'image' => 'images/buketuangmaroon.jpg',
                'stock' => 10,
                'is_active' => true,
            ],

            [
                'category_id' => 1,
                'name' => 'Buket Lily Pink',
                'description' => 'Buket lily pink melambangkan kelembutan dan keanggunan, dirangkai cantik dengan warna lembut dan aroma harum yang menenangkan, cocok untuk berbagai momen spesial.',
                'price' => 330000,
                'image' => 'images/bungalilypink.jpg',
                'stock' => 5,
                'event_type' => 'mothers-day',
                'is_active' => true,
            ],

            [
                'category_id' => 3,
                'name' => 'Lily Pink',
                'description' => 'Bunga lily pink melambangkan kelembutan, kasih sayang, dan keanggunan, dengan kelopak indah berwarna pink lembut serta aroma yang harum dan menenangkan.',
                'price' => 20000,
                'image' => 'images/lilypink.jpg',
                'stock' => 8,
                'event_type' => 'mothers-day',
                'is_active' => true,
            ],

    [
        'category_id' => 3,
        'name' => 'Lily Kuning',
        'description' => 'Bunga lily kuning melambangkan kebahagiaan, persahabatan, dan energi positif, dengan warna cerah yang memberi kesan hangat, segar, dan penuh semangat.',
        'price' => 20000,
        'image' => 'images/lilykuning.jpg',
        'stock' => 10,
        'is_active' => true,
    ],

    [
        'category_id' => 3,
        'name' => 'Mawar Biru',
        'description' => 'Mawar biru melambangkan keunikan, misteri, dan keindahan yang langka, cocok untuk mengekspresikan perasaan istimewa dan berbeda.',
        'price' => 15000,
        'image' => 'images/mawarbiru.jpg',
        'stock' => 18,
        'is_active' => true,
    ],

    [
        'category_id' => 3,
        'name' => 'Mawar Kuning',
        'description' => 'Mawar kuning melambangkan kebahagiaan, persahabatan, dan kehangatan, dengan warna cerah yang memberi kesan ceria dan penuh energi positif.',
        'price' => 15000,
        'image' => 'images/mawartai1.jpg',
        'stock' => 21,
        'is_active' => true,
    ],

[
                'category_id' => 3,
                'name' => 'Mawar Merah',
                'description' => 'Mawar merah melambangkan cinta sejati, keberanian, dan gairah, menjadikannya simbol klasik untuk ungkapan cinta dan romantisme yang mendalam.',
                'price' => 15000,
                'image' => 'images/mawarmerah.jpg',
                'stock' => 42,
                'event_type' => 'valentine',
                'is_active' => true,
            ],

    [
        'category_id' => 1,
        'name' => 'Buket Mawar Merah',
        'description' => 'Buket mawar merah melambangkan cinta yang mendalam dan romantisme, dirangkai dengan indah untuk menyampaikan perasaan tulus dan momen istimewa.',
        'price' => 370000,
        'image' => 'images/mawarmerahbanyak.jpg',
        'stock' => 11,
        'is_active' => true,
    ],

    [
        'category_id' => 3,
        'name' => 'Mawar Pink',
        'description' => 'Mawar pink melambangkan kelembutan, kasih sayang, dan kekaguman, dengan warna yang anggun dan romantis.',
        'price' => 15000,
        'image' => 'images/mawarpink.jpg',
        'stock' => 32,
        'is_active' => true,
    ],

            [
                'category_id' => 3,
                'name' => 'Mawar Putih',
                'description' => 'Mawar putih melambangkan kesucian, ketulusan, dan awal yang baru, sering digunakan untuk menyampaikan doa dan ketenangan.',
                'price' => 15000,
                'image' => 'images/mawarputih.jpg',
                'stock' => 23,
                'is_active' => true,
            ],

    [
        'category_id' => 3,
        'name' => 'Mawar Ungu',
        'description' => 'Mawar ungu melambangkan pesona, kemewahan, dan cinta pada pandangan pertama, dengan warna unik yang memberi kesan elegan dan eksklusif.',
        'price' => 15000,
        'image' => 'images/mawarungu.jpg',
        'stock' => 19,
        'is_active' => true,
    ],

    [
                'category_id' => 2,
                'name' => 'Papan Bunga Akrilik',
                'description' => 'Papan bunga akrilik, sangat simple dan menarik. Cocok sebagai ucapan untuk berbagai momen spesial.',
                'price' => 100000,
                'image' => 'images/papanbungaakrilik1.jpg',
                'stock' => 5,
                'is_active' => true,
            ],

///
            [
                'category_id' => 2,
                'name' => 'Papan Bunga Love',
                'description' => 'Papan bunga love, sangat menarik. Cocok sebagai ucapan untuk berbagai momen spesial bahagia.',
                'price' => 900000,
                'image' => 'images/papanbungalove.jpg',
                'stock' => 5,
                'event_type' => 'wedding',
                'is_active' => true,
            ],

///
[
                'category_id' => 2,
                'name' => 'Papan Bunga Love Merah Putih',
                'description' => 'Papan bunga love dengan ciri khas hiasan bunga merah dan putih. Cocok sebagai ucapan untuk berbagai momen spesial.',
                'price' => 800000,
                'image' => 'images/papanbungalovemerahputih.jpg',
                'stock' => 5,
                'is_active' => true,
            ],

///
[
                'category_id' => 2,
                'name' => 'Papan Bunga Merah',
                'description' => 'Papan bunga merah, sangat menarik dengan sebagian besar warna merah sebagai hiasan utama. Cocok sebagai ucapan untuk berbagai momen spesial.',
                'price' => 750000,
                'image' => 'images/papanbungamerah.jpg',
                'stock' => 10,
                'is_active' => true,
            ],

///
            [
                'category_id' => 2,
                'name' => 'Papan Bunga Pink',
                'description' => 'Papan bunga pink, sangat menarik dengan warna pink sebagai dasar utama. Cocok sebagai ucapan untuk berbagai momen spesial yang manis.',
                'price' => 850000,
                'image' => 'images/papanbungapink.jpg',
                'stock' => 8,
                'event_type' => 'birthday',
                'is_active' => true,
            ],

///
[
                'category_id' => 2,
                'name' => 'Papan Bunga Pita Biru',
                'description' => 'Papan bunga pita biru, sangat menarik dengan berbagai hiasan yang mencolok dan pita biru. Cocok sebagai ucapan untuk berbagai momen.',
                'price' => 600000,
                'image' => 'images/papanbungapitabiru.jpg',
                'stock' => 10,
                'is_active' => true,
            ],

///
[
                'category_id' => 2,
                'name' => 'Papan Bunga Putih Pink',
                'description' => 'Papan bunga putih pink, sangat simple dan menarik. Cocok sebagai ucapan untuk momen spesial bahagia.',
                'price' => 500000,
                'image' => 'images/papanbungaputihpink.jpg',
                'stock' => 15,
                'is_active' => true,
            ],

///
            [
                'category_id' => 2,
                'name' => 'Papan Bunga Tirai',
                'description' => 'Papan bunga tirai, sangat menarik dengan hiasan tirai sebagai pelengkap ucapan. Cocok sebagai ucapan untuk berbagai momen spesial.',
                'price' => 700000,
                'image' => 'images/papanbungatirai.jpg',
                'stock' => 10,
                'is_active' => true,
            ],

///
            [
                'category_id' => 3,
                'name' => 'Tulip Pink',
                'description' => 'Bunga tangkai tulip pink, sangat cantik dan manis. Cocok sebagai mengungkapkan kasih sayang lembut, kebahagiaan, dan apresiasi.',
                'price' => 15000,
                'image' => 'images/tulippink.jpg',
                'stock' => 25,
                'is_active' => true,
            ],

///
[
                'category_id' => 3,
                'name' => 'Tulip Ungu',
                'description' => 'Bunga tangkai yang cantik dan menarik. Menunjukkan keanggunan, kemewahan, keagungan, dan rasa hormat, cocok digunakan untuk hadiah spesial, pernikahan, perayaan pencapaian dan lain-lain.',
                'price' => 15000,
                'image' => 'images/tulipungu.jpg',
                'stock' => 20,
                'is_active' => true,
            ],

        ];

        foreach ($flowers as $flower) {
            Flower::create($flower);
        }
    }
}
