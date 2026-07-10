// =====================================
// Dashboard Gauge Engine v2.0
// =====================================

const TOTAL_LENGTH = 251;

const gauges = {

    solar: {
        value: 68,
        voltage: 48.5,
        current: 13.2
    },

    battery: {
        value: 92,
        voltage: 51.4,
        current: 8.3
    },

    wind: {
        value: 54,
        voltage: 45.2,
        current: 11.1
    },

    load: {
        value: 37,
        voltage: 47.8,
        current: 7.2
    }

};

//=======================================

function randomWalk(value, min, max, step){

    value += (Math.random()*2-1)*step;

    if(value<min) value=min;

    if(value>max) value=max;

    return value;

}

//=======================================

function updateGauge(id){

    let g = gauges[id];

    g.value = randomWalk(g.value,0,100,2);

    g.voltage = randomWalk(g.voltage,45,55,0.2);

    g.current = randomWalk(g.current,5,15,0.3);

    let power = g.voltage * g.current;

    // -----------------------------
    // Update Text
    // -----------------------------

    document.getElementById(id+"-percent").innerHTML =
        Math.round(g.value)+"%";

    document.getElementById(id+"-voltage").innerHTML =
        g.voltage.toFixed(1)+" V";

    document.getElementById(id+"-current").innerHTML =
        g.current.toFixed(1)+" A";

    document.getElementById(id+"-power").innerHTML =
        power.toFixed(1)+" W";

    // -----------------------------
    // Update Gauge
    // -----------------------------

    let stroke = (g.value/100)*TOTAL_LENGTH;

    document.getElementById(id+"-path")
        .setAttribute(
            "stroke-dasharray",
            stroke+" "+TOTAL_LENGTH
        );

}

//=======================================

function updateDashboard(){

    updateGauge("solar");

    updateGauge("battery");

    updateGauge("wind");

    updateGauge("load");

}

//=======================================

document.addEventListener("DOMContentLoaded",function(){

    updateDashboard();

    setInterval(function(){

        updateGauge("battery");

        updateGauge("wind");

        updateGauge("load");

    },1000);

});