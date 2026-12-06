<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    // عرض جميع المنتجات
    public function all()
    {
        return Product::all();
    }

    // البحث عن منتج بواسطة الرقم
    public function findById($id)
    {
        return Product::find($id);
    }

    // إضافة منتج جديد
    public function create(array $data)
    {
        return Product::create($data);
    }

    // حذف منتج
    public function delete($id)
    {
        return Product::destroy($id);
    }
}