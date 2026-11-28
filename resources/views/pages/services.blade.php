@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomnest provides fertility consults, diagnostic panels, cycle monitoring, IUI, IVF pathway planning, and male fertility workups across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['fertility-consult','Fertility Consult','https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1600&q=80'],
                ['diagnostic-panel','Diagnostic Panel','https://images.unsplash.com/photo-1576765608535-5f04d1e3d045?auto=format&fit=crop&w=1600&q=80'],
                ['cycle-monitoring','Cycle Monitoring','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['iui-cycle','IUI Cycle','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['ivf-pathway-planning','IVF Pathway Planning','https://images.unsplash.com/photo-1631217868264-e5b90bb7e629?auto=format&fit=crop&w=1600&q=80'],
                ['male-fertility-workup','Male Fertility Workup','https://images.unsplash.com/photo-1493894473891-10fc1e36dbf2?auto=format&fit=crop&w=1600&q=80'],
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
