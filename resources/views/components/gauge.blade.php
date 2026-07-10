@props([
    'id',
    'title',
    'value' => 0,
    'voltage' => 0,
    'current' => 0,
    'color' => 'green',
    'label' => ''
])

@php
$value = (float)$value;
$voltage = (float)$voltage;
$current = (float)$current;
$power = $voltage * $current;

$totalLength = 251;
$filled = ($value / 100) * $totalLength;
@endphp

<div class="gauge-card">

    <h5>{{ $title }}</h5>

    <div class="gauge">

        <svg viewBox="0 0 200 120">

            <path
                d="M20 100 A80 80 0 0 1 180 100"
                class="gauge-bg"/>

            <path
                id="{{ $id }}-path"
                class="gauge-value {{ $color }}"
                d="M20 100 A80 80 0 0 1 180 100"
                stroke-dasharray="{{ $filled }} 251"/>

        </svg>

        <div class="gauge-text">

            <h2 id="{{ $id }}-percent">{{ number_format($value,0) }}%</h2>

            <span>{{ $label }}</span>

        </div>

    </div>

    <div class="gauge-info">

        <div>

            <small>Voltage</small>

            <strong id="{{ $id }}-voltage">
                {{ number_format($voltage,1) }} V
            </strong>

        </div>

        <div>

            <small>Current</small>

            <strong id="{{ $id }}-current">
                {{ number_format($current,1) }} A
            </strong>

        </div>

        <div>

            <small>Power</small>

            <strong id="{{ $id }}-power">
                {{ number_format($power,1) }} W
            </strong>

        </div>

    </div>

</div>