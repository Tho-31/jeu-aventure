@extends('layouts.game')

@section('content')
<div class="container">
    <img src="{{ asset('images/cle-aventure.png') }}" class="img-fluid full_div mt-5" alt="Clé">
    <div class="border mt-3">
        <p class="mt-3 text-start p-3">
            Tu as répondu avec sagesse, aventurier, et le pont t'a laissé passer. Mais ton épreuve ne fait que commencer. Te voici à présent dans une salle vaste et silencieuse, où le temps semble figé. La clé que tu cherches est ici, cachée dans les replis du passé, dissimulée parmi les ombres et les symboles anciens. Rien n'est laissé au hasard dans ce lieu. Chaque pierre, chaque fresque, chaque mécanisme peut être un indice... ou un piège. Ouvre l'œil, fais preuve d'ingéniosité — car sans cette clé, les secrets de la pyramide resteront à jamais scellés.
        </p>
    </div>
</div>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Trouve la clé</h2>
    <p class="text-center text-muted">Coche les cases pour dessiner la forme de la clé</p>
    <form method="post" action="{{ route('game.page8.check') }}">
        @csrf
        <div class="d-flex flex-column align-items-center">
            @for ($i = 0; $i < $rows; $i++)
                <div class="d-flex">
                    @for ($j = 0; $j < $cols; $j++)
                        @php
                            $name = "cell_{$i}_{$j}";
                            $isKey = false;
                            foreach ($keyShape as $cell) {
                                if ($cell[0] === $i && $cell[1] === $j) {
                                    $isKey = true;
                                    break;
                                }
                            }
                        @endphp
                        <div class="form-check m-1">
                            <input
                                class="form-check-input cell-box {{ $isKey ? 'key-hint' : '' }}"
                                type="checkbox"
                                name="{{ $name }}"
                                id="{{ $name }}"
                            >
                        </div>
                    @endfor
                </div>
            @endfor
        </div>
        <div class="text-center mt-4 mb-5">
            <input type="submit" class="btn btn-primary" value="Valider">
        </div>
    </form>
</div>
@endsection
