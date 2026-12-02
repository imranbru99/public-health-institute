@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pubhealthwell offers Public Health Skills Diagnostic, Biostatistics Coaching, Epidemiology Literacy Block, Clifton Rd Study Lab, Public Health Scholar Cohort, and Department Chair Progress Review across Atlanta, Decatur, Sandy Springs, Brookhaven & Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['public-health-skills-diagnostic','Public Health Skills Diagnostic','https://images.unsplash.com/photo-1579684381866-1b4e4d66a6a0?auto=format&fit=crop&w=1600&q=80'],
                ['biostatistics-coaching','Biostatistics Coaching','https://images.unsplash.com/photo-1587859341155-0acb53cc71a2?auto=format&fit=crop&w=1600&q=80'],
                ['epidemiology-literacy-block','Epidemiology Literacy Block','https://images.unsplash.com/photo-1582719471384-caf2575b8238?auto=format&fit=crop&w=1600&q=80'],
                ['clifton-rd-study-lab','Clifton Rd Study Lab','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['public-health-scholar-cohort','Public Health Scholar Cohort','https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1600&q=80'],
                ['department-chair-progress-review','Department Chair Progress Review','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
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
