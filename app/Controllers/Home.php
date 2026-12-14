<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $featured     = $productModel->where('is_featured', 1)->findAll(4);

        return view('frontend/home', [
            'title'            => "Kedai Teras Nya'i - Betah Manisnya, Nagih Pedasnya!",
            'featuredProducts' => $featured,
        ]);
    }

    public function menu(): string
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $activeCategory = $this->request->getGet('kategori');
        $keyword        = $this->request->getGet('q');

        return view('frontend/menu', [
            'title'          => "Daftar Menu - Kedai Teras Nya'i",
            'categories'     => $categoryModel->findAll(),
            'products'       => $productModel->getProductsWithCategory($activeCategory, $keyword),
            'activeCategory' => $activeCategory,
            'keyword'        => $keyword,
        ]);
    }

    public function kontak(): string
    {
        return view('frontend/kontak', [
            'title' => "Kontak & Lokasi - Kedai Teras Nya'i",
        ]);
    }

    public function penawaran(): string
    {
        return view('frontend/penawaran', [
            'title' => "Penawaran & Promo - Kedai Teras Nya'i",
        ]);
    }

    public function catering(): string
    {
        return view('frontend/catering', [
            'title' => "Layanan Catering - Kedai Teras Nya'i",
        ]);
    }

    public function ceritaNyai(): string
    {
        return view('frontend/cerita_nyai', [
            'title' => "Cerita Nya'i - Kedai Teras Nya'i",
        ]);
    }

    public function crewOutlet(): string
    {
        return view('frontend/crew_outlet', [
            'title' => "Crew Outlet & Karir - Kedai Teras Nya'i",
        ]);
    }

    public function subscribe()
    {
        $email = $this->request->getPost('email');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Masukkan alamat email yang valid.');
        }

        return redirect()->back()->with('success', 'Terima kasih telah berlangganan newsletter Teras Nya\'i!');
    }
}