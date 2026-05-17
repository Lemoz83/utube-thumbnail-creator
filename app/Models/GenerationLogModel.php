<?php

namespace App\Models;

use CodeIgniter\Model;

class GenerationLogModel extends Model
{
    protected $table = 'generation_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['thumbnail_path', 'portrait_path', 'prompt', 'result_path'];
    protected $useTimestamps = false;
}
