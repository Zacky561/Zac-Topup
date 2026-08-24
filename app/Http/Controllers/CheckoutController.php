<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function process(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'player_id' => 'required|string',
        'whatsapp_number' => 'required|string',
    ]);

    $product = Product::findOrFail($request->product_id);

    $invoice_number = 'INV' . strtoupper(Str::random(6));
    

    $transaction = Transaction::create([
        'invoice_number' => $invoice_number,
        'product_id' => $product->id,
        'player_id' => $request->player_id,
        'zone_id' => $request->zone_id,
        'whatsapp_number' => $request->whatsapp_number,
        'amount' => $product->price,
        'status' => 'pending',
    ]);

    return redirect()->route('checkout.show', $transaction->invoice_number);
}
        public function show($invoice_number)
        {
            $transaction = Transaction::where('invoice_number', $invoice_number)->with('product')->firstOrFail();

            return view('checkout', compact('transaction'));
        }
    }


