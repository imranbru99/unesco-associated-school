@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Unescoforge offers Global Citizenship Skills Diagnostic, STEM Bridge Coaching, UNESCO Theme Review Block, Fontenoy Study Studio, Associated School Cohort, and Faculty Lead Progress Review across Paris, Boulogne-Billancourt, Neuilly, Saint-Denis and Ile-de-France.</p>
        <div class="grid-3">
            @foreach([
                ['global-citizenship-skills-diagnostic','Global Citizenship Skills Diagnostic','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['stem-bridge-coaching','STEM Bridge Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['unesco-theme-review-block','UNESCO Theme Review Block','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['fontenoy-study-studio','Fontenoy Study Studio','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['associated-school-cohort','Associated School Cohort','https://images.unsplash.com/photo-1427507910887-958221ffee01?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-lead-progress-review','Faculty Lead Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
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
