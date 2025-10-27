<?php

namespace App\Modules\Customer\DTO;

class CreateCustomerDto
{
    public string $nama;
    public string $alamat;
    public string $tanggal_lahir;
    public string $no_telp;

    public function __construct($nama, $alamat, $tanggal_lahir, $no_telp)
    {
        $this->nama = $nama;
        $this->alamat = $alamat;
        $this->tanggal_lahir = $tanggal_lahir;
        $this->no_telp = $no_telp;
    }

    public static function fromRequest($request): self
    {
        return new self(
            $request->nama,
            $request->alamat,
            $request->tanggal_lahir,
            $request->no_telp
        );
    }
}
