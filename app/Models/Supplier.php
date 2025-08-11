<?php
// app/Models/Supplier.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $casts = [
        'mapping' => 'array',
        'auth' => 'array',
    ];

    protected $fillable = [
        'name', 'endpoint', 'mapping', 'auth', 'active', 'timeout'
    ];
}
