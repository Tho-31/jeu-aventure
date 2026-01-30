@extends('layouts.game')

@section('content')
<div class="container text-center">
    <h1 class="mt-5">La Corde</h1>
    <div class="border mt-3">
        <p class="mt-3 text-start p-3">
            Bravo {{ $playerName }} ! Tu as choisi la corde, un outil indispensable pour tout aventurier.

            Cette corde te permettra de franchir les obstacles les plus périlleux de la pyramide.

            Continue ton aventure...
        </p>
    </div>
    <div class="mt-3 mb-5">
        <a href="{{ route('game.page3') }}" class="btn btn-primary">Entrer dans la pyramide</a>
    </div>
</div>
@endsection
