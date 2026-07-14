<?php
 
namespace Database\Seeders;
 
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
 
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Product::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // Pastikan folder storage/app/public/products sudah terbuat
        if (!Storage::disk('public')->exists('products')) {
            Storage::disk('public')->makeDirectory('products');
        }

        $products = [
            [
                'category_id' => 1, // Kursi
                'name' => 'Kursi Makan Jati Rattan Retro',
                'description' => 'Kursi makan bergaya mid-century retro dengan sandaran punggung lengkung dari rotan alami dan rangka jati solid pilihan. Sangat nyaman untuk ruang makan Anda.',
                'material' => 'Kayu Jati Solid & Rotan Alami',
                'dimensions' => '45 x 50 x 85 cm',
                'color' => 'Natural Melamine (Semi-Gloss)',
                'price' => 850000,
                'stock' => 24,
                'unsplash_url' => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 1, // Kursi
                'name' => 'Kursi Santai Lounge Scandinavian',
                'description' => 'Lounge chair dengan gaya scandinavian minimalis. Rangka kayu sungkai kokoh dipadukan dengan dudukan busa empuk berlapis kain linen premium berwarna krem.',
                'material' => 'Kayu Sungkai Solid & Cushion Linen',
                'dimensions' => '65 x 75 x 78 cm',
                'color' => 'Light Walnut',
                'price' => 1450000,
                'stock' => 12,
                'unsplash_url' => 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 1, // Kursi
                'name' => 'Kursi Kerja Jati Direktur',
                'description' => 'Kursi kerja eksekutif dengan struktur kayu jati solid hand-crafted, dilengkapi dudukan busa berlapis kulit sintetis hitam premium untuk kenyamanan ekstra saat bekerja.',
                'material' => 'Kayu Jati Solid & Kulit Sintetis',
                'dimensions' => '60 x 60 x 95 cm',
                'color' => 'Dark Brown',
                'price' => 1950000,
                'stock' => 8,
                'unsplash_url' => 'https://images.unsplash.com/photo-1580481072645-022f9a6dbf27?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 1, // Kursi
                'name' => 'Stool Jati Bulat Rustic',
                'description' => 'Bangku bulat berdesain rustic alami dari batang pohon jati solid. Menampilkan serat dan bentuk alami kayu yang eksotis untuk dekorasi rumah Anda.',
                'material' => 'Kayu Jati Solid (Log Wood)',
                'dimensions' => 'Diameter 35cm, Tinggi 45cm',
                'color' => 'Raw Rustic Natural',
                'price' => 350000,
                'stock' => 30,
                'unsplash_url' => 'https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 2, // Meja
                'name' => 'Meja Makan Jati Minimalis Modern',
                'description' => 'Meja makan minimalis dengan kapasitas 6 orang. Dibuat menggunakan kayu jati solid berkualitas tinggi dengan sambungan dowel tradisional yang sangat kuat dan presisi.',
                'material' => 'Kayu Jati Solid Grade A',
                'dimensions' => '160 x 90 x 75 cm',
                'color' => 'Natural Teak Oil',
                'price' => 4500000,
                'stock' => 10,
                'unsplash_url' => 'https://images.unsplash.com/photo-1615066390971-03e4e1c36ddf?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 2, // Meja
                'name' => 'Coffee Table Jepang',
                'description' => 'Meja kopi rendah gaya tatami Jepang dengan laci penyimpanan di kedua sisi. Dibuat dari kayu mindi yang elegan, sangat serasi diletakkan di depan sofa ruang keluarga Anda.',
                'material' => 'Kayu Mindi Solid',
                'dimensions' => '100 x 60 x 40 cm',
                'color' => 'Salak Brown (Doft)',
                'price' => 1250000,
                'stock' => 15,
                'unsplash_url' => 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 2, // Meja
                'name' => 'Meja Konsol Foyer',
                'description' => 'Meja konsol ramping dari kayu mahoni untuk diletakkan di lorong masuk rumah (foyer). Memiliki 2 laci cantik dengan anyaman rotan pada penutupnya.',
                'material' => 'Kayu Mahoni & Laci Rotan',
                'dimensions' => '110 x 35 x 78 cm',
                'color' => 'Natural Wood Finish',
                'price' => 1850000,
                'stock' => 7,
                'unsplash_url' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 2, // Meja
                'name' => 'Meja Belajar Jati Ergonomis',
                'description' => 'Meja belajar anak dan remaja dari kayu jati solid, dilengkapi laci gantung untuk menyimpan alat tulis dan buku catatan secara rapi.',
                'material' => 'Kayu Jati Solid Perhutani',
                'dimensions' => '120 x 60 x 75 cm',
                'color' => 'Cocoa Brown (Semi-Gloss)',
                'price' => 2150000,
                'stock' => 9,
                'unsplash_url' => 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 3, // Lemari
                'name' => 'Lemari Pakaian 3 Pintu Slide',
                'description' => 'Lemari pakaian mewah dari kayu mahoni dengan 3 pintu geser (sliding door) untuk menghemat ruang kamar tidur. Lengkap dengan kompartemen gantungan, rak baju, dan cermin full-body.',
                'material' => 'Kayu Mahoni & Kaca Cermin',
                'dimensions' => '180 x 60 x 210 cm',
                'color' => 'Gold Walnut (Glossy)',
                'price' => 6850000,
                'stock' => 5,
                'unsplash_url' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 3, // Lemari
                'name' => 'Credenza TV Jati Rattan Modern',
                'description' => 'Lemari buffet TV berdesain modern tropis dengan penutup pintu geser dari anyaman rotan ramah lingkungan. Sangat estetik dan memiliki sirkulasi udara baik untuk perangkat elektronik.',
                'material' => 'Kayu Jati & Pintu Rattan',
                'dimensions' => '160 x 45 x 55 cm',
                'color' => 'Honey Natural',
                'price' => 2650000,
                'stock' => 10,
                'unsplash_url' => 'https://images.unsplash.com/photo-1601887389937-0b02c26b6c3c?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 3, // Lemari
                'name' => 'Rak Buku Jati Pembatas Ruangan',
                'description' => 'Rak buku terbuka dua sisi (open shelving) yang juga bisa difungsikan sebagai partisi penyekat ruang tamu dan ruang keluarga Anda.',
                'material' => 'Kayu Jati Solid',
                'dimensions' => '100 x 30 x 160 cm',
                'color' => 'Warm Teak',
                'price' => 1950000,
                'stock' => 8,
                'unsplash_url' => 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 4, // Sofa
                'name' => 'Sofa Retro 3-Seater Premium',
                'description' => 'Sofa minimalis berkapasitas 3 orang dengan rangka luar terekspos dari kayu sungkai pilihan. Busa tebal dengan kenyamanan tingkat medium-firm.',
                'material' => 'Rangka Sungkai & Busa Royal Foam & Kain Linen',
                'dimensions' => '210 x 85 x 85 cm',
                'color' => 'Off-White Cream',
                'price' => 4850000,
                'stock' => 6,
                'unsplash_url' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 4, // Sofa
                'name' => 'Armchair Jati Wingback Classic',
                'description' => 'Kursi sofa single dengan desain wingback mewah berlapis kain beludru hijau zamrud yang sangat lembut. Sangat cocok diletakkan di sudut ruang baca atau kamar tidur.',
                'material' => 'Kayu Jati & Kain Velvet',
                'dimensions' => '85 x 80 x 105 cm',
                'color' => 'Emerald Green Velvet',
                'price' => 2250000,
                'stock' => 11,
                'unsplash_url' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 4, // Sofa
                'name' => 'Sofa Daybed Jati Minimalis',
                'description' => 'Sofa serbaguna yang bisa digunakan sebagai tempat duduk santai maupun tempat tidur siang (daybed). Rangka kayu jati solid berkualitas ekspor.',
                'material' => 'Kayu Jati Solid & Kain Canvas',
                'dimensions' => '190 x 90 x 70 cm',
                'color' => 'Ash Grey',
                'price' => 3950000,
                'stock' => 5,
                'unsplash_url' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 5, // Tempat Tidur
                'name' => 'Tempat Tidur Jati Minimalis King Size',
                'description' => 'Ranjang tempat tidur ukuran King Size (180x200) berdesain minimalis tanpa ukiran, menonjolkan keindahan alami serat kayu jati perhutani. Konstruksi knockdown kuat dan tidak berbunyi.',
                'material' => 'Kayu Jati Solid Grade A',
                'dimensions' => '200 x 180 x 110 cm',
                'color' => 'Cocoa Brown (Doft)',
                'price' => 5200000,
                'stock' => 4,
                'unsplash_url' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'category_id' => 5, // Tempat Tidur
                'name' => 'Tempat Tidur Single Laci Sorong',
                'description' => 'Ranjang anak ukuran single (120x200) dari kayu mahoni dilengkapi dengan 3 laci penyimpanan sorong di bagian bawah untuk menyimpan sprei, selimut, atau mainan anak. Hemat tempat dan fungsional.',
                'material' => 'Kayu Mahoni Solid',
                'dimensions' => '200 x 120 x 90 cm',
                'color' => 'White Duco',
                'price' => 3800000,
                'stock' => 7,
                'unsplash_url' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&w=600&q=80',
            ],
        ];
 
        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            $imagePath = 'products/' . $slug . '.jpg';

            $this->command->info("Memproses produk: {$item['name']}");

            // Coba download dari Unsplash
            try {
                $this->command->info("Mengunduh gambar dari Unsplash...");
                $response = Http::timeout(12)->get($item['unsplash_url']);
                if ($response->successful()) {
                    Storage::disk('public')->put($imagePath, $response->body());
                    $this->command->info("Gambar berhasil disimpan di public/storage/{$imagePath}");
                } else {
                    throw new \Exception('Response code not successful');
                }
            } catch (\Exception $e) {
                $this->command->warn("Gagal mengunduh gambar ({$e->getMessage()}). Membuat placeholder warna solid...");
                // Membuat placeholder gambar jati (warna cokelat hangat)
                if (function_exists('imagecreate')) {
                    $im = imagecreate(600, 600);
                    $bg = imagecolorallocate($im, 139, 90, 43); // Cokelat jati #8b5a2b
                    $textcolor = imagecolorallocate($im, 255, 255, 255);
                    imagestring($im, 5, 40, 280, "Foto: " . $item['name'], $textcolor);
                    imagestring($im, 3, 40, 310, "Vinzz Furniture", $textcolor);
                    
                    ob_start();
                    imagejpeg($im);
                    $imageData = ob_get_clean();
                    imagedestroy($im);
                    Storage::disk('public')->put($imagePath, $imageData);
                } else {
                    // Tulis string kosong jika GD library tidak terinstall
                    Storage::disk('public')->put($imagePath, '');
                }
            }

            Product::create([
                'category_id' => $item['category_id'],
                'name' => $item['name'],
                'slug' => $slug,
                'description' => $item['description'],
                'material' => $item['material'],
                'dimensions' => $item['dimensions'],
                'color' => $item['color'],
                'price' => $item['price'],
                'stock' => $item['stock'],
                'image' => $imagePath,
                'is_active' => true,
            ]);
        }
    }
}

