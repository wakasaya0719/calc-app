<?php

// function関数の設定
// 今回はstateとmount
use function Livewire\Volt\{state, mount};

// state関数の設定
// URL入力に関わるものは'value1', 'operator', 'value2'
// 表示に関わるものは'symbol', 'result'
state(['value1', 'operator', 'value2', 'symbol', 'result']);

// mount関数の設定
// function()の中はURL入力に関わるもの
mount(function ($value1, $operator, $value2) {
    $this->value1 = $value1;
    $this->operator = $operator;
    $this->value2 = $value2;
    // 演算子(case)に応じて分岐
    switch ($operator) {
        case 'addition':
            $this->symbol = '+';
            $this->result = $value1 + $value2;
            break;

        case 'subtraction':
            $this->symbol = '-';
            $this->result = $value1 - $value2;
            break;

        case 'multiplication':
            $this->symbol = '×';
            $this->result = $value1 * $value2;
            break;
        // 割り算の分母が0は存在しないことからif関数で設定
        case 'division':
            $this->symbol = '÷';
            if ($this->value2 == 0) {
                $this->result = '割り算の分母は0にできません';
            } else {
                $this->result = $value1 / $value2;
            }
            break;
        // 無効な演算子の設定
        default:
            $this->symbol = '?';
            $this->result = '無効な演算子です';
            break;
    }
});

?>


<div>
    <h1>計算アプリ</h1>
    {{-- 入力値の表示(value1･2)と､mount関数の計算結果を表示 --}}
    <div>
        {{ $value1 }} {{ $symbol }} {{ $value2 }} = {{ $result }}
    </div>
</div>
