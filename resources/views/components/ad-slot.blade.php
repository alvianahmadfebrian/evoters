@props([
    'slot' => 'home',
    'format' => 'auto',
    'class' => '',
])

@php
    $client = config('services.adsense.client', 'ca-pub-5897300949648850');
    $slotId = config("services.adsense.slots.{$slot}");
@endphp

@if(!empty($client) && !empty($slotId))
    <div {{ $attributes->merge(['class' => 'evoters-ad-wrapper w-full my-6 ' . $class]) }} aria-label="Iklan">
        <div class="bg-slate-50/80 border border-slate-200/70 rounded-2xl p-3 sm:p-4 text-center overflow-hidden">
            <span class="block text-[10px] font-semibold uppercase tracking-widest text-slate-400 mb-2 select-none">Iklan</span>
            <ins
                class="adsbygoogle"
                style="display:block"
                data-ad-client="{{ $client }}"
                data-ad-slot="{{ $slotId }}"
                data-ad-format="{{ $format }}"
                data-full-width-responsive="true"
            ></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
        </div>
    </div>
@endif
