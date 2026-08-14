@extends('Plantilla.plantilla')

@section('title', __('messages.auth.new_registration'))

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-0">
        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6 sm:p-10">
            <h2 class="text-4xl font-bold text-amber-400 mb-6 uppercase">{{ __('messages.auth.new_registration') }}</h2>
            <p class="text-zinc-400 mb-8">{{ __('messages.auth.register_info') }}</p>

            <form action="/register" method="POST" class="space-y-6" onsubmit="return validatePhoneVerification(event)">
                @csrf
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-zinc-300 mb-2">{{ __('messages.auth.name') }}</label>
                        <input type="text" name="nombre" required value="{{ old('nombre') }}"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                            placeholder="{{ __('messages.auth.name') }}">
                    </div>
                    <div>
                        <label class="block text-zinc-300 mb-2">
                            {{ __('messages.auth.surname_paternal') }}
                        </label>

                        <input type="text" name="apellido_p" required value="{{ old('apellido_p') }}"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                            placeholder="{{ __('messages.auth.surname_paternal') }}">
                    </div>

                    <div>
                        <label class="block text-zinc-300 mb-2">
                            {{ __('messages.auth.surname_maternal') }}
                        </label>

                        <input type="text" name="apellido_m" required value="{{ old('apellido_m') }}"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                            placeholder="{{ __('messages.auth.surname_maternal') }}">
                    </div>

                    <div>
                        <label class="block text-zinc-300 mb-2">
                            {{ __('messages.auth.phone') }}
                        </label>

                        <input id="phoneInput" type="tel" name="telefono" required value="{{ old('telefono') }}"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                            placeholder="5512345678">
                    </div>
                </div>
                <div class="grid md:grid-cols-3 gap-6 items-end">
                </div>
                <div id="phoneVerificationMessage"
                    class="hidden rounded-2xl border border-amber-400 bg-amber-500/10 p-4 text-amber-300">
                    {{ __('messages.auth.phone_verification_sent') }}</div>
                <div>
                    <label class="block text-zinc-300 mb-2">{{ __('messages.auth.email') }}</label>
                    <input type="email" name="correo" required value="{{ old('correo') }}"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                        placeholder="{{ __('messages.auth.email') }}">
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-zinc-300 mb-2">{{ __('messages.auth.password') }}</label>
                        <input type="password" name="contrasena" required
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                            placeholder="{{ __('messages.auth.password') }}">
                    </div>
                    <div>
                        <label class="block text-zinc-300 mb-2">{{ __('messages.auth.password_confirmation') }}</label>
                        <input type="password" name="contrasena_confirmation" required
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-white focus:border-amber-400 focus:outline-none"
                            placeholder="{{ __('messages.auth.password_confirmation') }}">
                    </div>
                </div>
                <div class="flex justify-end gap-4 mt-4">
                    <a href="/login"
                        class="btn btn-outline text-zinc-300 hover:bg-zinc-800">{{ __('messages.auth.back_to_login') }}</a>
                    <button type="submit"
                        class="btn btn-primary hover:bg-amber-400">{{ __('messages.auth.register') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentVerificationCode = '';

        function sendVerificationCode() {
            const countryCode = document.getElementById('countryPhoneCode').value;
            const phone = document.getElementById('phoneInput').value.trim();
            const messageBox = document.getElementById('phoneVerificationMessage');
            const sendButton = document.getElementById('sendCodeButton');

            if (!phone) {
                alert('{{ __('messages.auth.invalid_phone') }}');
                return;
            }

            currentVerificationCode = Math.floor(100000 + Math.random() * 900000).toString();
            document.getElementById('sentVerificationCode').value = currentVerificationCode;
            messageBox.textContent = '{{ __('messages.auth.phone_verification_sent') }}';
            messageBox.classList.remove('hidden');
            sendButton.textContent = '{{ __('messages.auth.resend_code') }}';

            console.log('Código de verificación:', currentVerificationCode);
        }

        function validatePhoneVerification(event) {
            const sentCode = document.getElementById('sentVerificationCode').value;
            const enteredCode = document.getElementById('verificationCodeInput').value.trim();

            if (!sentCode) {
                alert('{{ __('messages.auth.verification_required') }}');
                event.preventDefault();
                return false;
            }

            if (!enteredCode) {
                alert('{{ __('messages.auth.invalid_phone') }}');
                event.preventDefault();
                return false;
            }

            if (enteredCode !== sentCode) {
                alert('{{ __('messages.auth.verification_not_match') }}');
                event.preventDefault();
                return false;
            }

            return true;
        }
    </script>
@endpush
