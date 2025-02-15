<form wire:submit.prevent="loginAttempt" method="post">
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Email/Username" wire:model.blur="email">
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-envelope"></span>
            </div>
        </div>
        @error('email')
            <p class="alert alert-danger">{{ $message }} </p>
        @enderror
    </div>
    <div class="input-group mb-3">
        <input type="password" class="form-control" placeholder="Password" wire:model.blur="password">
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-lock"></span>
            </div>
        </div>
        @error('password')
            <p class="alert alert-danger">{{ $message }} </p>
        @enderror
    </div>
    <div class="row">
        <!-- <div class="col-8">
            <div class="icheck-primary">
                <input type="checkbox" id="remember">
                <label for="remember">
                    Remember Me
                </label>
            </div>
        </div> -->
        <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </div>
    </div>
</form>
