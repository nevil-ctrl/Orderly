<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $totalQty = collect($cart)->sum('qty');
        $totalPrice = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        return view('cart.index', compact('cart', 'totalQty', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'nullable|integer|min:1',
        ]);

        $qty = $data['qty'] ?? 1;
        $product = Product::findOrFail($data['product_id']);

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => $qty,
                'image' => $product->image,
            ];
        }

        session(['cart' => $cart]);

        $totalQty = collect($cart)->sum('qty');

        return response()->json(['success' => true, 'totalQty' => $totalQty]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:0',
        ]);

        $cart = session('cart', []);

        if (!isset($cart[$id])) {
            return response()->json(['success' => false, 'message' => 'Item not found'], 404);
        }

        if ($data['qty'] <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['qty'] = $data['qty'];
        }

        session(['cart' => $cart]);

        $totalQty = collect($cart)->sum('qty');
        $totalPrice = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        return response()->json(['success' => true, 'totalQty' => $totalQty, 'totalPrice' => $totalPrice]);
    }

    public function destroy($id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }
        $totalQty = collect($cart)->sum('qty');
        $totalPrice = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });
        return response()->json(['success' => true, 'totalQty' => $totalQty, 'totalPrice' => $totalPrice]);
    }
}
