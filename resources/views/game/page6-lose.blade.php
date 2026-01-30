@extends('layouts.game')

@section('content')
<div class="container text-center">
    <div class="game-box">
        <p class="mt-3 text-danger fw-bold">Gros looser, t'as menti ! Tu recommences tout depuis le début.</p>
        <a href="{{ route('game.home') }}" class="btn btn-light mt-3">Revenir à l'accueil</a>
    </div>
</div>
@endsection
