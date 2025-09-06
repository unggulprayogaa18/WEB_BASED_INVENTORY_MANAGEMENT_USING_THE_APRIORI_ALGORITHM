<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <title>Login - RC Computer</title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* --- Reset & Basic Setup --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            /* Warna latar belakang jika ada ruang kosong */
        }

        /* --- Main Container --- */
        .login-container {
            display: flex;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        /* --- Left Panel (Branding) --- */
        .left-panel {
            flex: 1;
            background-color: #1a1a1a;
            /* Warna Dark */
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .left-panel .logo {
            width: 120px;
            height: auto;
            margin-bottom: 20px;
        }

        .left-panel h2 {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .left-panel p {
            font-size: 1rem;
            color: #ccc;
        }

        /* --- Right Panel (Login Form) --- */
        .right-panel {
            flex: 1;
            background-color: #ffffff;
            /* Warna Putih */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-form-container {
            width: 100%;
            max-width: 380px;
        }

        .login-form-container h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .login-form-container .subtitle {
            color: #777;
            margin-bottom: 40px;
        }

        /* --- Input Fields with Floating Label --- */
        .input-field {
            position: relative;
            margin-bottom: 30px;
        }

        .input-field input {
            width: 100%;
            padding: 10px 5px;
            font-size: 1rem;
            color: #333;
            border: none;
            border-bottom: 2px solid #ccc;
            outline: none;
            background-color: transparent;
        }

        .input-field label {
            position: absolute;
            top: 10px;
            left: 5px;
            color: #999;
            font-size: 1rem;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        /* Efek floating label saat input di-fokus atau diisi */
        .input-field input:focus~label,
        .input-field input:valid~label {
            top: -15px;
            left: 0;
            font-size: 0.8rem;
            color: #8B0000;
            /* Warna Merah Marun */
        }

        .input-field input:focus {
            border-bottom-color: #8B0000;
            /* Warna Merah Marun */
        }


        /* --- Links & Buttons --- */
        .forgot-pass-link {
            display: block;
            text-align: right;
            margin-top: -15px;
            margin-bottom: 30px;
            font-size: 0.9rem;
            color: #555;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .forgot-pass-link:hover {
            color: #8B0000;
            /* Warna Merah Marun */
            text-decoration: underline;
        }

        button[type="submit"] {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background-color: #8B0000;
            /* Warna Merah Marun */
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
        }

        button[type="submit"]:hover {
            background-color: #a52a2a;
            /* Warna Merah Marun sedikit lebih terang */
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 0, 0, 0.3);
        }
    </style>

</head>

<body>

    <div class="login-container">

        <div class="left-panel">
            <img src="{{ asset('logincss/images/av-removebg-preview.png') }}" alt="logo" class="logo">
            <h2>RC Computer</h2>
            <p>Your Trusted Tech Partner.</p>
        </div>

        <div class="right-panel">
            <div class="login-form-container">
                <h1>Selamat Datang Kembali</h1>
                <p class="subtitle">Silakan masuk ke akun Anda.</p>

                <form action="{{ route('login') }}" method="POST" class="login-form">
                    @csrf
                    <div class="input-field">
                        <input type="text" id="username" name="username" required autocomplete="off">
                        <label for="username">Username</label>
                    </div>
                    <div class="input-field">
                        <input type="password" id="password" name="password" required>
                        <label for="password">Password</label>
                    </div>

                    <a href="#" class="forgot-pass-link">Lupa password?</a>

                    <button type="submit">Log In</button>
                </form>
            </div>
        </div>

    </div>

</body>

</html>