<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\PdfGenerator;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/categories/index', [
            'title'      => 'Kelola Kategori Menu',
            'categories' => $this->categoryModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function exportPdf()
    {
        $download   = (bool) $this->request->getGet('download');
        $categories = $this->categoryModel->orderBy('id', 'DESC')->findAll();

        return PdfGenerator::render('admin/pdf/categories', [
            'reportTitle'   => 'Laporan Data Kategori Menu',
            'filterSummary' => 'Seluruh kategori menu yang terdaftar',
            'printedAt'     => date('d/m/Y H:i'),
            'printedBy'     => session()->get('name') ?? 'Admin',
            'categories'    => $categories,
        ], 'laporan-kategori-' . date('Ymd-His') . '.pdf', 'A4', 'portrait', $download);
    }

    public function create()
    {
        return view('admin/categories/create', [
            'title' => 'Tambah Kategori Baru',
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[categories.name]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = (string) $this->request->getPost('name');

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/categories/edit', [
            'title'    => 'Edit Kategori',
            'category' => $category,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'name' => "required|min_length[3]|max_length[100]|is_unique[categories.name,id,{$id}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = (string) $this->request->getPost('name');

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->categoryModel->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}