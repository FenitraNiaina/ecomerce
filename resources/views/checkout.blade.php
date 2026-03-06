@extends('App')
<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">

@section('content')

<div class="checkout-container">

    <h2>Informations de livraison</h2>
    <p>Veuillez remplir vos informations pour finaliser la commande.</p>

    <form action="{{ route('checkout.store') }}" method="POST" class="checkout-form">
        @csrf

        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="exemple@mail.com" required>
        </div>

        <div class="form-group">
            <label for="telephone">Téléphone</label>
            <input type="text" id="telephone" name="telephone" placeholder="+261 34 12 345 67" required>
        </div>

        <div class="form-group">
            <label for="adresse">Adresse</label>
            <textarea id="adresse" name="adresse" placeholder="Votre adresse complète" required></textarea>
        </div>

        <button type="submit" class="checkout-btn">Continuer vers paiement</button>

    </form>
</div>

@endsection