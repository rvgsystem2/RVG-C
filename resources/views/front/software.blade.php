@extends('component.main', ['seos'=>$seos ?? null])
@section('page_class','rvg-premium')
@section('content')
@include('front.partials.page-hero',['eyebrow'=>'Software by Real Victory','title'=>'Less busywork. More business.','intro'=>'Purposeful software for your people, customers and everyday operations. Explore the RVG product family.'])
<section class="rvg-section ag-software-section"><div class="rvg-wrap">@include('front.partials.software-grid')</div></section>
<section class="rvg-section"><div class="rvg-wrap ag-product-cta"><div class="ag-brand-cube" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div><div><div class="ag-kicker">BUILT AROUND YOUR WORKFLOW</div><h2>Something more specific?</h2><p>Let’s discuss a custom website, mobile app or business tool that fits the way you work.</p><a class="rvg-btn" href="{{ route('contact',['service'=>'Custom software']) }}">Discuss custom software</a></div></div></section>
@include('front.partials.cta')
@endsection
