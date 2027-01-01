<x-layouts.portal role="parent">
    @php
        $money = fn ($v) => 'KSh ' . number_format((float) $v, 2);
        $statusTone = ['present' => 'success', 'late' => 'warning', 'absent' => 'danger', 'excused' => 'info', 'sick' => 'purple'];
        $levelTone = ['EE' => 'success', 'ME' => 'info', 'AE' => 'warning', 'BE' => 'danger'];
        $otherLang = app()->getLocale() === 'sw' ? 'en' : 'sw';
    @endphp

    <div class="rise mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-brand-700 dark:text-brand-300">{{ __('portal.parent.portal') }}</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight sm:text-[28px]">Habari, {{ $guardian->first_name }} 👋</h1>
            <p class="mt-1 text-sm text-muted">{{ __('portal.parent.subtitle') }}</p>
        </div>
        <a href="{{ route('locale', $otherLang) }}" class="inline-flex h-10 items-center gap-2 rounded-xl border border-line bg-surface px-4 text-[13px] font-black text-ink press">
            <x-icon name="switch" class="h-4 w-4" /> {{ app()->getLocale() === 'sw' ? 'English' : 'Kiswahili' }}
        </a>
    </div>

    {{-- Child switcher --}}
    <div class="mb-4 flex gap-2 overflow-x-auto no-scrollbar">
        @foreach ($children as $c)
            <a href="{{ route('parent', ['child' => $c->id]) }}"
               class="flex shrink-0 items-center gap-2.5 rounded-2xl border px-3.5 py-2.5 transition press {{ $c->id === $child->id ? 'border-brand-500 bg-brand-500/10 ring-2 ring-brand-500/20' : 'border-line bg-surface' }}">
                <x-ui.avatar :name="$c->full_name" size="sm" :tone="['info','success','warning','brand','purple'][$c->id % 5]" />
                <span class="text-left">
                    <span class="block text-[13px] font-black text-ink">{{ $c->first_name }}</span>
                    <span class="block text-[10.5px] font-bold text-faint">{{ $c->currentClass?->name ?? '—' }}</span>
                </span>
            </a>
        @endforeach
    </div>

    {{-- KPI row --}}
    <div class="mb-4 grid grid-cols-2 gap-3 xl:grid-cols-4">
        <x-ui.stat :label="__('portal.parent.attendance')" :value="$attPct.'%'" icon="clipboard-check" tone="success" :hint="$attPresent.'/'.$attTotal.' '.__('portal.parent.days_present')" :delay="0" />
        <x-ui.stat :label="__('portal.parent.fee_balance')" :value="$money($balance)" icon="banknotes" :tone="$balance > 0 ? 'danger' : 'success'" :hint="$balance > 0 ? 'Outstanding' : 'Cleared'" :delay="70" />
        <x-ui.stat label="Mean" :value="$reportCard?->mean_score ? rtrim(rtrim(number_format($reportCard->mean_score,1),'0'),'.').'%' : '—'" icon="chart-bar" tone="brand" :hint="$reportCard?->overall_level ? 'Level '.$reportCard->overall_level : 'Pending'" :delay="140" />
        <x-ui.stat :label="__('portal.parent.teacher_messages')" :value="(string) $messages->count()" icon="chat" tone="info" :hint="__('portal.parent.view_all')" :delay="210" />
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            {{-- Attendance --}}
            <x-ui.card class="rise" style="--d:80ms">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="clipboard-check" class="h-5 w-5 text-emerald-500" /> {{ __('portal.parent.recent') }}</h2>
                    <span class="text-[12px] font-black tnum text-emerald-600 dark:text-emerald-400">{{ $attPct }}%</span>
                </div>
                <div class="mb-3 h-2.5 overflow-hidden rounded-full bg-surface2">
                    <div class="bar-grow h-full rounded-full bg-emerald-500" style="width: {{ $attPct }}%"></div>
                </div>
                <ul class="space-y-1.5">
                    @forelse ($attendance as $r)
                        <li class="flex items-center gap-3 rounded-xl px-2 py-1.5 text-[12.5px]">
                            <span class="w-20 shrink-0 font-bold text-faint tnum">{{ $r->session?->date?->format('d M') }}</span>
                            <span class="flex-1 font-bold text-ink">{{ $r->session?->session_type === 'full' ? 'Daily register' : ucfirst($r->session?->session_type) }}</span>
                            <x-ui.badge :tone="$statusTone[$r->status] ?? 'neutral'">{{ __('portal.status.'.$r->status) }}</x-ui.badge>
                        </li>
                    @empty
                        <li class="py-4 text-center text-[12.5px] font-bold text-muted">No attendance records yet.</li>
                    @endforelse
                </ul>
            </x-ui.card>

            {{-- Results --}}
            <x-ui.card class="rise" style="--d:140ms">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="academic-cap" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> {{ __('portal.parent.results') }}</h2>
                    @if ($reportCard)
                        <x-ui.badge :tone="$levelTone[$reportCard->overall_level] ?? 'neutral'">{{ $reportCard->overall_level }} · {{ $reportCard->mean_score }}%</x-ui.badge>
                    @endif
                </div>
                @if ($reportCard && $reportCard->subjects->count())
                    <div class="space-y-2.5">
                        @foreach ($reportCard->subjects as $row)
                            <div>
                                <div class="mb-1 flex items-center justify-between text-[12.5px]">
                                    <span class="font-extrabold text-ink">{{ $row->subject_name }}</span>
                                    <span class="flex items-center gap-2">
                                        <span class="font-black tnum text-ink">{{ number_format((float) $row->score, 1) }}%</span>
                                        <x-ui.badge :tone="$levelTone[$row->level] ?? 'neutral'">{{ $row->level }}</x-ui.badge>
                                    </span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-surface2">
                                    <div class="bar-grow h-full rounded-full bg-gradient-to-r from-brand-400 to-brand-600" style="width: {{ min(100, (float) $row->score) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="py-5 text-center text-[13px] font-bold text-muted">{{ __('portal.parent.no_results') }}</p>
                @endif
            </x-ui.card>

            {{-- Fee statement --}}
            <x-ui.card :pad="false" class="rise" style="--d:200ms">
                <div class="flex items-center justify-between p-4 pb-2 sm:p-5 sm:pb-3">
                    <h2 class="flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="receipt" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> {{ __('portal.parent.fee_statement') }}</h2>
                </div>
                <ul class="divide-y divide-line">
                    @forelse ($invoices as $inv)
                        <li class="flex items-center gap-3 px-4 py-3 sm:px-5">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13.5px] font-extrabold text-ink">{{ $inv->invoice_no }}</p>
                                <p class="text-[11px] font-semibold text-faint">Due {{ $inv->due_date?->format('d M Y') }} · {{ ucfirst($inv->status) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[13.5px] font-black tnum text-ink">{{ $money($inv->total) }}</p>
                                <p class="text-[11px] font-bold {{ (float)$inv->balance > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }}">{{ $money($inv->balance) }} {{ __('portal.parent.balance') }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-[13px] font-bold text-muted">{{ __('portal.parent.no_invoices') }}</li>
                    @endforelse
                </ul>
            </x-ui.card>
        </div>

        <div class="space-y-4">
            {{-- Pay Now --}}
            <x-ui.card class="rise overflow-hidden border-transparent bg-gradient-to-br from-brand-700 to-brand-900 text-white" style="--d:100ms">
                <p class="text-[11px] font-black uppercase tracking-[0.18em] text-white/70">{{ __('portal.parent.fee_balance') }}</p>
                <p class="mt-1 text-[32px] font-black leading-none tnum">{{ $money($balance) }}</p>
                <p class="mt-1.5 text-[12px] font-semibold text-white/75">{{ $child->full_name }} · {{ $child->currentClass?->name }}</p>

                <form method="POST" action="{{ route('parent.pay') }}" class="mt-4 space-y-2.5">
                    @csrf
                    <input type="hidden" name="child_id" value="{{ $child->id }}">
                    <div>
                        <label class="mb-1 block text-[11px] font-black uppercase tracking-wide text-white/70">{{ __('portal.parent.pay_amount') }}</label>
                        <input name="amount" type="number" step="0.01" min="1" required value="{{ $balance > 0 ? $balance : '' }}" class="h-12 w-full rounded-xl border-0 bg-white px-4 text-[15px] font-black text-slate-900 tnum outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-black uppercase tracking-wide text-white/70">{{ __('portal.parent.phone') }}</label>
                        <input name="phone" class="h-12 w-full rounded-xl border-0 bg-white/95 px-4 text-[14px] font-bold text-slate-900 tnum outline-none" value="{{ $guardian->phone }}">
                    </div>
                    <button type="submit" class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-white text-[15px] font-black text-brand-800 press transition hover:bg-brand-50">
                        <x-icon name="mobile" class="h-5 w-5" /> {{ __('portal.parent.pay_now') }}
                    </button>
                    <p class="text-center text-[10.5px] font-semibold leading-4 text-white/65">{{ __('portal.parent.sandbox_note') }}</p>
                </form>
            </x-ui.card>

            {{-- Messages preview --}}
            <x-ui.card class="rise" style="--d:160ms">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="chat" class="h-5 w-5 text-sky-500" /> {{ __('portal.parent.teacher_messages') }}</h2>
                    <a href="{{ route('parent.messages', ['child' => $child->id]) }}" class="text-[12px] font-black text-brand-700 dark:text-brand-300">{{ __('portal.parent.view_all') }} →</a>
                </div>
                <div class="space-y-2">
                    @forelse ($messages as $m)
                        <a href="{{ route('parent.messages', ['child' => $child->id]) }}" class="block rounded-2xl border border-line p-3 transition hover:border-brand-300">
                            <p class="truncate text-[13px] font-extrabold text-ink">{{ $m->subject ?: 'Message from teacher' }}</p>
                            <p class="mt-0.5 line-clamp-2 text-[12px] font-semibold leading-5 text-muted">{{ $m->body }}</p>
                            <p class="mt-1 text-[10.5px] font-bold text-faint">{{ $m->created_at?->diffForHumans() }}</p>
                        </a>
                    @empty
                        <p class="py-4 text-center text-[12.5px] font-bold text-muted">{{ __('portal.parent.no_messages') }}</p>
                    @endforelse
                </div>
                <a href="{{ route('parent.messages', ['child' => $child->id]) }}" class="mt-3 inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl border border-line text-[13px] font-black text-ink press hover:border-brand-400">
                    <x-icon name="send" class="h-4 w-4" /> {{ __('portal.parent.compose') }}
                </a>
            </x-ui.card>
        </div>
    </div>
</x-layouts.portal>
