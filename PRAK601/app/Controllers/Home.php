<?php

namespace App\Controllers;
use App\Models\ProfilModel;

class Home extends BaseController
{
    protected $profilModel;

    public function __construct()
    {
        $this->profilModel = new ProfilModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Beranda | PRAK601',
            'biodata' => $this->profilModel->getBiodata()
        ];
        
        return view('beranda', $data);
    }

    public function profil()
    {
        $data = [
            'title'   => 'Profil Praktikan | PRAK601',
            'biodata' => $this->profilModel->getBiodata()
        ];
        
        return view('profil', $data);
    }
}