<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ImageModel;
use CodeIgniter\Controller;

class AdminController extends Controller
{
    private function ensureAdmin()
    {
        if (! session()->get('loggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to(site_url('login'));
        }
    }

    public function users()
    {
        $this->ensureAdmin();
        $userModel = new UserModel();
        $users = $userModel->orderBy('created_at','DESC')->findAll();
        return view('admin/users', ['users' => $users]);
    }

    public function gallery($userId = null)
    {
        $this->ensureAdmin();
        if (!$userId) return redirect()->to(site_url('admin/users'));

        $uploadDir = WRITEPATH . "uploads/user_{$userId}/";
        $files = [];
        if (is_dir($uploadDir)) $files = array_values(array_diff(scandir($uploadDir), ['.','..']));

        return view('admin/gallery', ['userId' => $userId, 'images' => $files]);
    }

    public function delete($userId = null)
    {
        $this->ensureAdmin();
        if (! $userId) return redirect()->to(site_url('admin/users'));

        $imageModel = new ImageModel();
        $images = $imageModel->where('user_id', $userId)->findAll();

        foreach ($images as $img) {
            $p = WRITEPATH . "uploads/user_{$userId}/{$img['filename']}";
            if (file_exists($p)) @unlink($p);
        }
        $imageModel->where('user_id', $userId)->delete();

        $userModel = new UserModel();
        $userModel->delete($userId);

        return redirect()->to(site_url('admin/users'))->with('message','Usuario borrado.');
    }

    public function edit($userId = null)
    {
        $this->ensureAdmin();
        $userModel = new UserModel();
        $user = $userModel->find($userId);
        return view('admin/edit', ['user' => $user]);
    }

    public function update($userId = null)
    {
        $this->ensureAdmin();
        $userModel = new UserModel();
        $userModel->update($userId, $this->request->getPost());
        return redirect()->to(site_url('admin/users'))->with('message','Usuario actualizado.');
    }
}
