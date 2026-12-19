
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan - Ferdi4nncoss</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #100e17;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #1c1926;
            width: 400px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(138, 43, 226, 0.2);
        }

        .logo {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #a855f7;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #aaa;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #393344;
            background: #292433;
            color: white;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #a855f7;
        }

        .btn {
            width: 100%;
            padding: 13px;
            background: #9333ea;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn:hover {
            background: #7e22ce;
        }

        .switch {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #aaa;
        }

        .switch a {
            color: #c084fc;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .switch a:hover {
            text-decoration: underline;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }

        .back a:hover {
            color: white;
        }

        #registerForm {
            display: none;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo"></div>

    <!-- FORM LOGIN -->
    <form id="loginForm">

        <h2>Login Pelanggan</h2>

        <p class="subtitle">
            Masuk untuk mulai menyewa kostum cosplay
        </p>

        <div class="form-group">
            <label>Email</label>
            <input type="email" placeholder="Masukkan email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn">
            Login
        </button>

        <div class="switch">
            Belum punya akun?
            <a onclick="showRegister()">Daftar</a>
        </div>

    </form>

    <!-- FORM REGISTER -->
    <form id="registerForm">

        <h2>Daftar Pelanggan</h2>

        <p class="subtitle">
            Buat akun untuk menyewa kostum cosplay
        </p>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" placeholder="Masukkan email" required>
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input type="tel" placeholder="Masukkan nomor HP" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" placeholder="Buat password" required>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn">
            Daftar Sekarang
        </button>

        <div class="switch">
            Sudah punya akun?
            <a onclick="showLogin()">Login</a>
        </div>

    </form>

    <div class="back">
        <a href="index.php">← Kembali ke Beranda</a>
    </div>

</div>


<script>
    function showRegister() {
        document.getElementById("loginForm").style.display = "none";
        document.getElementById("registerForm").style.display = "block";
    }

    function showLogin() {
        document.getElementById("registerForm").style.display = "none";
        document.getElementById("loginForm").style.display = "block";
    }

    // Proses pendaftaran
    document.getElementById("registerForm").addEventListener("submit", function(e) {
        e.preventDefault();

        const inputs = this.querySelectorAll("input");
        const nama = inputs[0].value;
        const email = inputs[1].value;
        const password = inputs[3].value;
        const konfirmasi = inputs[4].value;

        if (password !== konfirmasi) {
            alert("Konfirmasi password tidak cocok!");
            return;
        }

        localStorage.setItem("namaPelanggan", nama);
        localStorage.setItem("emailPelanggan", email);
        localStorage.setItem("passwordPelanggan", password);

        alert("Pendaftaran berhasil! Silakan login.");

        showLogin();
    });

// Proses login
document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const email = this.querySelector('input[type="email"]').value.trim();
    const password = this.querySelector('input[type="password"]').value;

    const emailTerdaftar = localStorage.getItem("emailPelanggan");
    const passwordTerdaftar = localStorage.getItem("passwordPelanggan");

    if (
        email === emailTerdaftar &&
        password === passwordTerdaftar
    ) {
        window.location.href = "index.php";
    } else {
        alert("Email atau password salah!");
    }
});
</script>

</body>
</html>
