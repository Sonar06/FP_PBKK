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