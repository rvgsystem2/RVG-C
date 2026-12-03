<section class="rvg-motion-hero" data-motion-hero>
<div class="rvg-motion-hero-glow" aria-hidden="true"></div>
<div class="rvg-hero-previews" aria-hidden="true">
@foreach(array_slice(config('agency.software',[]),0,4) as $preview)
<div class="rvg-hero-preview preview-{{ $loop->iteration }}"><div class="rvg-preview-bar"><i></i><i></i><i></i></div><img src="{{ asset($preview['image']) }}" alt="" width="600" height="400" loading="eager"><small>{{ $preview['category'] }}</small></div>
@endforeach
</div>
<div class="rvg-wrap rvg-motion-hero-content"><div class="ag-kicker">REAL VICTORY GROUPS · THINK OUTSIDE THE BOX</div><h1>We turn ideas into<br><em>real digital impact.</em></h1><p>Brands, websites, campaigns and software.<br>Connected by one creative team. Built around your business.</p><div class="rvg-actions"><a class="rvg-btn" href="{{ route('contact') }}">Let’s create something great</a><a class="rvg-btn outline" href="#selected-work">View selected work</a></div><div class="rvg-hero-footnote"><span>STRATEGY</span><i></i><span>DESIGN</span><i></i><span>TECHNOLOGY</span></div></div>
<a class="rvg-hero-scroll" href="#selected-work">SCROLL TO EXPLORE <span aria-hidden="true">↓</span></a>
</section>
