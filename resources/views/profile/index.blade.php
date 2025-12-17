@extends('layouts.app')

@section('title', 'Profile')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Profile</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('home') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Profile</div>
            </div>
        </div>

        <div class="section-body">
            @include('layouts.alert')

            <div class="row">
                {{-- LEFT: card user --}}
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="card profile-widget">
                        <div class="profile-widget-header">
                            <img alt="image" src="{{ asset('img/avatar/avatar-1.png') }}" class="rounded-circle profile-widget-picture">
                            <div class="profile-widget-items">
                                <div class="profile-widget-item">
                                    <div class="profile-widget-item-label">User ID</div>
                                    <div class="profile-widget-item-value">#{{ auth()->user()->id }}</div>
                                </div>
                                <div class="profile-widget-item">
                                    <div class="profile-widget-item-label">Status</div>
                                    <div class="profile-widget-item-value text-success">Active</div>
                                </div>
                            </div>
                        </div>

                        <div class="profile-widget-description">
                            <div class="profile-widget-name">
                                {{ auth()->user()->name }}
                                <div class="text-muted d-inline font-weight-normal">
                                    <div class="slash"></div> {{ auth()->user()->email }}
                                </div>
                            </div>
                            <p class="mb-0">
                                Member sejak <b>{{ optional(auth()->user()->created_at)->format('d M Y') }}</b>
                            </p>
                        </div>

                        <div class="card-footer text-center">
                            <a href="{{ route('profile.activities') }}" class="btn btn-light btn-sm">Activities</a>
                            <a href="{{ route('profile.settings') }}" class="btn btn-light btn-sm">Settings</a>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: form update --}}
                <div class="col-12 col-md-7 col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Update Profile Information</h4>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('user-profile-information.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text"
                                           name="name"
                                           value="{{ old('name', auth()->user()->name) }}"
                                           class="form-control @error('name') is-invalid @enderror"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email"
                                           name="email"
                                           value="{{ old('email', auth()->user()->email) }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>

                            <hr>

                            <div class="alert alert-info mb-0">
                                Catatan: update password biasanya lewat menu Settings / fitur Fortify.
                                Kalau kamu mau, aku bikinkan halaman Settings untuk ganti password juga.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
