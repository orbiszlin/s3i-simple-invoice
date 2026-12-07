<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::paginate();

        return view('products.index', [
            'products' => $products
        ]);
    }

    /**
     * Show the form for creating the resource.
     */
    public function create()
    {
        $product = new Product();

        return view('products.create', compact('product'));
    }

    /**
     * Store the newly created resource in storage.
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $product = $user->products()->create($request->all());

        // $product = Product::create($request->all());
        /*
        $product = new Product();
        $product->fill($request->all());
        $product->save();
        */

        return redirect()->route('products.show', $product);
    }

    /**
     * Display the resource.
     */
    public function show(Product $product)
    {
        // solve N+1 problem (pokud by existovalo vytažení 10 produktů a k němu 10 uživatelů = 11 SQL dotazů, takto by to byly jen 2)
        // v rámci detailu jednoho produktu je toto "zbytečné", ale může se to hodit vědět a používat to u výpisu jako je index() a podobně.
        $product->load('user');

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // TODO: validace

        /*$product->name = $request->input('name');
        $product->description = $request->input('description');
        $product->price = $request->price;*/

        $product->fill($request->all());
        $product->save();

        return redirect()->route('products.show', $product);
    }

    /**
     * Remove the resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index');
    }

}
