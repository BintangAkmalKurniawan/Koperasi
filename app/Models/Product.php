<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 
        'description',
        'price',
        'stock',
        'image',
        'id_user',
    ];

    protected $dates = ['deleted_at'];

    public function anggota()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function thumbnail()
    {
        return $this->belongsTo(ProductImage::class, 'thumbnail_id');
    }
}