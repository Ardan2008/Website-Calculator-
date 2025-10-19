<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index(Request $request)
    {
        $currentInput = $request->input('currentInput', '');
        $operator = $request->input('operator', '');
        $previousInput = $request->input('previousInput', '');

        if ($request->isMethod('post')) {

            if ($request->has('clear')) {
                $currentInput = '';
                $previousInput = '';
                $operator = '';
            } elseif ($request->has('back')) {
                $currentInput = substr($currentInput, 0, -1);
            } elseif ($request->has('equal')) {
                if ($operator && $previousInput !== '') {
                    $prev = floatval($previousInput);
                    $curr = floatval($currentInput);
                    switch ($operator) {
                        case '+': $currentInput = $prev + $curr; break;
                        case '-': $currentInput = $prev - $curr; break;
                        case '*': $currentInput = $prev * $curr; break;
                        case '/': $currentInput = $curr != 0 ? $prev / $curr : 'Error'; break;
                        case '%': $currentInput = $curr != 0 ? intval($prev) % intval($curr) : 'Error'; break;
                    }
                    $operator = '';
                    $previousInput = '';
                }
            } else {
                $value = $request->input('value', '');
                if (in_array($value, ['+', '-', '*', '/', '%'])) {
                    if ($currentInput !== '') {
                        $previousInput = $currentInput;
                        $currentInput = '';
                        $operator = $value;
                    }
                } else {
                    $currentInput .= $value;
                }
            }
        }

        return view('calculator', compact('currentInput', 'operator', 'previousInput'));
    }
}
