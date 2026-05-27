@extends('layouts.app')

@section('title', 'List Clients')

@section('content')

     <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>List Clients</h1>
    <a href="{{ route('clients.create') }}" class="btn btn-primary">Ajouter Client</a>
    </div>
    <!-- Client list content goes here -->
<table class="table">
  <thead>
    <tr>
      <th >Nom</th>
      <th >Téléphone</th>
      <th >photo</th>
      <th >Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($clients as $client)
    <tr>
      <td>{{ $client->name }}</td>
      <td>{{ $client->phone }}</td>
      <td>
        @if($client->photo)
          <img src="{{ asset('storage/' . $client->photo) }}" alt="{{ $client->name }}" width="100px;">
          @else
          <span>No Photo</span>
        @endif
      </td>
      <td>
        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display: inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Supprimer</button>
        </form>
      </td>
    </tr>
    @endforeach
    
  </tbody>
</table>
@endsection