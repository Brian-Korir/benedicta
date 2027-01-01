<x-layouts.portal role="bursar">
    @php
        $eventTone = ['absence' => 'danger', 'payment' => 'success', 'result' => 'info', 'notice' => 'brand'];
        $channelIcon = ['sms' => 'mobile', 'email' => 'envelope', 'in_app' => 'bell'];
    @endphp

    <div class="rise mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">Communication · Alerts</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[30px]">SMS, Email &amp; In-app alerts</h1>
            <p class="mt-1 text-sm text-muted">Absence, payment, result and school notices — with Africa’s Talking SMS cost preview and a full delivery audit.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-ui.badge tone="{{ $smsDriver === 'africastalking' ? 'success' : 'warning' }}">SMS: {{ strtoupper($smsDriver) }}</x-ui.badge>
            <x-ui.badge tone="neutral">MAIL: {{ strtoupper($mailDriver) }}</x-ui.badge>
        </div>
    </div>

    {{-- Stats --}}
    <div class="mb-4 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-5">
        <x-ui.stat label="SMS sent" :value="(string) $stats['sms']" icon="mobile" tone="success" :delay="0" />
        <x-ui.stat label="Emails" :value="(string) $stats['email']" icon="envelope" tone="info" :delay="60" />
        <x-ui.stat label="In-app" :value="(string) $stats['in_app']" icon="bell" tone="brand" :delay="120" />
        <x-ui.stat label="Failed" :value="(string) $stats['failed']" icon="alert" tone="danger" :delay="180" />
        <x-ui.stat label="SMS cost" :value="'KSh '.number_format($stats['cost'],2)" icon="banknotes" tone="warning" :delay="240" />
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-5">
        {{-- Send notice --}}
        <x-ui.card class="rise lg:col-span-3" style="--d:80ms">
            <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="send" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Compose alert / notice</h2>
            <form method="POST" action="{{ route('notifications.send') }}" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="field-label" for="audience">Audience *</label>
                        <select id="audience" name="audience" class="field">
                            <option value="parents">All parents / guardians</option>
                            <option value="parents_class">Parents of a class</option>
                            <option value="teachers">Teachers</option>
                            <option value="staff">All staff</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="audience-class">Class (for “Parents of a class”)</label>
                        <select id="audience-class" name="class_id" class="field">
                            <option value="">Select class…</option>
                            @foreach ($classes as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="field-label">Channels</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['sms' => 'SMS', 'email' => 'Email', 'in_app' => 'In-app'] as $ch => $label)
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-surface2/60 px-3.5 py-2 text-[13px] font-extrabold text-ink has-[:checked]:border-brand-500 has-[:checked]:bg-brand-500/10">
                                <input type="checkbox" name="channels[]" value="{{ $ch }}" class="h-4 w-4 accent-teal-700" @checked(in_array($ch, ['sms','in_app']))> {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="field-label" for="notice-title">Title *</label>
                    <input id="notice-title" name="title" required class="field" placeholder="e.g. Mid-term break & fees reminder">
                </div>
                <div>
                    <label class="field-label" for="notice-body">Message * <span class="font-semibold text-faint">(SMS is billed per segment · 160 chars / SMS)</span></label>
                    <textarea id="notice-body" name="body" rows="4" required class="field" placeholder="Type the message parents will receive…"></textarea>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="cost-preview-btn" class="inline-flex h-11 items-center gap-2 rounded-xl border border-line bg-surface2 px-4 text-[13px] font-black text-ink press hover:border-brand-400">
                        <x-icon name="chart-bar" class="h-4 w-4" /> Preview SMS cost
                    </button>
                    <div id="cost-result" class="hidden flex-1 rounded-xl border border-brand-500/30 bg-brand-500/10 px-4 py-2.5 text-[12.5px] font-bold text-brand-800 dark:text-brand-200"></div>
                </div>

                <x-ui.button type="submit" variant="primary" size="lg" block icon="send">Send alert</x-ui.button>
            </form>
        </x-ui.card>

        {{-- Results alerts --}}
        <x-ui.card class="rise lg:col-span-2" style="--d:140ms">
            <h2 class="mb-1 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="academic-cap" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> Publish results alerts</h2>
            <p class="mb-4 text-[12.5px] font-semibold leading-5 text-muted">Notify parents when class report cards are ready. Each parent receives their child’s mean &amp; CBC level. Already-notified cards are skipped.</p>
            <form method="POST" action="{{ route('notifications.results') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="field-label" for="res-class">Class *</label>
                    <select id="res-class" name="class_id" required class="field">
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="res-term">Term *</label>
                    <select id="res-term" name="term_id" required class="field">
                        @foreach ($terms as $t)
                            <option value="{{ $t->id }}" @selected($t->is_current)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Channels</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['sms' => 'SMS', 'email' => 'Email', 'in_app' => 'In-app'] as $ch => $label)
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-surface2/60 px-3 py-2 text-[12.5px] font-extrabold has-[:checked]:border-brand-500 has-[:checked]:bg-brand-500/10">
                                <input type="checkbox" name="channels[]" value="{{ $ch }}" class="h-4 w-4 accent-teal-700" @checked(in_array($ch, ['sms','in_app']))> {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <x-ui.button type="submit" variant="success" block icon="bell">Send results alerts</x-ui.button>
            </form>

            <div class="mt-4 rounded-2xl bg-surface2/70 p-3.5 text-[12px] font-semibold leading-5 text-muted">
                <p class="mb-1 font-black text-ink">Automatic alerts</p>
                <ul class="list-disc space-y-0.5 pl-4">
                    <li><strong>Absence</strong> — sent when a learner is marked absent in the one-tap register (de-duplicated per record).</li>
                    <li><strong>Payment</strong> — receipt alert sent after every completed payment / M-Pesa reconciliation.</li>
                </ul>
            </div>
        </x-ui.card>
    </div>

    {{-- Delivery log --}}
    <x-ui.card :pad="false" class="rise mt-4" style="--d:200ms">
        <div class="flex flex-wrap items-center justify-between gap-3 p-4 pb-3 sm:p-5 sm:pb-3">
            <h2 class="text-[15px] font-black text-ink">Delivery &amp; audit log</h2>
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <select name="event" class="field !h-10 !w-auto !py-2 text-[12.5px]">
                    <option value="">All events</option>
                    @foreach (['absence','payment','result','notice'] as $e)
                        <option value="{{ $e }}" @selected(request('event')===$e)>{{ ucfirst($e) }}</option>
                    @endforeach
                </select>
                <select name="channel" class="field !h-10 !w-auto !py-2 text-[12.5px]">
                    <option value="">All channels</option>
                    @foreach (['sms','email','in_app'] as $c)
                        <option value="{{ $c }}" @selected(request('channel')===$c)>{{ strtoupper($c) }}</option>
                    @endforeach
                </select>
                <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
            </form>
        </div>

        <div class="thin-scroll overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-[12.5px]">
                <thead>
                    <tr class="border-y border-line text-[10.5px] font-black uppercase tracking-wider text-faint">
                        <th class="px-5 py-3">When</th>
                        <th class="px-3 py-3">Event</th>
                        <th class="px-3 py-3">Channel</th>
                        <th class="px-3 py-3">Recipient</th>
                        <th class="px-3 py-3">Message</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Cost</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($logs as $log)
                        <tr class="align-top transition hover:bg-surface2/40">
                            <td class="whitespace-nowrap px-5 py-3 font-bold text-faint tnum">{{ $log->created_at?->format('d M H:i') }}</td>
                            <td class="px-3 py-3"><x-ui.badge :tone="$eventTone[$log->event] ?? 'neutral'">{{ $log->event }}</x-ui.badge></td>
                            <td class="px-3 py-3">
                                <span class="inline-flex items-center gap-1.5 font-extrabold text-ink"><x-icon :name="$channelIcon[$log->channel] ?? 'bell'" class="h-4 w-4 text-faint" />{{ strtoupper($log->channel) }}</span>
                            </td>
                            <td class="max-w-[180px] px-3 py-3">
                                <p class="truncate font-bold text-ink">{{ $log->address ?: ($log->recipient_type.' #'.$log->recipient_id) }}</p>
                                <p class="text-[10.5px] font-semibold text-faint">{{ $log->provider }}</p>
                            </td>
                            <td class="max-w-[300px] px-3 py-3">
                                <p class="line-clamp-2 font-semibold leading-5 text-muted">{{ $log->body }}</p>
                                @if ($log->error)<p class="mt-0.5 text-[10.5px] font-bold text-rose-600">{{ \Illuminate\Support\Str::limit($log->error, 90) }}</p>@endif
                            </td>
                            <td class="px-3 py-3"><x-ui.badge :tone="$log->status==='sent' ? 'success' : ($log->status==='failed' ? 'danger' : 'neutral')">{{ $log->status }}</x-ui.badge></td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-black tnum text-ink">
                                @if ($log->channel==='sms' && $log->cost !== null)
                                    {{ number_format((float)$log->cost,2) }}
                                    @if($log->segments)<span class="block text-[10px] font-bold text-faint">{{ $log->segments }} seg</span>@endif
                                @else — @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-14 text-center text-sm font-bold text-muted">No notifications yet. Send a notice or trigger an alert.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-line px-5 py-3">{{ $logs->links() }}</div>
    </x-ui.card>

    <script>
        (function () {
            const btn = document.getElementById('cost-preview-btn');
            const out = document.getElementById('cost-result');
            if (!btn) return;
            btn.addEventListener('click', async () => {
                const audience = document.getElementById('audience').value;
                const classId = document.getElementById('audience-class').value;
                const message = document.getElementById('notice-body').value || 'Notification message';
                const token = document.querySelector('meta[name="csrf-token"]').content;
                out.classList.remove('hidden');
                out.textContent = 'Calculating…';
                try {
                    const res = await fetch(@json(route('notifications.preview')), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ audience, class_id: classId || null, message })
                    });
                    const d = await res.json();
                    out.innerHTML = `Recipients: <b>${d.total}</b> · SMS numbers <b>${d.sms}</b> · Email <b>${d.email}</b> · In-app <b>${d.in_app}</b><br>` +
                        `Message segments: <b>${d.sms_estimate.segments_per_message}</b> · Total SMS: <b>${d.sms_estimate.total_segments}</b> · Est. cost <b>KSh ${d.sms_estimate.cost.toLocaleString()}</b> (${d.sms_estimate.currency})`;
                } catch (e) {
                    out.textContent = 'Could not estimate cost.';
                }
            });
        })();
    </script>
</x-layouts.portal>
