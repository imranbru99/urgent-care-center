@extends('layouts.app')

@section('title', 'Pulsehaven Urgent Care')
@section('meta_description', 'Illness, minor injury, and occupational visits in Phoenix — triage that moves, imaging when needed, and discharge plans you can actually follow.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pulsehaven<br>Urgent Care</h1>
        <p>Illness, minor injury, and occupational visits in Phoenix — triage that moves, imaging when needed, and discharge plans you can actually follow.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start online check-in</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View urgent care services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulsehaven handles illness visits, minor injuries, occupational/DOT basics, rapid testing, simple procedures, and aftercare follow-ups across greater Phoenix.</p>
        <div class="grid-3">
            @foreach([
                ['illness-visit','Illness Visit','Same-day sick care.','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['minor-injury','Minor Injury','Sprains, cuts, simple MSK.','https://images.unsplash.com/photo-1581595220892-b24562b1b6b0?auto=format&fit=crop&w=1600&q=80'],
                ['rapid-testing','Rapid Testing','Results on the chart.','https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix picks Pulsehaven</h2>
        <p class="lede">Urgent care that treats wait times, charts, and supplies as operational problems — not mysteries.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Triage that sets expectations</h3>
                <p>ESI-style intake notes and ETA updates before you sit too long.</p>
            </div>
            <div class="panel">
                <h3>On-site basics ready</h3>
                <p>Swabs, splints, and rapid tests decrement from inventory as they are used.</p>
            </div>
            <div class="panel">
                <h3>Discharge you can reread</h3>
                <p>Instructions and follow-up slots attach to the visit record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pulsehaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> In clinic now</div>
                    <div class="metric"><strong>22m</strong> Avg wait</div>
                    <div class="metric"><strong>94</strong> Supply SKUs</div>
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
