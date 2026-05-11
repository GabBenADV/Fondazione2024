'use strict'

/**
 * Funzioni per la creazione di grafici con Chart.js
 * 2022-10-10
 */

/**
 * Funzione per creare grafici semplici (polarArea, Bar, Line, Radar, Doughnut)
 * @param {*} labels parametri su cui calcolare delle statistiche (anni, giorni, mesi, lingue, ecc..)
 * @param {*} label etichetta per leggenda
 * @param {*} data dati da inserire nel grafico
 * @param {*} colors colori da usare nel grafico
 * @param {*} borderColors colori per i bordi del grafico
 * @param {*} chart grafico da costruire
 * @param {*} title titolo del grafico
 * @param {*} type tipo di grafico (polarArea, bar, line, radar, doughtnut,...)
 * @returns il grafico
 */
function createSimpleChart(labels,label,data,colors,borderColors,chart,title,type) {
    let startAngle = 0;

    if(borderColors.length === 0) {
        borderColors = 'rgba(255,255,255,0.1)';
    }

    if(type === 'polarArea' || type === 'bar') {
        startAngle = -Math.PI / 2;
    }

    return new Chart(chart, {
        type: type,
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: title,
                    color: '#000000',
                    font: {
                	    size: 20
                    }
                },
                subtitle: {
                    display: true,
                    text: type + ' Chart',
                    color: '#000000',
                    font: {
                	    size: 15
                    }
                }
            },
            startAngle: startAngle
        },
        data: {
            labels: Object.values(labels),
            datasets: [{
                label: label,
                data: Object.values(data),
                backgroundColor: Object.values(colors),
                borderColor: borderColors,
                hoverOffset: 4
        }]
        }
    });
}

/**
 * Funzione per creare un grafico composto da più grafici
 * @param {*} labels parametri su cui calcolare delle statistiche (anni, giorni, mesi, lingue, ecc..)
 * @param {*} label etichetta per leggenda
 * @param {*} data dati da inserire nel grafico
 * @param {*} colors colori da usare nel grafico
 * @param {*} borderColors colori per i bordi del grafico
 * @param {*} chart grafico da costruire
 * @param {*} types tipi di grafico (polarArea, bar, line, radar, doughtnut,...)
 * @returns il grafico
 */
function createMixedChart(labels,label,data,colors,borderColors,chart,types) {
    if(types.length !== 2) {
        abort();
    }
    return new Chart(chart, {
        data: {
            datasets: [{
                type: types[0],
                label: label,
                data: Object.values(data),
                borderColor: Object.values(borderColors),
                backgroundColor: colors[0]
            }, {
                type: types[1],
                label: label,
                data: Object.values(data),
                fill: false,
                borderColor: Object.values(borderColors)
            }],
            labels: Object.values(labels)
        },
        backgroundColor: colors[0],
        options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
}