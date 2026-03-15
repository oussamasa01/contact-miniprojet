@extends('layout')

@section('content')

<h2>Edit Contact</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form method="POST" action="/contacts/{{ $contact->id }}">

@csrf
@method('PUT')

<div class="mb-3">
<input name="name" value="{{ $contact->name }}" class="form-control">
</div>

<div class="mb-3">
<input name="email" value="{{ $contact->email }}" class="form-control">
</div>

<div class="mb-3">
<input name="phone" value="{{ $contact->phone }}" class="form-control">
</div>

<button class="btn btn-primary">Update</button>

</form>

@endsection