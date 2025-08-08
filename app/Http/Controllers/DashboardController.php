<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home()
    {
        $usersCount = User::count();
        $totalCredit = User::sum('credit');
        $todayUser = User::where(['created_at' => date('Y-m-d')])->count();
        $history = History::count();
        return view('dashboard', compact('usersCount', 'totalCredit', 'todayUser','history'));
    }

    public function user(Request $request)
    {
        $query = User::query();
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString(); // Search query ধরে রাখে pagination-এও

        return view('users', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'credit' => 'required|numeric',
            'status' => 'required|boolean',
        ]);

        $user = User::findOrFail($id);
        $user->credit = $request->credit;
        $user->status = $request->status;
        $user->save();

        return redirect()->back()->with('success', 'User updated successfully.');
    }


    public function index(Request $request)
    {
        $query = History::with('user');

        if ($search = $request->input('search')) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            })->orWhere('type', 'like', "%$search%");
        }

        $transactions = $query->latest()->paginate(10);

        return view('history', compact('transactions'));
    }



}
