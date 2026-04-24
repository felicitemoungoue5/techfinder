<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        if ($search) {
            $utilisateur_list = Utilisateur::where('nom_user', 'like', "%{$search}%")
                ->orWhere('prenom_user', 'like', "%{$search}%")
                ->orWhere('login_user', 'like', "%{$search}%")
                ->orWhere('tel_user', 'like', "%{$search}%")
                ->paginate(20);
        } else {
            $utilisateur_list = Utilisateur::paginate(20);
        }

        return view('utilisateur', compact('utilisateur_list', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
