<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\ProductReaction;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

    private $categories = [
        "Boissons gazeuses",
        "Jus de fruits",
        "Boissons énergétiques",
        "Eau minérale",
        "Eau gazeuse",
        "Thé glacé",
        "Café froid",
        "Boissons sportives",
        "Smoothies",
        "Lait aromatisé",
        "Boissons premium",
        "Boissons importées",
        "Sirops",
        "Mocktails",
        "Éditions limitées"
    ];
    public function index()
    {
        $products = Product::where('status', true)
                            ->latest()
                            ->get();

        return view('Accueil', compact('products'));
    }
    public function create()
    {
        return view('admin.products.create', [
            'categories' => $this->categories
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'nom_produit' => 'required',
            'prix' => 'required|numeric',
            'categorie' => 'required',
            'image' => 'required|image'
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Product::create([
            'nom_produit' => $request->nom_produit,
            'slug' => Str::slug($request->nom_produit),
            'prix' => $request->prix,
            'ancien_prix' => $request->ancien_prix,
            'detail' => $request->detail,
            'categorie' => $request->categorie,
            'producteur' => $request->producteur,
            'stock' => $request->stock,
            'image' => $imageName,
        ]);

        return back()->with('success', 'Produit ajouté');
    }



    public function shop(Request $request)
    {
        $query = Product::where('status', true);

        // ✅ Filtre par texte (recherche)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nom_produit', 'like', "%{$search}%");
        }

        // ✅ Catégorie
        if ($request->categorie && $request->categorie != 'Tous') {
            $query->where('categorie', $request->categorie);
        }

        // ✅ Producteur
        if ($request->producteur && $request->producteur != 'Tous') {
            $query->where('producteur', $request->producteur);
        }

        // ✅ Prix
        if ($request->prix_min) {
            $query->where('prix', '>=', $request->prix_min);
        }

        if ($request->prix_max) {
            $query->where('prix', '<=', $request->prix_max);
        }

        $products = $query->paginate(8);

        $categories = Product::select('categorie')->distinct()->pluck('categorie');
        $producteurs = Product::select('producteur')->distinct()->pluck('producteur');

        return view('Produit', compact('products', 'categories', 'producteurs'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $liked = false;

        if (auth()->check()) {
            $liked = ProductReaction::where('user_id', auth()->id())
                    ->where('product_id', $product->id)
                    ->exists();
        }

        return view('details', compact('product', 'liked'));
    }
    public function react($id)
    {
        $product = Product::findOrFail($id);
        $product->increment('reaction_count');

        return response()->json([
            'success' => true,
            'count' => $product->reaction_count
        ]);
    }

    

    public function toggleReaction($id)
    {
        $product = Product::findOrFail($id);
        $user = Auth::user();

        $reaction = ProductReaction::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->first();

        if ($reaction) {

            // ❌ UNLIKE
            $reaction->delete();
            $product->decrement('reaction_count');

            return response()->json([
                'liked' => false,
                'count' => $product->reaction_count
            ]);

        } else {

            // ❤️ LIKE
            ProductReaction::create([
                'user_id' => $user->id,
                'product_id' => $product->id
            ]);

            $product->increment('reaction_count');

            return response()->json([
                'liked' => true,
                'count' => $product->reaction_count
            ]);
        }
    }


    
}
