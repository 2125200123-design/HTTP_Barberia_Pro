@extends('Plantilla.plantilla')

@section('title', __('messages.auth.login_register'))

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-0">

    <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6 sm:p-8">

        <div class="flex flex-col items-center text-center gap-4 mb-8">
            <div>
                <h2 class="text-4xl font-bold text-amber-400 mb-2 uppercase">
                    {{ __('messages.auth.welcome') }}
                </h2>

                <p class="text-zinc-400">
                    {{ __('messages.auth.login_desc') }}
                </p>
            </div>
        </div>



        {{-- LOGIN --}}
        <div id="loginTab" class="space-y-6">

            @if(session('error'))
                <div class="rounded-3xl border border-red-700 bg-red-900/70 p-4 text-red-200">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="space-y-6">

                @csrf

                <div>

                    <label class="block text-zinc-300 mb-2">
                        {{ __('messages.auth.email') }}
                    </label>

                    <input
                        type="email"
                        name="email"
                        required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="correo@ejemplo.com">

                </div>



                <div class="relative">

                    <label class="block text-zinc-300 mb-2">
                        {{ __('messages.auth.password') }}
                    </label>

                    <input
                        id="loginPassword"
                        type="password"
                        name="password"
                        required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.auth.password') }}">


                    <button
                        type="button"
                        class="absolute inset-y-0 right-3 top-10 flex items-center text-zinc-400 hover:text-white"
                        onclick="togglePassword('loginPassword', this)">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8"></path>
                            <circle cx="12" cy="12" r="3"></circle>

                        </svg>

                    </button>

                </div>



                <div class="flex justify-between items-center gap-4">

                    <button type="submit"
                            class="btn btn-primary hover:bg-amber-400">

                        {{ __('messages.auth.enter') }}

                    </button>


                    <a href="/register"
                       class="text-sm text-amber-400 hover:text-white">

                        {{ __('messages.auth.no_account') }}

                    </a>

                </div>

            </form>

        </div>



        {{-- REGISTRO --}}
        <div id="registerTab" class="hidden space-y-6">

            <form action="{{ url('/register') }}" method="POST" class="space-y-6">

                @csrf
                                <div>
                    <label class="block text-zinc-300 mb-2">{{ __('messages.auth.name_surname') }}</label>
                    <input id="fullNameInput" type="text" name="nombre" required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.auth.name_surname') }}">

                    <input type="hidden" name="apellido_p" id="apellido_p">
                    <input type="hidden" name="apellido_m" id="apellido_m">
                </div>

                <div>
                    <label class="block text-zinc-300 mb-2">{{ __('messages.auth.phone') }}</label>
                    <input type="tel" name="telefono" required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.auth.phone') }}">
                </div>

                <div>
                    <label class="block text-zinc-300 mb-2">{{ __('messages.auth.email') }}</label>
                    <input type="email" name="correo" required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.auth.email') }}">
                </div>

                <div class="relative">
                    <label class="block text-zinc-300 mb-2">{{ __('messages.auth.password') }}</label>

                    <input id="registerPassword"
                        type="password"
                        name="contrasena"
                        required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.auth.password') }}">

                    <button type="button"
                        class="absolute inset-y-0 right-3 top-10 flex items-center text-zinc-400 hover:text-white"
                        onclick="togglePassword('registerPassword', this)">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <div class="relative">
                    <label class="block text-zinc-300 mb-2">{{ __('messages.auth.password_confirmation') }}</label>

                    <input id="registerPasswordConfirmation"
                        type="password"
                        name="contrasena_confirmation"
                        required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.auth.password_confirmation') }}">

                    <button type="button"
                        class="absolute inset-y-0 right-3 top-10 flex items-center text-zinc-400 hover:text-white"
                        onclick="togglePassword('registerPasswordConfirmation', this)">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <div class="flex justify-between items-center gap-4">
                    <button type="submit" class="btn btn-primary hover:bg-amber-400">
                        {{ __('messages.auth.register') }}
                    </button>

                    <button id="backToLoginButton" type="button"
                        class="text-sm text-amber-400 hover:text-white">
                        {{ __('messages.auth.back_to_login') }}
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>

function showLogin(){
    document.getElementById('loginTab').classList.remove('hidden');
    document.getElementById('registerTab').classList.add('hidden');
}

function showRegister(){
    document.getElementById('loginTab').classList.add('hidden');
    document.getElementById('registerTab').classList.remove('hidden');
}

const back=document.getElementById('backToLoginButton');
if(back){
    back.addEventListener('click',showLogin);
}

function togglePassword(id,btn){

    const input=document.getElementById(id);

    if(input.type==="password"){
        input.type="text";
    }else{
        input.type="password";
    }

}

const registerForm=document.querySelector('#registerTab form');

if(registerForm){

    registerForm.addEventListener('submit',function(){

        const full=document.getElementById('fullNameInput').value.trim();

        const parts=full.split(/\s+/);

        document.getElementById('apellido_p').value=parts[1]??'-';
        document.getElementById('apellido_m').value=parts.slice(2).join(' ')||'-';

    });

}

</script>
@endpush