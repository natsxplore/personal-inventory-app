@extends('layouts.app')

@section('title', 'Login — Sophia Store')

@section('content')
<x-ui.seasonal-effects
    header-selector="#loginSeasonHeader"
    info-selector="#loginSeasonInfo"
/>

<section id="loginSeasonHeader" class="relative min-h-[100dvh] overflow-hidden bg-slate-950">
    <div class="relative z-10 flex min-h-[100dvh] flex-col justify-center px-4 py-6">
        <div id="loginSeasonInfo" class="mx-auto mb-4 w-full max-w-sm text-center text-white">
            <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl border border-white/40 bg-white/20 text-3xl backdrop-blur">
                <span>🏪</span>
            </div>
            <h1 class="text-3xl font-semibold tracking-tight">Sophia Store</h1>
            <p class="mt-1 text-[11px] uppercase tracking-[0.25em] text-white/80">Inventory & Sales</p>
        </div>

        <div class="mx-auto w-full max-w-sm rounded-3xl bg-white/90 p-5 shadow-2xl backdrop-blur">
            <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-slate-300"></div>

            <div class="mb-5">
                <h2 class="text-2xl font-semibold text-slate-900 text-center">Welcome back 👋</h2>
                <p class="mt-1 text-sm text-slate-500 text-center">Sign in to manage your store</p>
            </div>

            <div id="loginError" class="mb-3 hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700"></div>

            <form id="loginForm" autocomplete="on" class="space-y-4">
                @csrf

                <x-form-input
                    id="login"
                    name="login"
                    type="text"
                    label="Username or Email"
                    icon="<i class='fa-solid fa-user'></i>"
                    :value="old('login')"
                    placeholder="username or you@example.com"
                    autocomplete="username"
                    inputmode="text"
                />
                <x-form-input
                    id="password"
                    name="password"
                    type="password"
                    label="Password"
                    icon="<i class='fa-solid fa-lock'></i>"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                />

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500" />
                    Remember me
                </label>
    
                <x-form-button type="submit" id="loginBtn">
                    <span id="btnText">Sign In</span>
                    <span id="btnArrow">→</span>
                </x-form-button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // Swal.fire({
    //     toast: true,
    //     position: 'top-end',
    //     icon: 'success',
    //     title: 'Saved successfully',
    //     showConfirmButton: false,
    //     timer: 2000
    // });
    $('#loginForm').on('submit', async function (e) {
        e.preventDefault();

        const btn = $('#loginBtn');
        const errorBox = $('#loginError');
        errorBox.addClass('hidden').text('');
        $('#btnText').text('Signing in…');
        $('#btnArrow').hide();
        btn.prop('disabled', true);
        showBlockUI({ title: 'Signing in', subtitle: 'Please wait...' });

        try {
            const response = await axios.post('{{ route('login.attempt') }}', {
                login: $('#login').val(),
                password: $('#password').val(),
                remember: $('input[name="remember"]').is(':checked') ? 1 : 0,
            }, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            });

            window.location.href = response.data.redirect || '{{ route('dashboard') }}';
        } catch (error) {
            hideBlockUI();
            btn.prop('disabled', false);
            $('#btnText').text('Sign In');
            $('#btnArrow').show();

            const message = error?.response?.data?.message || 'Login failed. Please check your credentials.';
            errorBox.removeClass('hidden').text(message);
        }
    });

});
</script>
@endpush