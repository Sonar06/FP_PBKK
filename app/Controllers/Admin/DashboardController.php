<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $userModel     = new UserModel();
        $db            = \Config\Database::connect();

        $monthlyRevenue = array_fill(0, 12, 0.0);
        $monthlyItems   = array_fill(0, 12, 0);

        if ($db->tableExists('orders')) {
            $year = date('Y');
            $rows = $db->query(
                'SELECT MONTH(created_at) AS bulan,
                        COALESCE(SUM(total_amount), 0) AS total_pendapatan,
                        COALESCE(SUM(total_items), 0) AS total_item
                 FROM orders
                 WHERE YEAR(created_at) = ?
                 GROUP BY MONTH(created_at)',
                [$year]
            )->getResultArray();

            foreach ($rows as $r) {
                $idx = (int) $r['bulan'] - 1;
                if ($idx >= 0 && $idx < 12) {
                    $monthlyRevenue[$idx] = (float) $r['total_pendapatan'];
                    $monthlyItems[$idx]   = (int) $r['total_item'];
                }
            }
        }

        $totalRevenue = array_sum($monthlyRevenue);
        $totalOrders  = $db->tableExists('orders')
            ? (int) $db->table('orders')->where('YEAR(created_at)', date('Y'))->countAllResults()
            : 0;

        return view('admin/dashboard', [
            'title'            => "Dashboard - Teras Nya'i",
            'totalCategories'  => $categoryModel->countAllResults(),
            'totalProducts'    => $productModel->countAllResults(),
            'totalUsers'       => $userModel->countAllResults(),
            'totalRevenue'     => $totalRevenue,
            'totalOrders'      => $totalOrders,
            'monthlyRevenue'   => $monthlyRevenue,
            'monthlyItems'     => $monthlyItems,
            'lowStockProducts' => $productModel->where('stock <=', 5)->orderBy('stock', 'ASC')->findAll(),
        ]);
    }
}