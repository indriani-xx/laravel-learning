<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musical Soul</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Poppins:wght@300;500&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0; background: #1a1a1a; color: #e0e0e0;
            font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh;
        }
        .container { text-align: center; padding: 40px; max-width: 900px; }
        h1 { font-family: 'Playfair Display', serif; font-size: 3.5rem; color: #d4af37; margin-bottom: 10px; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px; }
        .card {
            background: #252525; padding: 30px; border-radius: 20px;
            border: 1px solid #333; transition: all 0.4s ease;
        }
        .card:hover { transform: translateY(-10px); border-color: #d4af37; box-shadow: 0 10px 30px rgba(212, 175, 55, 0.1); }
        .icon { font-size: 2.5rem; margin-bottom: 15px; display: block; }
        h3 { font-family: 'Playfair Display', serif; margin-bottom: 10px; color: #fff; }
        p { font-size: 0.85rem; color: #888; line-height: 1.6; }
        .back-btn { margin-top: 50px; display: inline-block; color: #d4af37; text-decoration: none; border-bottom: 1px solid; padding-bottom: 5px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>The Harmony</h1>
        <p>Alunan nada dalam setiap dawai dan tuts.</p>
        <div class="grid">
            <div class="card">
                <span class="icon">🎸</span>
                <h3>Acoustic Guitar</h3>
                <p>Resonansi kayu yang hangat, menceritakan kisah lewat setiap petikan.</p>
            </div>
            <div class="card">
                <span class="icon">🎹</span>
                <h3>Grand Piano</h3>
                <p>Kemewahan melodi yang mengalir deras bak air terjun di jemari.</p>
            </div>
            <div class="card">
                <span class="icon">🎵</span>
                <h3>Kalimba</h3>
                <p>Suara surgawi yang mungil, menenangkan jiwa yang lelah.</p>
            </div>
        </div>
        <a href="/" class="back-btn">Kembali ke Beranda</a>
    </div>
</body>
</html>