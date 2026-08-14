@extends('Plantilla.plantilla')

@section('content')

    <div class="mb-10 rounded-3xl overflow-hidden border border-zinc-800 relative">

        <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1600&q=80"
            class="w-full h-[450px] object-cover">

        <div class="absolute inset-0 bg-black/60 flex items-center">

            <div class="max-w-xl ml-10">

                <p class="uppercase tracking-[8px] text-amber-400 text-sm mb-4">
                    {{ __('messages.about.premium_barbershop') }}
                </p>

                <h2 class="text-6xl font-bold text-white mb-5">
                    {{ __('messages.about.modern_cuts') }}
                </h2>

                <div class="w-24 h-1 bg-amber-400 mb-6 rounded-full"></div>

                <p class="text-xl text-zinc-300">
                    {{ __('messages.about.hero_description') }}
                </p>

            </div>

        </div>

    </div>


    <h2 class="text-3xl font-bold text-amber-400 mb-2">
        {{ __('messages.about.our_history') }}
    </h2>

    <p class="text-zinc-400 mb-6">
        {{ __('messages.about.history_paragraph_1') }}
    </p>

    <p class="text-zinc-400 mb-6">
        {{ __('messages.about.history_paragraph_2') }}
    </p>

    <p class="text-zinc-400 mb-8">
        {{ __('messages.about.history_paragraph_3') }}
    </p>


    <div class="rounded-3xl border border-zinc-800 bg-zinc-900 p-6">

        <h3 class="text-2xl font-bold text-white mb-3">
            {{ __('messages.about.address') }}
        </h3>

        <p class="text-zinc-400">
            {{ __('messages.about.address_value') }}
        </p>

        <p class="text-zinc-400">
            {{ __('messages.about.phone') }}
        </p>

        <p class="text-zinc-400">
            {{ __('messages.about.schedule') }}
        </p>

    </div>

@endsection