@extends('Layouts.app')

@section('content')

<h3 class="mb-3">Nouvelle annonce</h3>

<form method="POST"
      action="{{ route('annonces.store') }}"
      enctype="multipart/form-data">

@csrf

<input class="form-control mb-2" name="titre" placeholder="Titre">

<textarea class="form-control mb-2"
          name="description"
          placeholder="Description"></textarea>

<select class="form-control mb-2" name="type">
 <option value="">-- Type --</option>
 <option>Appartement</option>
 <option>Maison</option>
 <option>Villa</option>
 <option>Magasin</option>
 <option>Terrain</option>
</select>

<input class="form-control mb-2" name="ville" placeholder="Ville">

<input class="form-control mb-2"
       name="superficie"
       placeholder="Superficie (m²)">

<input class="form-control mb-2"
       name="prix"
       placeholder="Prix">

<select class="form-control mb-2" name="neuf">
 <option value="1">Neuf</option>
 <option value="0">Ancien</option>
</select>

<input type="file" class="form-control mb-3" name="photo">

<button class="btn btn-success">Ajouter</button>

<a href="{{ route('annonces.index') }}" class="btn btn-secondary">
 Annuler
</a>

</form>

@endsection