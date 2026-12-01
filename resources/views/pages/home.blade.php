@extends('layouts.app')

@section('title', 'Riverbend Junior School')
@section('meta_description', 'Raleigh grades 4-8 with advisory check-ins, athletics clearance, and semester invoices — one ERP ties counselors, coaches, and the registrar together.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Riverbend<br>Junior School</h1>
        <p>Raleigh grades 4-8 with advisory check-ins, athletics clearance, and semester invoices — one ERP ties counselors, coaches, and the registrar together.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request an advisor call</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse junior programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Riverbend offers grades 4-8 enrollment, weekly advisory, athletics clearance, semester lab fees, overnight trip deposits, and college-prep intro seminars across Wake County.</p>
        <div class="grid-3">
            @foreach([
                ['g48-enrollment','Grades 4-8 Enrollment','Advisor-linked semester placement.','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['weekly-advisory','Weekly Advisory','Mentor groups with logged goals.','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['athletics-clearance','Athletics Clearance','Forms and gear on one athlete record.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Wake County families choose Riverbend</h2>
        <p class="lede">A junior campus that treats advisory, athletics, and academics as one student profile — not disconnected grade portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Advisory every week</h3>
                <p>Small advisory groups log goals and check-ins counselors can reference before parent calls.</p>
            </div>
            <div class="panel">
                <h3>Athletics with clearance</h3>
                <p>Physical forms and gear fees stay on the athlete record so tryouts are not paperwork bottlenecks.</p>
            </div>
            <div class="panel">
                <h3>Semester billing clarity</h3>
                <p>Tuition, lab fees, and trip deposits itemize on statements parents can download.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Riverbend ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>328</strong> Enrolled pupils</div>
                    <div class="metric"><strong>$398k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>18</strong> Advisory slots open</div>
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
