<?php

namespace App\Models;

use CodeIgniter\Model;

class ImagenesModel extends Model
{
    protected $table = 'imagenes';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'titulo',
        'descripcion',
        'archivo',
        'usuario_id'
    ];
}