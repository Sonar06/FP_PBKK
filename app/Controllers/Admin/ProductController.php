<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\PdfGenerator;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    protected ProductModel $productModel;
    protected CategoryModel $categoryModel;
    protected ProductImageModel $productImageModel;

    public function __construct()
    {
        $this->productModel      = new ProductModel();
        $this->categoryModel     = new CategoryModel();
        $this->productImageModel = new ProductImageModel();
    }

    public function index(): string
    {
        $categorySlug = $this->request->getGet('kategori');
        $keyword      = $this->request->getGet('q');

        return view('admin/products/index', [
            'title'          => "Kelola Produk & Stok - Teras Nya'i",
            'products'       => $this->productModel->getProductsWithCategory($categorySlug, $keyword),
            'categories'     => $this->categoryModel->findAll(),
            'activeCategory' => $categorySlug,
            'keyword'        => $keyword,
        ]);
    }

    public function exportPdf()
    {
        $categorySlug = $this->request->getGet('kategori');
        $keyword      = $this->request->getGet('q');
        $download     = (bool) $this->request->getGet('download');

        $products = $this->productModel->getProductsWithCategory($categorySlug, $keyword);

        $filters = [];
        if (! empty($categorySlug)) {
            $filters[] = 'Kategori: ' . $categorySlug;
        }
        if (! empty($keyword)) {
            $filters[] = 'Pencarian: "' . $keyword . '"';
        }

        return PdfGenerator::render('admin/pdf/products', [
            'reportTitle'   => 'Laporan Data Produk & Stok Menu',
            'filterSummary' => ! empty($filters) ? 'Filter aktif — ' . implode(' | ', $filters) : 'Semua Kategori & Menu',
            'printedAt'     => date('d/m/Y H:i'),
            'printedBy'     => session()->get('name') ?? 'Admin',
            'products'      => $products,
        ], 'laporan-produk-' . date('Ymd-His') . '.pdf', 'A4', 'portrait', $download);
    }

    public function create(): string
    {
        return view('admin/products/create', [
            'title'      => "Tambah Menu - Teras Nya'i",
            'categories' => $this->categoryModel->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'category_id' => 'required|is_not_unique[categories.id]',
            'name'        => 'required|min_length[2]|max_length[150]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'permit_empty|integer|greater_than_equal_to[0]',
            'thumbnail'   => 'permit_empty|is_image[thumbnail]|max_size[thumbnail,2048]',
        ];

        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();

            return redirect()->back()
                ->withInput()
                ->with('error', reset($errors));
        }

        $name          = trim((string) $this->request->getPost('name'));
        $stockInput    = $this->request->getPost('stock');
        $stock         = ($stockInput !== null && $stockInput !== '')
            ? max(0, (int) $stockInput)
            : (int) $product['stock'];
        $thumbnailName = null;

        $thumbnailFile = $this->request->getFile('thumbnail');
        if ($thumbnailFile && $thumbnailFile->isValid() && ! $thumbnailFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/products';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $thumbnailName = $thumbnailFile->getRandomName();
            $thumbnailFile->move($uploadDir, $thumbnailName);
        }

        $productId = $this->productModel->insert([
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => $this->generateUniqueSlug($name),
            'description'  => trim((string) $this->request->getPost('description')),
            'price'        => (float) $this->request->getPost('price'),
            'stock'        => $stock,
            'thumbnail'    => $thumbnailName,
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
            'is_available' => ($this->request->getPost('is_available') && $stock > 0) ? 1 : 0,
        ]);

        $this->handleGalleryUploads((int) $productId);

        return redirect()->to('/admin/products')
            ->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Menu tidak ditemukan.');
        }

        return view('admin/products/edit', [
            'title'      => "Edit Menu - Teras Nya'i",
            'product'    => $product,
            'categories' => $this->categoryModel->findAll(),
            'images'     => $this->productImageModel->where('product_id', $id)->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Menu tidak ditemukan.');
        }

        $rules = [
            'category_id' => 'required|is_not_unique[categories.id]',
            'name'        => 'required|min_length[2]|max_length[150]',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'stock'       => 'permit_empty|integer|greater_than_equal_to[0]',
            'thumbnail'   => 'permit_empty|is_image[thumbnail]|max_size[thumbnail,2048]',
        ];

        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();

            return redirect()->back()
                ->withInput()
                ->with('error', reset($errors));
        }

        $name          = trim((string) $this->request->getPost('name'));
        $stockInput    = $this->request->getPost('stock');
        $stock         = ($stockInput !== null && $stockInput !== '')
            ? max(0, (int) $stockInput)
            : (int) $product['stock'];
        $thumbnailName = $product['thumbnail'];

        $thumbnailFile = $this->request->getFile('thumbnail');
        if ($thumbnailFile && $thumbnailFile->isValid() && ! $thumbnailFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/products';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            if (! empty($thumbnailName) && is_file($uploadDir . '/' . $thumbnailName)) {
                unlink($uploadDir . '/' . $thumbnailName);
            }

            $thumbnailName = $thumbnailFile->getRandomName();
            $thumbnailFile->move($uploadDir, $thumbnailName);
        }

        $slug = ($name !== $product['name'])
            ? $this->generateUniqueSlug($name, $id)
            : $product['slug'];

        $this->productModel->update($id, [
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'price'        => (float) $this->request->getPost('price'),
            'stock'        => $stock,
            'thumbnail'    => $thumbnailName,
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
            'is_available' => ($this->request->getPost('is_available') && $stock > 0) ? 1 : 0,
        ]);

        $this->handleGalleryUploads($id);

        return redirect()->to('/admin/products')
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    public function updateStock(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $stock = max(0, (int) $this->request->getPost('stock'));

        $this->productModel->update($id, [
            'stock'        => $stock,
            'is_available' => $stock > 0 ? 1 : 0,
        ]);

        return redirect()->back()->with(
            'success',
            'Stok ' . $product['name'] . ' diperbarui menjadi ' . $stock . '.'
        );
    }

    public function delete(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            return redirect()->to('/admin/products')->with('error', 'Menu tidak ditemukan.');
        }

        $uploadDir = FCPATH . 'uploads/products';

        if (! empty($product['thumbnail']) && is_file($uploadDir . '/' . $product['thumbnail'])) {
            unlink($uploadDir . '/' . $product['thumbnail']);
        }

        $galleryImages = $this->productImageModel->where('product_id', $id)->findAll();
        foreach ($galleryImages as $img) {
            $fileName = $img['image_path'] ?? $img['image'] ?? '';
            if ($fileName !== '' && is_file($uploadDir . '/' . $fileName)) {
                unlink($uploadDir . '/' . $fileName);
            }
        }

        $this->productImageModel->where('product_id', $id)->delete();
        $this->productModel->delete($id);

        return redirect()->to('/admin/products')
            ->with('success', 'Menu berhasil dihapus.');
    }

    public function deleteImage(int $imageId)
    {
        $image = $this->productImageModel->find($imageId);

        if (! $image) {
            return redirect()->back()->with('error', 'Foto galeri tidak ditemukan.');
        }

        $fileName  = $image['image_path'] ?? $image['image'] ?? '';
        $uploadDir = FCPATH . 'uploads/products';

        if ($fileName !== '' && is_file($uploadDir . '/' . $fileName)) {
            unlink($uploadDir . '/' . $fileName);
        }

        $this->productImageModel->delete($imageId);

        return redirect()->back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function handleGalleryUploads(int $productId): void
    {
        $files = $this->request->getFileMultiple('images');

        if (empty($files)) {
            return;
        }

        $uploadDir = FCPATH . 'uploads/products';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $columnName = in_array('image_path', $this->productImageModel->allowedFields, true)
            ? 'image_path'
            : 'image';

        foreach ($files as $file) {
            if ($file->isValid() && ! $file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move($uploadDir, $newName);

                $this->productImageModel->insert([
                    'product_id' => $productId,
                    $columnName  => $newName,
                ]);
            }
        }
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = url_title($name, '-', true);
        $slug     = $baseSlug;
        $counter  = 1;

        while (true) {
            $builder = $this->productModel->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }

            if (! $builder->first()) {
                return $slug;
            }

            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
    }
}