@extends('layouts.app')

@section('title', 'Pulsehaven Cardiology')
@section('meta_description', 'A Charleston heart clinic sized for continuity — stress tests, echoes, and device checks tracked from intake to invoice.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pulsehaven<br>Cardiology</h1>
        <p>A Charleston heart clinic sized for continuity — stress tests, echoes, and device checks tracked from intake to invoice.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a heart consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View cardiology services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pulsehaven provides new patient consults, echo, stress testing, Holter monitoring, device clinics, and lipid pathways across the Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['new-patient-consult','New Patient Consult','Risk review with a clear testing plan.','https://images.unsplash.com/photo-1628348068343-c6a848dcebbc?auto=format&fit=crop&w=1600&q=80'],
                ['stress-test','Stress Test','Prep coaching and structured results.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['device-clinic','Device Clinic','Pacemaker and ICD checks on schedule.','https://images.unsplash.com/photo-1505751172876-fa1943b75258?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Lowcountry patients choose Pulsehaven</h2>
        <p class="lede">Small-practice cardiology with readable care plans — not a revolving door of unanswered portal messages.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Same-team follow-up</h3>
                <p>Echo reads and stress results land on the same case the clinician who ordered them owns.</p>
            </div>
            <div class="panel">
                <h3>Device clinic clarity</h3>
                <p>Pacemaker and ICD checks get scheduled windows with device inventory logged.</p>
            </div>
            <div class="panel">
                <h3>ERP-run schedules</h3>
                <p>Rooms, techs, and invoices stay aligned so front desk work is not guesswork.</p>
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
                    <div class="metric"><strong>19</strong> Open cases</div>
                    <div class="metric"><strong>$168k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Device kits</div>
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
