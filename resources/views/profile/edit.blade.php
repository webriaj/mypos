@extends('adminlte::page')

@section('title', 'Profile Settings')

@section('content')
<div class="row justify-content-center pt-5">
    <div class="col-lg-10">
        
        <!-- Profile Header -->
        <div class="card card-primary card-outline text-center mb-4">
            <div class="card-body box-profile">
                <img class="profile-user-img img-fluid img-circle shadow"
                    src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : asset('vendor/adminlte/dist/img/user2-160x160.jpg') }}"
                    alt="User profile picture" width="120">

                <h3 class="profile-username mt-3">{{ Auth::user()->name }}</h3>
                <p class="text-muted">{{ Auth::user()->role?->name ?? 'User' }}</p>

                <div class="d-flex justify-content-center mt-3">
                    <span class="badge badge-info px-3 py-2 mr-2">
                        <i class="fas fa-envelope mr-1"></i>{{ Auth::user()->email }}
                    </span>
                    <span class="badge badge-secondary px-3 py-2">
                        <i class="fas fa-phone-alt mr-1"></i>{{ Auth::user()->phone ?? 'Not set' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Update Profile Info -->
        <div class="card shadow-sm">
            <div class="card-header border-0 bg-white">
                <h3 class="card-title"><i class="fas fa-user-edit mr-2 text-primary"></i>Update Profile</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="form-row">
                        <!-- Name -->
                        <div class="form-group col-md-6">
                            <label for="name"><i class="fas fa-user mr-1 text-muted"></i> Name</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name ?? Auth::user()->name) }}"
                                placeholder="Enter your name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group col-md-6">
                            <label for="email"><i class="fas fa-envelope mr-1 text-muted"></i> Email</label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', Auth::user()->email) }}" placeholder="Enter email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <!-- Phone -->
                        <div class="form-group col-md-6">
                            <label for="phone"><i class="fas fa-phone mr-1 text-muted"></i> Phone</label>
                            <input type="text" name="phone" id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', Auth::user()->phone) }}" placeholder="Enter phone number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Profile Picture -->
                        <div class="form-group col-md-6">
                            <label for="profile_picture"><i class="fas fa-image mr-1 text-muted"></i> Profile Picture</label>
                            <div class="custom-file">
                                <input type="file" name="profile_picture" id="profile_picture"
                                    class="custom-file-input @error('profile_picture') is-invalid @enderror">
                                <label class="custom-file-label" for="profile_picture">Choose image</label>
                                @error('profile_picture')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="form-text text-muted">JPG, PNG (max 2MB)</small>
                        </div>
                    </div>

                    <!-- Role -->
                    @if(Auth::user()->role)
                    <div class="form-group">
                        <label><i class="fas fa-user-tag mr-1 text-muted"></i> Role</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->role->name }}" disabled>
                        <small class="form-text text-muted">Contact admin to change role.</small>
                    </div>
                    @endif

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary btn-lg px-4">Save Changes</button>
                        @if (session('status') === 'profile-updated')
                            <span class="text-success ml-2">✔ Saved.</span>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Password + Delete in collapsible cards -->
        <div class="accordion mt-4" id="settingsAccordion">

            <!-- Update Password -->
            <div class="card shadow-sm">
                <div class="card-header bg-white" id="headingPassword">
                    <h2 class="mb-0">
                        <button class="btn btn-link text-dark d-flex align-items-center" type="button" data-toggle="collapse" data-target="#collapsePassword">
                            <i class="fas fa-lock mr-2 text-warning"></i> Update Password
                        </button>
                    </h2>
                </div>
                <div id="collapsePassword" class="collapse" data-parent="#settingsAccordion">
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('put')

                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" name="current_password" id="current_password"
                                    class="form-control @error('current_password') is-invalid @enderror">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-warning">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Delete Account -->
            <div class="card shadow-sm mt-2">
                <div class="card-header bg-white" id="headingDelete">
                    <h2 class="mb-0">
                        <button class="btn btn-link text-danger d-flex align-items-center" type="button" data-toggle="collapse" data-target="#collapseDelete">
                            <i class="fas fa-trash-alt mr-2"></i> Delete Account
                        </button>
                    </h2>
                </div>
                <div id="collapseDelete" class="collapse" data-parent="#settingsAccordion">
                    <div class="card-body">
                        <p class="text-muted">Once your account is deleted, all data will be permanently removed.</p>
                        <form method="POST" action="{{ route('profile.destroy') }}">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-times-circle mr-1"></i> Yes, Delete My Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // Custom File Input Label
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush
