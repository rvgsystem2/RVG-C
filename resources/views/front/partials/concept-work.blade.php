<div class="ag-projects">
@foreach(config('agency.projects') as $item)
<article class="ag-project rvg-reveal" data-project-category="{{ $item['category'] }}" data-tilt><div class="ag-project-photo"><img src="{{ asset($item['image_path']) }}" alt="{{ $item['name'] }}" loading="lazy"><span class="ag-project-badge">{{ $item['category'] }}</span></div><div class="ag-project-info"><small>{{ $item['label'] }}</small><h3>{{ $item['name'] }}</h3><p>{{ $item['description'] }}</p><a class="ag-text-link" href="{{ route('contact',['service'=>$item['category']]) }}">Discuss your project</a></div></article>
@endforeach
</div>
