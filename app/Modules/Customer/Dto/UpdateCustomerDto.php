<?php

namespace App\Modules\Customer\DTO;

class UpdateCustomerDto
{
    public ?string $nama;
    public ?string $alamat;
    public ?string $tanggal_lahir;
    public ?string $no_telp;

    public function __construct($nama = null, $alamat = null, $tanggal_lahir = null, $no_telp = null)
    {
        $this->nama = $nama;
        $this->alamat = $alamat;
        $this->tanggal_lahir = $tanggal_lahir;
        $this->no_telp = $no_telp;
    }

    public static function fromRequest($request): self
    {
        return new self(
            $request->nama ?? null,
            $request->alamat ?? null,
            $request->tanggal_lahir ?? null,
            $request->no_telp ?? null
        );
    }
}
