<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\PdfGenerator;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $month         = $this->resolveMonth();
        $data          = $this->getDashboardData($month);
        $data['title'] = "Dashboard - Teras Nya'i";

        return view('admin/dashboard', $data);
    }

    public function exportPdf()
    {
        $download = (bool) $this->request->getGet('download');
        $month    = $this->resolveMonth();
        $data     = $this->getDashboardData($month);

        $data['reportTitle']   = 'Laporan Ringkasan Dashboard, Grafik Bulanan & Harian';
        $data['filterSummary'] = 'Periode Tahun ' . date('Y') . ' — Rincian Harian Bulan ' . $data['selectedMonthName'] . ' — Stok Menipis/Habis (≤ 5 Porsi)';
        $data['printedAt']     = date('d/m/Y H:i');
        $data['printedBy']     = session()->get('name') ?? 'Admin';

        return PdfGenerator::render(
            'admin/pdf/dashboard',
            $data,
            'laporan-dashboard-' . date('Ymd-His') . '.pdf',
            'A4',
            'portrait',
            $download
        );
    }

    private function resolveMonth(): int
    {
        $month = (int) ($this->request->getGet('bulan') ?? date('n'));

        return ($month >= 1 && $month <= 12) ? $month : (int) date('n');
    }

    private function getDashboardData(int $selectedMonth): array
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $userModel     = new UserModel();
        $db            = \Config\Database::connect();

        $year        = (int) date('Y');
        $daysInMonth = (int) date('t', mktime(0, 0, 0, $selectedMonth, 1, $year));

        $monthlyRevenue = array_fill(0, 12, 0.0);
        $monthlyItems   = array_fill(0, 12, 0);
        $dailyRevenue   = array_fill(1, $daysInMonth, 0.0);
        $dailyItems     = array_fill(1, $daysInMonth, 0);

        if ($db->tableExists('orders')) {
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

            $dailyRows = $db->query(
                'SELECT DAY(created_at) AS hari,
                        COALESCE(SUM(total_amount), 0) AS total_pendapatan,
                        COALESCE(SUM(total_items), 0) AS total_item
                 FROM orders
                 WHERE YEAR(created_at) = ? AND MONTH(created_at) = ?
                 GROUP BY DAY(created_at)',
                [$year, $selectedMonth]
            )->getResultArray();

            foreach ($dailyRows as $r) {
                $day = (int) $r['hari'];
                if ($day >= 1 && $day <= $daysInMonth) {
                    $dailyRevenue[$day] = (float) $r['total_pendapatan'];
                    $dailyItems[$day]   = (int) $r['total_item'];
                }
            }
        }

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $totalRevenue = array_sum($monthlyRevenue);
        $totalOrders  = $db->tableExists('orders')
            ? (int) $db->table('orders')->where('YEAR(created_at)', $year)->countAllResults()
            : 0;

        return [
            'totalCategories'   => $categoryModel->countAllResults(),
            'totalProducts'     => $productModel->countAllResults(),
            'totalUsers'        => $userModel->countAllResults(),
            'totalRevenue'      => $totalRevenue,
            'totalOrders'       => $totalOrders,
            'monthlyRevenue'    => $monthlyRevenue,
            'monthlyItems'      => $monthlyItems,
            'dailyRevenue'      => $dailyRevenue,
            'dailyItems'        => $dailyItems,
            'selectedMonth'     => $selectedMonth,
            'selectedMonthName' => $monthNames[$selectedMonth] ?? date('F'),
            'daysInMonth'       => $daysInMonth,
            'lowStockProducts'  => $productModel->where('stock <=', 5)->orderBy('stock', 'ASC')->findAll(),
        ];
    }
}