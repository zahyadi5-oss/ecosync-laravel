//=========================================
// MQTT Engine
//=========================================

const broker = "wss://broker.emqx.io:8084/mqtt";

const topic = "fromEspZay";

//=========================================

const client = mqtt.connect(broker);

//=========================================

client.on("connect", function () {

    console.log("MQTT Connected");

    client.subscribe(topic);

});

//=========================================

client.on("message", function (topic, message) {

    let value = Number(message.toString());

    console.log("MQTT :", value);

    gauges.solar.value = value;

    updateGauge("solar");

});