<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BootcampResource extends Model
{
    use HasFactory;

    // Tell Laravel to use 'uploaded_at' instead of 'updated_at'
    const UPDATED_AT = 'uploaded_at';

    protected $fillable = [
        'module_id',
        'title',
        'upload_type',
        'file',
    ];
}
