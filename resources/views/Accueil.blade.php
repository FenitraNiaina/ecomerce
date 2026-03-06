@extends('App')

<link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
@section('content')

<!-- HERO -->
<section class="hero-section text-white text-center" style="background: linear-gradient(rgba(0,0,0,.5), rgba(0,0,0,.5)), url('/images/C.jpeg') center/cover; background-attachment: fixed; padding: 100px 0;">
    <div class="container">
        <h1 class="display-4 font-weight-bold">Bienvenue sur notre boutique</h1>
        <p class="lead">Découvrez nos boissons premium</p>
        <a href="/Produit" class="btn btn-light btn-send btn-lg mt-3">Voir les produits</a>
    </div>
</section>

<!-- PRODUITS PREMIUM -->
<section class="premium-section py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Nos Produits </h2>
            <a href="/Produit" class="view-all">Voir tout</a>
        </div>

        <!-- Slider Swiper -->
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                @foreach($products as $product)
                <div class="swiper-slide">
                    <div class="premium-card">

                        <div class="img-container">
                            <img src="{{ asset('images/'.$product->image) }}" alt="{{ $product->nom_produit }}">
                            
                            <div class="overlay">
                                <a href="{{ route('products.show', $product->slug) }}" class="btn-view">
                                    Voir détail
                                </a>
                            </div>

                            <span class="like-badge">
                                <i class="fa fa-heart"></i>
                                {{ $product->reaction_count }}
                            </span>
                        </div>

                        <div class="card-content text-center">
                            <h6>{{ $product->nom_produit }}</h6>

                            <div class="rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa fa-star {{ $i <= $product->rating ? 'active' : '' }}"></i>
                                @endfor
                            </div>

                            <div class="price mt-2">
                                @if($product->ancien_prix)
                                    <span class="old-price">€{{ $product->ancien_prix }}</span>
                                @endif
                                <span class="new-price">€{{ $product->prix }}</span>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            <!-- Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<!-- CATÉGORIES -->
<section class="categories-section py-5">
    <div class="container">
        <h2 class="text-center mb-5">Nos Catégories</h2>

        <div class="row">
            @php
                $categories = [
                    'Boissons gazeuses',
                    'Jus naturels',
                    'Boissons énergétiques',
                    'Boissons premium'
                ];
            @endphp

            @foreach($categories as $cat)
            <div class="col-md-3 col-6 mb-4">
                <div class="category-box text-center">
                    <div class="category-icon">🍹</div>
                    <h6>{{ $cat }}</h6>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- BANNIÈRE PROMO -->
<section class="promo-banner text-white text-center">
    <div class="container">
        <h2>-20% sur les boissons premium</h2>
        <p>Offre limitée – profitez maintenant</p>
        <a href="#" class="btn btn-light btn-lg mt-3 btn-send">Acheter maintenant</a>
    </div>
</section>

<!-- POURQUOI NOUS CHOISIR -->
<section class="why-section py-5">
    <div class="container">
        <div class="row text-center">

            <div class="col-md-3 mb-4">
                <div class="why-box">🚚
                    <h5>Livraison rapide</h5>
                    <p>Expédition sous 24h</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="why-box">🔒
                    <h5>Paiement sécurisé</h5>
                    <p>Transactions protégées</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="why-box">⭐
                    <h5>Qualité garantie</h5>
                    <p>Produits sélectionnés</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="why-box">💬
                    <h5>Support 24/7</h5>
                    <p>Assistance continue</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter-section text-white text-center py-5">
    <div class="container">
        <h3>Restez informé des nouveautés</h3>
        <p>Recevez nos promotions exclusives</p>

        <form class="newsletter-form mt-4">
            <input type="email" placeholder="Votre email" required>
            <button type="submit">S'inscrire</button>
        </form>
    </div>
</section>
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>


<script>
  const swiper = new Swiper('.mySwiper', {
    slidesPerView: 4,
    spaceBetween: 30,
    loop: true,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        320: { slidesPerView: 1, spaceBetween: 10 },
        576: { slidesPerView: 2, spaceBetween: 15 },
        768: { slidesPerView: 3, spaceBetween: 20 },
        992: { slidesPerView: 4, spaceBetween: 30 },
    }
  });
</script>
@endsection