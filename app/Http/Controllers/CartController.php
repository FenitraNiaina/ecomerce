<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $productId = $request->id;
        $product = Product::findOrFail($productId);

        $cart = session()->get('cart', []);

        if(isset($cart[$productId])){
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                "nom_produit" => $product->nom_produit,
                "prix" => $product->prix,
                "image" => $product->image,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'count' => count($cart)
        ]);
    }

    public function remove(Request $request)
    {
        $productId = $request->id;
        $cart = session()->get('cart', []);

        if(isset($cart[$productId])){
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'count' => count($cart)
        ]);
    }
    public function update(Request $request)
    {
        $id = $request->id;
        $quantity = $request->quantity;
        $cart = session()->get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['quantity'] = max(1, $quantity); // Minimum 1
            session()->put('cart', $cart);
        }

        return response()->json([
            'quantity' => $cart[$id]['quantity'] ?? 0,
            'total' => number_format($cart[$id]['prix'] * $cart[$id]['quantity'], 2),
            'cart_total' => number_format(collect($cart)->sum(fn($item) => $item['prix'] * $item['quantity']), 2)
        ]);
    }
}
