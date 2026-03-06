@extends('App')
<link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@section('content')




<div class="cart-container">

    <div class="cart-title"> Mon Panier</div>

    @if(count($cart) > 0)

    <div class="cart-grid">

        <!-- PRODUITS -->
        <div>
            @foreach($cart as $id => $item)
            <div class="cart-item">

                <img src="{{ asset('images/'.$item['image']) }}" class="cart-img">

                <div class="cart-info">
                    <h3>{{ $item['nom_produit'] }}</h3>
                    <div class="price-unit">
                        €{{ number_format($item['prix'],2) }} / unité
                    </div>

                    <div class="qty-control">
                        <button class="qty-btn change-qty"
                            data-id="{{ $id }}" data-action="decrease">−</button>

                        <span id="qty-{{ $id }}" class="qty-value">
                            {{ $item['quantity'] }}
                        </span>

                        <button class="qty-btn change-qty"
                            data-id="{{ $id }}" data-action="increase">+</button>
                    </div>

                    <div class="item-total">
                        €<span id="total-{{ $id }}">
                        {{ number_format($item['prix'] * $item['quantity'],2) }}
                        </span>
                    </div>
                </div>

                <form class="remove-form">
                    @csrf
                    <input type="hidden" name="id" value="{{ $id }}">
                    <button class="remove-btn">✕</button>
                </form>

            </div>
            @endforeach
        </div>

        <!-- SUMMARY -->
        <div class="summary">
            @php
                $cart_total = collect($cart)->sum(fn($item) => $item['prix'] * $item['quantity']);
            @endphp

            <h3>Résumé</h3>

            <div class="summary-row">
                <span>Sous-total</span>
                <span id="cart-total">€{{ number_format($cart_total,2) }}</span>
            </div>

            <div class="summary-row">
                <span>Livraison</span>
                <span>€0.00</span>
            </div>

            <hr>

            <div class="summary-row summary-total">
                <span>Total</span>
                <span id="cart-total-main">
                    €{{ number_format($cart_total,2) }}
                </span>
            </div>

            <a href="{{ route('checkout') }}" class="checkout-btn">
                Passer à la commande
            </a>
        </div>

    </div>

    @else

    <div class="empty-cart">
        <h2>Votre panier est vide</h2>
        <p>Ajoutez des produits pour commencer.</p>
    </div>

    @endif

</div>


<script>
// ================= REMOVE =================
document.querySelectorAll('.remove-form').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();

        let id = this.querySelector('input[name="id"]').value;

        fetch("{{ route('cart.remove') }}", {
            method: 'POST',
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({ id: id })
        })
        .then(res => res.json())
        .then(() => location.reload());
    });
});

// ================= UPDATE QTY =================
document.querySelectorAll('.change-qty').forEach(btn => {
    btn.addEventListener('click', function(){

        let id = this.dataset.id;
        let action = this.dataset.action;
        let qtyElem = document.getElementById('qty-'+id);
        let quantity = parseInt(qtyElem.innerText);

        if(action === 'increase') quantity++;
        if(action === 'decrease' && quantity > 1) quantity--;

        fetch("{{ route('cart.update') }}", {
            method: 'POST',
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({
                id: id,
                quantity: quantity
            })
        })
        .then(res => res.json())
        .then(data => {
            qtyElem.innerText = data.quantity;
            document.getElementById('total-'+id).innerText = data.total;
            document.getElementById('cart-total').innerText = data.cart_total;
            document.getElementById('cart-total-main').innerText = data.cart_total;
        });
    });
});
</script>

@endsection