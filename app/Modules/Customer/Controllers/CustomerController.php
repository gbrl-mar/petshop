<?php

namespace App\Modules\Customer\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Customer\Services\CustomerServices;
use Illuminate\Http\Request;
use App\Modules\Customer\Service\CustomerService;
use App\Modules\Customer\DTO\CreateCustomerDto;
use App\Modules\Customer\DTO\UpdateCustomerDto;

class CustomerController extends Controller
{
    protected CustomerServices $service;

    public function __construct(CustomerServices $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll());
    }

    public function show($id)
    {
        $customer = $this->service->getById($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json($customer);
    }

    public function store(Request $request)
    {
        $dto = CreateCustomerDto::fromRequest($request);
        return response()->json($this->service->create($dto), 201);
    }

    public function update(Request $request, $id)
    {
        $dto = UpdateCustomerDto::fromRequest($request);
        $customer = $this->service->update($id, $dto);

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json($customer);
    }

    public function destroy($id)
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json(['message' => 'Customer deleted successfully']);
    }
}
