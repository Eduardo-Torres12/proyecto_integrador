<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get("loggedIn")) {
            return redirect()->to("/gallery");
        }

        return view("auth/login");
    }

    public function doLogin()
    {
        $email = trim($this->request->getPost("email"));
        $password = trim($this->request->getPost("password"));

        $user = [
            "id" => 1,
            "email" => "admin@example.com",
            "password" => "1234",
            "role" => "admin"
        ];

        if ($email === $user["email"] && $password === $user["password"]) {

            session()->set([
                "id"        => $user["id"],
                "email"     => $user["email"],
                "role"      => $user["role"],
                "loggedIn"  => true
            ]);

            return redirect()->to("/gallery");
        }

        return redirect()
            ->back()
            ->with("error", "Credenciales incorrectas")
            ->withInput();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to("/login");
    }
}
