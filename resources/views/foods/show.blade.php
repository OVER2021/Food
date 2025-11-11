@extends('layouts.app')

@section('content')
<link rel="icon" type="image/x-icon" href="{{ asset('img/shirmp.png') }}">

<div class="show-container">
    <img src="{{ asset('img/shirmpleg.png') }}" class="side-image left">

    <div class="container-show">
        <h1>{{ $food->foodName }}</h1>
        <p>Prijs: € {{ number_format($food->foodPrice, 2) }}</p>
        <p>Categorie: {{ $food->foodCategory }}</p>
        <p>Calorieën: {{ $food->foodCalories }}</p>
        <p>Beschikbaar: {{ $food->foodAvailable ? 'Ja' : 'Nee' }}</p>

        @if($food->image)
            <img src="{{ asset('img/foods/' . $food->image) }}" alt="{{ $food->foodName }}" width="150">
        @endif

        <a href="{{ route('foods.index') }}" class="btn btn-primary mt-3">Terug naar overzicht</a>
    </div>

    <img src="{{ asset('img/shirmpleg.png') }}" class="side-image right">
</div>

@endsection
