@extends('layouts.game')

@section('content')
<div class="container">
    <h1 class="border text-center mt-5 text-danger">TU T'ES FAIT AVOIR LOOOOOSEEEEEER !!!!!!!!!!</h1>
    <img src="{{ asset('images/looser-aventurier.png') }}" class="img-fluid full_div mt-5" alt="Looser">
    <div class="border mt-3">
        <p class="mt-3 text-start p-3">Ah, toi {{ $playerName }} !

Tu l'as bue sans te méfier, cette potion de mystification pernicieuse, avec la confiance naïve d'un touriste qui croit qu'on lui offre un verre gratuit. Tu pensais t'élever vers l'illumination, et te voilà au fond du gouffre, coiffé du bonnet d'âne de la crédulité. Parce que vois-tu, une mystification pernicieuse, ce n'est pas une simple blague ou une arnaque de marché : c'est une œuvre d'art de la tromperie, une illusion cousue main, qui t'enlace tendrement pendant qu'elle sabote ton bon sens. Bref, tu t'es fait avoir avec une telle finesse que t'en viendrais presque à applaudir.</p>
    </div>
    <div class="mt-3 mb-5 text-center">
        <a href="{{ route('game.home') }}" class="btn btn-danger">Recommencer</a>
    </div>
</div>
@endsection
