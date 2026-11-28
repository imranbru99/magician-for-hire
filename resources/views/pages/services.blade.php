@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sleightgrove offers close-up walkaround, parlor shows, stage illusions, kids magic, corporate mentalism, and virtual shows across Seattle and the Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['close-up-walkaround','Close-Up Walkaround','https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80'],
                ['parlor-show','Parlor Show','https://images.unsplash.com/photo-1507676184812-d8277238a8f4?auto=format&fit=crop&w=1600&q=80'],
                ['stage-illusion','Stage Illusion','https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80'],
                ['kids-magic','Kids Magic','https://images.unsplash.com/photo-1514320291840-b9a56d3a4c3a?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-mentalism','Corporate Mentalism','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80'],
                ['virtual-show','Virtual Show','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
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
