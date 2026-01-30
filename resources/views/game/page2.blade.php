@extends('layouts.game')

@section('content')
<div class="container">
    <img src="{{ asset('images/magasin-aventurier.png') }}" class="img-fluid full_div mt-5" alt="Magasin">
    <div class="border mt-3">
        <p class="mt-3 text-start p-3">Toi {{ $playerName }}, l'aventurier, regarde bien autour de toi. Chaque objet ici peut faire la différence entre la survie et l'échec. Choisis avec soin : la corde qui te sauvera d'un ravin, la potion qui soignera tes blessures, la carte qui te guidera dans l'inconnu.

Ce magasin, c'est ton dernier havre avant l'aventure. Une fois dehors, plus de confort, plus de certitudes. Juste toi, ton courage... et ce que tu emportes avec toi.

Prépare-toi. Le monde t'attend.</p>
    </div>
    <form method="post" action="{{ route('game.page2.choice') }}">
        @csrf
        <div class="mt-3">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="choix" id="choixCorde" value="corde">
                <label class="form-check-label" for="choixCorde">
                    Choisis-tu de prendre la corde ?
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="choix" id="choixPotion" value="potion">
                <label class="form-check-label" for="choixPotion">
                    Choisis-tu de prendre la potion à mystification pernicieuse ?
                </label>
            </div>
        </div>
        <div class="mt-3 mb-5 text-center">
            <input class="btn btn-primary" type="submit" value="Valider">
        </div>
    </form>
</div>
@endsection
