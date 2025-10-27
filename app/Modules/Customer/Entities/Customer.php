<?php

namespace App\Modules\Customer\Entities;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model{
    use HasFactory;
    protected $table = "customer";
    protected $primaryKey = "id_customer";  
    protected $fillable = [
        "nama",
        "alamat",
        "tanggal_lahir",
        "no_telp",
        "created_at",
        "updated_at",
    ];

    
}