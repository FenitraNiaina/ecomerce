@extends('App')
<link rel="stylesheet" href="{{asset('css/contact.css')}}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@section('content')

<section class="contact-section">
    <div class="contact-container">

        <!-- LEFT -->
        <div class="contact-info">
            <h2>Contactez-nous</h2>
            <p>Une question ? Une suggestion ? Envoyez-nous un message.</p>
        </div>

        <!-- RIGHT -->
        <div class="contact-card">
            <h3>Envoyer un message</h3>

            <form method="POST" action="{{ route('contact.send') }}">
                @csrf

                <div class="form-group">
                    <input type="text" name="name" class="form-control"
                        placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" class="form-control"
                        placeholder="Votre email" required>
                </div>

                <div class="form-group">
                    <textarea name="message" class="form-control"
                        placeholder="Votre message" required></textarea>
                </div>

                <button type="submit" class="btn-send">
                    Envoyer
                </button>
            </form>
        </div>

    </div>
</section>

{{-- SWEET ALERT SUCCESS --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Succès',
        text: "{{ session('success') }}"
    });
</script>
@endif

@endsection