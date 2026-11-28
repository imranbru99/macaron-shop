@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shellora offers boutique assortments, seasonal boxes, gift tins, wedding favors, wholesale trays, and Cambridge pickup holds.</p>
        <div class="grid-3">
            @foreach([
                ['boutique-assortment','Boutique Assortment','https://images.unsplash.com/photo-1558326567-98ae2405596b?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-box','Seasonal Flavor Box','https://images.unsplash.com/photo-1569864355282-5f072bf6c2bf?auto=format&fit=crop&w=1600&q=80'],
                ['gift-tin','Gift Tin','https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80'],
                ['wedding-favor','Wedding Favor Pack','https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-tray','Wholesale Cafe Tray','https://images.unsplash.com/photo-1612203985729-70726954388c?auto=format&fit=crop&w=1600&q=80'],
                ['pickup-hold','Cambridge Pickup Hold','https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
