@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulsehaven provides new patient consults, echo, stress testing, Holter monitoring, device clinics, and lipid pathways across the Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['new-patient-consult','New Patient Consult','https://images.unsplash.com/photo-1628348068343-c6a848dcebbc?auto=format&fit=crop&w=1600&q=80'],
                ['echocardiogram','Echocardiogram','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['stress-test','Stress Test','https://images.unsplash.com/photo-1505751172876-fa1943b75258?auto=format&fit=crop&w=1600&q=80'],
                ['holter-monitor','Holter Monitor','https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1600&q=80'],
                ['device-clinic','Device Clinic','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['lipid-pathway','Lipid Pathway','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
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
