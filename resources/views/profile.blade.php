<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 300px;
        }

        .profile-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 2px solid #ccc;
        }

        .info-box {
            background: #e0e0e0;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <img src="{{asset('img/gambarprofile.jpg')}}" alt="Profile Photo">

        <div class="info-box">Nama: {{ $nama }}</div>
        <div class="info-box">Kelas: {{ $kelas }}</div>
        <div class="info-box">NPM: {{ $npm }}</div>
    </div>
</body>
</html>
