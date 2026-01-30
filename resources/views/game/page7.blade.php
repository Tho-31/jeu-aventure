@extends('layouts.game')

@section('content')
<div class="container">
    <img src="{{ asset('images/pont-vieux.png') }}" class="img-fluid full_div mt-5" alt="Pont sacré">
    <div class="border mt-3">
        <p class="mt-3 text-start p-3">
            Aventurier, te voilà face au pont sacré, suspendu au-dessus du vide et baigné de la lueur des torches. Avant de le franchir, un vieux gardien émerge de l'ombre, drapé dans des étoffes poussiéreuses, son regard aussi ancien que les murs qui vous entourent. Il te fixe, puis déclare d'une voix grave : « Trois questions, trois vérités. Réponds sans faillir, ou le pont te refusera le passage. » Le silence devient pesant. Chaque mot que tu prononceras décidera de ton sort. Réfléchis bien... car une erreur ici, c'est peut-être la fin de ton aventure.
        </p>
    </div>

    <form method="post" action="{{ route('game.page7.check') }}">
        @csrf
        <div class="mt-3">
            <label class="form-label">Quel est ton nom ?</label>
            <select class="form-select" name="question1" required>
                <option selected disabled>Choisis ton nom</option>
                @foreach($names as $name)
                    <option value="{{ $name }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-3">
            <label class="form-label">Quelle est ta quête ?</label>
            <select class="form-select" name="question2" required>
                <option selected disabled>Choisis ta quête</option>
                @foreach($quests as $quest)
                    <option value="{{ $quest }}">{{ $quest }}</option>
                @endforeach
            </select>
        </div>

        <div class="mt-3">
            <label class="form-label">Quelle est ta couleur préférée ? (écris en minuscules)</label>
            <input class="form-control" type="text" name="question3" placeholder="ex: bleu" required>
        </div>

        <div class="mt-3 mb-5 text-center">
            <input class="btn btn-primary" type="submit" value="Valider">
        </div>
    </form>
</div>
@endsection
