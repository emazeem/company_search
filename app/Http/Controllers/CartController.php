<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class CartController extends Controller
{
    protected $sessionKey = 'company_cart';

    protected function getCart()
    {
        return session()->get($this->sessionKey, []);
    }
    protected function saveCart(array $cart)
    {
        session()->put($this->sessionKey, $cart);
        session()->save();
    }
    public function add(Request $request)
    {
        $request->validate([
            'country' => 'required|string',
            'company_id' => 'required|integer',
            'report_id' => 'required|integer',
            'title' => 'required|string',
            'price' => 'required|numeric|min:0',
            'qty' => 'sometimes|integer|min:1'
        ]);

        $qty = (int) $request->input('qty', 1);
        $key = implode(':', [$request->country, $request->company_id, $request->report_id]);
        $cart = $this->getCart();
        if (isset($cart[$key])) {
            // increase qty
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = [
                'key' => $key,
                'country' => $request->country,
                'company_id' => (int) $request->company_id,
                'report_id' => (int) $request->report_id,
                'title' => $request->title,
                'price' => (float) $request->price,
                'qty' => $qty,
            ];
        }
        $this->saveCart($cart);
        return back()->with('success', 'Added to cart.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'qty' => 'required|integer|min:0',
        ]);

        $cart = $this->getCart();
        $key = $request->key;
        if (!isset($cart[$key])) {
            return back()->withErrors('Item not found.');
        }
        $qty = (int) $request->qty;
        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['qty'] = $qty;
        }
        $this->saveCart($cart);
        return back();
    }

    public function remove(Request $request)
    {
        $request->validate(['key' => 'required|string']);
        $cart = $this->getCart();
        $key = $request->key;
        if (isset($cart[$key])) {
            unset($cart[$key]);
            $this->saveCart($cart);
        }
        return back();
    }
    public function clear(Request $request)
    {
        session()->forget($this->sessionKey);
        return back();
    }
}
