<?php

namespace App\Models;

use Illuminate\Container\Attributes\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;
    // izinkan semua kolom diisi secara massak (mass assignment)
    protected $guarded = [];

    // format data saat dipanggil
    protected $casts = [
        'is_available' => 'boolean',
    ];

    // sembunyikan kolom tertentu
    protected $hidden = ['image_path'];

    //sisipkan data baru pada objek produk
    protected $appends = ['image_url'];

    // format alamat gambar  menjadi url
    // use illuminate\Database\Eloquent\casts\attribute;
    public function imageUrl(): Attribute
    {

        // use illuminate\support\facades\storage;
        return Attribute::make(
            // get: format data saat dipanggil dari database
            // ternary (short) if untuk memeriksa kolom image_path
           get: fn() => $this->image_path
           // return url foto
           ? Storage::disk('public')
           ->url($this->image_path)
           // return null jika tidak ada 
           :null
           
            //set: format data yang akan disimpan ke database
        );
    }
    // ini sambungannya...
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
}
