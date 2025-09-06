<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apriori extends Model
{
    use HasFactory;

    protected $table = 'apriori'; 

    protected $fillable = [
        'itemset',
        'support',
        'periode',
    ];

    protected $casts = [
        'itemset' => 'array', 
    ];
}