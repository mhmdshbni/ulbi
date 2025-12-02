<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Peminjaman Ruangan</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

    <div class="w-full max-w-sm bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Daftar Akun</h2>
        <p class="register-subtitle">Buat akun untuk meminjam ruangan lab</p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div id="success-message" class="alert-success">
                {{ session('success') }}
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const successMessage = document.getElementById('success-message');
                    if (successMessage) {
                        setTimeout(() => {
                            successMessage.style.transition = 'opacity 0.5s ease';
                            successMessage.style.opacity = '0';
                            setTimeout(() => successMessage.remove(), 500);
                        }, 3000);
                    }
                });
            </script>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="block text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" class="w-full border rounded-lg p-2" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="mb-3">
                <label class="block text-gray-700 mb-1">Email</label>
                <input type="email" name="email" class="w-full border rounded-lg p-2" placeholder="Masukkan email" required>
            </div>
            <div class="mb-3">
                <label class="block text-gray-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full border rounded-lg p-2" placeholder="Buat password" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full border rounded-lg p-2" placeholder="Ulangi password" required>
            </div>
            <!-- UBAH CLASS TOMBOL DARI bg-green-600 MENJADI WARNA YANG SESUAI LOGIN -->
            <button class="w-full bg-gradient-to-r from-purple-600 to-blue-500 text-white p-2 rounded-lg transition">
                Daftar
            </button>
        </form>

        <p class="text-center text-gray-600 text-sm mt-4">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
        </p>
    </div>

    <!-- Particle Effect Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.createElement('div');
            particlesContainer.className = 'register-particles';
            document.body.appendChild(particlesContainer);

            function createParticle() {
                const particle = document.createElement('div');
                particle.className = 'register-particle';
                
                const size = Math.random() * 8 + 2;
                const duration = Math.random() * 20 + 10;
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                
                particlesContainer.appendChild(particle);
                
                setTimeout(() => {
                    particle.remove();
                }, duration * 1000);
            }
            
            setInterval(createParticle, 500);
            
            for (let i = 0; i < 10; i++) {
                setTimeout(createParticle, i * 200);
            }
        });
    </script>

</body>
</html>