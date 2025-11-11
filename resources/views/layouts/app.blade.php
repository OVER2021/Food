<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Food webshop - garnalen')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Sacramento&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="{{ asset('img/shirmp.png') }}">
  <link rel="stylesheet" href="{{ asset('css/foods.css') }}">
</head>
<body>

  @if (!request()->routeIs('foods.show'))
<header class="modern-header">
      <div class="logo">
          <img src="{{ asset('img/logo/logo.png') }}">
      </div>

    <div class="shirmp-section">
    <img class="shirmp-image" src="{{ asset('img/fewewfefwfwe.png') }}">
    <div class="shirmp-text">
        <h3>GARN-AL FOODS</h3>
        <p>Knapperig en vers uit de zee</p>
    </div>
</div>


      <div class="left-card">
    <div class="card-text">
        <h3>Heerlijke gerechten</h3>
        <p>Knapperig en vers uit de zee</p>
      <div class="nav-links">
        <p>Gemaakt door Indra</p>
      </div>
        <div class="stars">
            <span>★</span>
            <span>★</span>
            <span>★</span>
            <span>★</span>
            <span>★</span>
        </div>
    </div>
</div>


      <div class="floating-container">
    <img class="main-image" src="{{ asset('img/header/pan2.png') }}">

    <div class="floating-images">
        <img src="{{ asset('img/header/uitest.png') }}">
        <img src="{{ asset('img/header/uitestflipped.png') }}">
        <img src="{{ asset('img/header/gernaalflipped.png') }}">
        <img src="{{ asset('img/header/gernaal.png') }}">
    </div>
</div>


    <div class="circle circle-1"></div>
    <div class="circle circle-2"></div>
    <div class="circle circle-3"></div>
    <div class="circle circle-4"></div>
  </header>
@endif

  <main>
      @yield('content')
  </main>

  <script src="{{ asset('js/animations.js') }}"></script>
</body>
</html>
