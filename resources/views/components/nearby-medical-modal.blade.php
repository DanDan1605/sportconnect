<div id="medical-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 bg-rose-600 text-white flex items-start justify-between gap-4">
            <div>
                <p class="text-[11px] uppercase font-bold tracking-wider text-rose-100">Player Safety & Emergency Lookup</p>
                <h3 id="medical-modal-title" class="text-lg font-extrabold mt-0.5">Nearby Hospitals & Clinics</h3>
            </div>
            <button type="button" onclick="closeNearbyMedical()" class="px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 text-xs font-bold">
                Close &times;
            </button>
        </div>

        <!-- Controls -->
        <div class="px-6 py-3 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3 bg-slate-50 dark:bg-slate-800/50">
            <div class="flex items-center gap-2 text-xs">
                <span class="font-semibold text-slate-600 dark:text-slate-300">Type:</span>
                <select id="medical-type" onchange="reloadNearbyMedical()"
                        class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-xs py-1">
                    <option value="all">All (Hospitals & Clinics)</option>
                    <option value="hospital">Hospitals Only</option>
                    <option value="clinic">Clinics Only</option>
                </select>

                <span class="font-semibold text-slate-600 dark:text-slate-300 ml-2">Radius:</span>
                <select id="medical-radius" onchange="reloadNearbyMedical()"
                        class="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white text-xs py-1">
                    <option value="3">3 km</option>
                    <option value="5" selected>5 km</option>
                    <option value="10">10 km</option>
                </select>
            </div>

            <span id="medical-source-badge" class="hidden px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase"></span>
        </div>

        <!-- Results Body -->
        <div id="medical-results" class="p-6 overflow-y-auto space-y-3 flex-1">
            <p class="text-sm text-slate-400 text-center py-6">Select a venue to detect nearby medical facilities.</p>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/60 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 dark:text-slate-400">
            <span>In a life-threatening emergency, call <strong class="text-rose-600 dark:text-rose-400">999</strong> immediately.</span>
            <span>Data: &copy; OpenStreetMap contributors</span>
        </div>
    </div>
</div>

<script>
    let activeMedicalCourtId = null;

    function openNearbyMedical(courtId, courtName) {
        activeMedicalCourtId = courtId;
        document.getElementById('medical-modal-title').textContent = `Near ${courtName}`;
        document.getElementById('medical-modal').classList.remove('hidden');
        reloadNearbyMedical();
    }

    function closeNearbyMedical() {
        document.getElementById('medical-modal').classList.add('hidden');
    }

    async function reloadNearbyMedical() {
        if (!activeMedicalCourtId) return;

        const radius = document.getElementById('medical-radius').value;
        const type = document.getElementById('medical-type').value;
        const resultsEl = document.getElementById('medical-results');
        const badgeEl = document.getElementById('medical-source-badge');

        badgeEl.classList.add('hidden');
        resultsEl.innerHTML = `<p class="text-sm text-slate-500 dark:text-slate-400 text-center py-8">Searching nearby hospitals & clinics within ${radius} km...</p>`;

        try {
            const res = await fetch(`/api/courts/${activeMedicalCourtId}/nearby-medical?radius=${radius}&type=${type}`);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const payload = await res.json();

            const badgeStyles = {
                live: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                cache: 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300',
                fallback: 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
            };
            badgeEl.className = `px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase ${badgeStyles[payload.source] || badgeStyles.fallback}`;
            badgeEl.textContent = payload.source === 'fallback' ? 'Fallback List' : payload.source;
            badgeEl.classList.remove('hidden');

            if (!payload.data || payload.data.length === 0) {
                resultsEl.innerHTML = `<div class="p-6 text-center text-sm text-slate-400">No ${type === 'all' ? 'medical facilities' : type + 's'} found within ${radius} km. Try increasing the radius.</div>`;
                return;
            }

            const notice = payload.source === 'fallback'
                ? `<div class="mb-3 p-3 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-xs text-amber-800 dark:text-amber-300">${escapeHtml(payload.message)}</div>`
                : '';

            resultsEl.innerHTML = notice + payload.data.map(item => `
                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/40 flex flex-wrap items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full ${item.type === 'hospital' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-teal-100 text-teal-800 dark:bg-teal-900/40 dark:text-teal-300'}">
                                ${escapeHtml(item.type)}
                            </span>
                            ${item.emergency ? '<span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full bg-red-600 text-white">ER</span>' : ''}
                            <span class="px-2 py-0.5 text-[10px] font-mono font-bold rounded bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200">
                                ~${Number(item.distance_km).toFixed(2)} km
                            </span>
                        </div>
                        <p class="font-bold text-sm text-slate-900 dark:text-white">${escapeHtml(item.name)}</p>
                        ${item.address ? `<p class="text-xs text-slate-500 dark:text-slate-400">${escapeHtml(item.address)}</p>` : ''}
                        ${item.opening_hours ? `<p class="text-[11px] text-slate-400">Hours: ${escapeHtml(item.opening_hours)}</p>` : ''}
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs shrink-0">
                        ${item.phone ? `<a href="tel:${escapeHtml(item.phone)}" class="px-2.5 py-1 rounded-lg bg-slate-200 dark:bg-slate-700 font-semibold text-slate-800 dark:text-white">${escapeHtml(item.phone)}</a>` : ''}
                        <a href="${item.google_maps_url}" target="_blank" class="px-2.5 py-1 rounded-lg bg-sky-600 text-white font-semibold hover:bg-sky-700">Maps &nearr;</a>
                        <a href="${item.waze_url}" target="_blank" class="px-2.5 py-1 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700">Waze &nearr;</a>
                    </div>
                </div>
            `).join('');
        } catch (err) {
            resultsEl.innerHTML = `<div class="p-6 text-center text-sm text-rose-600">Unable to load nearby medical facilities (${escapeHtml(err.message)}). Call 999 in an emergency.</div>`;
        }
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, ch => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[ch]));
    }

    document.getElementById('medical-modal').addEventListener('click', (e) => {
        if (e.target.id === 'medical-modal') closeNearbyMedical();
    });
</script>