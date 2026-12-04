<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        // Data guru sementara (nanti bisa diganti dengan query database Model::all())
        $dataGuru = [
            ['id' => 1, 'nama' => 'Lisye Diana Inggriani', 'nip' => '198504122010012014', 'mapel' => 'Basis Data', 'kode_mapel' => 'MP002', 'avatar' => 'LD', 'avatar_bg' => 'av-blue', 'foto' => 'lisye_diana.jpg'],
            ['id' => 2, 'nama' => 'Andi Moh Permadi', 'nip' => '198608192011011005', 'mapel' => 'Pemrograman Web & Perangkat Bergerak', 'kode_mapel' => 'MP001', 'avatar' => 'AM', 'avatar_bg' => 'av-indigo', 'foto' => 'andi_permadi.jpg'],
            ['id' => 3, 'nama' => 'Bintang Anugrahin Widhi', 'nip' => '199103242019031008', 'mapel' => 'Gim & Animasi', 'kode_mapel' => 'MP007', 'avatar' => 'BA', 'avatar_bg' => 'av-purple', 'foto' => 'bintang_widhi.jpg'],
            ['id' => 4, 'nama' => 'Imas', 'nip' => '198411072009022006', 'mapel' => 'Produk Kreatif & Kewirausahaan', 'kode_mapel' => 'MP005', 'avatar' => 'I', 'avatar_bg' => 'av-pink', 'foto' => 'imas.jpg'],
            ['id' => 5, 'nama' => 'Suminar', 'nip' => '198706152014022003', 'mapel' => 'Pemodelan Perangkat Lunak', 'kode_mapel' => 'MP004', 'avatar' => 'S', 'avatar_bg' => 'av-green', 'foto' => 'suminar.jpg'],
            ['id' => 6, 'nama' => 'Deni Maulana', 'nip' => '198909102015031004', 'mapel' => 'Pemrograman Berorientasi Objek', 'kode_mapel' => 'MP003', 'avatar' => 'DM', 'avatar_bg' => 'av-sky', 'foto' => 'deni_maulana.jpg'],
            ['id' => 7, 'nama' => 'Adi Lasan, S.T', 'nip' => '198802282014021002', 'mapel' => 'Dasar-Dasar PPLG', 'kode_mapel' => 'MP006', 'avatar' => 'AL', 'avatar_bg' => 'av-orange', 'foto' => 'adi_lasan.jpg'],
        ];

        return view('dataguru', compact('dataGuru'));
    }
}