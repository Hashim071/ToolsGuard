@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">

        {{-- ✅ Toastr Flash Messages --}}
        @if (session('success'))
            <script>
                toastr.success("{{ session('success') }}");
            </script>
        @endif
        @if (session('error'))
            <script>
                toastr.error("{{ session('error') }}");
            </script>
        @endif

        <!-- ✅ Breadcrumb -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Admin Settings</span></li>
                </ul>
            </div>
        </div>

        <!-- ✅ Settings Form (Only for Admin) -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Update Profile Settings</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" id="name"
                                value="{{ $setting->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email"
                                value="{{ $setting->email }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" id="phone"
                                value="{{ $setting->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst($setting->role) }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">New Password</label>
                            <div class="position-relative">
                                <input type="password" class="form-control pe-5" name="password" id="password"
                                    placeholder="Enter new password">

                                <!-- 👁 Show/Hide Icon -->
                                <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted"
                                    style="cursor:pointer;" onclick="togglePassword()">
                                    <i class="ph ph-eye" id="togglePasswordIcon"></i>
                                </span>
                            </div>
                            <small class="text-muted">Leave blank if you don’t want to change password</small>
                        </div>

                        <script>
                            function togglePassword() {
                                const passwordInput = document.getElementById("password");
                                const toggleIcon = document.getElementById("togglePasswordIcon");

                                if (passwordInput.type === "password") {
                                    passwordInput.type = "text";
                                    toggleIcon.classList.remove("ph-eye");
                                    toggleIcon.classList.add("ph-eye-slash");
                                } else {
                                    passwordInput.type = "password";
                                    toggleIcon.classList.remove("ph-eye-slash");
                                    toggleIcon.classList.add("ph-eye");
                                }
                            }
                        </script>

                        <div class="col-md-12">
                            <button type="submit" class="btn btn-main mt-2">Update Settings</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
