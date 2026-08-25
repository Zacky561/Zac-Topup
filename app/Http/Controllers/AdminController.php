<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $transaction = Transaction::with('product')->latest()->get();
        return view('admin.index', compact('transaction'));
    
    }
    
    public function updateStatus(Request $request, $id)
    {
        $transaction = Transaction::findOrfail($id);

        $transaction->status = $request->status;
        $transaction->save();

    return back();
    }
}
