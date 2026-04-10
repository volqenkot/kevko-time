<div id="timeflow-payroll-overlay" class="pointer-events-none fixed inset-0 z-[99999] flex items-center justify-center opacity-0 transition-opacity duration-200" aria-hidden="true" style="display: none;">
    <div class="absolute inset-0 bg-slate-950/90 backdrop-blur-md" data-close-payroll-overlay></div>
    <div class="pointer-events-auto relative mx-4 max-w-lg rounded-2xl border border-emerald-800/40 bg-slate-900 p-10 text-center shadow-2xl ring-1 ring-emerald-500/20">
        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-emerald-500/15 text-6xl leading-none shadow-inner" aria-hidden="true">✅</div>
        <p class="mt-8 text-2xl font-black uppercase tracking-tight text-emerald-400 sm:text-3xl">POST IST RAUS! ✉️</p>
        <p class="mt-4 text-sm text-slate-400">
            <span id="timeflow-payroll-overlay-email" class="font-mono text-base text-slate-200"></span>
        </p>
        <p class="mt-2 text-xs font-medium uppercase tracking-wider text-emerald-500/90">Erledigt — du musst nichts weiter tun</p>
        <button type="button" class="mt-10 w-full rounded-xl bg-emerald-600 px-4 py-4 text-base font-bold text-white shadow-lg transition hover:bg-emerald-500" data-close-payroll-overlay>
            Schließen
        </button>
    </div>
</div>

<script>
    (function () {
        var overlay = document.getElementById('timeflow-payroll-overlay');
        var emailEl = document.getElementById('timeflow-payroll-overlay-email');
        if (!overlay || !emailEl) return;

        function hide() {
            overlay.style.opacity = '0';
            setTimeout(function () {
                overlay.style.display = 'none';
                overlay.classList.add('pointer-events-none');
                overlay.setAttribute('aria-hidden', 'true');
            }, 200);
        }

        function show(email) {
            emailEl.textContent = email || '—';
            overlay.style.display = 'flex';
            overlay.classList.remove('pointer-events-none');
            overlay.setAttribute('aria-hidden', 'false');
            requestAnimationFrame(function () {
                overlay.style.opacity = '1';
            });
        }

        window.showTimeflowPayrollSuccess = show;

        overlay.querySelectorAll('[data-close-payroll-overlay]').forEach(function (el) {
            el.addEventListener('click', hide);
        });
    })();
</script>
