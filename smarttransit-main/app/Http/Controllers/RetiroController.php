<?php

namespace App\Http\Controllers;

use App\Models\Retiro;
use Illuminate\Support\Facades\Auth;

class RetiroController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin) {
            $retiros = Retiro::with('asociacion')->latest()->get();
        } else {
            $asociacion = optional($user->gerente)->asociacion;
            $retiros = $asociacion ? $asociacion->retiros()->latest()->get() : collect();
        }

        return view('retiros.index', compact('retiros', 'user'));
    }
}