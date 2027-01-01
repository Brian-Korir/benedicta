<x-layouts.portal role="teacher">
    <div class="rise mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Teacher · Attendance</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">One-tap register</h1>
            <p class="mt-1 text-sm text-muted">Defaults everyone present — tap a status only for exceptions. Works offline and syncs later.</p>
        </div>
        <button type="button" id="sync-btn" class="hidden h-11 items-center gap-2 rounded-xl bg-amber-500/15 px-4 text-[13px] font-black text-amber-700 press dark:text-amber-300">
            <x-icon name="refresh" class="h-4 w-4" /> Sync (<span id="outbox-count">0</span>)
        </button>
    </div>

    {{-- Offline / sync banner --}}
    <div id="net-banner" class="mb-3 flex items-center gap-2.5 rounded-2xl border px-4 py-2.5 text-[12.5px] font-bold"></div>

    {{-- Controls --}}
    <x-ui.card class="rise mb-4 !p-3.5" style="--d:60ms">
        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-[1fr_170px_auto]">
            <div>
                <label class="field-label" for="class-select">Class</label>
                <select id="class-select" class="field">
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}" @selected(($defaultClassId ?? null) == $c->id)>{{ $c->name }} · {{ $c->gradeLevel?->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="field-label" for="date-input">Date</label>
                <input id="date-input" type="date" value="{{ now()->toDateString() }}" class="field">
            </div>
            <div class="flex items-end">
                <button type="button" id="all-present-btn" class="h-[46px] w-full items-center justify-center gap-2 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 text-[13px] font-black text-emerald-700 press dark:text-emerald-300 sm:w-auto">
                    <x-icon name="check-circle" class="h-5 w-5" /> All present
                </button>
            </div>
        </div>
    </x-ui.card>

    {{-- Summary --}}
    <div class="mb-3 grid grid-cols-5 gap-2">
        <div class="rounded-2xl border border-line bg-surface p-2.5 text-center"><p id="cnt-total" class="text-lg font-black tnum text-ink">0</p><p class="text-[9.5px] font-black uppercase tracking-wide text-faint">Total</p></div>
        <div class="rounded-2xl border border-emerald-500/25 bg-emerald-500/10 p-2.5 text-center"><p id="cnt-present" class="text-lg font-black tnum text-emerald-600 dark:text-emerald-400">0</p><p class="text-[9.5px] font-black uppercase tracking-wide text-faint">Present</p></div>
        <div class="rounded-2xl border border-amber-500/25 bg-amber-500/10 p-2.5 text-center"><p id="cnt-late" class="text-lg font-black tnum text-amber-600 dark:text-amber-400">0</p><p class="text-[9.5px] font-black uppercase tracking-wide text-faint">Late</p></div>
        <div class="rounded-2xl border border-rose-500/25 bg-rose-500/10 p-2.5 text-center"><p id="cnt-absent" class="text-lg font-black tnum text-rose-600 dark:text-rose-400">0</p><p class="text-[9.5px] font-black uppercase tracking-wide text-faint">Absent</p></div>
        <div class="rounded-2xl border border-sky-500/25 bg-sky-500/10 p-2.5 text-center"><p id="cnt-other" class="text-lg font-black tnum text-sky-600 dark:text-sky-400">0</p><p class="text-[9.5px] font-black uppercase tracking-wide text-faint">Exc/Sick</p></div>
    </div>

    {{-- Roster --}}
    <x-ui.card :pad="false" class="rise overflow-hidden" style="--d:120ms">
        <div id="roster-loading" class="space-y-2 p-4">
            @for ($i = 0; $i < 6; $i++)
                <x-ui.skeleton variant="row" />
            @endfor
        </div>
        <ul id="roster-list" class="divide-y divide-line hidden"></ul>
        <div id="roster-empty" class="hidden px-5 py-14 text-center text-sm font-bold text-muted">No learners in this class.</div>
    </x-ui.card>

    {{-- Sticky save bar --}}
    <div class="pointer-events-none fixed inset-x-0 bottom-[74px] z-30 flex justify-center px-4 lg:bottom-5">
        <div class="pointer-events-auto flex w-full max-w-2xl items-center gap-3 rounded-2xl border border-line bg-elevated/95 p-2.5 shadow-pop backdrop-blur">
            <p id="save-hint" class="min-w-0 flex-1 truncate px-1 text-[12px] font-bold text-muted">Mark exceptions, then save.</p>
            <button type="button" id="save-btn" class="inline-flex h-12 items-center gap-2 rounded-xl bg-brand-700 px-6 text-[14px] font-black text-white press hover:bg-brand-800">
                <x-icon name="check" class="h-5 w-5" /> Save register
            </button>
        </div>
    </div>

    <script>
    (function () {
        const TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const OUTBOX_KEY = 'benedict.attendance.outbox.v1';
        const STATUS = [
            { k: 'present', l: 'P', active: 'bg-emerald-500 border-emerald-500 text-white' },
            { k: 'late',    l: 'L', active: 'bg-amber-500 border-amber-500 text-white' },
            { k: 'absent',  l: 'A', active: 'bg-rose-500 border-rose-500 text-white' },
            { k: 'excused', l: 'E', active: 'bg-sky-500 border-sky-500 text-white' },
            { k: 'sick',    l: 'S', active: 'bg-violet-500 border-violet-500 text-white' },
        ];

        const classSel = document.getElementById('class-select');
        const dateInput = document.getElementById('date-input');
        const listEl = document.getElementById('roster-list');
        const loadingEl = document.getElementById('roster-loading');
        const emptyEl = document.getElementById('roster-empty');
        const netBanner = document.getElementById('net-banner');
        const outboxCountEl = document.getElementById('outbox-count');
        const syncBtn = document.getElementById('sync-btn');
        const saveHint = document.getElementById('save-hint');

        let students = [];
        let statuses = {};

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const initials = (n) => n.split(/\s+/).filter(Boolean).slice(0, 2).map(w => w[0]).join('').toUpperCase();
        const cacheKey = () => `benedict.attendance.roster.${classSel.value}.${dateInput.value}`;

        function outbox() { try { return JSON.parse(localStorage.getItem(OUTBOX_KEY) || '[]'); } catch { return []; } }
        function setOutbox(v) { localStorage.setItem(OUTBOX_KEY, JSON.stringify(v)); renderOutbox(); }
        function renderOutbox() {
            const n = outbox().length;
            outboxCountEl.textContent = n;
            syncBtn.classList.toggle('hidden', n === 0);
            syncBtn.classList.toggle('inline-flex', n > 0);
        }

        function renderNet() {
            const on = navigator.onLine;
            const queued = outbox().length;
            netBanner.className = 'mb-3 flex items-center gap-2.5 rounded-2xl border px-4 py-2.5 text-[12.5px] font-bold ' +
                (on ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'
                    : 'border-amber-500/40 bg-amber-500/10 text-amber-700 dark:text-amber-300');
            netBanner.innerHTML = on
                ? '<span class="h-2 w-2 rounded-full bg-emerald-500"></span> Online — saves instantly.' + (queued ? ` <span class="ml-auto">${queued} saved offline pending sync.</span>` : '')
                : '<span class="h-2 w-2 rounded-full bg-amber-500 pulse-dot"></span> Offline — register is usable; entries are queued on this device.';
        }

        function counts() {
            const c = { total: students.length, present: 0, late: 0, absent: 0, other: 0 };
            students.forEach(s => {
                const st = statuses[s.id] || 'present';
                if (st === 'present') c.present++;
                else if (st === 'late') c.late++;
                else if (st === 'absent') c.absent++;
                else c.other++;
            });
            document.getElementById('cnt-total').textContent = c.total;
            document.getElementById('cnt-present').textContent = c.present;
            document.getElementById('cnt-late').textContent = c.late;
            document.getElementById('cnt-absent').textContent = c.absent;
            document.getElementById('cnt-other').textContent = c.other;
            const exceptions = c.late + c.absent + c.other;
            saveHint.textContent = exceptions ? `${exceptions} exception(s) marked.` : 'Everyone present — ready to save.';
        }

        function render() {
            listEl.innerHTML = students.map(s => {
                const current = statuses[s.id] || 'present';
                const buttons = STATUS.map(st => {
                    const active = current === st.k;
                    return `<button type="button" data-student="${s.id}" data-status="${st.k}"
                        class="status-btn h-11 min-w-[52px] flex-1 rounded-xl border text-[13px] font-black press transition ${active ? st.active + ' shadow-soft' : 'border-line bg-surface2 text-muted'}">
                        ${st.l}
                    </button>`;
                }).join('');
                return `<li class="flex flex-col gap-2.5 px-3.5 py-3 sm:flex-row sm:items-center sm:gap-3 sm:px-5">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-brand-100 text-[12px] font-black text-brand-800 dark:bg-brand-500/15 dark:text-brand-200">${esc(initials(s.name))}</span>
                        <p class="truncate text-[14px] font-extrabold text-ink">${esc(s.name)}</p>
                    </div>
                    <div class="flex gap-1.5 sm:w-[320px] sm:shrink-0">${buttons}</div>
                </li>`;
            }).join('');

            listEl.querySelectorAll('.status-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    statuses[btn.dataset.student] = btn.dataset.status;
                    render();
                    counts();
                });
            });
            counts();
        }

        function applyRoster(data) {
            students = data.students || [];
            statuses = Object.assign({}, data.statuses || {});
            students.forEach(s => { if (!statuses[s.id]) statuses[s.id] = 'present'; });
            loadingEl.classList.add('hidden');
            listEl.classList.remove('hidden');
            emptyEl.classList.toggle('hidden', students.length !== 0);
            listEl.classList.toggle('hidden', students.length === 0);
            render();
        }

        function loadFromCache() {
            try {
                const cached = JSON.parse(localStorage.getItem(cacheKey()) || 'null');
                if (cached) { applyRoster(cached); return true; }
            } catch {}
            return false;
        }

        async function loadRoster() {
            loadingEl.classList.remove('hidden');
            listEl.classList.add('hidden');
            emptyEl.classList.add('hidden');
            const url = `{{ route('teacher.attendance.roster') }}?class_id=${classSel.value}&date=${dateInput.value}&session_type=full`;
            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('roster failed');
                const data = await res.json();
                localStorage.setItem(cacheKey(), JSON.stringify(data));
                applyRoster(data);
            } catch (e) {
                if (!loadFromCache()) {
                    loadingEl.classList.add('hidden');
                    emptyEl.classList.remove('hidden');
                    emptyEl.textContent = 'Could not load roster and no offline copy exists for this class/date.';
                }
            }
        }

        function payload() {
            return {
                class_id: Number(classSel.value),
                date: dateInput.value,
                session_type: 'full',
                records: students.map(s => ({ student_id: s.id, status: statuses[s.id] || 'present' })),
            };
        }

        function queueOffline(p) {
            const q = outbox().filter(x => !(x.class_id === p.class_id && x.date === p.date && x.session_type === p.session_type));
            q.push(p);
            setOutbox(q);
        }

        async function save() {
            if (!students.length) return;
            const p = payload();
            const saveBtn = document.getElementById('save-btn');
            saveBtn.disabled = true;
            try {
                if (!navigator.onLine) throw new Error('offline');
                const res = await fetch(`{{ route('teacher.attendance.save') }}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': TOKEN },
                    body: JSON.stringify(p),
                });
                if (!res.ok) throw new Error('save failed');
                saveHint.textContent = 'Saved ✓';
                window.toast?.('Attendance saved.', { tone: 'success' });
            } catch (e) {
                queueOffline(p);
                saveHint.textContent = 'Saved on this device — will sync when online.';
                window.toast?.('You are offline. Register queued for sync.', { tone: 'warning' });
            } finally {
                saveBtn.disabled = false;
                renderNet();
            }
        }

        async function syncOutbox() {
            const q = outbox();
            if (!q.length) return;
            syncBtn.disabled = true;
            try {
                const res = await fetch(`{{ route('teacher.attendance.sync') }}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': TOKEN },
                    body: JSON.stringify({ sessions: q }),
                });
                if (!res.ok) throw new Error('sync failed');
                const data = await res.json();
                setOutbox([]);
                window.toast?.(`Synced ${data.synced} register(s).`, { tone: 'success' });
                renderNet();
            } catch (e) {
                window.toast?.('Sync failed — will retry when connected.', { tone: 'danger' });
            } finally {
                syncBtn.disabled = false;
            }
        }

        document.getElementById('save-btn').addEventListener('click', save);
        syncBtn.addEventListener('click', syncOutbox);
        document.getElementById('all-present-btn').addEventListener('click', () => {
            students.forEach(s => statuses[s.id] = 'present');
            render();
            window.toast?.('All learners marked present.', { tone: 'brand' });
        });
        classSel.addEventListener('change', loadRoster);
        dateInput.addEventListener('change', loadRoster);
        window.addEventListener('online', () => { renderNet(); syncOutbox(); });
        window.addEventListener('offline', renderNet);

        renderOutbox();
        renderNet();
        loadRoster();
    })();
    </script>
</x-layouts.portal>
