@extends('App')
<link rel="stylesheet" href="{{asset('css/produit.css')}}">

@section('content')
<div class="container-fluid mt-5">
    <div class="row">

        {{-- 🟢 SIDEBAR --}}
        <div class="col-md-3">

            <form method="GET" action="{{ route('products.shop') }}">

                {{-- Recherche --}}
                <div class="card p-3 mb-4">
                    <h6>Recherche</h6>
                    <input type="text" name="search" class="form-control"
                           placeholder="Tapez un nom de produit..."
                           value="{{ request('search') }}">
                </div>

                {{-- Catégories --}}
                <div class="card p-3 mb-4">
                    <h6>Catégories</h6>

                    <div>
                        <input type="radio" name="categorie" value="Tous"
                            {{ request('categorie') == 'Tous' || !request('categorie') ? 'checked' : '' }}>
                        Tous
                    </div>

                    @foreach($categories as $cat)
                        <div>
                            <input type="radio" name="categorie"
                                value="{{ $cat }}"
                                {{ request('categorie') == $cat ? 'checked' : '' }}>
                            {{ $cat }}
                        </div>
                    @endforeach
                </div>

                {{-- Producteurs --}}
                <div class="card p-3 mb-4">
                    <h6>Producteur</h6>

                    <div>
                        <input type="radio" name="producteur" value="Tous"
                            {{ request('producteur') == 'Tous' || !request('producteur') ? 'checked' : '' }}>
                        Tous
                    </div>

                    @foreach($producteurs as $prod)
                        <div>
                            <input type="radio" name="producteur"
                                value="{{ $prod }}"
                                {{ request('producteur') == $prod ? 'checked' : '' }}>
                            {{ $prod }}
                        </div>
                    @endforeach
                </div>

                {{-- Prix --}}
                <div class="card p-3 mb-4">
                    <h6>Prix</h6>
                    <input type="number" name="prix_min"
                        placeholder="Min"
                        class="form-control mb-2"
                        value="{{ request('prix_min') }}">

                    <input type="number" name="prix_max"
                        placeholder="Max"
                        class="form-control"
                        value="{{ request('prix_max') }}">
                </div>

                <button class="btn btn-danger btn-block">
                    Filtrer
                </button>

            </form>
        </div>

        {{-- 🔵 PRODUITS --}}
        <div class="col-md-9">
            <div class="row">

                @forelse($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card premium-card">

                        <span class="premium-badge badge-low">
                            <i class="fa fa-heart"></i>
                            {{ $product->reaction_count }}
                        </span>

                        <img src="{{ asset('images/'.$product->image) }}"
                            class="card-img-top premium-img">

                        <div class="card-body text-center">
                            <h6 class="font-weight-bold">{{ $product->nom_produit }}</h6>

                            <div class="rating mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa fa-star 
                                    {{ $i <= $product->rating ? 'text-warning' : '' }}"></i>
                                @endfor
                            </div>

                            @if($product->ancien_prix)
                                <span class="price-old">€{{ $product->ancien_prix }}</span><br>
                            @endif

                            <span class="price-new">€{{ $product->prix }}</span>

                            <button onclick="addToCart(this, {{ $product->id }})" 
                                    class="btn btn-success btn-block mt-3">
                                <i class="fa fa-shopping-cart"></i> Ajouter
                            </button>
                            
                            <a href="{{ route('products.show', $product->slug) }}" 
                                class="btn btn-dark btn-block mt-3">
                                <i class="fa fa-file-text"></i> Details
                            </a>

                        </div>

                    </div>
                </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning">
                            Aucun produit trouvé pour votre recherche ou filtre.
                        </div>
                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>

    </div>
</div>

<script>
function addToCart(button, id) {
    let card = button.closest('.card');
    let img = card.querySelector('img');
    let imgClone = img.cloneNode(true);

    imgClone.style.position = 'absolute';
    imgClone.style.width = img.offsetWidth + 'px';
    imgClone.style.transition = 'all 0.7s ease';
    imgClone.style.zIndex = 99999;
    document.body.appendChild(imgClone);

    let rect = img.getBoundingClientRect();
    imgClone.style.top = rect.top + 'px';
    imgClone.style.left = rect.left + 'px';

    let cartIcon = document.getElementById('cart-badge');
    let cartRect = cartIcon.getBoundingClientRect();

    setTimeout(() => {
        imgClone.style.top = cartRect.top + 'px';
        imgClone.style.left = cartRect.left + 'px';
        imgClone.style.width = '20px';
        imgClone.style.height = '20px';
        imgClone.style.opacity = 0.5;
    }, 10);

    setTimeout(() => {
        imgClone.remove();
    }, 700);

    fetch("{{ route('cart.add') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json",
            "Accept": "application/json"
        },
        body: JSON.stringify({id: id})
    })
    .then(res => res.json())
    .then(data => {
        cartIcon.innerText = data.count;
    });
}
</script>

@endsection