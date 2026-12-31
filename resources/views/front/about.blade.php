@extends('component.main', ['seos' => $seos ?? null])
@section('page_class', 'rvg-premium')
@section('content')
    @include('front.partials.page-hero', [
        'eyebrow' => 'Our story',
        'title' => 'Real people. Shared ambition. Real Victory.',
        'intro' => 'We are a creative and technology partner for businesses ready to take their next step.',
    ])
    <section class="rvg-section">
        <div class="rvg-wrap">
            @forelse($abouts as $about)
                <div class="rvg-split" style="margin-bottom:50px">
                    <div>
                        <div class="rvg-eyebrow">{{ $about->title }}</div>
                        <h2>{{ $about->subtitle }}</h2>
                        <div class="rvg-rich">{!! $about->description !!}</div>
                    </div>
                    @if ($about->image)
                        <img src="{{ asset('storage/' . $about->image) }}" alt="{{ $about->image_alt ?? $about->title }}"
                        style="border-radius:16px" loading="lazy">@else<img class="ag-about-image"
                            src="{{ asset('images/agency/strategy.jpg') }}" alt="Collaborative strategy workshop"
                            width="1400" height="934" loading="lazy">
                    @endif
                </div>
            @empty<div class="rvg-split">
                    <div>
                        <div class="rvg-eyebrow">Built on collaboration</div>
                        <h2>Your business deserves thoughtful work.</h2>
                        <p>At Real Victory Groups, we bring creative thinking and practical technology together. From brand
                            identities and daily content to websites and mobile applications, we help your business show up
                            with purpose.</p>
                    </div><img class="ag-about-image" src="{{ asset('images/agency/strategy.jpg') }}"
                        alt="Collaborative strategy workshop" width="1400" height="934" loading="lazy">
                </div>
            @endforelse
            <div class="ag-values">
                @foreach ([['Clarity before complexity.', 'We start with the right questions and make the next step easy to understand.'], ['Craft in every detail.', 'From a single social post to a complete digital experience, the details deserve attention.'], ['One team, shared direction.', 'Branding, marketing and technology work better when they are part of the same conversation.']] as $value)
                    <article class="rvg-reveal">
                        <h3>{{ $value[0] }}</h3>
                        <p>{{ $value[1] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @if (($teams ?? collect())->isNotEmpty())
        <section class="rvg-section" style="padding-top:0">
            <div class="rvg-wrap">
                <div class="rvg-eyebrow">The people behind the thinking</div>
                <h2>Meet your creative partners.</h2>
                <div class="rvg-three-grid">
                    @foreach ($teams as $team)
                        <article class="rvg-card">
                            @if ($team->image)
                                <img src="{{ asset('storage/' . $team->image) }}" alt="{{ $team->name }}"
                                    style="width:100%;aspect-ratio:1;object-fit:cover" loading="lazy">
                            @endif
                            <h3 style="margin-top:24px">
                                {{ $team->name }}</h3>
                            <p>{{ $team->designation }}</p>
                            <p>{{ $team->message }}</p>
                            @foreach (['linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook'] as $key => $label)
                                @if ($team->$key && preg_match('/^https?:\/\//i', $team->$key))
                                    <a class="rvg-link" href="{{ $team->$key }}" target="_blank"
                                        rel="noopener noreferrer">{{ $label }} ↗</a>
                                @endif
                            @endforeach
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    @if (($products ?? collect())->isNotEmpty())
        @include('front.product')
    @endif
    @include('front.partials.cta')
@endsection
