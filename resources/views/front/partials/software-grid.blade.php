<div class="ag-software-grid">
@if(($products ?? collect())->isNotEmpty())
@foreach($products as $product)
<article class="ag-software-card rvg-reveal" data-tilt><div class="ag-software-visual"><div class="ag-browser-chrome" aria-hidden="true"><i></i><i></i><i></i><span>{{ $product->name }}</span></div>@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" loading="lazy">@else<div class="ag-software-monogram" aria-hidden="true">{{ mb_substr($product->name,0,2) }}</div>@endif</div><div class="ag-card-content"><div class="ag-kicker">RVG SOFTWARE</div><h3>{{ $product->name }}</h3><p>{{ \Illuminate\Support\Str::limit(strip_tags($product->description),190) }}</p><div class="rvg-actions">@if($product->url && preg_match('/^https?:\/\//i',$product->url))<a class="rvg-btn" href="{{ $product->url }}" target="_blank" rel="noopener noreferrer">Explore software</a>@endif<a class="ag-text-link" href="{{ route('contact',['service'=>$product->name]) }}">Request a demo</a></div></div></article>
@endforeach
@else
@foreach(config('agency.software',[]) as $product)
<article class="ag-software-card rvg-reveal" data-tilt><div class="ag-software-visual"><div class="ag-browser-chrome" aria-hidden="true"><i></i><i></i><i></i><span>{{ $product['category'] }}</span></div><img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" loading="lazy"></div><div class="ag-card-content"><div class="ag-kicker">{{ $product['category'] }}</div><h3>{{ $product['name'] }}</h3><p>{{ $product['description'] }}</p><div class="ag-tags">@foreach($product['features'] as $feature)<span>{{ $feature }}</span>@endforeach</div><div class="rvg-actions"><a class="rvg-btn" href="{{ $product['url'] }}" target="_blank" rel="noopener noreferrer">Explore software</a><a class="ag-text-link" href="{{ route('contact',['service'=>$product['name']]) }}">Request a demo</a></div></div></article>
@endforeach
@endif
</div>
