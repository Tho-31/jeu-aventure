@extends('layouts.game')

@section('content')
<div class="container text-center">
    <div class="game-box">
        <h2>Devine ton nombre entre 1 et 100</h2>
        <p>Est-ce que ton nombre est <span class="fw-bold text-warning">{{ $guess }}</span> ?</p>
        <form method="post" action="{{ route('game.page6') }}">
            @csrf
            <input type="hidden" name="min" value="{{ $min }}">
            <input type="hidden" name="max" value="{{ $max }}">
            <input type="hidden" name="attempts" value="{{ $attempts }}">
            <button name="response" value="lower" class="btn btn-danger m-2">Plus petit</button>
            <button name="response" value="correct" class="btn btn-success m-2">Correct !</button>
            <button name="response" value="higher" class="btn btn-primary m-2">Plus grand</button>
        </form>
        <p class="mt-3 text-muted">Tentative {{ $attempts }} / 7</p>
    </div>
</div>
@endsection
