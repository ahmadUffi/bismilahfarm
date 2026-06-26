@verbatim
<script>
    (function () {
        const WA_NUMBER = (window.KB_CONFIG && window.KB_CONFIG.waNumber) || '';

        function waLink(message) {
            const base = 'https://wa.me/' + WA_NUMBER;
            return message ? base + '?text=' + encodeURIComponent(message) : base;
        }

        function formatIDR(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(amount || 0);
        }

        // ---- Filter kambing ----
        const filterPills = document.querySelectorAll('.filter-pill');
        const cards = document.querySelectorAll('.livestock-card');
        filterPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const filter = pill.dataset.filter;
                filterPills.forEach((p) => p.classList.remove('active-filter'));
                pill.classList.add('active-filter');
                cards.forEach((card) => {
                    card.style.display = (filter === 'all' || card.dataset.category === filter) ? '' : 'none';
                });
            });
        });

        // ---- Kalkulator cicilan ----
        const goatSelect = document.getElementById('goat-select');
        const dpSlider = document.getElementById('dp-slider');
        const dpValueLabel = document.getElementById('dp-value-label');
        const tenorPills = document.querySelectorAll('.tenor-pill');
        const calcMonthly = document.getElementById('calc-monthly');
        const calcTotal = document.getElementById('calc-total');
        const calcDpAmount = document.getElementById('calc-dp-amount');
        let currentTenor = 3;

        function calculate() {
            if (!goatSelect) return;
            const price = parseInt(goatSelect.value) || 0;
            const dpPercent = parseInt(dpSlider.value) || 0;
            const dpAmount = price * (dpPercent / 100);
            const monthly = currentTenor ? (price - dpAmount) / currentTenor : 0;

            calcTotal.innerText = formatIDR(price);
            calcDpAmount.innerText = formatIDR(dpAmount);
            calcMonthly.innerText = formatIDR(monthly);
            dpValueLabel.innerText = dpPercent + '%';
        }

        if (goatSelect) goatSelect.addEventListener('change', calculate);
        if (dpSlider) dpSlider.addEventListener('input', calculate);
        tenorPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                tenorPills.forEach((p) => p.classList.remove('active-filter'));
                pill.classList.add('active-filter');
                currentTenor = parseInt(pill.dataset.tenor);
                calculate();
            });
        });
        calculate();

        // ---- Tombol "Pesan Sekarang" (kalkulator) ----
        const orderBtn = document.getElementById('order-btn');
        if (orderBtn) {
            orderBtn.addEventListener('click', () => {
                const opt = goatSelect.selectedOptions[0];
                const name = opt ? (opt.dataset.name || opt.text) : '-';
                const price = parseInt(goatSelect.value) || 0;
                const dpPercent = parseInt(dpSlider.value) || 0;
                const dpAmount = price * (dpPercent / 100);
                const monthly = currentTenor ? (price - dpAmount) / currentTenor : 0;

                const message =
                    'Halo, saya ingin memesan dengan skema cicilan:\n\n' +
                    '🐐 Kambing: ' + name + '\n' +
                    '💰 Harga: ' + formatIDR(price) + '\n' +
                    '📥 DP ' + dpPercent + '%: ' + formatIDR(dpAmount) + '\n' +
                    '📅 Tenor: ' + currentTenor + ' bulan\n' +
                    '➡️ Cicilan/bulan: ' + formatIDR(monthly) + '\n\n' +
                    'Mohon info ketersediaannya. Terima kasih.';
                window.open(waLink(message), '_blank');
            });
        }

        // ---- Tombol Beli / Cicil pada kartu ----
        const grid = document.getElementById('livestock-grid');
        if (grid) {
            grid.addEventListener('click', (e) => {
                const card = e.target.closest('.livestock-card');
                if (!card) return;
                const name = card.dataset.name;
                const price = parseInt(card.dataset.price) || 0;

                if (e.target.closest('.btn-beli')) {
                    const message =
                        'Halo, saya mau *BELI TUNAI*:\n\n' +
                        '🐐 ' + name + '\n' +
                        '💰 ' + formatIDR(price) + '\n\n' +
                        'Mohon info proses & pengirimannya.';
                    window.open(waLink(message), '_blank');
                } else if (e.target.closest('.btn-cicil')) {
                    if (goatSelect) {
                        const match = Array.from(goatSelect.options).find((o) => (o.dataset.name || '') === name);
                        if (match) { goatSelect.value = match.value; calculate(); }
                    }
                    document.getElementById('calculator').scrollIntoView({ behavior: 'smooth' });
                }
            });
        }

        // ---- Navbar shadow saat scroll ----
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (!navbar) return;
            navbar.classList.toggle('shadow-lg', window.scrollY > 50);
        });

        // ---- Scroll-reveal (Framer Motion equivalent via Intersection Observer) ----
        var animEls = document.querySelectorAll('[data-animate]');
        if ('IntersectionObserver' in window && animEls.length) {
            var revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    var delay = parseInt(entry.target.getAttribute('data-delay') || '0', 10);
                    setTimeout(function () {
                        entry.target.classList.add('in-view');
                    }, delay);
                    revealObserver.unobserve(entry.target);
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
            animEls.forEach(function (el) { revealObserver.observe(el); });
        }
    })();
</script>
@endverbatim
