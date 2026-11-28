/* ==========================================================================
   STANDARD FIREWORKS — shop catalogue filtering, search & live results
   ========================================================================== */
(function () {
    'use strict';

    var app = document.getElementById('shopApp');
    if (!app) { return; }

    var grid = document.getElementById('productGrid');
    var results = document.getElementById('resultsBar');
    var loadMoreBtn = document.getElementById('loadMore');
    var searchInput = document.getElementById('shopSearch');
    var searchClear = document.getElementById('searchClear');
    var sortSelect = document.getElementById('sortSelect');
    var chips = Array.prototype.slice.call(document.querySelectorAll('[data-filter-category]'));
    var emptyTemplate = document.getElementById('emptyState');
    var SF = window.SF || {};

    var state = {
        q: app.getAttribute('data-query') || '',
        category: app.getAttribute('data-category') || '',
        sort: app.getAttribute('data-sort') || 'featured',
        page: parseInt(app.getAttribute('data-page'), 10) || 1,
        pages: parseInt(app.getAttribute('data-pages'), 10) || 1,
        loading: false,
        total: parseInt(app.getAttribute('data-total'), 10) || 0
    };

    /* ------------------------------- Helpers ------------------------------- */
    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function money(value) {
        return '₹' + Number(value).toLocaleString('en-IN');
    }

    function productCard(product) {
        var badge = product.is_featured
            ? '<span class="product-badge product-badge--gold">Featured</span>'
            : '';
        var tamil = product.tamil_name ? '<p class="product-tamil" lang="ta">' + escapeHtml(product.tamil_name) + '</p>' : '';
        var url = (SF.base || '') + '/product.php?slug=' + encodeURIComponent(product.slug);

        return '' +
            '<article class="product-card">' +
                '<div class="product-media">' +
                    '<img src="' + escapeHtml(product.image) + '" alt="' + escapeHtml(product.name) + ' — Standard Fireworks" loading="lazy" width="600" height="450">' +
                    badge +
                    '<button class="product-quick" type="button" data-quickview="' + escapeHtml(product.slug) + '" aria-label="Quick view ' + escapeHtml(product.name) + '">' +
                        '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5c5 0 9 4.5 10 7-1 2.5-5 7-10 7S3 14.5 2 12c1-2.5 5-7 10-7zm0 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5z" fill="currentColor"/></svg>' +
                        'Quick view' +
                    '</button>' +
                '</div>' +
                '<div class="product-body">' +
                    '<h3 class="product-title"><a href="' + url + '">' + escapeHtml(product.name) + '</a></h3>' +
                    tamil +
                    '<p class="product-pack">' + escapeHtml(product.pack_size || 'Box') + '</p>' +
                    '<div class="product-foot">' +
                        '<span class="price">' + money(product.price) + ' <small>MRP</small></span>' +
                        '<a class="product-details" href="' + url + '">View Details ' +
                            '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
                        '</a>' +
                    '</div>' +
                '</div>' +
            '</article>';
    }

    function renderEmpty() {
        if (emptyTemplate) {
            grid.innerHTML = emptyTemplate.innerHTML;
        } else {
            grid.innerHTML = '<div class="empty-state"><h3>No items found</h3><p>Try another search or category.</p></div>';
        }
    }

    function setLoading(isLoading) {
        state.loading = isLoading;
        app.classList.toggle('is-loading', isLoading);
        if (loadMoreBtn) {
            loadMoreBtn.disabled = isLoading;
            loadMoreBtn.textContent = isLoading ? 'Loading…' : 'Load more items';
        }
    }

    function updateUrl() {
        var params = new URLSearchParams();
        if (state.q) { params.set('q', state.q); }
        if (state.category) { params.set('category', state.category); }
        if (state.sort && state.sort !== 'featured') { params.set('sort', state.sort); }
        var query = params.toString();
        var newUrl = window.location.pathname + (query ? '?' + query : '');
        window.history.replaceState({}, '', newUrl);
    }

    function updateResults() {
        if (!results) { return; }
        var shown = grid ? grid.querySelectorAll('.product-card').length : 0;
        var total = state.total || shown;
        var text = '<p>Showing <strong>' + shown + '</strong> of <strong>' + total + '</strong> items';
        if (state.q) { text += ' for “' + escapeHtml(state.q) + '”'; }

        var activeChip = document.querySelector('[data-filter-category].is-active');
        var activeName = activeChip ? activeChip.getAttribute('data-category-name') : '';
        if (activeName) { text += ' in ' + escapeHtml(activeName); }
        text += '</p>';

        results.innerHTML = text +
            '<p>All prices are indicative MRP from the 2026 list.</p>';
    }

    function fetchProducts(append) {
        if (state.loading) { return; }
        setLoading(true);

        var params = new URLSearchParams({
            page: String(state.page),
            sort: state.sort,
            per_page: '12'
        });
        if (state.q) { params.set('q', state.q); }
        if (state.category) { params.set('category', state.category); }

        fetch((SF.base || '') + '/api/products.php?' + params.toString(), {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (response) {
                if (!response.ok) { throw new Error('Request failed'); }
                return response.json();
            })
            .then(function (data) {
                state.total = data.total;
                state.pages = data.pages;

                var html = data.items.map(productCard).join('');

                if (append) {
                    grid.insertAdjacentHTML('beforeend', html);
                } else if (data.items.length) {
                    grid.innerHTML = html;
                } else {
                    renderEmpty();
                }

                updateResults();

                if (loadMoreBtn) {
                    loadMoreBtn.hidden = state.page >= state.pages;
                }

                if (!append) {
                    var heading = document.getElementById('catalogue');
                    if (heading) {
                        var top = heading.getBoundingClientRect().top + window.scrollY - 100;
                        if (window.scrollY > top + 200) {
                            window.scrollTo({ top: top, behavior: 'smooth' });
                        }
                    }
                }

                setLoading(false);
            })
            .catch(function () {
                setLoading(false);
                if (!append) { renderEmpty(); }
                if (window.sfToast) { window.sfToast('Could not load products. Please refresh.', 'error'); }
            });
    }

    /* ------------------------------- Events -------------------------------- */
    if (searchInput) {
        var debounceTimer = null;

        searchInput.addEventListener('input', function () {
            var value = searchInput.value.trim();
            if (searchClear) { searchClear.hidden = value === ''; }
            window.clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(function () {
                state.q = value;
                state.page = 1;
                updateUrl();
                fetchProducts(false);
            }, 320);
        });

        if (searchClear) {
            searchClear.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.focus();
                searchClear.hidden = true;
                state.q = '';
                state.page = 1;
                updateUrl();
                fetchProducts(false);
            });
        }
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            state.sort = sortSelect.value;
            state.page = 1;
            updateUrl();
            fetchProducts(false);
        });
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function (event) {
            event.preventDefault();
            var category = chip.getAttribute('data-filter-category');
            state.category = category;
            state.page = 1;

            var categoryInput = document.getElementById('categoryInput');
            if (categoryInput) { categoryInput.value = category; }

            chips.forEach(function (other) {
                other.classList.toggle('is-active', other === chip);
                other.setAttribute('aria-current', other === chip ? 'page' : 'false');
            });

            updateUrl();
            fetchProducts(false);
        });
    });

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            if (state.page < state.pages) {
                state.page += 1;
                fetchProducts(true);
            }
        });
    }
})();
