<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = ['name', 'description', 'provider', 'region', 'os', 'cpu_cores', 'memory_mb', 'storage_gb', 'type', 'status'];
}
