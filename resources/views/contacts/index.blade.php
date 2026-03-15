@extends('layout')

@section('content')

<h1 class="mb-4">Contacts List</h1>

<a href="/contacts/create" class="btn btn-primary mb-3">Add Contact</a>

<table class="table table-bordered">

<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Actions</th>
</tr>

@foreach($contacts as $contact)

<tr>

<td>{{ $contact->name }}</td>
<td>{{ $contact->email }}</td>
<td>{{ $contact->phone }}</td>

<td>

<a href="/contacts/{{ $contact->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

<form action="/contacts/{{ $contact->id }}" method="POST" style="display:inline">
@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection