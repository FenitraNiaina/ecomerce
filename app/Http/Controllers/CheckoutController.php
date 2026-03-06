<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{

public function index()
{
    $cart = session()->get('cart');

    return view('checkout',compact('cart'));
}

public function store(Request $request)
{

$cart = session()->get('cart');

$total = 0;

foreach($cart as $item){
    $total += $item['prix'] * $item['quantity'];
}

$order = Order::create([
    'user_id'=>auth()->id(),
    'nom'=>$request->nom,
    'email'=>$request->email,
    'telephone'=>$request->telephone,
    'adresse'=>$request->adresse,
    'total'=>$total
]);

foreach($cart as $item){

OrderItem::create([
    'order_id'=>$order->id,
    'nom_produit'=>$item['nom_produit'],
    'prix'=>$item['prix'],
    'quantity'=>$item['quantity']
]);

}

return redirect()->route('payment',$order->id);

}

}
