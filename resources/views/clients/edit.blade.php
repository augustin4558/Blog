@extends('layouts.app')

@section('title', 'Modifier Client')

@section('content')
    
        <h1>Modifier un Client</h1>
   
<form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
  <div class="mb-3">
    <label for="name">Nom</label>
    <input type="text" name="name"class="form-control" value="{{ $client->name }}" required> 
  </div>
    <div class="mb-3">
        <label for="phone">Téléphone</label>
        <input type="text" name="phone" class="form-control" value="{{ $client->phone }}" required>
    </div>
    <div class="mb-3">
        <label for="photo">Photo</label>
        <input type="file" name="photo" class="form-control" >
    </div>
  <button type="submit" class="btn btn-primary">Modifier Client</button>
  @endsection
</form>