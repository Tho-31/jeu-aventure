@extends('layouts.game')

@section('content')
<div class="container text-center">
    <img src="{{ asset('images/debut-aventure.jpg') }}" class="img-fluid full_div mt-5" alt="Début de l'aventure">
    <div class="border mt-3">
        <p class="mt-3">Bonjour aventurier, quel est ton nom ?</p>
    </div>
    <form method="post" action="{{ route('game.storeName') }}">
        @csrf
        <div class="mt-3">
            <label for="name" class="form-label">Entrez votre nom :</label><br>
            <input type="text" id="name" name="name" class="form-control" required maxlength="100">
            @error('name')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
        </div>
        <div class="mt-3 mb-5">
            <input class="btn btn-primary" type="submit" value="Commencer l'aventure">
        </div>
    </form>
</div>
@endsection
