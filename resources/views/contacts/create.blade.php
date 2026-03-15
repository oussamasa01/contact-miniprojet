@extends('layout')

@section('content')

<h2>Add Contact</h2>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="/contacts">

@csrf

<div class="mb-3">
    <input name="name" class="form-control" placeholder="Name">
 </div>

<div class="mb-3">
    <input name="email" class="form-control" placeholder="Email">
    </div>

<div class="mb-3">
    <input name="phone" class="form-control" placeholder="Phone">
    </div>

<button class="btn btn-success">Save</button>

</form>

@endsection