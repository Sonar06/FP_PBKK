<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\PdfGenerator;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $keyword = $this->request->getGet('q');
        $role    = $this->request->getGet('role');

        $builder = $this->userModel;

        if (! empty($role)) {
            $builder = $builder->where('role', $role);
        }

        if (! empty($keyword)) {
            $builder = $builder->groupStart()
                ->like('name', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }

        return view('admin/users/index', [
            'title'      => "Manajemen Pengguna & Role - Teras Nya'i",
            'users'      => $builder->orderBy('id', 'DESC')->findAll(),
            'keyword'    => $keyword,
            'activeRole' => $role,
        ]);
    }

    public function exportPdf()
    {
        $keyword  = $this->request->getGet('q');
        $role     = $this->request->getGet('role');
        $download = (bool) $this->request->getGet('download');

        $builder = $this->userModel;

        if (! empty($role)) {
            $builder = $builder->where('role', $role);
        }

        if (! empty($keyword)) {
            $builder = $builder->groupStart()
                ->like('name', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }

        $users = $builder->orderBy('id', 'DESC')->findAll();

        $filters = [];
        if (! empty($role)) {
            $filters[] = 'Role: ' . strtoupper($role);
        }
        if (! empty($keyword)) {
            $filters[] = 'Pencarian: "' . $keyword . '"';
        }

        return PdfGenerator::render('admin/pdf/users', [
            'reportTitle'   => 'Laporan Data Pengguna & Role',
            'filterSummary' => ! empty($filters) ? 'Filter aktif — ' . implode(' | ', $filters) : 'Semua Role & Pengguna',
            'printedAt'     => date('d/m/Y H:i'),
            'printedBy'     => session()->get('name') ?? 'Admin',
            'users'         => $users,
        ], 'laporan-pengguna-' . date('Ymd-His') . '.pdf', 'A4', 'portrait', $download);
    }

    public function updateRole(int $id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $newRole = (string) $this->request->getPost('role');

        if (! in_array($newRole, ['admin', 'karyawan', 'customer'], true)) {
            return redirect()->to('/admin/users')->with('error', 'Status role tidak valid.');
        }

        if ((int) $user['id'] === (int) session()->get('user_id') && $newRole !== 'admin') {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $this->userModel->update($id, ['role' => $newRole]);

        return redirect()->to('/admin/users')->with(
            'success',
            'Status ' . $user['name'] . ' berhasil diubah menjadi ' . strtoupper($newRole) . '.'
        );
    }

    public function delete(int $id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        if ((int) $user['id'] === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/admin/users')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}