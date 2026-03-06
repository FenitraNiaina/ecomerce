@extends('App')
<link rel="stylesheet" href="{{ asset('css/payment.css') }}">

@section('content')

<div class="payment-container">

    <h2>Finalisez votre paiement</h2>

    <div class="payment-summary">
        

        <!-- RÉSUMÉ PRODUITS -->
        <table class="order-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->nom_produit }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->prix,2) }} €</td>
                    <td>{{ number_format($item->prix * $item->quantity,2) }} €</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Total à payer : <span>{{ number_format($order->total, 2) }} €</span></h3>

        <form action="{{ route('stripe', $order->id) }}" method="POST">
            @csrf
            <button class="stripe-btn">
                Payer avec Stripe
            </button>
        </form>
    </div>

</div>

@endsection