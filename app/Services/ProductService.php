<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Libraries\Word\ProductListWord;

class ProductService
{
    public function getAllProducts(): Collection|LengthAwarePaginator
    {
        $page = request()->get('page');
        $perPage = request()->get('per_page', 10);
        $search = request()->get('search');
        $query = Product::query();

        $query->when($search, function ($query, $search) {
            $needle = strtolower($search);
            return $query->whereRaw('LOWER(name) LIKE ?', ['%' . $needle . '%'])
                ->orWhereRaw('LOWER(description) LIKE ?', ['%' . $needle . '%']);
        });

        if ($page) {
            return Product::paginate($perPage, ['*'], 'page', $page);
        } else {
            return Product::all();
        }
    }

    public function createProduct(array $data): Product
    {
        return Product::create($data);
    }

    public function updateProduct(Product $product, array $data): Product
    {
        DB::beginTransaction();
        try {
            $product->update($data);
            DB::commit();
            return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function generateProductListWord(Product $product): void
    {
        $word = new ProductListWord($product);
        $fileName = 'product_list_' . $product->id;

        // Save to storage/app directory (save() method automatically adds .docx extension)
        $filePathWithoutExtension = storage_path('app/' . $fileName);
        $word->create()->saveAsPdf($filePathWithoutExtension);

        // The actual file path with .pdf extension
        $filePath = $filePathWithoutExtension . '.pdf';

        // Add media from the saved file path
        $product->addMedia($filePath)
            ->toMediaCollection('product_info', 's3');

        // Clean up the temporary file. Uncomment this if you want to delete the file after adding to media collection
        // if (file_exists($filePath)) {
        //     unlink($filePath);
        // }
    }
}
