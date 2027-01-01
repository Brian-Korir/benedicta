<x-layouts.portal role="parent">
    <div class="rise mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('parent', ['child' => $child->id]) }}" class="mb-1 inline-flex items-center gap-1 text-[12px] font-extrabold text-brand-700 dark:text-brand-300">
                <x-icon name="chevron-right" class="h-3.5 w-3.5 rotate-180" /> {{ __('portal.parent.back') }}
            </a>
            <h1 class="text-2xl font-black tracking-tight sm:text-[28px]">{{ __('portal.parent.teacher_messages') }}</h1>
            <p class="mt-1 text-sm text-muted">{{ __('portal.parent.messages_subtitle') }} · {{ $child->full_name }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-5">
        {{-- Thread --}}
        <x-ui.card :pad="false" class="rise lg:col-span-3" style="--d:60ms">
            <div class="max-h-[560px] space-y-3 overflow-y-auto p-4 thin-scroll sm:p-5">
                @forelse ($messages as $m)
                    @php $mine = $m->sender_role === 'parent'; @endphp
                    <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] rounded-2xl px-4 py-2.5 {{ $mine ? 'rounded-br-md bg-brand-700 text-white' : 'rounded-bl-md border border-line bg-surface2 text-ink' }}">
                            <p class="text-[11px] font-black uppercase tracking-wide {{ $mine ? 'text-white/70' : 'text-faint' }}">
                                {{ $mine ? 'You' : ($m->teacher?->full_name ?? 'Teacher') }} · {{ $m->created_at?->format('d M H:i') }}
                            </p>
                            @if ($m->subject)<p class="mt-0.5 text-[13px] font-black">{{ $m->subject }}</p>@endif
                            <p class="mt-0.5 text-[13px] font-semibold leading-5 {{ $mine ? 'text-white/90' : 'text-muted' }}">{{ $m->body }}</p>
                        </div>
                    </div>
                @empty
                    <x-ui.empty-state icon="chat" :title="__('portal.parent.no_messages')" message="Messages from teachers will appear here." />
                @endforelse
            </div>
        </x-ui.card>

        {{-- Compose --}}
        <x-ui.card class="rise h-fit lg:col-span-2" style="--d:120ms">
            <h2 class="mb-4 flex items-center gap-2 text-[15px] font-black text-ink"><x-icon name="send" class="h-5 w-5 text-brand-600 dark:text-brand-400" /> {{ __('portal.parent.compose') }}</h2>
            <form method="POST" action="{{ route('parent.messages.send') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="child_id" value="{{ $child->id }}">
                <div>
                    <label class="field-label" for="teacher_id">{{ __('portal.parent.to_teacher') }}</label>
                    <select id="teacher_id" name="teacher_id" class="field">
                        <option value="">{{ __('portal.parent.select_teacher') }}</option>
                        @foreach ($teachers as $t)
                            <option value="{{ $t->id }}">{{ $t->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="subject">{{ __('portal.parent.subject') }}</label>
                    <input id="subject" name="subject" class="field" placeholder="e.g. School fees / Absence">
                </div>
                <div>
                    <label class="field-label" for="body">{{ __('portal.parent.message') }}</label>
                    <textarea id="body" name="body" rows="5" required class="field" placeholder="{{ __('portal.parent.write_message') }}"></textarea>
                </div>
                <x-ui.button type="submit" variant="primary" block size="lg" icon="send">{{ __('portal.parent.send') }}</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</x-layouts.portal>
