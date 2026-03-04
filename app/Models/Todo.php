<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{ 
    // Champs autorisés à l'écriture 
    protected $fillable = [ 
        'title', 
        'description', 
        'completed', 
        'priority', 
    ]; 
} 
