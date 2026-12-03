<div class="ag-services">
@foreach(config('agency.services') as $item)
<a class="ag-service rvg-reveal" href="{{ route('contact', ['service'=>$item['short']]) }}"><span class="ag-service-icon" aria-hidden="true">{{ $item['icon'] }}</span><div><h3>{{ $item['short'] }}</h3><p>{{ $item['description'] }}</p><div class="ag-tags">@foreach($item['tags'] as $tag)<span>{{ $tag }}</span>@endforeach</div></div><span class="ag-service-plus" aria-hidden="true">+</span></a>
@endforeach
</div>