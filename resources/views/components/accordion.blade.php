@props([
    'items' => [],
    'openFirst' => true,
    'contactUrl' => null,
])

<div
    x-data="{
        activeIndex: typeof window.__moonFaqActiveIndex !== 'undefined' ? window.__moonFaqActiveIndex : {{ $openFirst ? '0' : 'null' }},
        toggle(index) {
            this.activeIndex = this.activeIndex === index ? null : index;
        }
    }"
    {{ $attributes->merge(['class' => 'divide-y divide-border-neutral/50 border-t border-b border-border-neutral/50']) }}
>
    @foreach ($items as $index => $item)
        @php
            $triggerId = 'faq-trigger-'.$index;
            $panelId = 'faq-panel-'.$index;
        @endphp

        <div class="py-2">
            <button
                type="button"
                id="{{ $triggerId }}"
                @click="toggle({{ $index }})"
                :aria-expanded="(activeIndex === {{ $index }}).toString()"
                aria-controls="{{ $panelId }}"
                class="flex min-h-[44px] w-full cursor-pointer items-start justify-between gap-4 py-4 text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth focus-visible:ring-offset-2 focus-visible:ring-offset-bg-primary rounded-[6px]"
            >
                <span class="font-jakarta text-h4 font-medium leading-[1.35] text-text-primary">
                    {{ $item['question'] ?? '' }}
                </span>

                <span
                    aria-hidden="true"
                    class="mt-1 inline-flex size-6 shrink-0 items-center justify-center text-text-primary transition-transform duration-[320ms] ease-[cubic-bezier(0.2,1,0.68,1)]"
                    :class="activeIndex === {{ $index }} ? 'rotate-180' : 'rotate-0'"
                >
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                        <path d="M5 7.5l5 5 5-5" />
                    </svg>
                </span>
            </button>

            <div
                id="{{ $panelId }}"
                role="region"
                aria-labelledby="{{ $triggerId }}"
                class="grid transition-[grid-template-rows,opacity] duration-[400ms] ease-[cubic-bezier(0.42,0,0.58,1)]"
                :class="activeIndex === {{ $index }} ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
            >
                <div class="overflow-hidden">
                    @php
                        $answer = (string) ($item['answer'] ?? '');
                        $linkText = (string) ($item['link_text'] ?? '');
                        $hasInlineLink = $linkText !== '' && ! empty($contactUrl) && str_contains($answer, $linkText);
                        [$answerBefore, $answerAfter] = $hasInlineLink ? explode($linkText, $answer, 2) : [$answer, ''];
                    @endphp

                    <p class="pb-4 pr-8 font-sans text-body leading-[1.5] text-text-secondary">
                        @if ($hasInlineLink)
                            {{ $answerBefore }}<a href="{{ $contactUrl }}" class="font-medium text-brand-teal underline decoration-brand-teal/40 underline-offset-4 transition-colors duration-200 hover:text-accent-earth hover:decoration-accent-earth focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-earth rounded-[3px]">{{ $linkText }}</a>{{ $answerAfter }}
                        @else
                            {{ $answer }}
                        @endif
                    </p>
                </div>
            </div>
        </div>
    @endforeach
</div>
