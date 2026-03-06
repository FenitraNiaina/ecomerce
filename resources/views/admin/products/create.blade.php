@extends('App')

@section('content')
<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h5>Ajouter un produit</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Nom produit</label>
                    <input type="text" name="nom_produit" 
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Prix</label>
                    <input type="number" step="0.01" name="prix" 
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Ancien prix</label>
                    <input type="number" step="0.01" name="ancien_prix" 
                           class="form-control">
                </div>

                <div class="form-group">
                    <label>Détail</label>
                    <textarea name="detail" 
                              class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <select name="categorie" class="form-control" required>
                        <option value="">-- Choisir une catégorie --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Producteur</label>
                    <input type="text" name="producteur" 
                           class="form-control">
                </div>

                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" 
                           class="form-control" value="0">
                </div>

                <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="image" 
                           class="form-control-file" required>
                </div>

                <button type="submit" 
                        class="btn btn-success mt-3">
                    Enregistrer
                </button>

            </form>

        </div>
    </div>

</div>
@endsection
