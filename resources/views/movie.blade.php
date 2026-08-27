<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinematic World</title>
    <style>
        body {
            margin: 0; background: #0f0c29; 
            background: linear-gradient(to bottom, #24243e, #302b63, #0f0c29);
            color: white; font-family: 'Arial', sans-serif; overflow: hidden;
            display: flex; justify-content: center; align-items: center; min-height: 100vh;
        }
        .movie-content { text-align: center; }
        .movie-title { font-size: 4rem; text-shadow: 0 0 20px rgba(255,255,255,0.5); animation: float 3s ease-in-out infinite; }
        
        .list-movies { display: flex; gap: 40px; margin-top: 50px; list-style: none; padding: 0; }
        .list-movies li { 
            font-size: 1.5rem; opacity: 0.7; transition: 0.5s; cursor: default;
            padding: 10px 20px; border: 1px solid rgba(255,255,255,0.2); border-radius: 50px;
        }
        .list-movies li:hover { opacity: 1; background: rgba(255,255,255,0.1); transform: scale(1.1); }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Animasi Partikel Kecil (Bintang/Debu Film) */
        .stars {
            position: absolute; width: 2px; height: 2px; background: white;
            border-radius: 50%; opacity: 0.5; animation: twinkle 2s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="movie-content">
        <h1 class="movie-title">Cinematic Night</h1>
        <p>Mari tenggelam dalam cerita yang luar biasa.</p>
        <ul class="list-movies">
            <li>🎸 Coco</li>
            <li>🧠 Inside Out</li>
            <li>🎈 Up</li>
            <li>🌊 Moana</li>
        </ul>
        <br><br>
        <a href="/" style="color: #aaa; text-decoration: none;">Tutup Layar</a>
    </div>

    <script>
        for(let i=0; i<50; i++) {
            let star = document.createElement('div');
            star.className = 'stars';
            star.style.left = Math.random() * 100 + 'vw';
            star.style.top = Math.random() * 100 + 'vh';
            star.style.animationDelay = Math.random() * 2 + 's';
            document.body.appendChild(star);
        }
    </script>
</body>
</html>