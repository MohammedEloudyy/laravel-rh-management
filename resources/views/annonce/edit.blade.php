@extends('Layouts.app')

@section('content')

<form method="POST" enctype="multipart/form-data"
 action="{{ route('annonces.update',$annonce) }}">

@csrf
@method('PUT')

<input class="form-control mb-2" name="titre"
 value="{{ $annonce->titre }}">

<textarea class="form-control mb-2"
 name="description">{{ $annonce->description }}</textarea>

<select class="form-control mb-2" name="type">
 @foreach(['Appartement','Maison','Villa','Magasin','Terrain'] as $t)
  <option {{ $annonce->type==$t?'selected':'' }}>
   {{ $t }}
  </option>
 @endforeach
</select>

<input class="form-control mb-2" name="ville"
 value="{{ $annonce->ville }}">

<input class="form-control mb-2" name="superficie"
 value="{{ $annonce->superficie }}">

<input class="form-control mb-2" name="prix"
 value="{{ $annonce->prix }}">

<select class="form-control mb-2" name="neuf">
 <option value="1" {{ $annonce->neuf?'selected':'' }}>Neuf</option>
 <option value="0" {{ !$annonce->neuf?'selected':'' }}>Ancien</option>
</select>

@if($annonce->photo)
 <img src="{{ asset('storage/'.$annonce->photo) }}" width="120"><br><br>
@endif

<input type="file" class="form-control mb-2" name="photo">

<button class="btn btn-success">Modifier</button>

</form>

@endsection