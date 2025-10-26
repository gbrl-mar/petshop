<?php

namespace App\Modules\Product\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\Product\Models\Product;
use App\Modules\Product\Services\ProductServices;
use App\Modules\Product\Dto\CreateProductDTO;
use App\Modules\Product\Dto\UpdateProductDTO;



class ProductController extends Controller
{
    public function __construct(protected ProductServices $productServices)
    {
    }

    public function index()
    {
        return response()->json($this->productServices->listAllProducts());
    }

    public function show($id)
    {
        return response()->json($this->productServices->getProductDetails($id));
    }

    public function store(Request $request)
    {
        $dto = CreateProductDTO::fromRequest($request->all());
        return response()->json($this->productServices->addNewProduct($dto));
    }

    public function update(Request $request, $id)
    {
        $dto = UpdateProductDTO::fromRequest($request->all());
        return response()->json($this->productServices->modifyProduct($id, $dto));
    }
    
    public function destroy($id)
    {
        return response()->json($this->productServices->removeProduct($id));
    }

}
