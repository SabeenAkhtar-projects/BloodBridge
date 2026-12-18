// BloodBridge - client-side interactions
document.addEventListener('DOMContentLoaded', function () {

    // ---- Registration form live validation ----
    const form = document.getElementById('registerForm');
    if (form) {
        const email = document.getElementById('email');
        const pass = document.getElementById('password');
        const age = document.getElementById('age');
        const weight = document.getElementById('weight');

        const show = (id, bad) => document.getElementById(id).style.display = bad ? 'block' : 'none';

        email.addEventListener('input', () =>
            show('emailError', !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)));
        pass.addEventListener('input', () =>
            show('passError', pass.value.length > 0 && pass.value.length < 6));
        age.addEventListener('input', () =>
            show('ageError', age.value && (age.value < 18 || age.value > 65)));
        weight.addEventListener('input', () =>
            show('weightError', weight.value && weight.value < 50));

        form.addEventListener('submit', function (e) {
            let ok = true;
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) { show('emailError', true); ok = false; }
            if (pass.value.length < 6) { show('passError', true); ok = false; }
            if (age.value < 18 || age.value > 65) { show('ageError', true); ok = false; }
            if (weight.value < 50) { show('weightError', true); ok = false; }
            if (!ok) e.preventDefault();
        });
    }

    // ---- City autocomplete hints on search page ----
    const cityInput = document.getElementById('cityInput');
    if (cityInput) {
        const cities = ['Lahore', 'Karachi', 'Islamabad', 'Rawalpindi', 'Sargodha', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta', 'Hyderabad'];
        const box = document.createElement('div');
        box.style.cssText = 'position:absolute;background:#ffffff;border:1px solid #e5e7eb;border-radius:8px;z-index:50;width:100%;box-shadow:0 8px 24px rgba(0,0,0,.08)';
        cityInput.parentElement.style.position = 'relative';
        cityInput.parentElement.appendChild(box);

        cityInput.addEventListener('input', function () {
            const q = this.value.toLowerCase();
            box.innerHTML = '';
            if (q.length < 2) return;
            cities.filter(c => c.toLowerCase().startsWith(q)).slice(0, 5).forEach(c => {
                const d = document.createElement('div');
                d.textContent = c;
                d.style.cssText = 'padding:8px 12px;cursor:pointer;color:#1f2937';
                d.onmouseover = () => d.style.background = '#fef2f2';
                d.onmouseout = () => d.style.background = 'transparent';
                d.onclick = () => { cityInput.value = c; box.innerHTML = ''; };
                box.appendChild(d);
            });
        });
        document.addEventListener('click', e => { if (!box.contains(e.target)) box.innerHTML = ''; });
    }

    // ---- AJAX live donor search (jQuery) ----
    // Blood group badalne ya city likhne par jQuery ka $.ajax() server se
    // background me sirf results mangta hai — poora page reload nahi hota.
    // Isi ko asynchronous communication kehte hain.
    const searchForm = document.getElementById('searchForm');
    const resultsBox = document.getElementById('searchResults');
    if (searchForm && resultsBox && cityInput) {
        const groupSelect = document.getElementById('bloodGroupSelect');
        let timer = null;

        function liveSearch() {
            $('#searchResults').html('<p class="muted">Searching…</p>');
            $.ajax({
                url: 'search.php',
                type: 'GET',
                data: {
                    ajax: 1,
                    blood_group: groupSelect.value,
                    city: cityInput.value.trim()
                },
                success: function (html) {
                    // Server se aya hua results wala hissa page me daal do
                    $('#searchResults').html(html);
                },
                error: function () {
                    $('#searchResults').html('<div class="alert alert-info">Search failed — please try again.</div>');
                }
            });
        }

        groupSelect.addEventListener('change', liveSearch);
        cityInput.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(liveSearch, 400); // typing rukne par search (debounce)
        });
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault(); // page reload roko — results AJAX se lao
            liveSearch();
        });
    }

    // ---- Animated stat counters ----
    document.querySelectorAll('.stat-card .num').forEach(function (el) {
        const raw = el.textContent.trim();
        if (!/^\d+$/.test(raw)) return; // skip non-numeric (badges, toggles)
        const target = parseInt(raw, 10);
        const dur = 1400, t0 = performance.now();
        el.textContent = '0';
        function tick(t) {
            const p = Math.min((t - t0) / dur, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased);
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });

    // ---- Scroll reveal animations ----
    const revealEls = document.querySelectorAll('.card, .stat-card, .form-card, .hero, .eligibility');
    revealEls.forEach(el => el.classList.add('reveal'));
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });
    revealEls.forEach(el => observer.observe(el));

    // ---- Confirm before removing donors (extra safety) ----
    document.querySelectorAll('a[href*="del_donor"]').forEach(a => {
        if (!a.getAttribute('onclick')) a.addEventListener('click', e => {
            if (!confirm('Remove this donor?')) e.preventDefault();
        });
    });
});
