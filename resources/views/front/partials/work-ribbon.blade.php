@php
    $workItems = collect();
    if (($projects ?? collect())->isNotEmpty()) {
        foreach ($projects as $project) {
            $url = $project->project_url && preg_match('/^https?:\/\//i', $project->project_url) ? $project->project_url : route('contact', ['service'=>$project->title ?: $project->project_category_name]);
            $workItems->push(['title'=>$project->title ?: $project->project_category_name, 'category'=>$project->project_category_name ?: 'Selected work', 'image'=>$project->thumb_image ? asset('storage/'.$project->thumb_image) : asset('images/agency/studio-hero.svg'), 'url'=>$url, 'kind'=>'Project']);
        }
    }
    // Published RVG products make up the preview until client project screenshots are added.
    if (!request()->filled('category') && (!($projects_from_database ?? false) || $workItems->isNotEmpty())) {
        foreach (config('agency.software',[]) as $product) {
            $workItems->push(['title'=>$product['name'], 'category'=>'Software', 'image'=>asset($product['image']), 'url'=>$product['url'], 'kind'=>'RVG product']);
        }
    }
    $workItems = $workItems->take(18)->values();
@endphp
<section id="{{ $ribbonId ?? 'selected-work' }}" class="rvg-work-ribbon {{ $workItems->isEmpty() ? 'rvg-ribbon-empty' : '' }}" data-work-ribbon aria-label="Selected client work and RVG product experiences">
<div class="rvg-ribbon-stage">
<div class="rvg-ribbon-words" aria-hidden="true"><span>WORK IN</span><span>MOTION.</span></div>
<div class="rvg-ribbon-heading"><h2 class="ag-kicker">SELECTED CLIENT WORK<br>& CREATIVE EXPERIENCES</h2><p>Projects. Products. A different point of view.</p></div>
<div class="rvg-ribbon-camera" aria-hidden="true"><div class="rvg-ribbon-orbit" data-ribbon-orbit></div></div>
<div class="rvg-ribbon-static">
@foreach($workItems as $item)<a href="{{ $item['url'] }}" class="rvg-ribbon-static-card"><img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy"><span>{{ $item['title'] }}</span><small>{{ $item['kind'] }} · {{ $item['category'] }}</small></a>@endforeach
@if($workItems->isEmpty())<p>No projects in this category yet.</p>@endif
</div>
<div class="rvg-ribbon-bottom"><div class="rvg-ribbon-current"><small data-ribbon-kind>{{ $workItems->first()['kind'] ?? 'Portfolio' }}</small><h3 data-ribbon-title>{{ $workItems->first()['title'] ?? 'New work coming soon' }}</h3>@if($workItems->isNotEmpty())<a class="ag-text-link" data-ribbon-link href="{{ $workItems->first()['url'] }}">Explore this work</a>@endif</div>
<div class="rvg-ribbon-controls" role="group" aria-label="Browse selected work"><button type="button" data-ribbon-prev aria-label="Previous project">‹</button><span data-ribbon-count>01 / {{ str_pad($workItems->count(),2,'0',STR_PAD_LEFT) }}</span><button type="button" data-ribbon-next aria-label="Next project">›</button><button type="button" class="rvg-ribbon-pause" data-ribbon-pause aria-pressed="false">Pause motion</button></div></div>
<div class="rvg-ribbon-scroll"><span>SCROLL TO MOVE THROUGH OUR WORK</span><div><i data-ribbon-progress></i></div>@if(!request()->routeIs('project'))<a href="{{ route('project') }}">Full portfolio</a>@endif</div>
</div>
<script type="application/json" data-ribbon-items>@json($workItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
</section>
@if($workItems->isNotEmpty())
<details class="rvg-work-accessible rvg-wrap"><summary>Browse all selected work</summary><div>@foreach($workItems as $item)<a href="{{ $item['url'] }}"><span>{{ $item['title'] }}</span><small>{{ $item['kind'] }} · {{ $item['category'] }}</small></a>@endforeach</div></details>
@endif
