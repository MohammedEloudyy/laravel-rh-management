@extends('Layouts.app')

@section('content')

<h3 class="mb-4">Dashboard - Statistiques</h3>

<div class="row text-center">

 <div class="col-md-3">
  <div class="card bg-primary text-white mb-3">
   <div class="card-body">
    <h5>Total annonces</h5>
    <h3>{{ $stats['total'] }}</h3>
   </div>
  </div>
 </div>

 <div class="col-md-3">
  <div class="card bg-success text-white mb-3">
   <div class="card-body">
    <h5>Prix total</h5>
    <h3>{{ $stats['prix_total'] }} DH</h3>
   </div>
  </div>
 </div>

 <div class="col-md-3">
  <div class="card bg-warning text-dark mb-3">
   <div class="card-body">
    <h5>Prix moyen</h5>
    <h3>{{ round($stats['prix_moyen'],2) }} DH</h3>
   </div>
  </div>
 </div>

 <div class="col-md-3">
  <div class="card bg-danger text-white mb-3">
   <div class="card-body">
    <h5>Superficie totale</h5>
    <h3>{{ $stats['superficie'] }} m²</h3>
   </div>
  </div>
 </div>

</div>

<a href="{{ route('annonces.index') }}" class="btn btn-secondary">
 Retour à la liste
</a>

@endsection