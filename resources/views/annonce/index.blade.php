@extends('Layouts.app')

@section('content')

@if(session('success'))
 <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('annonces.create') }}" class="btn btn-primary mb-3">
 + Nouvelle annonce
</a>

<table class="table table-bordered table-striped text-center align-middle">
<tr class="table-dark">
 <th>Photo</th>
 <th>Titre</th>
 <th>Ville</th>
 <th>Prix</th>
 <th>Action</th>
</tr>

@foreach($annonces as $a)
<tr>
 <td>
  @if($a->photo)
   <img src="{{ asset('storage/'.$a->photo) }}" width="80">
  @else
   -
  @endif
 </td>
 <td>{{ $a->titre }}</td>
 <td>{{ $a->ville }}</td>
 <td>{{ $a->prix }} DH</td>

 <td>
  <a class="btn btn-info btn-sm"
     href="{{ route('annonces.show',$a) }}">Show</a>

  <a class="btn btn-warning btn-sm"
     href="{{ route('annonces.edit',$a) }}">Edit</a>

  <form method="POST"
        action="{{ route('annonces.destroy',$a) }}"
        style="display:inline">

   @csrf
   @method('DELETE')

   <button class="btn btn-danger btn-sm"
     onclick="return confirm('Voulez-vous supprimer ?')">
     Delete
   </button>

  </form>
 </td>
</tr>
@endforeach

</table>

@endsection