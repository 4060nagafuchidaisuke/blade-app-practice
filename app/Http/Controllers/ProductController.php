<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // データをproductsに渡す。
    public function index()
    {
        $pageTitle = '商品一覧';

        $products = ['ノートパソコン', 'ワイヤレスマウス', 'USBハブ'];

        $product = [
            $name => 'products',
            $category => ['電子機器', '周辺機器', ''],
            $price => [89800, 1980, 2480],
            $in_stock => true,
        ];
    }
}
