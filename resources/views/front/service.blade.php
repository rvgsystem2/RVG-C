@extends('component.main', ['seos'=>$seos ?? null])
@section('page_class','rvg-premium')
@section('content')
@include('front.partials.page-hero',['eyebrow'=>'Our expertise','title'=>'Connected thinking. Exceptional execution.','intro'=>'Strategy, design, development and marketing. The right capabilities, brought together around your business.'])
<section class="rvg-section"><div class="rvg-wrap">@include('front.partials.services')</div></section>
<section class="rvg-section ag-work-section"><div class="rvg-wrap rvg-split"><img class="ag-about-image" src="{{ asset('images/agency/design.jpg') }}" alt="Creative design materials and visual planning" loading="lazy"><div><div class="ag-kicker">THINK CONNECTED</div><h2>One idea.<br>Every touchpoint.</h2><p>Your website, content, advertising and brand identity should feel like they belong to the same business. We help bring that consistency to life.</p><a class="rvg-btn dark" href="{{ route('contact') }}">Find the right mix</a></div></div></section>@include('front.partials.cta')
@endsection
