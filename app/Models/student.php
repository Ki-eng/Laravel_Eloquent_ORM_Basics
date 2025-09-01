<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class student extends Model
{
    use HasFactory;

    protected $attributes = [
        'city' => "No city given",
    ];

    public $timestamps = false;

    protected $primaryKey = 'stu_id';

    protected $table = 'my_table';

    
}
