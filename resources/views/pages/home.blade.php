@extends('layouts.app')

@section('title', 'Brightfen Dental')
@section('meta_description', 'Austin family dentistry with digital exams, calm chairs, and treatment plans you can actually follow — tracked from hygiene to crown seat.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brightfen<br>Dental</h1>
        <p>Austin family dentistry with digital exams, calm chairs, and treatment plans you can actually follow — tracked from hygiene to crown seat.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a dental visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View dental services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightfen covers exams, hygiene, fillings, crowns, whitening, and emergency pain visits across South Austin and nearby suburbs.</p>
        <div class="grid-3">
            @foreach([
                ['new-patient-exam','New Patient Exam','Digital exam with a written care plan.','https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80'],
                ['hygiene-cleaning','Hygiene / Cleaning','Preventive cleanings with recall tracking.','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80'],
                ['fillings-crowns','Fillings & Crowns','Restorations with lab dates on the record.','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin families choose Brightfen</h2>
        <p class="lede">We combine gentle chairside care with an ops stack that keeps hygiene recalls, lab cases, and insurance notes on one record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Calm first visits</h3>
                <p>New patients get a walkthrough of the chair, imaging, and plan — no surprise add-ons mid-appointment.</p>
            </div>
            <div class="panel">
                <h3>Digital diagnostics</h3>
                <p>Intraoral photos and charts live on the patient job so you leave knowing what we saw.</p>
            </div>
            <div class="panel">
                <h3>ERP-run chairs</h3>
                <p>Scheduling, supply kits, and invoices share one Filament board for front desk and clinicians.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brightfen ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open chairs</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Hygiene kits</div>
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
