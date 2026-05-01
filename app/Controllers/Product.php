<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Product extends BaseController
{
    public function index()
    {
        $model = new ProductModel();

        $keyword = $this->request->getGet('search');

        if ($keyword) {
            $products = $model->like('name', $keyword)->paginate(5);
        } else {
            $products = $model->paginate(5);
        }

        $data = [
            'products' => $products,
            'pager' => $model->pager,
            'search' => $keyword
        ];

        return view('products/index', $data);
    }

    public function create()
    {
        return view('products/create', [
            'validation' => \Config\Services::validation(),
            'old' => [],
        ]);
    }

    public function store()
    {
        $model = new ProductModel();

        $model->save([
            'name' => $this->request->getPost('name'),
            'price' => $this->request->getPost('price')
        ]);

        return redirect()->to('/products');
    }

    public function edit($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return redirect()->to('/products');
        }

        return view('products/edit', [
            'product' => $product
        ]);
    }

    public function update($id)
    {
        $model = new ProductModel();

        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'price' => $this->request->getPost('price')
        ]);

        return redirect()->to('/products');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $model->delete($id);

        return redirect()->to('/products');
    }

    // API
    public function api()
    {
        $model = new ProductModel();
        return $this->response->setJSON($model->findAll());
    }
}