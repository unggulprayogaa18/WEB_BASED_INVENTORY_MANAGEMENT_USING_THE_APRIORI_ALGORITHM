<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class KomponenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

        // Kategori yang lebih luas untuk sparepart komputer (termasuk laptop dan desktop)
        $kategoriKomponenKomputer = [
            'Prosesor (CPU)', 'Memori (RAM)', 'Penyimpanan (SSD/HDD)', 'Motherboard',
            'Kartu Grafis (GPU)', 'Casing PC', 'Power Supply (PSU)', 'Sistem Pendingin (Fan/Liquid Cooler)',
            'Monitor', 'Keyboard', 'Mouse', 'Webcam', 'Speaker', 'Headset',
            'Baterai (Laptop)', 'Charger/Adaptor', 'Kabel Power/Data', 'Modul WiFi/Bluetooth',
            'Drive Optik (DVD-RW)', 'Sound Card', 'Capture Card', 'Thermal Paste',
            'Engsel Layar (Laptop)', 'Layar LCD/LED (Laptop)', 'Touchpad (Laptop)', 'Keyboard (Laptop)'
        ];

        // Daftar umum merek atau model komponen
        $merekUmum = [
            'Intel', 'AMD', 'NVIDIA', 'ASUS', 'MSI', 'Gigabyte', 'Corsair',
            'Kingston', 'Samsung', 'WD', 'Seagate', 'Logitech', 'Razer',
            'HyperX', 'Cooler Master', 'NZXT', 'Deepcool', 'Seasonic', 'FSP'
        ];
        $generasiProsesor = ['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9',
                             'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9'];
        $tipeRAM = ['DDR3', 'DDR4', 'DDR5'];
        $kapasitasPenyimpanan = ['128GB', '256GB', '512GB', '1TB', '2TB', '4TB'];
        $ukuranLayar = ['13.3"', '14.0"', '15.6"', '21.5"', '23.8"', '27"', '32"'];
        $resolusiLayar = ['HD', 'FHD', 'QHD', 'UHD'];
        $wattagePSU = ['450W', '550W', '650W', '750W', '850W'];


        for ($i = 0; $i < 50; $i++) {
            $kategoriPilihan = $faker->randomElement($kategoriKomponenKomputer);
            $namaKomponen = '';

            // Logika pembuatan nama komponen berdasarkan kategori yang lebih luas
            switch ($kategoriPilihan) {
                case 'Prosesor (CPU)':
                    $namaKomponen = $faker->randomElement($generasiProsesor) . ' ' . $faker->randomElement(['Gen ' . $faker->numberBetween(8, 14), 'Seri ' . $faker->numberBetween(5000, 9000)]) . ' ' . $faker->randomElement(['(LGA1700)', '(AM5)']);
                    break;
                case 'Memori (RAM)':
                    $namaKomponen = $faker->randomElement([8, 16, 32]) . 'GB ' . $faker->randomElement($tipeRAM) . ' ' . $faker->numberBetween(2400, 6000) . 'MHz ' . $faker->randomElement($merekUmum);
                    break;
                case 'Penyimpanan (SSD/HDD)':
                    $namaKomponen = $faker->randomElement($kapasitasPenyimpanan) . ' ' . $faker->randomElement(['SSD NVMe M.2', 'SSD SATA', 'HDD']) . ' ' . $faker->randomElement($merekUmum);
                    break;
                case 'Motherboard':
                    $chipset = $faker->randomElement(['B550', 'Z690', 'B660', 'X570', 'H610']);
                    $namaKomponen = 'Motherboard ' . $faker->randomElement($merekUmum) . ' ' . $chipset . ' ' . $faker->randomElement(['Gaming', 'Pro', 'Aorus']);
                    break;
                case 'Kartu Grafis (GPU)':
                    $namaKomponen = $faker->randomElement($merekUmum) . ' GeForce RTX ' . $faker->randomElement(['3050', '3060', '4060', '4070', '4080']) . ' ' . $faker->randomElement(['8GB', '12GB', '16GB']) . ' GDDR6';
                    break;
                case 'Casing PC':
                    $namaKomponen = 'Casing PC ' . $faker->randomElement($merekUmum) . ' ' . $faker->word() . ' Series ' . $faker->randomElement(['ATX Mid Tower', 'Mini-ITX', 'Full Tower']);
                    break;
                case 'Power Supply (PSU)':
                    $namaKomponen = 'PSU ' . $faker->randomElement($wattagePSU) . ' 80+ ' . $faker->randomElement(['Bronze', 'Gold', 'Platinum']) . ' ' . $faker->randomElement($merekUmum);
                    break;
                case 'Sistem Pendingin (Fan/Liquid Cooler)':
                    $namaKomponen = $faker->randomElement($merekUmum) . ' ' . $faker->randomElement(['AIO Liquid Cooler 240mm', 'Air Cooler RGB', 'Case Fan 120mm']);
                    break;
                case 'Monitor':
                    $namaKomponen = 'Monitor ' . $faker->randomElement($merekUmum) . ' ' . $faker->randomElement($ukuranLayar) . ' ' . $faker->randomElement($resolusiLayar) . ' ' . $faker->numberBetween(60, 165) . 'Hz';
                    break;
                case 'Keyboard':
                    $namaKomponen = 'Keyboard ' . $faker->randomElement($merekUmum) . ' ' . $faker->randomElement(['Mekanis', 'Membran']) . ' ' . $faker->randomElement(['RGB', 'Wireless']);
                    break;
                case 'Mouse':
                    $namaKomponen = 'Mouse Gaming ' . $faker->randomElement($merekUmum) . ' ' . $faker->numberBetween(8000, 20000) . ' DPI';
                    break;
                case 'Baterai (Laptop)':
                    $namaKomponen = 'Baterai Laptop ' . $faker->randomElement(['Original', 'OEM']) . ' ' . $faker->randomElement($merekUmum) . ' ' . $faker->numberBetween(30, 90) . 'Wh';
                    break;
                case 'Charger/Adaptor':
                    $namaKomponen = 'Adaptor Charger ' . $faker->randomElement($merekUmum) . ' ' . $faker->randomElement(['45W', '65W', '90W', '120W']) . ' Type C';
                    break;
                case 'Layar LCD/LED (Laptop)':
                    $namaKomponen = 'Layar Laptop ' . $faker->randomElement($ukuranLayar) . ' ' . $faker->randomElement(['FHD', 'HD']) . ' ' . $faker->randomElement(['Glossy', 'Matte']);
                    break;
                case 'Keyboard (Laptop)':
                     $namaKomponen = 'Keyboard Laptop ' . $faker->randomElement($merekUmum) . ' ' . $faker->randomElement(['Black', 'White', 'Backlit', 'US Layout']);
                     break;
                case 'Kabel Power/Data':
                    $namaKomponen = $faker->randomElement($merekUmum) . ' Kabel ' . $faker->randomElement(['HDMI', 'DisplayPort', 'SATA', 'Power C13']) . ' ' . $faker->randomFloat(1, 1, 3) . 'm';
                    break;
                case 'Modul WiFi/Bluetooth':
                    $namaKomponen = $faker->randomElement($merekUmum) . ' WiFi ' . $faker->randomElement(['6E', '6', '5']) . ' Bluetooth ' . $faker->randomElement(['5.0', '5.2']);
                    break;
                default:
                    // Untuk kategori lain, gunakan pola umum
                    $namaKomponen = $faker->randomElement($merekUmum) . ' ' . $faker->unique()->word() . ' ' . $kategoriPilihan;
                    break;
            }

            DB::table('komponen')->insert([
                'nama_komponen' => $namaKomponen,
                'kategori' => $kategoriPilihan,
                'harga' => $faker->randomFloat(2, 50000, 15000000), // Harga bisa lebih tinggi untuk komponen high-end (sampai 15 juta)
                'stok_terkini' => $faker->numberBetween(5, 300),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}