<div class="container py-5 px-4 mt-2">
    <div class="d-flex align-items-center justify-content-center" style="min-height: 80vh;">
        <main class="w-100" style="max-width: 420px;">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4 p-sm-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold text-dark mb-2">Sign in</h1>
                        <p class="text-muted small">
                            Don't have an account yet?
                            <a wire:navigate href="{{ route('user.register') }}"
                                class="text-primary fw-semibold text-decoration-underline">
                                Sign up here
                            </a>
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- Form -->
                    <form wire:submit.prevent="save">

                        @if (session('error'))
                            <div class="alert alert-danger mb-4" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="email" class="form-label small fw-semibold">Email address</label>
                            <input type="email" id="email" wire:model="email" class="form-control form-control-lg"
                                aria-describedby="email-error">
                            @error('email')
                                <div id="email-error" class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="password" class="form-label small fw-semibold mb-0">Password</label>
                                <a wire:navigate href="{{ route('password.request') }}"
                                    class="small text-primary text-decoration-underline fw-semibold">Forgot
                                    password?</a>
                            </div>
                            <input type="password" id="password" wire:model="password"
                                class="form-control form-control-lg" aria-describedby="password-error">
                            @error('password')
                                <div id="password-error" class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                            Sign in
                        </button>
                    </form>
                    <!-- End Form -->
                </div>
            </div>
        </main>
    </div>
</div>