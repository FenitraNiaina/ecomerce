@extends('App')

@section('content')
<div class="container mt-5">
    <div class="row align-items-center">

    {{-- 🔴 IMAGE --}}
        <div class="col-md-6 text-center">
            <img src="{{ asset('images/'.$product->image) }}"
                 class="img-fluid rounded shadow"
                 style="max-height:500px;">
        </div>


        {{-- 🔵 INFOS --}}
        <div class="col-md-6">

            <h2 class="font-weight-bold">
                {{ $product->nom_produit }}
            </h2>

            <p class="text-muted">
                Catégorie : {{ $product->categorie }}
            </p>

            <p class="text-muted">
                Producteur : {{ $product->producteur }}
            </p>

            <div class="mb-3">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fa fa-star 
                    {{ $i <= $product->rating ? 'text-warning' : '' }}">
                    </i>
                @endfor
            </div>

            @if($product->ancien_prix)
                <span class="price-old h5">
                    €{{ $product->ancien_prix }}
                </span><br>
            @endif

            <h3 class="text-danger">
                €{{ $product->prix }}
            </h3>

            <p class="mt-3">
                {{ $product->detail }}
            </p>

            {{-- ❤️ Reaction --}}
            <button id="reactBtn"
                class="btn mt-3 {{ $liked ? 'btn-danger' : 'btn-outline-danger' }}"
                data-id="{{ $product->id }}">
                <i class="fa fa-heart"></i>
                <span id="reactCount">
                    {{ $product->reaction_count }}
                </span>
            </button>

            {{-- 🛒 Ajouter --}}
            <button onclick="addToCart(this, {{ $product->id }})" class="btn btn-success btn-block mt-3">
                <i class="fa fa-shopping-cart"></i> Ajouter
            </button>

        </div>

       
    </div>
</div>

{{-- AJAX Reaction --}}
<script>
document.getElementById('reactBtn').addEventListener('click', function() {

    let button = this;
    let id = button.dataset.id;

    fetch("/produit/" + id + "/react", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        }
    })
    .then(res => res.json())
    .then(data => {

        document.getElementById('reactCount').innerText = data.count;

        if(data.liked){
            button.classList.remove('btn-outline-danger');
            button.classList.add('btn-danger');
        } else {
            button.classList.remove('btn-danger');
            button.classList.add('btn-outline-danger');
        }

    });

});
</script>


<script>
function addToCart(button, id) {

    // 🔎 On récupère l’image correctement
    let container = button.closest('.row');
    let img = container.querySelector('img');

    if(!img) return;

    let imgClone = img.cloneNode(true);

    imgClone.style.position = 'fixed';
    imgClone.style.width = img.offsetWidth + 'px';
    imgClone.style.height = img.offsetHeight + 'px';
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

    // 🛒 Ajax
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
