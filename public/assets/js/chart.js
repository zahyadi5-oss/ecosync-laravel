// =====================================
// Gauge Configuration
// =====================================

function createGauge(id, value, color, title){

    const ctx = document.getElementById(id);

    if(!ctx) return;

    new Chart(ctx,{

        type:'doughnut',

        data:{

            datasets:[{

                data:[value,100-value],

                backgroundColor:[
                    color,
                    '#26323d'
                ],

                borderWidth:0,

                cutout:'75%'

            }]

        },

        options:{

            responsive:true,

            plugins:{
                legend:{
                    display:false
                },

                tooltip:{
                    enabled:false
                }
            },

            rotation:-90,

            circumference:180

        }

    });

    document.addEventListener("DOMContentLoaded", function(){

        createGauge("gauge1",72,"#00E5A8","Solar");
    
        createGauge("gauge2",55,"#FFD43B","Battery");
    
        createGauge("gauge3",83,"#5AA9FF","Wind");
    
        createGauge("gauge4",41,"#C96CFF","Load");
    
    });

}