@extends('owner.layouts.main')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" style="color: rgb(112, 112, 112)">Home</a></li>
    <li class="breadcrumb-item active" style="color: rgb(29, 29, 29)" aria-current="page">Profile</li>
@endsection

@section('content')

    <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing mt-3">
        <div class="widget-content widget-content-area br-8 p-3">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            {{-- FORM UTAMA (UPDATE PASSWORD & FOTO) --}}
            <form class="row g-3 needs-validation" method="POST" action="{{ route('admin.update-password') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h4 class="fw-bold">User Information</h4>
                <div class="col-md-6 position-relative">
                    <label for="name" class="font-bold dark:text-white form-label">First Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{old('name', $user->name) }}" />
                </div>
                <div class="col-md-6 position-relative">
                    <label for="last_name" class="font-bold dark:text-white form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" value="{{old('last_name', $user->last_name) }}" />
                </div>
                
                <div class="col-md-6 position-relative">
                    <label for="email" class="font-bold dark:text-white form-label">Email</label>
                    <input type="email" class="form-control w-100" name="email" id="email" value="{{ old('email', $user->email) }}" />
                </div>
                {{-- PILIH FOTO PROFIL --}}
                <div class="col-md-6 position-relative mt-4">
                    <label for="photo" class="font-bold dark:text-white form-label">Foto Profil</label>
                    <div class="text-left">
                        <label for="photo" style="width: 150px; height: 150px; cursor: pointer; background-color: #f8f9fa; position: relative;">
                            {{-- PREVIEW IMAGE --}}
                            <img id="previewImage"
                                src="{{ $user->photo ? asset('storage/photos/' . $user->photo) : asset('assets/dashboard/src/profile-30.png') }}"
                                alt="Foto Profil"
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                        </label>
                    </div>
                    <input type="file" name="photo" id="photo" class="d-none" onchange="previewFile()">
                </div>
                
                <h4 class="fw-bold">Change Password</h4>
                <div class="col-md-6 position-relative">
                    <label for="password" class="font-bold dark:text-white form-label">Ubah Password</label>
                    <input type="password" class="form-control w-100" name="password" id="password" placeholder="Masukan Password Baru">
                </div>

                <div class="col-md-6 position-relative">
                    <label for="password_confirmation" class="font-bold dark:text-white form-label">Ulangi Password Baru</label>
                    <input type="password" class="form-control w-100" name="password_confirmation" id="password_confirmation" placeholder="Ulangi Password Baru">
                </div>

                
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary w-40">Submit</button>
                </div>
            </form>
        </div>
    </div>

<script>
    function previewFile() {
        const file = document.getElementById('photo').files[0];
        const previewImage = document.getElementById('previewImage');
        const profilePreview = document.getElementById('profilePreview'); // Avatar kecil di navbar

        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result; // Preview di form
                profilePreview.src = event.target.result; // Preview di avatar kecil
            };
            reader.readAsDataURL(file);
        }
    }

    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500); // Hapus elemen setelah animasi selesai
        }
    }, 3000);
</script>

@endsection
