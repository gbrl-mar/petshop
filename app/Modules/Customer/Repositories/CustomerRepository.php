<?php

namespace App\Modules\Customer\Repositories;
use App\Modules\Customer\Entities\Customer;

class CustomerRepository{
     public function findAll(){
        return Customer::all();
    }

    public function findById(int $id){
        return Customer::find($id);
    }

    public function create(array $data){
        return Customer::create($data);
    }

    public function update(int $id, array $data){
        $detail= Customer::find($id);
        if(!$detail){
            return null;
        }
        $detail->update($data);
        return $detail;
    }
    public function delete(int $id){
        $detail= Customer::find($id);
        if(!$detail){
            return null;
        }
        $detail->delete();
        return true;
    }
}