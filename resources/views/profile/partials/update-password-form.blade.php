<section>

    <div class="mb-4">

        <h2 class="h5 fw-semibold text-dark">
            {{ __('Update Password') }}
        </h2>

        <p class="text-muted small mt-2">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>

    </div>


    <form method="POST" action="{{ route('password.update') }}">

        @csrf
        @method('put')


        <!-- Current Password -->
        <div class="mb-3">

            <label for="update_password_current_password" class="form-label">
                {{ __('Current Password') }}
            </label>


            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="form-control"
                autocomplete="current-password"
            >


            @if($errors->updatePassword->get('current_password'))
                <div class="text-danger small mt-2">
                    {{ $errors->updatePassword->get('current_password')[0] }}
                </div>
            @endif

        </div>



        <!-- New Password -->
        <div class="mb-3">

            <label for="update_password_password" class="form-label">
                {{ __('New Password') }}
            </label>


            <input
                id="update_password_password"
                name="password"
                type="password"
                class="form-control"
                autocomplete="new-password"
            >


            @if($errors->updatePassword->get('password'))
                <div class="text-danger small mt-2">
                    {{ $errors->updatePassword->get('password')[0] }}
                </div>
            @endif

        </div>




        <!-- Confirm Password -->
        <div class="mb-3">

            <label for="update_password_password_confirmation" class="form-label">
                {{ __('Confirm Password') }}
            </label>


            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control"
                autocomplete="new-password"
            >


            @if($errors->updatePassword->get('password_confirmation'))
                <div class="text-danger small mt-2">
                    {{ $errors->updatePassword->get('password_confirmation')[0] }}
                </div>
            @endif

        </div>




        <!-- Button -->
        <div class="d-flex align-items-center gap-3">

            <button type="submit" class="btn btn-primary">
                {{ __('Save') }}
            </button>


            @if (session('status') === 'password-updated')

                <span class="text-success small">
                    {{ __('Saved.') }}
                </span>

            @endif

        </div>


    </form>

</section>