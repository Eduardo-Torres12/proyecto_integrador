<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class GalleryController extends BaseController
{
    public function index()
    {
        if (!session()->get("loggedIn")) {
            return redirect()->to("/login");
        }

        $folder = FCPATH . "uploads";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $images = array_values(array_filter(scandir($folder), function ($file) {
            return !in_array($file, ['.', '..']);
        }));

        return view("gallery/index", ["images" => $images]);
    }

    public function upload()
    {
        if (!session()->get("loggedIn")) {
            return redirect()->to("/login");
        }

        $file = $this->request->getFile("imagen");

        if (!$file->isValid()) {
            return redirect()->back()->with("error", "Archivo inválido");
        }

        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ["jpg", "jpeg", "png", "gif"])) {
            return redirect()->back()->with("error", "Formato no permitido");
        }

        $folder = FCPATH . "uploads";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $newName = $file->getRandomName();
        $file->move($folder, $newName);

        return redirect()->to("/gallery");
    }
}
