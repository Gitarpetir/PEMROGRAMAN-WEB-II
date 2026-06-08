<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilModel extends Model
{
    public function getBiodata()
    {
        return [
            'nama'  => 'Muhammad Alfi Gunawan',
            'nim'   => '2410817110009', 
            'prodi' => 'Teknologi Informasi',
            'hobi'  => 'Bermain game, Bermain Gitar',
            'skill' => 'Kotlin, Java, PHP, Figma, Linux System Admin'
        ];
    }
}