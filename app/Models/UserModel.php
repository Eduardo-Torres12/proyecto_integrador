<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = "users";
    protected $primaryKey = "id";

    protected $allowedFields = ["email", "password", "role"];

    // Obtener usuario por email
    public function getUserByEmail($email)
    {
        return $this->where("email", $email)->first();
    }

    // Registrar usuario
    public function register($email, $password)
    {
        if ($this->getUserByEmail($email)) {
            return false;
        }

        return $this->insert([
            "email"    => $email,
            "password" => $password,
            "role"     => "user"
        ]);
    }

    // Contar usuarios
    public function countUsers()
    {
        return $this->countAllResults();
    }
}
