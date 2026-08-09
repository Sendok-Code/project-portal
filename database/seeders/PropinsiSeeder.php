<?php

namespace Database\Seeders;

use App\Models\Propinsi;
use Illuminate\Database\Seeder;

/**
 * Real Indonesian province + kabupaten/kota reference data (legacy's own SQL
 * dump has zero rows for this table, same situation as several other lookup
 * tables ported this session). Hand-assembled from general knowledge of the
 * 38 current provinces and their ~514 regencies/cities — this is inherently
 * a large, manually-built dataset. The Papua-cluster provinces (split most
 * recently, in 2022) are the most likely to have gaps or naming drift; use
 * the staff Propinsi/Kabupaten-Kota master-data page to correct those as
 * they're noticed, rather than treating this as a one-time perfect import.
 *
 * Row shape: [PropinsiID, NamaPropinsi, DaerahID, NamaDaerah].
 */
class PropinsiSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->rows() as [$propinsiId, $namaPropinsi, $daerahId, $namaDaerah]) {
            Propinsi::updateOrCreate(
                ['DaerahID' => $daerahId],
                [
                    'PropinsiID' => $propinsiId,
                    'NamaPropinsi' => $namaPropinsi,
                    'NamaDaerah' => $namaDaerah,
                    'NA' => 'N',
                ]
            );
        }
    }

    /**
     * @return array<int, array{0: string, 1: string, 2: string, 3: string}>
     */
    private function rows(): array
    {
        $rows = [];

        $data = [
            ['11', 'Aceh', [
                'Simeulue', 'Aceh Singkil', 'Aceh Selatan', 'Aceh Tenggara', 'Aceh Timur', 'Aceh Tengah',
                'Aceh Barat', 'Aceh Besar', 'Pidie', 'Bireuen', 'Aceh Utara', 'Aceh Barat Daya', 'Gayo Lues',
                'Aceh Tamiang', 'Nagan Raya', 'Aceh Jaya', 'Bener Meriah', 'Pidie Jaya',
                'Kota Banda Aceh', 'Kota Sabang', 'Kota Langsa', 'Kota Lhokseumawe', 'Kota Subulussalam',
            ]],
            ['12', 'Sumatera Utara', [
                'Nias', 'Mandailing Natal', 'Tapanuli Selatan', 'Tapanuli Tengah', 'Tapanuli Utara', 'Toba',
                'Labuhanbatu', 'Asahan', 'Simalungun', 'Dairi', 'Karo', 'Deli Serdang', 'Langkat',
                'Nias Selatan', 'Humbang Hasundutan', 'Pakpak Bharat', 'Samosir', 'Serdang Bedagai',
                'Batu Bara', 'Padang Lawas Utara', 'Padang Lawas', 'Labuhanbatu Selatan', 'Labuhanbatu Utara',
                'Nias Utara', 'Nias Barat',
                'Kota Sibolga', 'Kota Tanjungbalai', 'Kota Pematangsiantar', 'Kota Tebing Tinggi', 'Kota Medan',
                'Kota Binjai', 'Kota Padangsidimpuan', 'Kota Gunungsitoli',
            ]],
            ['13', 'Sumatera Barat', [
                'Kepulauan Mentawai', 'Pesisir Selatan', 'Solok', 'Sijunjung', 'Tanah Datar', 'Padang Pariaman',
                'Agam', 'Lima Puluh Kota', 'Pasaman', 'Solok Selatan', 'Dharmasraya', 'Pasaman Barat',
                'Kota Padang', 'Kota Solok', 'Kota Sawahlunto', 'Kota Padang Panjang', 'Kota Bukittinggi',
                'Kota Payakumbuh', 'Kota Pariaman',
            ]],
            ['14', 'Riau', [
                'Kuantan Singingi', 'Indragiri Hulu', 'Indragiri Hilir', 'Pelalawan', 'Siak', 'Kampar',
                'Rokan Hulu', 'Bengkalis', 'Rokan Hilir', 'Kepulauan Meranti', 'Kota Pekanbaru', 'Kota Dumai',
            ]],
            ['15', 'Jambi', [
                'Kerinci', 'Merangin', 'Sarolangun', 'Batanghari', 'Muaro Jambi', 'Tanjung Jabung Timur',
                'Tanjung Jabung Barat', 'Tebo', 'Bungo', 'Kota Jambi', 'Kota Sungai Penuh',
            ]],
            ['16', 'Sumatera Selatan', [
                'Ogan Komering Ulu', 'Ogan Komering Ilir', 'Muara Enim', 'Lahat', 'Musi Rawas', 'Musi Banyuasin',
                'Banyuasin', 'Ogan Komering Ulu Selatan', 'Ogan Komering Ulu Timur', 'Ogan Ilir', 'Empat Lawang',
                'Penukal Abab Lematang Ilir', 'Musi Rawas Utara',
                'Kota Palembang', 'Kota Prabumulih', 'Kota Pagar Alam', 'Kota Lubuklinggau',
            ]],
            ['17', 'Bengkulu', [
                'Bengkulu Selatan', 'Rejang Lebong', 'Bengkulu Utara', 'Kaur', 'Seluma', 'Mukomuko', 'Lebong',
                'Kepahiang', 'Bengkulu Tengah', 'Kota Bengkulu',
            ]],
            ['18', 'Lampung', [
                'Lampung Barat', 'Tanggamus', 'Lampung Selatan', 'Lampung Timur', 'Lampung Tengah',
                'Lampung Utara', 'Way Kanan', 'Tulang Bawang', 'Pesawaran', 'Pringsewu', 'Mesuji',
                'Tulang Bawang Barat', 'Pesisir Barat', 'Kota Bandar Lampung', 'Kota Metro',
            ]],
            ['19', 'Kepulauan Bangka Belitung', [
                'Bangka', 'Belitung', 'Bangka Barat', 'Bangka Tengah', 'Bangka Selatan', 'Belitung Timur',
                'Kota Pangkalpinang',
            ]],
            ['21', 'Kepulauan Riau', [
                'Karimun', 'Bintan', 'Natuna', 'Lingga', 'Kepulauan Anambas', 'Kota Batam', 'Kota Tanjungpinang',
            ]],
            ['31', 'DKI Jakarta', [
                'Kepulauan Seribu', 'Kota Jakarta Pusat', 'Kota Jakarta Utara', 'Kota Jakarta Barat',
                'Kota Jakarta Selatan', 'Kota Jakarta Timur',
            ]],
            ['32', 'Jawa Barat', [
                'Bogor', 'Sukabumi', 'Cianjur', 'Bandung', 'Garut', 'Tasikmalaya', 'Ciamis', 'Kuningan',
                'Cirebon', 'Majalengka', 'Sumedang', 'Indramayu', 'Subang', 'Purwakarta', 'Karawang', 'Bekasi',
                'Bandung Barat', 'Pangandaran',
                'Kota Bogor', 'Kota Sukabumi', 'Kota Bandung', 'Kota Cirebon', 'Kota Bekasi', 'Kota Depok',
                'Kota Cimahi', 'Kota Tasikmalaya', 'Kota Banjar',
            ]],
            ['33', 'Jawa Tengah', [
                'Cilacap', 'Banyumas', 'Purbalingga', 'Banjarnegara', 'Kebumen', 'Purworejo', 'Wonosobo',
                'Magelang', 'Boyolali', 'Klaten', 'Sukoharjo', 'Wonogiri', 'Karanganyar', 'Sragen', 'Grobogan',
                'Blora', 'Rembang', 'Pati', 'Kudus', 'Jepara', 'Demak', 'Semarang', 'Temanggung', 'Kendal',
                'Batang', 'Pekalongan', 'Pemalang', 'Tegal', 'Brebes',
                'Kota Magelang', 'Kota Surakarta', 'Kota Salatiga', 'Kota Semarang', 'Kota Pekalongan',
                'Kota Tegal',
            ]],
            ['34', 'DI Yogyakarta', [
                'Kulon Progo', 'Bantul', 'Gunungkidul', 'Sleman', 'Kota Yogyakarta',
            ]],
            ['35', 'Jawa Timur', [
                'Pacitan', 'Ponorogo', 'Trenggalek', 'Tulungagung', 'Blitar', 'Kediri', 'Malang', 'Lumajang',
                'Jember', 'Banyuwangi', 'Bondowoso', 'Situbondo', 'Probolinggo', 'Pasuruan', 'Sidoarjo',
                'Mojokerto', 'Jombang', 'Nganjuk', 'Madiun', 'Magetan', 'Ngawi', 'Bojonegoro', 'Tuban',
                'Lamongan', 'Gresik', 'Bangkalan', 'Sampang', 'Pamekasan', 'Sumenep',
                'Kota Kediri', 'Kota Blitar', 'Kota Malang', 'Kota Probolinggo', 'Kota Pasuruan',
                'Kota Mojokerto', 'Kota Madiun', 'Kota Surabaya', 'Kota Batu',
            ]],
            ['36', 'Banten', [
                'Pandeglang', 'Lebak', 'Tangerang', 'Serang',
                'Kota Tangerang', 'Kota Cilegon', 'Kota Serang', 'Kota Tangerang Selatan',
            ]],
            ['51', 'Bali', [
                'Jembrana', 'Tabanan', 'Badung', 'Gianyar', 'Klungkung', 'Bangli', 'Karangasem', 'Buleleng',
                'Kota Denpasar',
            ]],
            ['52', 'Nusa Tenggara Barat', [
                'Lombok Barat', 'Lombok Tengah', 'Lombok Timur', 'Sumbawa', 'Dompu', 'Bima', 'Sumbawa Barat',
                'Lombok Utara', 'Kota Mataram', 'Kota Bima',
            ]],
            ['53', 'Nusa Tenggara Timur', [
                'Sumba Barat', 'Sumba Timur', 'Kupang', 'Timor Tengah Selatan', 'Timor Tengah Utara', 'Belu',
                'Alor', 'Lembata', 'Flores Timur', 'Sikka', 'Ende', 'Ngada', 'Manggarai', 'Rote Ndao',
                'Manggarai Barat', 'Sumba Tengah', 'Sumba Barat Daya', 'Nagekeo', 'Manggarai Timur',
                'Sabu Raijua', 'Malaka', 'Kota Kupang',
            ]],
            ['61', 'Kalimantan Barat', [
                'Sambas', 'Bengkayang', 'Landak', 'Mempawah', 'Sanggau', 'Ketapang', 'Sintang', 'Kapuas Hulu',
                'Sekadau', 'Melawi', 'Kayong Utara', 'Kubu Raya', 'Kota Pontianak', 'Kota Singkawang',
            ]],
            ['62', 'Kalimantan Tengah', [
                'Kotawaringin Barat', 'Kotawaringin Timur', 'Kapuas', 'Barito Selatan', 'Barito Utara',
                'Sukamara', 'Lamandau', 'Seruyan', 'Katingan', 'Pulang Pisau', 'Gunung Mas', 'Barito Timur',
                'Murung Raya', 'Kota Palangka Raya',
            ]],
            ['63', 'Kalimantan Selatan', [
                'Tanah Laut', 'Kotabaru', 'Banjar', 'Barito Kuala', 'Tapin', 'Hulu Sungai Selatan',
                'Hulu Sungai Tengah', 'Hulu Sungai Utara', 'Tabalong', 'Tanah Bumbu', 'Balangan',
                'Kota Banjarmasin', 'Kota Banjarbaru',
            ]],
            ['64', 'Kalimantan Timur', [
                'Paser', 'Kutai Barat', 'Kutai Kartanegara', 'Kutai Timur', 'Berau', 'Penajam Paser Utara',
                'Mahakam Ulu', 'Kota Balikpapan', 'Kota Samarinda', 'Kota Bontang',
            ]],
            ['65', 'Kalimantan Utara', [
                'Malinau', 'Bulungan', 'Tana Tidung', 'Nunukan', 'Kota Tarakan',
            ]],
            ['71', 'Sulawesi Utara', [
                'Bolaang Mongondow', 'Minahasa', 'Kepulauan Sangihe', 'Kepulauan Talaud', 'Minahasa Selatan',
                'Minahasa Utara', 'Bolaang Mongondow Utara', 'Kepulauan Siau Tagulandang Biaro',
                'Minahasa Tenggara', 'Bolaang Mongondow Selatan', 'Bolaang Mongondow Timur',
                'Kota Manado', 'Kota Bitung', 'Kota Tomohon', 'Kota Kotamobagu',
            ]],
            ['72', 'Sulawesi Tengah', [
                'Banggai Kepulauan', 'Banggai', 'Morowali', 'Poso', 'Donggala', 'Toli-Toli', 'Buol',
                'Parigi Moutong', 'Tojo Una-Una', 'Sigi', 'Banggai Laut', 'Morowali Utara', 'Kota Palu',
            ]],
            ['73', 'Sulawesi Selatan', [
                'Kepulauan Selayar', 'Bulukumba', 'Bantaeng', 'Jeneponto', 'Takalar', 'Gowa', 'Sinjai', 'Maros',
                'Pangkajene dan Kepulauan', 'Barru', 'Bone', 'Soppeng', 'Wajo', 'Sidenreng Rappang', 'Pinrang',
                'Enrekang', 'Luwu', 'Tana Toraja', 'Luwu Utara', 'Luwu Timur', 'Toraja Utara',
                'Kota Makassar', 'Kota Parepare', 'Kota Palopo',
            ]],
            ['74', 'Sulawesi Tenggara', [
                'Buton', 'Muna', 'Konawe', 'Kolaka', 'Konawe Selatan', 'Bombana', 'Wakatobi', 'Kolaka Utara',
                'Buton Utara', 'Konawe Utara', 'Kolaka Timur', 'Konawe Kepulauan', 'Muna Barat', 'Buton Tengah',
                'Buton Selatan', 'Kota Kendari', 'Kota Baubau',
            ]],
            ['75', 'Gorontalo', [
                'Boalemo', 'Gorontalo', 'Pohuwato', 'Bone Bolango', 'Gorontalo Utara', 'Kota Gorontalo',
            ]],
            ['76', 'Sulawesi Barat', [
                'Majene', 'Polewali Mandar', 'Mamasa', 'Mamuju', 'Mamuju Utara', 'Mamuju Tengah',
            ]],
            ['81', 'Maluku', [
                'Maluku Tenggara', 'Maluku Tenggara Barat', 'Maluku Tengah', 'Buru', 'Kepulauan Aru',
                'Seram Bagian Barat', 'Seram Bagian Timur', 'Maluku Barat Daya', 'Buru Selatan',
                'Kota Ambon', 'Kota Tual',
            ]],
            ['82', 'Maluku Utara', [
                'Halmahera Barat', 'Halmahera Tengah', 'Kepulauan Sula', 'Halmahera Selatan', 'Halmahera Utara',
                'Halmahera Timur', 'Pulau Morotai', 'Pulau Taliabu', 'Kota Ternate', 'Kota Tidore Kepulauan',
            ]],
            ['91', 'Papua', [
                'Jayapura', 'Biak Numfor', 'Kepulauan Yapen', 'Waropen', 'Supiori', 'Sarmi', 'Keerom',
                'Mamberamo Raya', 'Kota Jayapura',
            ]],
            ['92', 'Papua Barat', [
                'Manokwari', 'Fakfak', 'Kaimana', 'Teluk Bintuni', 'Teluk Wondama', 'Manokwari Selatan',
                'Pegunungan Arfak',
            ]],
            ['93', 'Papua Selatan', [
                'Merauke', 'Boven Digoel', 'Mappi', 'Asmat',
            ]],
            ['94', 'Papua Tengah', [
                'Nabire', 'Mimika', 'Puncak Jaya', 'Paniai', 'Puncak', 'Dogiyai', 'Deiyai', 'Intan Jaya',
            ]],
            ['95', 'Papua Pegunungan', [
                'Jayawijaya', 'Pegunungan Bintang', 'Yahukimo', 'Tolikara', 'Yalimo', 'Mamberamo Tengah',
                'Nduga', 'Lanny Jaya',
            ]],
            ['96', 'Papua Barat Daya', [
                'Sorong', 'Sorong Selatan', 'Raja Ampat', 'Tambrauw', 'Maybrat', 'Kota Sorong',
            ]],
        ];

        foreach ($data as [$propinsiId, $namaPropinsi, $daerahList]) {
            foreach ($daerahList as $i => $namaDaerah) {
                $daerahId = $propinsiId.str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
                $rows[] = [$propinsiId, $namaPropinsi, $daerahId, $namaDaerah];
            }
        }

        return $rows;
    }
}
