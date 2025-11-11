@extends('layouts.app')

@section('content')

<div class="search-container">
    <img class="shirmp-image2" src="{{ asset('img/fewewfefwfwe.png') }}">
    <script src="{{ asset('js/followcursor.js') }}"></script>

    <h2 class="search-title">De keuzes</h2>
    <div class="categories-row">
        @php
            $categories = $foods->groupBy('foodCategory');
        @endphp

        @foreach($categories as $category => $items)
            <div class="category-box">
                {{ $category }}
            </div>
        @endforeach
    </div>
</div>

<div class="container mt-5">
    @foreach($categories as $category => $items)
    <section class="category-section">
        <div class="animation-container">
            <div class="parallax-row">
                <div class="anim-item left">
                    <img src="{{ asset('img/hand1.png') }}" alt="Left Image">
                </div>

                <div class="anim-item center">
                    <div class="animation-title">{{ $category }}</div>
                    <img src="{{ asset('img/shirmp2.png') }}" alt="Center Image">
                </div>

                <div class="anim-item right">
                    <img src="{{ asset('img/hand2.png') }}" alt="Right Image">
                </div>
            </div>
        </div>

        <div class="category-wrapper">
            <div class="food-grid enhanced">
                @foreach($items as $food)
                    <div class="food-item enhanced">
                        @if($food->image)
                            <div class="food-image-container">
                                <img src="{{ asset('img/foods/' . $food->image) }}" alt="{{ $food->foodName }}">
                            </div>
                        @endif
                        <div class="food-details">
                            <div class="food-name">{{ $food->foodName }}</div>
                            <div class="food-price">€{{ number_format($food->foodPrice, 2) }}</div>
                            <div class="food-link">
                                <a href="{{ route('foods.show', $food->id) }}">Bekijk</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endforeach
</div>

@endsection
