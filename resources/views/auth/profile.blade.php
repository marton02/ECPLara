@extends('layouts.app')

@section('content')
<!-- ========== title-wrapper start ========== -->
<div class="title-wrapper pt-30">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="title mb-30">
                <h2>Profilom</h2>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
</div>
<!-- ========== title-wrapper end ========== -->

<div class="card-styles">
    <div class="card-style-3 mb-30">
        <div class="card-content">

            @session('success')
            <div class="alert-box success-alert">
                <div class="alert">
                    <h4 class="alert-heading">Success</h4>
                    <p class="text-medium">
                        {{ $value }}
                    </p>
                </div>
            </div>
            @endsession

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-12">
                        <div class="input-style-1">
                            <label for="name">Név</label>
                            <input type="text" @error('name') class="form-control is-invalid" @enderror name="name"
                                id="name" placeholder="Név"
                                value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-12">
                        <div class="input-style-1">
                            <label for="email">Email</label>
                            <input @error('email') class="form-control is-invalid" @enderror type="email"
                                name="email" id="email" placeholder="Email"
                                value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-12">
                        <div class="input-style-1">
                            <label for="password">Új jelszó</label>
                            <input type="password" @error('password') class="form-control is-invalid"
                                @enderror name="password" id="password" placeholder="Új jelszó">
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-12">
                        <div class="input-style-1">
                            <label for="password_confirmation">Új jelszó ismét</label>
                            <input type="password" @error('password') class="form-control is-invalid"
                                @enderror name="password_confirmation" id="password_confirmation"
                                placeholder="Új jelszó ismét">
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-12">
                        <div class="form-check form-switch toggle-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="is_notifiable" name="is_notifiable" {{ old('is_notifiable',auth()->user()->is_notifiable) ? "checked" : "" }} >
                            <label class="form-check-label" for="toggleSwitch2">Email értesítés</label>
                        </div>
                    </div>
                    <!-- end col -->
                    <div class="col-12">
                        <div class="button-group d-flex justify-content-center flex-wrap">
                            <button type="submit" class="main-btn primary-btn btn-hover w-100 text-center">
                                Mentés
                            </button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection