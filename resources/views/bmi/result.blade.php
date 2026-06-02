<!DOCTYPE html>
<html>
<head>
    <title>BMI Result</title>
    <style>
        body { font-family: Arial; background: #f0f4f8; display: flex;
               justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        h1 { color: #2c3e50; }
        .bmi-value { font-size: 64px; font-weight: bold; color: {{ $color }}; margin: 20px 0; }
        .category { font-size: 24px; font-weight: bold; color: {{ $color }}; margin-bottom: 20px; }
        .info { background: #f8f9fa; border-radius: 8px; padding: 15px; margin: 20px 0; }
        a { display: inline-block; margin-top: 20px; padding: 10px 30px;
            background: #3498db; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Your BMI Result</h1>
        <div class="bmi-value">{{ $bmi }}</div>
        <div class="category">{{ $category }}</div>
        <div class="info">
            <p>Weight: {{ $weight }} kg</p>
            <p>Height: {{ round($height * 100, 1) }} cm</p>
        </div>
        <a href="/">← Calculate Again</a>
    </div>
</body>
</html>