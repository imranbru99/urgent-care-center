@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulsehaven handles illness visits, minor injuries, occupational/DOT basics, rapid testing, simple procedures, and aftercare follow-ups across greater Phoenix.</p>
        <div class="grid-3">
            @foreach([
                ['illness-visit','Illness Visit','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['minor-injury','Minor Injury','https://images.unsplash.com/photo-1581595220892-b24562b1b6b0?auto=format&fit=crop&w=1600&q=80'],
                ['occupational-visit','Occupational Visit','https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=1600&q=80'],
                ['rapid-testing','Rapid Testing','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['simple-procedure','Simple Procedure','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
                ['aftercare-follow-up','Aftercare Follow-up','https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1600&q=80'],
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
