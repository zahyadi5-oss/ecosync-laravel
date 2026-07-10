@extends('layouts.app')

@section('title', 'Mobile Power')

@section('content')

<section class="telemetry">

    <div class="container">

        <!-- Header -->
        <div class="telemetry-header">

            <div>

                <h2>
                    <i class="fa-solid fa-bolt text-success"></i>
                    System Telemetry
                </h2>

                <p>
                    Monitoring real-time hybrid power generation and storage.
                </p>

            </div>

            <div class="status-online">

                <span class="dot"></span>

                LIVE READING

            </div>

        </div>

        <!-- Gauge -->
        <div class="row g-4">

            <div class="col-lg-3 col-md-6">

                <x-gauge
                    id="solar"
                    title="Solar"
                    value="68"
                    voltage="48.5"
                    current="13.2"
                    color="green"
                    label="Efficiency" />

            </div>

            <div class="col-lg-3 col-md-6">

                <x-gauge
                    id="battery"
                    title="Battery"
                    value="92"
                    voltage="51.4"
                    current="8.3"
                    color="yellow"
                    label="SOC" />

            </div>

            <div class="col-lg-3 col-md-6">

                <x-gauge
                    id="wind"
                    title="Wind Turbine"
                    value="54"
                    voltage="45.2"
                    current="11.1"
                    color="blue"
                    label="Output" />

            </div>

            <div class="col-lg-3 col-md-6">

                <x-gauge
                    id="load"
                    title="Load"
                    value="37"
                    voltage="47.8"
                    current="7.2"
                    color="purple"
                    label="Consumption" />

            </div>

        </div>

        <!-- Chart -->
        <div class="chart-card mt-5">

            <h4 class="mb-4">
                Monthly Energy Production
            </h4>

            <canvas id="energyChart"></canvas>

        </div>

    </div>

</section>

@endsection