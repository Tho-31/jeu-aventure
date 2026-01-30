@extends('layouts.game')

@section('content')
<div class="container text-center">
    <div class="game-box">
        <p class="mt-3 text-success fw-bold">Félicitations {{ $playerName }} ! Tu as trouvé le bon nombre en {{ $attempts }} tentatives.</p>
        <a href="{{ route('game.page7') }}" class="btn btn-success mt-3">Continuer vers le pont</a>
    </div>
</div>
@endsection
