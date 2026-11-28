@extends('layouts.app')

@section('title', 'Canopyridge Tent Co')
@section('meta_description', 'Install frame tents and clearspans with sidewall kits for Nashville weddings and festivals — site surveys, weather holds, and ERP crew schedules that respect wind forecasts.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Canopyridge<br>Tent Co</h1>
        <p>Install frame tents and clearspans with sidewall kits for Nashville weddings and festivals — site surveys, weather holds, and ERP crew schedules that respect wind forecasts.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a tent quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View tent sizes</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Canopyridge rents frame tents, clearspans, sidewall kits, flooring packages, and install crews across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['frame-tent','Frame Tent','Sized covers for dinners and markets.','https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80'],
                ['clearspan-tent','Clearspan Tent','Open interiors for stages and festivals.','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80'],
                ['sidewall-kit','Sidewall Kit','Weather and privacy panels on demand.','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why venues choose Canopyridge</h2>
        <p class="lede">Tent installs fail when site notes and wind forecasts disagree. We run surveys, installs, and strike windows as one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Site surveys first</h3>
                <p>Power, stakes, and access get documented before install day.</p>
            </div>
            <div class="panel">
                <h3>Weather-aware crews</h3>
                <p>Wind holds and sidewall decisions update on the job record.</p>
            </div>
            <div class="panel">
                <h3>ERP scheduling</h3>
                <p>Install, event, and strike windows stay visible for staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Canopyridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Active installs</div>
                    <div class="metric"><strong>$210k</strong> Pipeline</div>
                    <div class="metric"><strong>64</strong> Tent SKUs</div>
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
