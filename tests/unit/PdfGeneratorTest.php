<?php

use App\Libraries\PdfGenerator;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PdfGeneratorTest extends CIUnitTestCase
{
    public function testRenderProductsPdf(): void
    {
        $response = PdfGenerator::render('admin/pdf/products', [
            'reportTitle'   => 'Laporan Data Produk & Stok Menu',
            'filterSummary' => 'Semua Kategori & Menu',
            'printedAt'     => '16/12/2026 20:45',
            'printedBy'     => 'Admin',
            'products'      => [
                [
                    'name'          => 'Nasi Goreng Nya\'i',
                    'category_name' => 'Makanan Berat',
                    'price'         => 25000,
                    'stock'         => 12,
                    'is_available'  => 1,
                    'is_featured'   => 1,
                ],
            ],
        ], 'test-products.pdf');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('application/pdf', $response->getHeaderLine('Content-Type'));
        $this->assertStringContainsString('test-products.pdf', $response->getHeaderLine('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', (string) $response->getBody());
    }

    public function testRenderCategoriesPdf(): void
    {
        $response = PdfGenerator::render('admin/pdf/categories', [
            'reportTitle'   => 'Laporan Data Kategori Menu',
            'filterSummary' => 'Seluruh kategori menu yang terdaftar',
            'printedAt'     => '16/12/2026 20:45',
            'printedBy'     => 'Admin',
            'categories'    => [
                ['name' => 'Minuman', 'slug' => 'minuman', 'description' => 'Aneka minuman'],
            ],
        ], 'test-categories.pdf');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringStartsWith('%PDF-', (string) $response->getBody());
    }

    public function testRenderUsersPdf(): void
    {
        $response = PdfGenerator::render('admin/pdf/users', [
            'reportTitle'   => 'Laporan Data Pengguna & Role',
            'filterSummary' => 'Semua Role & Pengguna',
            'printedAt'     => '16/12/2026 20:45',
            'printedBy'     => 'Admin',
            'users'         => [
                ['name' => 'Budi', 'email' => 'budi@example.com', 'role' => 'admin'],
            ],
        ], 'test-users.pdf');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringStartsWith('%PDF-', (string) $response->getBody());
    }

    public function testRenderDashboardPdf(): void
    {
        $response = PdfGenerator::render('admin/pdf/dashboard', [
            'reportTitle'       => 'Laporan Ringkasan Dashboard, Grafik Bulanan & Harian',
            'filterSummary'     => 'Periode Tahun 2026',
            'printedAt'         => '16/12/2026 20:45',
            'printedBy'         => 'Admin',
            'totalRevenue'      => 1500000,
            'totalOrders'       => 42,
            'totalProducts'     => 15,
            'totalCategories'   => 4,
            'totalUsers'        => 8,
            'monthlyRevenue'    => array_replace(array_fill(0, 12, 0), [11 => 1500000]),
            'monthlyItems'      => array_replace(array_fill(0, 12, 0), [11 => 42]),
            'dailyRevenue'      => [1 => 250000, 16 => 1250000],
            'dailyItems'        => [1 => 8, 16 => 34],
            'selectedMonth'     => 12,
            'selectedMonthName' => 'Desember',
            'daysInMonth'       => 31,
            'lowStockProducts'  => [
                ['name' => 'Es Teh Manis', 'price' => 5000, 'stock' => 2],
            ],
        ], 'test-dashboard.pdf');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringStartsWith('%PDF-', (string) $response->getBody());
    }
}
