@extends('menu')
@section('title','Update Page')
@section('content')

<link rel="stylesheet" type="text/css" href="{{ url('css/style.css') }}">

<center>
    <h1>Modifier cotchs</h1>
<form class="form" action="{{ route('cotchs.update', $cotch->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="id">ID:</label>
    <input type="number" name="id" value="{{ $cotch->id }}">
    <div class="err">
        @error('id')
            {{ $message }}
        @enderror
    </div>

    <label for="nom">Nom:</label>
    <input type="text" name="nom" value="{{ $cotch->nom }}">
    <div class="err">
        @error('nom')
            {{ $message }}
        @enderror
    </div>

    <label for="specialite">Specialité:</label>
    <input type="text" name="specialite" value="{{ $cotch->specialite }}">
    <div class="err">
        @error('specialite')
            {{ $message }}
        @enderror
    </div>

    <label for="description">Description:</label>
    <input type="text" name="description" value="{{ $cotch->description }}">
    <div class="err">
        @error('description')
            {{ $message }}
        @enderror
    </div>
    <label for="telephone">Telephone:</label>
    <input type="text" name="telephone" value="{{ $cotch->telephone }}">
    <div class="err">
        @error('telephone')
            {{ $message }}
        @enderror
    </div>

    <button type="submit">Mettre à jour</button>
</form>

</center>

@endsection