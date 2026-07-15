<x-guest-layout>

    <div class="mb-4 text-muted small">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>


    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />



    <form method="POST" action="{{ route('password.email') }}">

        @csrf



        <!-- Email Address -->
        <div class="mb-3">

            <label for="email" class="form-label">
                {{ __('Email') }}
            </label>


            <input
                id="email"
                class="form-control"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
            >


            @if($errors->get('email'))

                <div class="text-danger small mt-2">
                    {{ $errors->get('email')[0] }}
                </div>

            @endif


        </div>




        <!-- Submit Button -->
        <div class="d-flex justify-content-end mt-4">

            <button type="submit" class="btn btn-primary">
                {{ __('Email Password Reset Link') }}
            </button>

        </div>


    </form>


</x-guest-layout>