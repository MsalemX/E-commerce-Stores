<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $user = auth()->user();
        if ($user->role === 'admin') {
            $stores = \App\Models\Store::all();
            return view('dashboard.admin', compact('stores'));
        }
        // Redirect clients to the public stores listing (client dashboard)
        return redirect()->route('client.stores.index');
    }
}
