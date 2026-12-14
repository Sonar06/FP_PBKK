<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'thumbnail',
        'is_featured',
        'is_available',
    ];

    public function getProductsWithCategory(?string $categorySlug = null, ?string $keyword = null): array
    {
        $builder = $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id', 'left');

        if (! empty($categorySlug)) {
            $builder->where('categories.slug', $categorySlug);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('products.name', $keyword)
                ->orLike('products.description', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('products.id', 'DESC')->findAll();
    }
}