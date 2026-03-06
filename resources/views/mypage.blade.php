@extends('App')
<link rel="stylesheet" href="{{asset('css/mypage.css')}}">
@section('content')

<div class="container mt-5">

<h2>Mes commandes</h2>

@if($orders->count() > 0)

@foreach($orders as $order)
<div class="order-card">

    <div class="order-header">
        <strong>Commande #{{ $order->id }}</strong> - 
        <span>Status : {{ ucfirst($order->status) }}</span>
        <span style="float:right;">{{ $order->created_at->format('d/m/Y H:i') }}</span>
    </div>

    <div class="order-items">
        @foreach($order->items as $item)
        <div class="order-item">
            {{ $item->nom_produit }} x {{ $item->quantity }} 
            → €{{ number_format($item->prix * $item->quantity,2) }}
        </div>
        @endforeach
    </div>

    <div class="order-total">
        <strong>Total : €{{ number_format($order->total,2) }}</strong>
    </div>

</div>
@endforeach

@else
<p>Vous n'avez encore aucune commande.</p>
@endif

</div>

@endsection