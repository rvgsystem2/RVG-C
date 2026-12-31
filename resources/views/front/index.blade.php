@extends('component.main', ['seos' => $seos ?? null])
@section('page_class', 'rvg-premium agency-home')
@section('content')
    @include('front.partials.motion-hero')
    <div class="ag-marquee" aria-label="Strategy, branding, digital, content and growth">
        <div aria-hidden="true">
            @for ($i = 0; $i < 4; $i++)
                <span>STRATEGY</span><b>✺</b><span>BRANDING</span><b>✺</b><span>DIGITAL</span><b>✺</b><span>GROWTH</span><b>✺</b>
            @endfor
        </div>
    </div>
    @include('front.partials.scroll-studio')
    <section class="rvg-section ag-intro">
        <div class="rvg-wrap">
            <div class="ag-kicker">A GOOD FIT FOR YOUR NEXT BIG THING</div>
            <div class="ag-intro-grid">
                <h2>Good design gets attention.<br><span class="ag-muted">Great thinking</span><br>makes it mean something.
                </h2>
                <div>
                    <p>Your business has a story. We help you tell it with a distinctive identity, a stronger online
                        presence and marketing that has a clear purpose.</p>
                    <p>From a local business finding its voice to a growing brand ready for more—we bring the creative and
                        the technical together.</p><a class="ag-text-link" href="{{ route('about') }}">A little more about
                        us</a>
                </div>
            </div>
            <div class="ag-sector-list"><span>BUILT AROUND YOUR BUSINESS</span><b>Jewellery & lifestyle</b><b>Retail &
                    ecommerce</b><b>Hospitality</b><b>Service businesses</b></div>
        </div>
    </section>
    <section class="rvg-section ag-expertise" id="expertise">
        <div class="rvg-wrap">
            <div class="rvg-section-head">
                <div>
                    <div class="ag-kicker">WHAT WE BRING</div>
                    <h2>Different skills.<br>One shared ambition.</h2>
                </div>
                <p>Everything your brand needs to look better, work smarter and reach further.</p>
            </div>@include('front.partials.services')
        </div>
    </section>
    @include('front.partials.work-ribbon')
    <section class="rvg-section ag-software-section" id="our-software">
        <div class="rvg-wrap">
            <div class="rvg-section-head">
                <div>
                    <div class="ag-kicker">OUR SOFTWARE FAMILY</div>
                    <h2>More than creatives.<br>Tools that work for you.</h2>
                </div><a class="rvg-btn" href="{{ route('software') }}">Explore all software</a>
            </div>@include('front.partials.software-grid')
        </div>
    </section>
    <section class="rvg-section ag-plans-section" id="creative-plans">
        <div class="rvg-wrap">
            <div class="rvg-section-head">
                <div>
                    <div class="ag-kicker">A YEAR OF POSSIBILITIES</div>
                    <h2>Keep your brand<br>in the conversation.</h2>
                </div><a class="rvg-btn" href="{{ route('packages') }}">View all packages</a>
            </div>@include('front.partials.package-cards', ['packages' => $packages ?? collect()])
        </div>
    </section>
    <section class="rvg-section ag-process">
        <div class="rvg-wrap ag-process-grid">
            <div class="ag-process-heading">
                <div class="ag-kicker">HOW WE GET THERE</div>
                <h2>Great work.<br>No guesswork.</h2>
                <p>Clear conversations. Shared direction.<br>A process that keeps you in the loop.</p><a class="rvg-btn"
                    href="{{ ro
                    ute('contact') }}">Start a conversation</a>
                <div class="ag-process-flower" aria-hidden="true">✺</div>
            </div>
            <div class="ag-process-steps">
                @foreach (config('agency.process') as $step)
                    <article class="ag-process-card rvg-reveal"><span
                            class="ag-step-label">{{ ['DISCOVER', 'STRATEGISE', 'CREATE', 'EVOLVE'][$loop->index] }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p><small>{{ $step['detail'] }}</small>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="ag-studio-banner"><img src="{{ asset('images/agency/workspace.jpg') }}"
            alt="A bright collaborative workspace" width="1400" height="934" loading="lazy" data-parallax>
        <div class="rvg-wrap"><span class="ag-kicker">CREATIVE MINDS. PRACTICAL SOLUTIONS.</span>
            <h2>Built on ideas.<br>Powered by people.</h2><a class="rvg-btn light" href="{{ route('about') }}">Get to know
                Real Victory</a>
        </div>
    </section>
    <section class="rvg-section">
        <div class="rvg-wrap">
            <div class="rvg-section-head">
                <div>
                    <div class="ag-kicker">FRESH PERSPECTIVES</div>
                    <h2>A little food<br>for thought.</h2>
                </div><a class="ag-text-link" href="{{ route('blog') }}">Explore our insights</a>
            </div>@include('front.partials.insights')
        </div>
    </section>
    <section class="rvg-section ag-faq-section">
        <div class="rvg-wrap ag-faq-grid">
            <div>
                <div class="ag-kicker">GOOD QUESTIONS</div>
                <h2>Before we<br>say hello.</h2>
                <p>Something else on your mind?<br><a class="ag-text-link" href="{{ route('contact') }}">Just ask us.</a>
                </p>
            </div>
            <div>
                @foreach (config('agency.faqs') as $faq)
                    <details class="rvg-faq">
                        <summary>{{ $faq[0] }}</summary>
                        <p>{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
    @include('front.partials.cta')
@endsection
