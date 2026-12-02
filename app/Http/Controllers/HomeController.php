<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = [
            [
                'id' => 1,
        'name' => 'Kaos Premium',
        'category' => 'T-Shirt',
        'price' => 85000,
        'image' => 'kaos.jpg',
        'badge' => 'BEST SELLER',
        'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
    ],
    [
        'id' => 2,
        'name' => 'Celana Jeans',
        'category' => 'Pants',
        'price' => 150000,
        'image' => 'jeans.jpg',
        'badge' => 'NEW',
        'sizes' => ['28', '29', '30', '31', '32']
    ],
    [
        'id' => 3,
        'name' => 'Sepatu Sneakers',
        'category' => 'Footwear',
        'price' => 250000,
        'image' => 'sepatu.jpg',
        'badge' => 'POPULAR',
        'sizes' => ['39', '40', '41', '42', '43']
    ],
    [
        'id' => 4,
        'name' => 'Tas Fashion',
        'category' => 'Accessories',
        'price' => 175000,
        'image' => 'tas.jpg',
        'badge' => null,
        'sizes' => ['One Size']
    ],
    [
        'id' => 5,
        'name' => 'Hoodie Casual',
        'category' => 'Outerwear',
        'price' => 185000,
        'image' => 'hoodie.jpg',
        'badge' => 'NEW',
        'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
    ],
    [
        'id' => 6,
        'name' => 'Jaket Streetwear',
        'category' => 'Outerwear',
        'price' => 220000,
        'image' => 'jaket.jpg',
        'badge' => null,
        'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
    ],
    [
        'id' => 7,
        'name' => 'Kemeja Minimalis',
        'category' => 'Shirt',
        'price' => 135000,
        'image' => 'kemeja.jpg',
        'badge' => 'NEW',
        'sizes' => ['S', 'M', 'L', 'XL', 'XXL']
    ],
    [
        'id' => 8,
        'name' => 'Sneakers Classic',
        'category' => 'Footwear',
        'price' => 275000,
        'image' => 'sneakers.jpg',
        'badge' => 'TRENDING',
        'sizes' => ['39', '40', '41', '42', '43']
            ],
        ];

        return view('home', compact('products'));
    }
}
