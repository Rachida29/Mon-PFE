@extends('menu')
@section('titre','Ajouter Cotchs')
@section('content')

<form class="form" action="{{ route('cotchs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label for="nom">Nom:</label>
    <input type="text" name="nom">
    <div class="err">
        @error('nom')
            {{ $message }}
        @enderror
    </div>

    <label for="specialite">Specialité:</label>
    <input type="text" name="specialite">
    <div class="err">
        @error('specialite')
            {{ $message }}
        @enderror
    </div>

    <label for="description">Description:</label>
    <input type="text" name="description">
    <div class="err">
        @error('description')
            {{ $message }}
        @enderror
    </div>
    <label for="telephone">Telephone:</label>
    <input type="text" name="telephone">
    <div class="err">
        @error('telephone')
            {{ $message }}
        @enderror
    </div>
    <label for="photo">Photo</label>
    <input type="file" class="form-control" name="photo" id="photo">
    <div class="err">
        @error('photo')
            {{ $message }}
        @enderror
    </div>

    <button type="submit">Ajouter</button>
</form>



@endsection