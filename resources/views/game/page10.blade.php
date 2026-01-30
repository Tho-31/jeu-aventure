@extends('layouts.game')

@section('content')
<div class="container text-center">
    <h1 class="mt-5 text-danger">Échec du puzzle !</h1>
    <div class="border mt-3">
        <p class="mt-3 p-3">
            Hélas {{ $playerName }}, tu n'as pas réussi à trouver la bonne forme de la clé.

            Les mécanismes anciens se sont déclenchés et tu as été éjecté de la salle secrète.

            Peut-être auras-tu plus de chance la prochaine fois...
        </p>
    </div>
    <div class="mt-3 mb-5">
        <a href="{{ route('game.home') }}" class="btn btn-danger">Recommencer l'aventure</a>
    </div>
</div>
@endsection
