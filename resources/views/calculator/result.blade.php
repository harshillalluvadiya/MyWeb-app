<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculation Result</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .calculation {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .equation {
            font-size: 24px;
            color: #555;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .result {
            font-size: 48px;
            color: #667eea;
            font-weight: bold;
            margin-top: 15px;
        }

        .error-message {
            background: #fee;
            color: #e74c3c;
            padding: 20px;
            border-radius: 12px;
            font-size: 18px;
            margin-bottom: 25px;
            border: 2px solid #e74c3c;
        }

        .buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #555;
        }

        .btn-secondary:hover {
            background: #d0d0d0;
            transform: translateY(-2px);
        }

        .checkmark {
            font-size: 60px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Calculation Result</h1>

        @if($error)
            <div class="error-message">
                <div style="font-size: 40px; margin-bottom: 10px;">⚠️</div>
                <strong>Error:</strong> {{ $error }}
                <div class="calculation">
                    <div class="equation">
                        {{ $num1 }} {{ $operationSymbol }} {{ $num2 }}
                    </div>
                </div>
            </div>
        @else
            <div class="checkmark">✅</div>
            <div class="calculation">
                <div class="equation">
                    {{ $num1 }} {{ $operationSymbol }} {{ $num2 }}
                </div>
                <div style="font-size: 32px; color: #999; margin: 10px 0;">=</div>
                <div class="result">{{ $result }}</div>
            </div>
        @endif

        <div class="buttons">
            <a href="{{ route('calculator.index') }}" class="btn btn-primary">New Calculation</a>
            <button onclick="window.history.back()" class="btn btn-secondary">Go Back</button>
        </div>
    </div>
</body>
</html>
