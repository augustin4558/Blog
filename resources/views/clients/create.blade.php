@extends('layouts.app')

@section('title', 'List Clients')

@section('content')
    
        <h1>Ajouter un nouveau Client</h1>
   
<form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="mb-3">
    <label for="name">Nom</label>
    <input type="text" name="name"class="form-control" required> 
  </div>
    <div class="mb-3">
        <label for="phone">Téléphone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="photo">Photo</label>
        <input type="file" name="photo" class="form-control" >
    </div>
  <button type="submit" class="btn btn-primary">Ajouter Client</button>
  @endsection
</form>