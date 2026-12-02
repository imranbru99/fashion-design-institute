@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fashforge offers Fashion Design Skills Diagnostic, Pattern & Drape Coaching, Collection Story Block, Montaigne Atelier Lab, Fashion Design Cohort, and Creative Director Progress Review across Paris, Le Marais, Saint-Germain, Champs-Élysées & Île-de-France.</p>
        <div class="grid-3">
            @foreach([
                ['fashion-design-skills-diagnostic','Fashion Design Skills Diagnostic','https://images.unsplash.com/photo-1558175812-0155f54436a9?auto=format&fit=crop&w=1600&q=80'],
                ['pattern-drape-coaching','Pattern & Drape Coaching','https://images.unsplash.com/photo-1490360172204-4918df9446a6?auto=format&fit=crop&w=1600&q=80'],
                ['collection-story-block','Collection Story Block','https://images.unsplash.com/photo-1483981431089-c7421a4b2c6e?auto=format&fit=crop&w=1600&q=80'],
                ['montaigne-atelier-lab','Montaigne Atelier Lab','https://images.unsplash.com/photo-1558173314-a7fd9e7e6014?auto=format&fit=crop&w=1600&q=80'],
                ['fashion-design-cohort','Fashion Design Cohort','https://images.unsplash.com/photo-1469334031218-e382a3eb0b7c?auto=format&fit=crop&w=1600&q=80'],
                ['creative-director-progress-review','Creative Director Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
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
