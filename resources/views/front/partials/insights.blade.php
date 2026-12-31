<div class="ag-insights">
    @foreach (config('agency.insights') as $article)
        <article class="ag-insight rvg-reveal"><img src="{{ asset('images/agency/' . $article['image'] . '.jpg') }}"
                alt="{{ $article['category'] }} editorial photography" loading="lazy" width="1400"
                height="934"><small>{{ $article['category'] }}</small>
            <h3>{{ $article['title'] }}</h3>
            <details>
                <summary>Read the perspective</summary>
                <p>{{ $article['text'] }}</p>
            </details>
        </article>
    @endforeach
</div>
