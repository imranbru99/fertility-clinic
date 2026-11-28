@extends('layouts.app')

@section('title', 'Bloomnest Fertility')
@section('meta_description', 'Diagnostics, monitoring mornings, and treatment plans on one Seattle clinic stack — clarity for patients, clean ERP jobs for staff.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bloomnest<br>Fertility</h1>
        <p>Diagnostics, monitoring mornings, and treatment plans on one Seattle clinic stack — clarity for patients, clean ERP jobs for staff.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a fertility consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View clinic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomnest provides fertility consults, diagnostic panels, cycle monitoring, IUI, IVF pathway planning, and male fertility workups across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['fertility-consult','Fertility Consult','History review with a staged testing plan.','https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1600&q=80'],
                ['cycle-monitoring','Cycle Monitoring','Morning labs and ultrasound with clear guidance.','https://images.unsplash.com/photo-1576765608535-5f04d1e3d045?auto=format&fit=crop&w=1600&q=80'],
                ['ivf-pathway-planning','IVF Pathway Planning','Readable staging before you commit.','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why patients choose Bloomnest</h2>
        <p class="lede">Fertility care that explains the calendar — monitoring windows, labs, and next decisions without radio silence.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Monitoring that is timed</h3>
                <p>Morning ultrasound and lab slots stay linked to the cycle case.</p>
            </div>
            <div class="panel">
                <h3>Plans in plain language</h3>
                <p>IUI and IVF pathway notes are readable before you decide.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cycles</h3>
                <p>Kits, invoices, and appointments sync so the front desk is not improvising.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bloomnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active cycles</div>
                    <div class="metric"><strong>$245k</strong> Pipeline</div>
                    <div class="metric"><strong>30</strong> Monitor kits</div>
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
