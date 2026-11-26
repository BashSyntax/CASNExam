<?php

namespace App\Models;

use CodeIgniter\Model;

class ReferenceModel extends Model
{
    protected $table         = 'references_catalog';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'title', 'ref_type', 'issuer', 'year', 'summary', 'key_points', 'url', 'created_at',
    ];
}

