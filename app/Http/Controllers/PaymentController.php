<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Order;

class PaymentController extends Controller
{

    public function index(Order $order)
    {
        $order->load('items');
        return view('payment',compact('order'));
    }

    public function stripe(Order $order)
    {

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([

        'payment_method_types'=>['card'],

        'line_items'=>[[
        'price_data'=>[
        'currency'=>'eur',
        'product_data'=>[
        'name'=>'Commande #'.$order->id
        ],
        'unit_amount'=>$order->total * 100
        ],
        'quantity'=>1
        ]],

        'mode'=>'payment',

        'success_url'=>route('success').'?order='.$order->id,

        'cancel_url'=>route('cart.index')

        ]);

        return redirect($session->url);

    }

    public function success(Request $request)
    {

        $order = Order::find($request->order);

        $order->status = 'paid';
        $order->save();

        session()->forget('cart');

        return redirect()->route('mypage');

    }

}
