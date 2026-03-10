@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @include('home.sections.hero')
    @include('home.sections.collections')
    @include('home.sections.offers')
    @include('home.sections.about_us')
    @include('components.search-modal')

    <script>
        function openSearch() {
            document.getElementById('searchModal').classList.add('active');
            document.getElementById('mainSearchInput').focus();
        }

        function closeSearch() {
            document.getElementById('searchModal').classList.remove('active');
        }

        const input = document.getElementById('mainSearchInput');
        const resultsBox = document.getElementById('mainSearchResults');

        let debounceTimer;

        input.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);

            const query = e.target.value.trim();

            if (query.length < 0) {
                resultsBox.style.display = "none";
                return;
            }

            debounceTimer = setTimeout(async () => {

                const res = await fetch(`/search/results?q=${query}`);
                const data = await res.json();

                let html = '';

                data.products.forEach(p => {
                    html += `
            <div class="search-item" onclick="window.location='/products/${p.id}'">
                <div class="search-type">Product</div>
                <h4>${p.name}</h4>
            </div>
            `;
                });

                data.collections.forEach(col => {
                    html += `
            <div class="search-item" onclick="window.location='/collection/${col.id}'">
                <div class="search-type">Collection</div>
                <h4>${col.name}</h4>
            </div>
            `;
                });

                data.offers.forEach(o => {
                    html += `
            <div class="search-item">
                <div class="search-type">Offer</div>
                <h4>${o.title}</h4>
            </div>
            `;
                });

                resultsBox.innerHTML = html;
                resultsBox.style.display = html ? "block" : "none";

            }, 300);
        });
    </script>
@endsection
