<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $annonces = Annonce::all();
        return view('annonce.index', compact('annonces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('annonce.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $data = $request->validate([
        'titre'=>'required',
        'description'=>'required',
        'type'=>'required',
        'ville'=>'required',
        'superficie'=>'required|integer',
        'neuf'=>'required',
        'prix'=>'required|numeric',
        'photo'=>'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

         if($request->hasFile('photo')){
        $data['photo'] = $request->file('photo')->store('annonces','public');
        }

        Annonce::create($data);
        return redirect()->route('annonces.index')->with('success','Ajout réussi');
    }

    /**
     * Display the specified resource.
     */
    public function show(Annonce $annonce)
    {
        //
        return view('annonce.show',compact('annonce'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Annonce $annonce)
    {
        //
        return view('annonce.edit',compact('annonce'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Annonce $annonce)
    {
        //
        $data = $request->validate([
        'titre'=>'required',
        'description'=>'required',
        'type'=>'required',
        'ville'=>'required',
        'superficie'=>'required|integer',
        'neuf'=>'required|boolean',
        'prix'=>'required|numeric',
        'photo'=>'nullable|image'
        ]);

        if($request->hasFile('photo')){
        if($annonce->photo){
            Storage::disk('public')->delete($annonce->photo);
        }
        $data['photo'] = $request->file('photo')->store('annonces','public');
        }

        $annonce->update($data);
        return redirect()->route('annonces.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Annonce $annonce)
    {
        //
         if($annonce->photo){
        Storage::disk('public')->delete($annonce->photo);
        }
        $annonce->delete();
        return redirect()->route('annonces.index');
    }
    public function dashboard(){
        $stats = [
        'total' => Annonce::count(),
        'prix_total' => Annonce::sum('prix'),
        'prix_moyen' => Annonce::avg('prix'),
        'superficie' => Annonce::sum('superficie'),
        ];

        return view('annonce.dashboard', compact('stats'));
    }
}
