<section>

    <div class="mb-4">

        <h2 class="h5 fw-semibold text-dark">
            {{ __('Profile Information') }}
        </h2>

        <p class="text-muted small mt-2">
            {{ __("Update your account's profile information and email address.") }}
        </p>

    </div>


    <!-- Email Verification Form -->
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>



    <!-- Profile Update Form -->
    <form method="POST" action="{{ route('profile.update') }}">

        @csrf
        @method('patch')



        <!-- Name -->
        <div class="mb-3">

            <label for="name" class="form-label">
                {{ __('Name') }}
            </label>


            <input
                id="name"
                name="name"
                type="text"
                class="form-control"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >


            @if($errors->get('name'))
                <div class="text-danger small mt-2">
                    {{ $errors->get('name')[0] }}
                </div>
            @endif

        </div>




        <!-- Email -->
        <div class="mb-3">

            <label for="email" class="form-label">
                {{ __('Email') }}
            </label>


            <input
                id="email"
                name="email"
                type="email"
                class="form-control"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >


            @if($errors->get('email'))
                <div class="text-danger small mt-2">
                    {{ $errors->get('email')[0] }}
                </div>
            @endif



            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                <div class="mt-3">

                    <p class="text-muted small">

                        {{ __('Your email address is unverified.') }}


                        <button 
                            form="send-verification"
                            class="btn btn-link btn-sm p-0"
                        >
                            {{ __('Click here to re-send the verification email.') }}
                        </button>

                    </p>



                    @if (session('status') === 'verification-link-sent')

                        <p class="text-success small fw-semibold">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>

                    @endif


                </div>

            @endif


        </div>





        <!-- Save Button -->
        <div class="d-flex align-items-center gap-3">


            <button type="submit" class="btn btn-primary">
                {{ __('Save') }}
            </button>



            @if (session('status') === 'profile-updated')

                <span class="text-success small">
                    {{ __('Saved.') }}
                </span>

            @endif


        </div>


    </form>


</section>