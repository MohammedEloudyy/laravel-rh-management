<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployerRequest;
use App\Http\Requests\UpdateEmployerRequest;
use Illuminate\Http\Request;

class EmployerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employer::query();

        
        if ($request->filled('nom')) {
            $query->where('nom_complet', 'like', '%' . $request->nom . '%');
        }

        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $employers = $query->get();
        return view('employer.index', compact('employers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('employer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployerRequest $request)
    {
        //
         $request->validate([
            'nom_complet' => 'required|min:3',
            'email' => 'required|email|unique:employers',
            'poste' => 'required',
            'salaire' => 'required|numeric|min:0',
            'statut' => 'required|in:actif,inactif'
        ]);

        Employer::create($request->all());

        // flash a success message
        return redirect()->route('employer.index')->with('success', 'Employé créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employer $employer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employer $employer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmployerRequest $request, Employer $employer)
    {
        //
    }


    /**
     * Toggle the statut of the specified employer.
     */
    public function toggleStatut(Employer $employer)
    {
        $employer->statut = $employer->statut === 'actif' ? 'inactif' : 'actif';
        $employer->save();

        return back()->with('success', 'Statut changé.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employer $employer)
    {
        //
        $employer->delete();;
        return back();
    }
}
