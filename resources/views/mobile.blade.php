<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Design Portfolio</title>
    <style>
        body {
            margin: 0; background: #f9fbff; font-family: 'Segoe UI', sans-serif;
            display: flex; justify-content: center; align-items: center; min-height: 100vh; color: #333;
        }
        .container { text-align: center; }
        .phone-mockup {
            width: 280px; height: 550px; background: #fff; border: 8px solid #222;
            border-radius: 40px; margin: 0 auto; box-shadow: 0 30px 60px rgba(0,0,0,0.1);
            position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: center;
        }
        .ui-element { width: 80%; height: 15px; background: #f0f0f0; margin: 10px auto; border-radius: 10px; }
        .ui-circle { width: 60px; height: 60px; background: #4a90e2; border-radius: 50%; margin: 20px auto; }
        h2 { font-weight: 300; letter-spacing: 2px; margin-top: 30px; }
        .back-btn { margin-top: 30px; display: block; color: #4a90e2; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>
    <div class="container">
        <div class="phone-mockup">
            <div class="ui-circle"></div>
            <div class="ui-element" style="width: 50%; background: #4a90e2;"></div>
            <div class="ui-element"></div>
            <div class="ui-element"></div>
            <div class="ui-element" style="width: 70%;"></div>
        </div>
        <h2>Minimalist Interface</h2>
        <p>Fokus pada fungsi dan estetika pengguna.</p>
        <a href="/" class="back-btn">← Back</a>
    </div>
</body>
</html>