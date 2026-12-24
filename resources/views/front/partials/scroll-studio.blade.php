<section class="ag-journey" data-scroll-studio aria-label="From a brand idea to a connected digital experience">
<div class="ag-journey-stage">
<div class="ag-journey-backdrop" aria-hidden="true"><span>CREATE</span><i></i><i></i></div>
<div class="rvg-wrap ag-journey-layout">
<div class="ag-journey-copy">
<div class="ag-kicker">FROM WHAT IF. TO WHAT'S NEXT.</div>
<div class="ag-journey-chapters">
@foreach([
 ['The spark.','A clear idea. A bold point of view. We find the story that makes your business different.','Strategy & brand direction'],
 ['Make it real.','From first impression to final interaction. A digital experience designed around your customers.','Web design & development'],
 ['Make it move.','Your story, in the right places. Creative campaigns that connect your brand with its audience.','Social & performance marketing'],
 ['All connected.','Brand, website and marketing. Built to work together, with one creative partner behind it all.','One team. Every touchpoint.']
] as $chapter)
<article class="ag-journey-chapter" data-chapter="{{ $loop->index }}" @if(!$loop->first) hidden @endif><span class="ag-journey-service">{{ $chapter[2] }}</span><h2>{{ $chapter[0] }}</h2><p>{{ $chapter[1] }}</p></article>
@endforeach
</div>
<div class="ag-journey-chapter-nav" role="group" aria-label="Explore the creative journey">@foreach(['Discover','Build','Amplify','Connect'] as $label)<button type="button" data-chapter-jump="{{ $loop->index }}" aria-label="Show {{ strtolower($label) }} chapter" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><span>{{ $label }}</span><i></i></button>@endforeach</div>
<a href="{{ route('contact') }}" class="ag-text-link">Let’s create your next chapter</a>
</div>
<div class="ag-journey-art">
<div class="ag-studio-canvas" data-studio-canvas role="img" aria-label="A three-dimensional laptop, smartphone and campaign cards transform as you scroll"></div>
<div class="ag-studio-fallback" aria-hidden="true">
<div class="ag-fallback-orbit"></div>
<div class="ag-device-laptop"><div class="ag-device-lid"><div class="ag-device-screen"><div class="ag-screen-nav">RVG<span>CREATIVE / DIGITAL</span></div><div class="ag-screen-headline">MAKE<br>YOUR NEXT<br><em>MOVE.</em></div><div class="ag-screen-dot"></div><div class="ag-screen-caption">STRATEGY. DESIGN. DIGITAL.</div></div></div><div class="ag-device-base"><div class="ag-device-keys"></div><i></i></div></div>
<div class="ag-device-phone"><div class="ag-phone-notch"></div><span>REAL VICTORY</span><strong>GOOD<br>IDEAS.<br><em>REAL<br>IMPACT.</em></strong><div class="ag-phone-photo"></div><small>Made to make a difference.</small></div>
<div class="ag-campaign-float"><span>CREATIVE THAT CONNECTS</span><strong>Stand out.<br>Stay remembered.</strong><div><i></i><i></i><i></i><i></i><i></i><i></i></div></div>
</div>
<div class="ag-journey-art-caption"><span data-scene-caption>AN IDEA WORTH BUILDING.</span><button type="button" data-studio-pause aria-pressed="false">Pause animation</button></div>
</div>
</div>
<div class="ag-journey-scroll-label"><span>SCROLL TO TRANSFORM</span><div><i data-scene-progress></i></div><span data-scene-percent>0%</span></div>
</div>
</section>
