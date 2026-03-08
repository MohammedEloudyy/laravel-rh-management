@extends('layouts.app')

@section('content')

<h3>Nouvelle Emploiyer</h3>

<form action="{{ route('employer.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom complet</label>
        <input type="text" name="nom_complet" class="form-control @error('nom_complet') is-invalid @enderror" value="{{ old('nom_complet') }}">
        @error('nom_complet')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Email professionnel</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Poste</label>
        <input type="text" name="poste" class="form-control @error('poste') is-invalid @enderror" value="{{ old('poste') }}">
        @error('poste')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Salaire</label>
        <input type="number" name="salaire" class="form-control @error('salaire') is-invalid @enderror" value="{{ old('salaire') }}">
        @error('salaire')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Statut</label>
        <select name="statut" class="form-select @error('statut') is-invalid @enderror">
            <option value="">Choisir</option>
            <option value="actif">Actif</option>
            <option value="inactif">Inactif</option>
        </select>
        @error('statut')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('employer.index') }}" class="btn btn-secondary">Retour a la liste</a>

</form>

@endsection