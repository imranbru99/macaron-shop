@extends('layouts.app')

@section('title', 'Shellora Macarons')
@section('meta_description', 'Back Bay shells with seasonal fillings, gift tins, and cafe wholesale trays — footed shells, color batches, and pickup holds tracked from pipe to tin.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Shellora<br>Macarons</h1>
        <p>Back Bay shells with seasonal fillings, gift tins, and cafe wholesale trays — footed shells, color batches, and pickup holds tracked from pipe to tin.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order a tin</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse macaron menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shellora offers boutique assortments, seasonal boxes, gift tins, wedding favors, wholesale trays, and Cambridge pickup holds.</p>
        <div class="grid-3">
            @foreach([
                ['boutique-assortment','Boutique Assortments','Counter mixes with allergen labels.','https://images.unsplash.com/photo-1558326567-98ae2405596b?auto=format&fit=crop&w=1600&q=80'],
                ['gift-tin','Gift Tins','Ribboned tins with flavor cards.','https://images.unsplash.com/photo-1569864355282-5f072bf6c2bf?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-tray','Wholesale Trays','Cafe trays with lot labels.','https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Boston chooses Shellora</h2>
        <p class="lede">A Newbury Street boutique that treats shell feet and filling calendars as craft — with ERP that keeps wholesale trays honest.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shells with feet</h3>
                <p>Batch humidity notes stay on production jobs so texture stays consistent.</p>
            </div>
            <div class="panel">
                <h3>Seasonal filling clarity</h3>
                <p>Flavor calendars are published — not invented at the counter.</p>
            </div>
            <div class="panel">
                <h3>Wholesale that restocks</h3>
                <p>Cafe trays include lot labels and reorder cadence.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Shellora ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Open tins</div>
                    <div class="metric"><strong>$41k</strong> Pipeline</div>
                    <div class="metric"><strong>35</strong> Shell trays</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
