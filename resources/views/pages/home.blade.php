@extends('layouts.app')

@section('title', 'Sleightgrove Magicians')
@section('meta_description', 'Close-up walkaround, parlor shows, and stage illusions with runtimes Seattle planners can put on a timeline — props and travel tracked so corporate nights stay crisp.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sleightgrove<br>Magicians</h1>
        <p>Close-up walkaround, parlor shows, and stage illusions with runtimes Seattle planners can put on a timeline — props and travel tracked so corporate nights stay crisp.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a show call</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Compare show formats</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sleightgrove offers close-up walkaround, parlor shows, stage illusions, kids magic, corporate mentalism, and virtual shows across Seattle and the Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['close-up-walkaround','Close-Up Walkaround','Tableside sets for cocktail hours.','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['parlor-show','Parlor Show','Seated shows with runtime maps.','https://images.unsplash.com/photo-1507676184812-d8277238a8f4?auto=format&fit=crop&w=1600&q=80'],
                ['stage-illusion','Stage Illusion','Gala and theater-scale pieces.','https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Puget Sound books Sleightgrove</h2>
        <p class="lede">Magicians who publish runtimes and room needs before the deposit clears.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Runtime clarity</h3>
                <p>Close-up, parlor, and stage blocks come with minute-level show maps.</p>
            </div>
            <div class="panel">
                <h3>Prop kit checks</h3>
                <p>Tables, sound needs, and spare decks sit on the job before travel.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bookings</h3>
                <p>Deposits, travel fees, and invoices live next to the show brief.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sleightgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Show holds</div>
                    <div class="metric"><strong>$61k</strong> Pipeline</div>
                    <div class="metric"><strong>19</strong> Prop kits</div>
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
