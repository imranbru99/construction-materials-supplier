@extends('layouts.app')

@section('title', 'Ridgeform Materials')
@section('meta_description', 'Phoenix construction materials with staged yard picks, truck windows, and ERP-tracked SKUs — so crews get the right loads, not leftover scrap piles.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgeform<br>Materials</h1>
        <p>Phoenix construction materials with staged yard picks, truck windows, and ERP-tracked SKUs — so crews get the right loads, not leftover scrap piles.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a material quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse supply programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgeform offers lumber packages, aggregates, drywall/steel, staged deliveries, will-call picks, and returns processing across metro Phoenix.</p>
        <div class="grid-3">
            @foreach([
                ['lumber-package','Lumber Package','Sequenced framing packs.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['staged-delivery','Staged Delivery','Multi-drop truck windows.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
                ['aggregates','Aggregates','Sand and base with weights.','https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix crews call Ridgeform</h2>
        <p class="lede">A yard that treats takeoffs, truck slots, and returns as one job file — not radio chaos at the gate.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Staged deliveries</h3>
                <p>Load lists match pour days and framing windows.</p>
            </div>
            <div class="panel">
                <h3>Yard truth</h3>
                <p>Lumber, aggregates, and drywall lots stay inventory-live.</p>
            </div>
            <div class="panel">
                <h3>ERP-run tickets</h3>
                <p>Quotes, trucks, and invoices share one project record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgeform ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>44</strong> Open tickets</div>
                    <div class="metric"><strong>$210k</strong> Pipeline</div>
                    <div class="metric"><strong>920</strong> Yard SKUs</div>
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
