/* Live search without page reload: type in the form marked data-live and the results update by themselves. */
(function () {
    var form = document.querySelector('form[data-live]');
    var box = document.getElementById('live-results');
    if (!form || !box || !window.fetch || !window.DOMParser) { return; }

    var timer = null, controller = null;

    function urlFor(f) {
        var params = new URLSearchParams();
        new FormData(f).forEach(function (v, k) { if (String(v).trim() !== '') { params.append(k, v); } });
        var qs = params.toString();
        return (f.getAttribute('action') || window.location.pathname) + (qs ? '?' + qs : '');
    }

    function load(url) {
        if (controller) { controller.abort(); }
        controller = new AbortController();
        box.classList.add('loading');
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin', signal: controller.signal })
            .then(function (r) { if (!r.ok || r.redirected) { throw new Error('reload'); } return r.text(); })
            .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var fresh = doc.getElementById('live-results');
                if (!fresh) { throw new Error('reload'); }
                box.innerHTML = fresh.innerHTML;
                box.classList.remove('loading');
                window.history.replaceState(null, '', url);
            })
            .catch(function (e) {
                if (e.name === 'AbortError') { return; }
                window.location.href = url; // fall back to a normal page load
            });
    }

    form.addEventListener('input', function (e) {
        if (e.target.tagName === 'SELECT') { return; }
        clearTimeout(timer);
        timer = setTimeout(function () { load(urlFor(form)); }, 250);
    });
    form.addEventListener('change', function (e) {
        if (e.target.tagName === 'SELECT') { clearTimeout(timer); load(urlFor(form)); }
    });
    form.addEventListener('submit', function (e) { e.preventDefault(); clearTimeout(timer); load(urlFor(form)); });

    // Pagination links inside the results also load without a full reload.
    box.addEventListener('click', function (e) {
        var a = e.target.closest('a.page-link');
        if (a && a.href) { e.preventDefault(); load(a.href); }
    });
})();
