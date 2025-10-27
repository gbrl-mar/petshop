<?php

namespace App\Modules\Customer\Services;

use App\Modules\Customer\Repositories\CustomerRepository;
use App\Modules\Customer\DTO\CreateCustomerDto;
use App\Modules\Customer\DTO\UpdateCustomerDto;

class CustomerServices
{
    protected CustomerRepository $repository;

    public function __construct(CustomerRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->findAll();
    }

    public function getById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function create(CreateCustomerDto $dto)
    {
        return $this->repository->create([
            'nama' => $dto->nama,
            'alamat' => $dto->alamat,
            'tanggal_lahir' => $dto->tanggal_lahir,
            'no_telp' => $dto->no_telp,
        ]);
    }

    public function update(int $id, UpdateCustomerDto $dto)
    {
        return $this->repository->update($id, [
            'nama' => $dto->nama,
            'alamat' => $dto->alamat,
            'tanggal_lahir' => $dto->tanggal_lahir,
            'no_telp' => $dto->no_telp,
        ]);
    }

    public function delete(int $id)
    {
        return $this->repository->delete($id);
    }
}
