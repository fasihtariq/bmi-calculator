<!DOCTYPE html>
<html>
<head>
    <title>BMI Calculator</title>
    <style>
        body { font-family: Arial; background: #f0f4f8; display: flex;
               justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 400px; }
        h1 { text-align: center; color: #2c3e50; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc;
                border-radius: 6px; font-size: 16px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #3498db; color: white;
                 border: none; border-radius: 6px; font-size: 16px; cursor: pointer; }
        .error { color: red; font-size: 13px; margin-top: -15px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🏋️ BMI Calculator</h1>
        <form action="{{ route('bmi.calculate') }}" method="POST">
            @csrf
            <label>Weight (kg):</label>
            <input type="number" name="weight" placeholder="e.g. 70" step="0.1" value="{{ old('weight') }}">
            @error('weight') <p class="error">{{ $message }}</p> @enderror

            <label>Height (cm):</label>
            <input type="number" name="height" placeholder="e.g. 175" step="0.1" value="{{ old('height') }}">
            @error('height') <p class="error">{{ $message }}</p> @enderror

            <button type="submit">Calculate BMI</button>
        </form>
    </div>
</body>
</html>