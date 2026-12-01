@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peaklane offers Skills Diagnostic, Exam Math Coaching, Study Skills Reading, Assignment Coaching Lab, Small-Group Coaching Cohort, and Parent Progress Review across Denver, Aurora, Lakewood, Boulder & Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['diagnostic-intake','Skills Diagnostic','https://images.unsplash.com/photo-1535535112387-56ffe8db21ff?auto=format&fit=crop&w=1600&q=80'],
                ['exam-math-coaching','Exam Math Coaching','https://images.unsplash.com/photo-1595879171813-a83beb517451?auto=format&fit=crop&w=1600&q=80'],
                ['study-skills-reading','Study Skills Reading','https://images.unsplash.com/photo-1461838239441-4475121c0b7d?auto=format&fit=crop&w=1600&q=80'],
                ['assignment-coaching-lab','Assignment Coaching Lab','https://images.unsplash.com/photo-1527603815363-e79385e0747e?auto=format&fit=crop&w=1600&q=80'],
                ['coaching-cohort','Small-Group Coaching Cohort','https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80'],
                ['parent-progress-review','Parent Progress Review','https://images.unsplash.com/photo-1496412705862-e0088f16f791?auto=format&fit=crop&w=1600&q=80'],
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
