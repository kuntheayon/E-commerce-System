<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())
            ->with('items.product')
            ->first();

        if (!$cart) {
            return response()->json([]);
        }

        return response()->json($cart->items);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        $product = \App\Models\Product::findOrFail($request->product_id);

        $item = CartItem::updateOrCreate(
            ['cart_id' => $cart->id, 'product_id' => $request->product_id],
            ['quantity' => $request->quantity, 'price' => $request->quantity * $product->price]
        );

        return response()->json($item->load('product'), 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())->firstOrFail();
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->firstOrFail();

        $unitPrice = $item->price / $item->quantity;
        $item->update([
            'quantity' => $request->quantity,
            'price' => $request->quantity * $unitPrice,
        ]);

        return response()->json($item->load('product'));
    }

    public function destroy($id)
    {
        $cart = Cart::where('user_id', Auth::id())->firstOrFail();
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->firstOrFail();

        $item->delete();

        return response()->json(null, 204);
    }
}
