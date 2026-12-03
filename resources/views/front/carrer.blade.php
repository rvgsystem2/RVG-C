@extends('component.main', ['seos' => $seos ?? null])
@section('page_class', 'rvg-premium')
@section('content')
    @include('front.partials.page-hero', [
        'eyebrow' => 'Careers',
        'title' => 'Make good work. With good people.',
        'intro' => 'Curious minds and creative thinkers, there’s room to do something meaningful here.',
    ])
    <section class="rvg-section">
        <div class="rvg-wrap">
            <div class="rvg-section-head">
                <h2>Find your next chapter.</h2>
                <p>Explore current opportunities at Real Victory Groups.</p>
            </div>
            <div class="rvg-three-grid">
                @forelse($jobs as $job)
                    <article class="rvg-card">
                        <div class="rvg-eyebrow">{{ $job->type }}</div>
                        <h3>{{ $job->title }}</h3>
                        <p>{{ $job->location }}@if ($job->experience)
                                · {{ $job->experience }}
                            @endif
                        </p>
                        <details class="rvg-faq">
                            <summary>About the role</summary>
                            <div class="rvg-rich">{!! $job->description !!}</div>
                        </details>
                        @if ($job->valid_through)
                            <p style="font-size:11px;margin-top:15px">Apply by
                                {{ \Carbon\Carbon::parse($job->valid_through)->format('d M Y') }}</p>
                        @endif
                        <a class="rvg-btn dark" style="margin-top:20px" href="#applyForm" data-career="{{ $job->id }}"
                            data-position="{{ $job->title }}">
                            Apply for this role ↗</a>
                    </article>@empty<div class="rvg-empty">No open roles right now. You can still share your profile below.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
        <section class="rvg-section" id="applyForm" style="padding-top:0">
            <div class="rvg-wrap rvg-split">
                <div>
                    <div class="rvg-eyebrow">Join the team</div>
                    <h2>Good things start<br>with a hello.</h2>
                    <p>Tell us about yourself and share your CV.</p>
                </div>
                <form class="rvg-card rvg-form" method="POST" action="{{ route('application.store') }}"
                    enctype="multipart/form-data">@csrf<input type="hidden" name="career_id"
                        value="{{ old('career_id') }}"><label for="apply-name">Full name *</label><input id="apply-name"
                        name="name" autocomplete="name" value="{{ old('name') }}" required><label for="apply-email">Email
                        address *</label><input id="apply-email" name="email" type="email" autocomplete="email"
                        value="{{ old('email') }}" required><label for="apply-phone">Phone number *</label><input
                        id="apply-phone" name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}"
                        required><label for="apply-position">Position</label><input id="apply-position" name="position"
                        value="{{ old('position') }}" placeholder="The role you have in mind"><label for="apply-resume">Resume
                        (PDF, DOC or DOCX; up to 5 MB) *</label><input id="apply-resume" name="resume" type="file"
                        accept=".pdf,.doc,.docx" required><button type="submit" class="rvg-btn">Submit application ↗</button>
                </form>
            </div>
        </section>
    @endsection
