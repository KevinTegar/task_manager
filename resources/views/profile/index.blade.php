@extends('layouts.app')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Profil Pengguna</h1>
            <p class="text-gray-600">Kelola informasi profil Anda untuk mengontrol, melindungi, dan mengamankan akun</p>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Informasi Profil</h3>
            </div>
            
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="px-6 py-4">
                    <!-- Foto Profil -->
                    <div class="flex items-center mb-6">
                        <div class="mr-4">
                            <div class="w-24 h-24 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 text-2xl font-bold relative">
                                @if(Auth::user()->foto_profil)
                                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil" class="w-24 h-24 rounded-full object-cover">
                                @else
                                    {{ substr(Auth::user()->nama, 0, 2) }}
                                @endif
                                <label for="foto_profil" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-1 rounded-full cursor-pointer">
                                    <i class="fas fa-camera text-xs"></i>
                                    <input id="foto_profil" name="foto_profil" type="file" class="hidden" accept="image/*">
                                </label>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Format JPG, GIF atau PNG. Maksimal 2MB.</p>
                        </div>
                    </div>

                    <!-- Form Informasi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', Auth::user()->nama) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                            @error('nama')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="divisi" class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                            <input type="text" name="divisi" id="divisi" value="{{ old('divisi', Auth::user()->divisi) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                            @error('divisi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>  
                </div>

                <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end">
                    <button type="button" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg mr-3 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Form Ubah Password -->
        <div class="bg-white shadow rounded-lg mt-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Ubah Password</h3>
            </div>
            
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="px-6 py-4">
                    <div class="mb-4">
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                            <input type="password" name="password" id="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                    </div>

                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    Pastikan password Anda setidaknya 8 karakter dan mengandung kombinasi huruf, angka, dan simbol.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Informasi Login -->
        <div class="bg-white shadow rounded-lg mt-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-800">Informasi Login</h3>
            </div>
            
            <div class="px-6 py-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Terakhir Login</p>
                        <p class="text-sm text-gray-600">{{ Auth::user()->last_login_at ? Auth::user()->last_login_at->format('d M Y, H:i') : 'Tidak tersedia' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">IP Address</p>
                        <p class="text-sm text-gray-600">{{ Auth::user()->last_login_ip ?? 'Tidak tersedia' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Preview image sebelum upload
    document.getElementById('foto_profil').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.createElement('img');
                preview.src = e.target.result;
                preview.classList.add('w-24', 'h-24', 'rounded-full', 'object-cover');
                
                const avatarContainer = document.querySelector('.avatar-container');
                avatarContainer.innerHTML = '';
                avatarContainer.appendChild(preview);
                
                // Tambahkan kembali tombol camera
                const cameraLabel = document.createElement('label');
                cameraLabel.htmlFor = 'foto_profil';
                cameraLabel.className = 'absolute bottom-0 right-0 bg-indigo-600 text-white p-1 rounded-full cursor-pointer';
                cameraLabel.innerHTML = '<i class="fas fa-camera text-xs"></i>';
                avatarContainer.appendChild(cameraLabel);
            }
            reader.readAsDataURL(file);
        }
    });

    // Toggle show/hide password
    function togglePassword(inputId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = passwordInput.nextElementSibling.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>
@endsection