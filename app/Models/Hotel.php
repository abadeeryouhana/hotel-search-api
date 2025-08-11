<?php
// app/Models/Hotel.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'name', 'location', 'price', 'rating', 'image',
        'check_in', 'check_out', 'guests', 'supplier_name'
    ];
}
