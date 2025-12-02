<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peminjaman Ruangan</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <!-- Tambahkan Font Awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="login-body">

    <div class="login-container">
        <h2 class="login-title">Selamat Datang di Sistem Peminjaman Ruangan Lab</h2>
        <p class="login-subtitle">Silakan masuk untuk meminjam ruangan</p>

        @if ($errors->any())
        <div class="alert-danger">
            {{ $errors->first() }}
        </div>
        @endif

        @if (session('success'))
        <div id="success-message" class="alert-success">
            {{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                <button type="button" class="password-toggle" id="passwordToggle">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

            <p class="text-center text-gray-600 text-sm mt-4">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
            </p>
        </form>
    </div>

    <script>
        // Menghilangkan pesan sukses setelah beberapa detik
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.transition = 'opacity 0.5s ease';
                    successMessage.style.opacity = '0';
                    setTimeout(() => successMessage.remove(), 500);
                }, 3000);
            }

            // Password toggle functionality
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');

            if (passwordInput && passwordToggle) {
                // Toggle password visibility
                passwordToggle.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    // Ganti icon
                    const icon = this.querySelector('i');
                    if (type === 'text') {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });

                // Show/hide toggle icon based on input
                passwordInput.addEventListener('input', function() {
                    if (this.value.length > 0) {
                        passwordToggle.classList.add('active');
                    } else {
                        passwordToggle.classList.remove('active');
                    }
                });

                // Hide icon when input loses focus if empty
                passwordInput.addEventListener('blur', function() {
                    setTimeout(() => {
                        if (this.value.length === 0) {
                            passwordToggle.classList.remove('active');
                        }
                    }, 150);
                });

                // Show icon when input gets focus and has value
                passwordInput.addEventListener('focus', function() {
                    if (this.value.length > 0) {
                        passwordToggle.classList.add('active');
                    }
                });
            }

            // Particle effect untuk background
            const particlesContainer = document.createElement('div');
            particlesContainer.className = 'login-particles';
            document.body.appendChild(particlesContainer);

            function createParticle() {
                const particle = document.createElement('div');
                particle.className = 'login-particle';

                const size = Math.random() * 8 + 2;
                const duration = Math.random() * 20 + 10;

                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${Math.random() * 5}s`;

                particlesContainer.appendChild(particle);

                // Hapus particle setelah selesai animasi
                setTimeout(() => {
                    if (particle.parentNode) {
                        particle.remove();
                    }
                }, duration * 1000);
            }

            // Buat partikel setiap 500ms
            setInterval(createParticle, 500);

            // Buat beberapa partikel awal
            for (let i = 0; i < 10; i++) {
                setTimeout(createParticle, i * 200);
            }
        });
    </script>

</body>

</html>