<?php
namespace App\Models;

use CodeIgniter\Model;

class ImageModel extends Model
{
    protected $table      = 'images';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id','filename','original_name','mime','size','created_at'];
    protected $useTimestamps = false;
}
