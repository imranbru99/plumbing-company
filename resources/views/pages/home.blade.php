@extends('layouts.app')

@section('title', 'Copperflow Plumbing')
@section('meta_description', 'Leak repair, water heater swaps, re-pipes, and fixture installs across Phoenix — trucks stocked, photos logged, and invoices ready before the tech leaves the driveway.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Copperflow<br>Plumbing</h1>
        <p>Leak repair, water heater swaps, re-pipes, and fixture installs across Phoenix — trucks stocked, photos logged, and invoices ready before the tech leaves the driveway.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a plumbing visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View plumbing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Copperflow handles leak repair, water heater replacement, whole-home re-pipe, drain clearing, fixture installs, and emergency shutoff response across Phoenix and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['leak-repair','Leak Repair','Diagnose and fix with photo notes.','https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=1600&q=80'],
                ['water-heater','Water Heater','Tank and tankless replacements.','https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=1600&q=80'],
                ['drain-clearing','Drain Clearing','Mains and branches with camera options.','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix calls Copperflow</h2>
        <p class="lede">Plumbers who diagnose before upselling, photo-document every repair, and keep parts inventory honest across the East Valley.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Diagnose first</h3>
                <p>We pressure-test and camera where needed before quoting big scopes.</p>
            </div>
            <div class="panel">
                <h3>Stocked vans</h3>
                <p>Common valves, connectors, and heaters ride with the tech.</p>
            </div>
            <div class="panel">
                <h3>ERP-run tickets</h3>
                <p>Jobs, parts, and invoices close on the same record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Copperflow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Open tickets</div>
                    <div class="metric"><strong>$164k</strong> Pipeline</div>
                    <div class="metric"><strong>210</strong> Van SKUs</div>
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
