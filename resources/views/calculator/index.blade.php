<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arithmetic Calculator</title>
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
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #555;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
        }

        .operation-group {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .operation-btn {
            padding: 15px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
            font-weight: 600;
            color: #555;
        }

        .operation-btn:hover {
            background: #f5f5f5;
            transform: translateY(-2px);
        }

        .operation-btn.selected {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        input[type="radio"] {
            display: none;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔢 Arithmetic Calculator</h1>
        
        <form action="{{ route('calculator.calculate') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="number1">First Number</label>
                <input type="number" step="any" id="number1" name="number1" value="{{ old('number1') }}" required>
                @error('number1')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="number2">Second Number</label>
                <input type="number" step="any" id="number2" name="number2" value="{{ old('number2') }}" required>
                @error('number2')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Select Operation</label>
                <div class="operation-group">
                    <label for="add" class="operation-btn">
                        <input type="radio" id="add" name="operation" value="add" {{ old('operation') == 'add' ? 'checked' : '' }} required>
                        ➕ Addition
                    </label>
                    <label for="subtract" class="operation-btn">
                        <input type="radio" id="subtract" name="operation" value="subtract" {{ old('operation') == 'subtract' ? 'checked' : '' }}>
                        ➖ Subtraction
                    </label>
                    <label for="multiply" class="operation-btn">
                        <input type="radio" id="multiply" name="operation" value="multiply" {{ old('operation') == 'multiply' ? 'checked' : '' }}>
                        ✖️ Multiplication
                    </label>
                    <label for="divide" class="operation-btn">
                        <input type="radio" id="divide" name="operation" value="divide" {{ old('operation') == 'divide' ? 'checked' : '' }}>
                        ➗ Division
                    </label>
                </div>
                @error('operation')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="submit-btn">Calculate</button>
        </form>
    </div>

    <script>
        // Add selected class to operation buttons
        const operationBtns = document.querySelectorAll('.operation-btn');
        const radioInputs = document.querySelectorAll('input[name="operation"]');

        operationBtns.forEach((btn, index) => {
            btn.addEventListener('click', () => {
                operationBtns.forEach(b => b.classList.remove('selected'));
                btn.classList.add('selected');
            });

            // Check if radio is already selected on page load
            if (radioInputs[index].checked) {
                btn.classList.add('selected');
            }
        });
    </script>
</body>
</html>
