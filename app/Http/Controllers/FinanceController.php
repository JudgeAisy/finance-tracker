<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $categories = Category::all();

        $query = Transaction::where('user_id', $userId);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        $transactions = $query->with('category')->latest()->get();

        $totalIncome = Transaction::where('user_id', $userId)->where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('user_id', $userId)->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $categoricalSummary = Transaction::where('user_id', $userId)
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get();

        $analysis = Transaction::where('user_id', $userId)
            ->selectRaw('MIN(amount) as min_val, MAX(amount) as max_val, AVG(amount) as avg_val')
            ->first();

        return view('dashboard', compact(
            'transactions',
            'categories',
            'totalIncome',
            'totalExpense',
            'balance',
            'categoricalSummary',
            'analysis'
        ));
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:income,expense',
            'transaction_date' => 'required|date',
        ]);

        Transaction::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'type' => $request->type,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->back();
    }

    public function destroyTransaction($id)
    {
        Transaction::where('user_id', Auth::id())->findOrFail($id)->delete();
        return redirect()->back();
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:categories,name',
        ]);

        Category::create(['name' => $request->name]);
        return redirect()->back();
    }

    public function destroyCategory($id)
    {
        Category::findOrFail($id)->delete();
        return redirect()->back();
    }
}