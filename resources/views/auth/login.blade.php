<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | Consultancy</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, rgba(33, 12, 218, 1), rgba(13, 213, 228, 0.7));
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      background: #fff;
      display: flex;
      width: 850px;
      max-width: 95%;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .left {
      width: 50%;
      background: linear-gradient(135deg, #3427e9ff, rgba(0, 151, 251, 1));
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      position: relative;
      padding: 40px 20px;
    }

    .left .logo {
      width: 180px;
      height: auto;
      margin-bottom: 20px;
    }

    .left .main-img {
      width: 100%;
      max-width: 250px;
      height: auto;
      margin-bottom: 20px;
    }

    .left .side-img {
      width: 100%;
      max-width: 120px;
      height: auto;
      position: absolute;
      bottom: 0;
      right: 0;
    }

    .left h4 {
      font-family: 'Poppins', sans-serif;
      font-size: 16px;
      margin: 10px 0;
    }

    .left p {
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      margin: 0;
    }

    .right {
      width: 50%;
      padding: 60px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .right h3 {
      font-size: 24px;
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group input {
      width: 95%;
      padding: 10px 10px;
      font-size: 14px;
      border: 1px solid #ccc;
    }

    .form-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 13px;
      margin-bottom: 20px;
    }

    .form-actions a {
      text-decoration: none;
      color: #007bff;
    }

    .btn {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: white;
      border: none;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }

      .left,
      .right {
        width: 100%;
      }

      .left {
        padding: 30px 20px;
      }

      .right {
        padding: 30px 20px;
      }

      .left .side-img {
        display: none;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="left">
      <img src="{{ asset('temp/assets/images/educatia.png') }}" class="logo" alt="Logo" />
      <img src="{{ asset('temp/assets/images/stus.png') }}" class="main-img" alt="Students" />
      <!-- <img src="{{ asset('temp/assets/images/boy.png') }}" class="side-img" alt="Boy" /> -->
      <h4><b>Educatia Overseas Education Consultants</b></h4>
      <p>Empowering dreams with expert guidance.</p>
    </div>

    <div class="right">
      <h3 class="text-center text-dark"><b>Login</b></h3>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        @if (session('status'))
        <div class="text-success">{{ session('status') }}</div>
        @endif

        <x-jet-validation-errors class="text-danger" />

        <div class="form-group">
          <input type="email" name="email" required placeholder="User Name" />
        </div>

        <div class="form-group">
          <input type="password" name="password" required placeholder="Password" />
        </div>

        <div class="form-actions">
          <div><input type="checkbox" /> Remember Me</div>
          <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>

        <button type="submit" class="btn">Login</button>
      </form>
    </div>
  </div>
</body>

</html>
