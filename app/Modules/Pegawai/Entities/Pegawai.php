<?php

namespace App\Modules\Pegawai\Entities;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pegawai extends Model{
    use HasFactory;
    protected $table = "pegawai";
    protected $primaryKey = "id_pegawai";
    protected $fillable = [
        "nama",
        "alamat",
        "tanggal_lahir",
        "jabatan",
        "no_telp",
        "username",
        "password",
        "created_at",
        "updated_at",
    ];

}