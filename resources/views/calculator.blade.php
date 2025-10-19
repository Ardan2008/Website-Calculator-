<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalkulator Laravel Modern</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<form method="POST" class="calculator">
    @csrf
    <!-- Display -->
    <div class="display">{{ $currentInput !== '' ? $currentInput : '0' }}</div>

    <!-- Buttons -->
    <div class="buttons">
        @php
            $buttons = [
                ['C','⌫','%','/'],
                ['7','8','9','*'],
                ['4','5','6','-'],
                ['1','2','3','+'],
                ['0','.','=','']
            ];
        @endphp

        @foreach ($buttons as $row)
            @foreach ($row as $btn)
                @continue($btn === '')
                @php
                    $name = $btn === 'C' ? 'clear' : ($btn === '⌫' ? 'back' : ($btn === '=' ? 'equal' : 'value'));
                    $class = in_array($btn, ['+','-','*','/','%']) ? 'btn operator' : ($btn === '=' ? 'btn equal' : 'btn');
                @endphp
                <button type="submit" name="{{ $name }}" value="{{ $btn }}" class="{{ $class }}">
                    {{ $btn }}
                </button>
            @endforeach
        @endforeach
    </div>

    <!-- Hidden state -->
    <input type="hidden" name="previousInput" value="{{ $previousInput }}">
    <input type="hidden" name="operator" value="{{ $operator }}">
    <input type="hidden" name="currentInput" value="{{ $currentInput }}">
</form>

</body>
</html>
