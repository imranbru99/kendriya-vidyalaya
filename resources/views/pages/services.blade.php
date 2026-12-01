@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kendriyaspans offers CBSE Skills Diagnostic, Core Subject Coaching, NCERT Review Block, Kendriya Lab Studio, Regional KV Cohort, and Regional Director Progress Review across New Delhi, Lutyens Zone, Dwarka, Noida & NCR Belt.</p>
        <div class="grid-3">
            @foreach([
                ['cbse-skills-diagnostic','CBSE Skills Diagnostic','https://images.unsplash.com/photo-1484313111201-164be2a2a851?auto=format&fit=crop&w=1600&q=80'],
                ['core-subject-coaching','Core Subject Coaching','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['ncert-review-block','NCERT Review Block','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['kendriya-lab-studio','Kendriya Lab Studio','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['regional-kv-cohort','Regional KV Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['regional-director-progress-review','Regional Director Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
