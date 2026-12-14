<?php

namespace App\Controllers;

use App\Models\ProductModel;

class CartController extends BaseController
{
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index(): string
    {
        $cart  = session()->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += (float) $item['price'] * (int) $item['qty'];
        }

        return view('frontend/cart', [
            'title' => "Keranjang Belanja - Kedai Teras Nya'i",
            'cart'  => $cart,
            'total' => $total,
        ]);
    }

    public function add(int $productId)
    {
        $product = $this->productModel->find($productId);

        if (! $product) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan.');
        }

        $availableStock = (int) ($product['stock'] ?? 0);

        if (! (int) $product['is_available'] || $availableStock <= 0) {
            return redirect()->back()->with('error', 'Maaf, menu ini sedang habis.');
        }

        $qty        = max(1, (int) ($this->request->getPost('qty') ?? 1));
        $cart       = session()->get('cart') ?? [];
        $currentQty = isset($cart[$productId]) ? (int) $cart[$productId]['qty'] : 0;

        if ($currentQty + $qty > $availableStock) {
            return redirect()->back()->with('error', 'Maaf, jumlah pesanan melebihi ketersediaan menu saat ini.');
        }

        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] += $qty;
        } else {
            $cart[$productId] = [
                'id'        => (int) $product['id'],
                'name'      => $product['name'],
                'price'     => (float) $product['price'],
                'thumbnail' => $product['thumbnail'],
                'qty'       => $qty,
            ];
        }

        session()->set('cart', $cart);

        return redirect()->back()->with('success', $product['name'] . ' berhasil dimasukkan ke keranjang.');
    }

    public function update()
    {
        $quantities  = $this->request->getPost('qty') ?? [];
        $cart        = session()->get('cart') ?? [];
        $stockNotice = false;

        foreach ($quantities as $productId => $qty) {
            $productId = (int) $productId;
            $qty       = (int) $qty;

            if (! isset($cart[$productId])) {
                continue;
            }

            if ($qty <= 0) {
                unset($cart[$productId]);
                continue;
            }

            $product        = $this->productModel->find($productId);
            $availableStock = (int) ($product['stock'] ?? 0);

            if (! $product || ! (int) $product['is_available'] || $availableStock <= 0) {
                unset($cart[$productId]);
                $stockNotice = true;
                continue;
            }

            if ($qty > $availableStock) {
                $cart[$productId]['qty'] = $availableStock;
                $stockNotice             = true;
            } else {
                $cart[$productId]['qty'] = $qty;
            }
        }

        session()->set('cart', $cart);

        if ($stockNotice) {
            return redirect()->to('/cart')->with('error', 'Sebagian jumlah pesanan disesuaikan dengan ketersediaan menu saat ini.');
        }

        return redirect()->to('/cart')->with('success', 'Jumlah pesanan diperbarui.');
    }

    public function remove($productId)
    {
        $productId = (int) $productId;
        $cart      = session()->get('cart') ?? [];

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->set('cart', $cart);
        }

        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->remove('cart');

        return redirect()->to('/cart')->with('success', 'Keranjang dikosongkan.');
    }

    public function checkoutWa()
    {
        $cart = session()->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        $lines      = ["Halo Kedai Teras Nya'i, saya ingin memesan:"];
        $orderItems = [];
        $total      = 0.0;
        $totalQty   = 0;

        foreach ($cart as $item) {
            $productId = (int) $item['id'];
            $qty       = max(1, (int) $item['qty']);

            $row = $db->query(
                'SELECT id, name, price, stock, is_available FROM products WHERE id = ? FOR UPDATE',
                [$productId]
            )->getRowArray();

            if (! $row || ! (int) $row['is_available'] || (int) $row['stock'] < $qty) {
                $db->transRollback();
                $namaProduk = $row['name'] ?? ($item['name'] ?? 'Menu');

                return redirect()->to('/cart')
                    ->with('error', 'Stok untuk "' . $namaProduk . '" tidak mencukupi atau sudah habis.');
            }

            $newStock    = (int) $row['stock'] - $qty;
            $isAvailable = $newStock > 0 ? 1 : 0;

            $db->table('products')
                ->where('id', $productId)
                ->update([
                    'stock'        => $newStock,
                    'is_available' => $isAvailable,
                ]);

            $price    = (float) $row['price'];
            $subtotal = $price * $qty;
            $total   += $subtotal;
            $totalQty += $qty;

            $orderItems[] = [
                'product_id'   => (int) $row['id'],
                'product_name' => $row['name'],
                'qty'          => $qty,
                'price'        => $price,
                'subtotal'     => $subtotal,
            ];

            $lines[] = '- ' . $row['name'] . ' (' . $qty . 'x) = Rp ' . number_format($subtotal, 0, ',', '.');
        }

        $now = date('Y-m-d H:i:s');
        $db->table('orders')->insert([
            'user_id'      => session()->get('user_id') ? (int) session()->get('user_id') : null,
            'channel'      => 'whatsapp',
            'total_items'  => $totalQty,
            'total_amount' => $total,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $orderId = (int) $db->insertID();

        foreach ($orderItems as &$oi) {
            $oi['order_id'] = $orderId;
        }
        unset($oi);

        if (! empty($orderItems)) {
            $db->table('order_items')->insertBatch($orderItems);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to('/cart')->with('error', 'Gagal memproses pesanan, silakan coba lagi.');
        }

        $db->transCommit();
        session()->remove('cart');

        $lines[] = 'Total: *Rp ' . number_format($total, 0, ',', '.') . '*';
        $waText  = urlencode(implode("\n", $lines));
        $waUrl   = 'https://wa.me/628122228023?text=' . $waText;

        return redirect()->to($waUrl);
    }
}