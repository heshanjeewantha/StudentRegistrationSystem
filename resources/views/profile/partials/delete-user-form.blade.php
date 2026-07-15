<section>

    <div class="mb-4">
        <h2 class="h5 fw-semibold text-dark">
            {{ __('Delete Account') }}
        </h2>

        <p class="text-muted small mt-2">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </div>


    <!-- Delete Button -->
    <button type="button"
            class="btn btn-danger"
            data-bs-toggle="modal"
            data-bs-target="#confirmUserDeletion">
        {{ __('Delete Account') }}
    </button>


    <!-- Bootstrap Modal -->
    <div class="modal fade" 
         id="confirmUserDeletion" 
         tabindex="-1" 
         aria-labelledby="confirmUserDeletionLabel" 
         aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <form method="POST" action="{{ route('profile.destroy') }}">

                    @csrf
                    @method('delete')


                    <div class="modal-header">

                        <h5 class="modal-title" id="confirmUserDeletionLabel">
                            {{ __('Are you sure you want to delete your account?') }}
                        </h5>

                        <button type="button" 
                                class="btn-close" 
                                data-bs-dismiss="modal">
                        </button>

                    </div>


                    <div class="modal-body">

                        <p class="text-muted small">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>


                        <div class="mb-3">

                            <label for="password" class="form-label">
                                {{ __('Password') }}
                            </label>


                            <input 
                                id="password"
                                name="password"
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="{{ __('Password') }}"
                            >


                            @if($errors->userDeletion->get('password'))
                                <div class="invalid-feedback">
                                    {{ $errors->userDeletion->get('password')[0] }}
                                </div>
                            @endif

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            {{ __('Cancel') }}
                        </button>


                        <button type="submit"
                                class="btn btn-danger">
                            {{ __('Delete Account') }}
                        </button>

                    </div>


                </form>

            </div>

        </div>

    </div>


</section>