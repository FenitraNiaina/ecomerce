function addToCart(button, id) {
    // Animation simple: clone l'image et l'envoyer vers le badge
    let card = button.closest('.card');
    let img = card.querySelector('img');
    let imgClone = img.cloneNode(true);

    imgClone.style.position = 'absolute';
    imgClone.style.width = img.offsetWidth + 'px';
    imgClone.style.transition = 'all 0.7s ease';
    imgClone.style.zIndex = 1000;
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

    // Ajax pour ajouter au panier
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