<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArithmeticController extends Controller
{
    /**
     * Display the calculator form
     */
    public function index()
    {
        return view('calculator.index');
    }

    /**
     * Perform arithmetic operation
     */
    public function calculate(Request $request)
    {
        // Validate input
        $request->validate([
            'number1' => 'required|numeric',
            'number2' => 'required|numeric',
            'operation' => 'required|in:add,subtract,multiply,divide'
        ]);

        $num1 = $request->input('number1');
        $num2 = $request->input('number2');
        $operation = $request->input('operation');
        $result = null;
        $error = null;

        // Perform calculation based on operation
        switch ($operation) {
            case 'add':
                $result = $num1 + $num2;
                $operationSymbol = '+';
                break;
            case 'subtract':
                $result = $num1 - $num2;
                $operationSymbol = '-';
                break;
            case 'multiply':
                $result = $num1 * $num2;
                $operationSymbol = '×';
                break;
            case 'divide':
                if ($num2 == 0) {
                    $error = 'Cannot divide by zero!';
                    $operationSymbol = '÷';
                } else {
                    $result = $num1 / $num2;
                    $operationSymbol = '÷';
                }
                break;
        }

        return view('calculator.result', compact('num1', 'num2', 'result', 'operation', 'operationSymbol', 'error'));
    }
}
