@extends('Layouts.app')

@section('content')

<div class="card">
 <div class="card-header bg-primary text-white">
  {{ $annonce->titre }}
 </div>

 <div class="card-body">

  @if($annonce->photo)
   <img src="{{ asset('storage/'.$annonce->photo) }}" class="img-fluid mb-3" width="300">
  @endif

  <p><b>Description:</b> {{ $annonce->description }}</p>
  <p><b>Type:</b> {{ $annonce->type }}</p>
  <p><b>Ville:</b> {{ $annonce->ville }}</p>
  <p><b>Superficie:</b> {{ $annonce->superficie }} m²</p>
  <p><b>Etat:</b> {{ $annonce->neuf ? 'Neuf' : 'Ancien' }}</p>
  <p><b>Prix:</b> {{ $annonce->prix }} DH</p>

  <a href="{{ route('annonces.index') }}" class="btn btn-secondary">Retour</a>

 </div>
</div>

@endsection