import Chart from 'chart.js/auto';

const AGES = [0, 1, 2, 3, 4, 5, 6, 9, 12, 15, 18, 21, 24, 30, 36, 42, 48, 54, 60];

const DATA = {
    weight: {
        M: [
            [2.5, 2.9, 3.3, 3.9, 4.3], [3.4, 3.9, 4.5, 5.1, 5.7], [4.3, 4.9, 5.6, 6.3, 7.0], [5.0, 5.6, 6.4, 7.2, 7.9],
            [5.6, 6.2, 7.0, 7.8, 8.6], [6.0, 6.7, 7.5, 8.4, 9.2], [6.4, 7.1, 7.9, 8.8, 9.7], [7.1, 7.8, 8.9, 9.9, 10.9],
            [7.7, 8.6, 9.6, 10.8, 11.8], [8.3, 9.2, 10.3, 11.5, 12.8], [8.8, 9.8, 10.9, 12.2, 13.7], [9.2, 10.3, 11.5, 12.9, 14.5],
            [9.7, 10.8, 12.2, 13.6, 15.3], [10.5, 11.7, 13.3, 14.8, 16.7], [11.3, 12.7, 14.3, 16.2, 18.3], [12.1, 13.5, 15.3, 17.5, 19.9],
            [12.7, 14.3, 16.3, 18.7, 21.5], [13.4, 15.1, 17.3, 20.0, 23.1], [14.1, 15.9, 18.3, 21.2, 24.9]
        ],
        F: [
            [2.4, 2.8, 3.2, 3.7, 4.2], [3.2, 3.6, 4.2, 4.8, 5.5], [3.9, 4.5, 5.1, 5.9, 6.6], [4.5, 5.2, 5.8, 6.7, 7.5],
            [5.0, 5.7, 6.4, 7.3, 8.2], [5.4, 6.1, 6.9, 7.8, 8.8], [5.7, 6.5, 7.3, 8.2, 9.3], [6.5, 7.3, 8.2, 9.3, 10.5],
            [7.0, 7.9, 8.9, 10.1, 11.5], [7.6, 8.5, 9.6, 11.0, 12.6], [8.1, 9.1, 10.2, 11.8, 13.7], [8.6, 9.6, 10.9, 12.6, 14.7],
            [9.0, 10.2, 11.5, 13.3, 15.7], [9.9, 11.1, 12.7, 14.7, 17.7], [10.8, 12.1, 13.9, 16.1, 18.9], [11.6, 13.0, 15.0, 17.4, 20.4],
            [12.3, 13.9, 16.1, 18.8, 21.8], [13.1, 14.8, 17.2, 20.2, 23.9], [13.9, 15.8, 18.2, 21.5, 25.9]
        ],
        unit: 'kg', label: 'Peso', decimals: 2
    },
    height: {
        M: [
            [46.1, 47.9, 49.9, 51.8, 53.7], [50.8, 52.8, 54.7, 56.7, 58.6], [54.4, 56.4, 58.4, 60.4, 62.4], [57.3, 59.4, 61.4, 63.5, 65.5],
            [59.7, 61.8, 63.9, 66.0, 68.0], [61.7, 63.8, 65.9, 68.0, 70.1], [63.3, 65.5, 67.6, 69.8, 72.0], [67.0, 69.2, 71.4, 73.6, 75.9],
            [70.0, 72.3, 74.7, 77.0, 79.3], [73.0, 75.3, 77.7, 80.1, 82.5], [75.4, 78.0, 80.7, 83.3, 86.0], [77.9, 80.6, 83.3, 86.0, 88.7],
            [80.0, 82.7, 85.3, 88.0, 90.7], [84.0, 86.9, 89.8, 92.6, 95.5], [87.4, 90.5, 93.6, 96.7, 99.7], [90.5, 93.8, 97.2, 100.5, 103.8],
            [93.4, 96.9, 100.5, 104.0, 107.5], [96.0, 99.7, 103.4, 107.1, 110.8], [98.6, 102.4, 106.3, 110.1, 114.0]
        ],
        F: [
            [45.4, 47.3, 49.1, 51.0, 52.9], [49.8, 51.7, 53.7, 55.6, 57.6], [53.0, 55.0, 57.1, 59.1, 61.1], [55.6, 57.7, 59.8, 61.9, 64.0],
            [57.8, 59.9, 62.1, 64.3, 66.4], [59.6, 61.8, 64.0, 66.2, 68.5], [61.2, 63.5, 65.7, 68.0, 70.3], [65.0, 67.3, 69.6, 72.0, 74.3],
            [68.0, 70.5, 73.0, 75.4, 78.0], [71.0, 73.7, 76.3, 78.9, 81.7], [73.6, 76.4, 79.1, 81.9, 84.9], [76.0, 78.9, 81.7, 84.6, 87.7],
            [78.0, 81.0, 83.9, 86.9, 90.0], [82.0, 85.2, 88.4, 91.6, 94.9], [85.5, 88.9, 92.3, 95.7, 99.2], [88.7, 92.3, 95.9, 99.6, 103.3],
            [91.7, 95.5, 99.3, 103.1, 107.0], [94.5, 98.5, 102.5, 106.5, 110.6], [97.2, 101.3, 105.4, 109.5, 113.8]
        ],
        unit: 'cm', label: 'Estatura', decimals: 1
    },
    hc: {
        M: [
            [32.6, 33.4, 34.5, 35.6, 36.5], [35.1, 35.9, 37.0, 38.1, 39.1], [36.9, 37.7, 38.9, 40.0, 41.1], [38.3, 39.1, 40.3, 41.5, 42.6],
            [39.4, 40.2, 41.4, 42.6, 43.7], [40.3, 41.1, 42.3, 43.5, 44.7], [41.0, 41.9, 43.1, 44.3, 45.5], [42.6, 43.5, 44.7, 46.0, 47.2],
            [43.5, 44.4, 45.7, 47.0, 48.3], [44.1, 45.1, 46.4, 47.7, 49.0], [44.7, 45.6, 47.0, 48.3, 49.7], [45.1, 46.1, 47.4, 48.8, 50.2],
            [45.5, 46.4, 47.8, 49.2, 50.6], [46.0, 47.0, 48.3, 49.7, 51.1], [46.4, 47.4, 48.7, 50.1, 51.6], [46.7, 47.7, 49.0, 50.4, 51.9],
            [47.0, 48.0, 49.3, 50.7, 52.2], [47.2, 48.2, 49.5, 50.9, 52.4], [47.4, 48.4, 49.7, 51.1, 52.6]
        ],
        F: [
            [32.0, 32.9, 33.9, 35.0, 36.0], [34.3, 35.2, 36.2, 37.3, 38.4], [36.0, 36.9, 38.0, 39.1, 40.2], [37.4, 38.3, 39.4, 40.6, 41.7],
            [38.5, 39.4, 40.5, 41.7, 42.9], [39.4, 40.3, 41.4, 42.7, 43.9], [40.1, 41.0, 42.2, 43.5, 44.7], [41.7, 42.6, 43.8, 45.1, 46.4],
            [42.7, 43.6, 44.9, 46.2, 47.5], [43.4, 44.3, 45.6, 47.0, 48.3], [44.0, 44.9, 46.2, 47.6, 49.0], [44.5, 45.4, 46.7, 48.1, 49.5],
            [44.9, 45.8, 47.2, 48.6, 50.0], [45.4, 46.4, 47.7, 49.1, 50.6], [45.9, 46.8, 48.2, 49.6, 51.1], [46.2, 47.2, 48.5, 49.9, 51.4],
            [46.5, 47.4, 48.8, 50.2, 51.7], [46.7, 47.6, 49.0, 50.4, 51.9], [46.9, 47.8, 49.2, 50.6, 52.1]
        ],
        unit: 'cm', label: 'Perímetro Cefálico', decimals: 1
    },
    bmi: {
        M: [
            [11.2, 12.0, 13.4, 14.8, 16.0], [12.6, 13.4, 14.8, 16.1, 17.3], [13.4, 14.3, 15.7, 17.0, 18.2], [14.0, 15.0, 16.5, 18.0, 19.3],
            [14.3, 15.3, 16.8, 18.2, 19.5], [14.5, 15.4, 16.9, 18.3, 19.6], [14.5, 15.4, 16.9, 18.3, 19.6], [14.3, 15.2, 16.6, 18.0, 19.3],
            [14.1, 15.0, 16.4, 17.8, 19.1], [13.9, 14.8, 16.1, 17.6, 18.9], [13.7, 14.6, 15.9, 17.4, 18.8], [13.5, 14.4, 15.8, 17.3, 18.7],
            [13.4, 14.3, 15.7, 17.2, 18.7], [13.2, 14.0, 15.4, 17.0, 18.6], [13.0, 13.8, 15.2, 16.8, 18.5], [12.8, 13.6, 15.0, 16.7, 18.5],
            [12.7, 13.5, 14.9, 16.6, 18.5], [12.6, 13.4, 14.8, 16.6, 18.6], [12.5, 13.3, 14.7, 16.6, 18.8]
        ],
        F: [
            [10.9, 11.7, 13.0, 14.4, 15.6], [12.3, 13.2, 14.5, 15.9, 17.1], [13.1, 14.0, 15.4, 16.9, 18.1], [13.4, 14.4, 15.8, 17.3, 18.6],
            [13.7, 14.6, 16.0, 17.5, 18.8], [13.9, 14.8, 16.2, 17.7, 19.0], [13.9, 14.8, 16.2, 17.7, 19.0], [13.7, 14.6, 16.0, 17.5, 18.9],
            [13.6, 14.5, 15.9, 17.4, 18.8], [13.4, 14.3, 15.6, 17.1, 18.6], [13.2, 14.1, 15.4, 16.9, 18.4], [13.0, 13.9, 15.3, 16.8, 18.4],
            [12.9, 13.8, 15.2, 16.8, 18.5], [12.7, 13.6, 14.9, 16.6, 18.5], [12.6, 13.4, 14.8, 16.5, 18.5], [12.4, 13.2, 14.6, 16.4, 18.5],
            [12.3, 13.1, 14.6, 16.4, 18.6], [12.2, 13.0, 14.5, 16.5, 18.8], [12.1, 13.0, 14.5, 16.6, 19.1]
        ],
        unit: 'kg/m²', label: 'IMC', decimals: 1
    }
};

const PERCENT_VALUES = [3, 15, 50, 85, 97];

const TIPO_POR_METRIC = { weight: 'peso', height: 'estatura', hc: 'cefalico', bmi: 'imc' };

function mensagemErroPedi(err, padrao) {
    const msg = err.response?.data?.message;
    if (Array.isArray(msg)) return msg.join(' ');
    return msg || padrao;
}

const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
        confirmButton: "btn btn-success swal-button",
        cancelButton: "btn btn-danger swal-button",
        input: "form-control"
    },
    buttonsStyling: false
});

function estimatePercentile(metric, sex, age, value) {
    const series = DATA[metric][sex];
    let i = 0;
    while (i < AGES.length - 1 && AGES[i + 1] < age) i++;
    const iNext = Math.min(i + 1, AGES.length - 1);
    const a0 = AGES[i], a1 = AGES[iNext];
    const t = a1 === a0 ? 0 : (age - a0) / (a1 - a0);
    const row0 = series[i], row1 = series[iNext];
    const interp = row0.map((v, idx) => v + (row1[idx] - v) * t);

    if (value <= interp[0]) return '< P3';
    if (value >= interp[4]) return '> P97';
    for (let k = 0; k < interp.length - 1; k++) {
        if (value >= interp[k] && value <= interp[k + 1]) {
            const frac = (value - interp[k]) / (interp[k + 1] - interp[k]);
            const approx = Math.round(PERCENT_VALUES[k] + frac * (PERCENT_VALUES[k + 1] - PERCENT_VALUES[k]));
            return '≈ P' + approx;
        }
    }
    return '—';
}

$(function () {
    const root = document.getElementById('painelPediatrico');
    if (!root) {
        return;
    }

    const state = {
        metric: 'weight',
        sex: root.dataset.sexo === 'F' ? 'F' : 'M',
        points: { weight: [], height: [], hc: [], bmi: [] }
    };

    const idadeInicial = parseFloat(root.dataset.idadeMeses);

    let chart = null;
    let initialized = false;

    function buildDatasets() {
        const series = DATA[state.metric][state.sex];
        const p3 = series.map(r => r[0]);
        const p15 = series.map(r => r[1]);
        const p50 = series.map(r => r[2]);
        const p85 = series.map(r => r[3]);
        const p97 = series.map(r => r[4]);

        const patientPts = state.points[state.metric]
            .slice()
            .sort((a, b) => a.age - b.age)
            .map(p => ({ x: p.age, y: p.value }));

        return [
            { label: 'P97', data: p97, borderWidth: 0, pointRadius: 0, backgroundColor: 'rgba(215,230,222,0.9)', fill: '+1', order: 5 },
            { label: 'P85', data: p85, borderWidth: 0, pointRadius: 0, backgroundColor: 'rgba(182,210,195,0.95)', fill: '+1', order: 4 },
            { label: 'P50 (mediana)', data: p50, borderColor: '#1F4B4A', borderWidth: 2.5, pointRadius: 0, fill: false, tension: 0.3, order: 3 },
            { label: 'P15', data: p15, borderWidth: 0, pointRadius: 0, backgroundColor: 'rgba(182,210,195,0.95)', fill: '+1', order: 4 },
            { label: 'P3', data: p3, borderWidth: 0, pointRadius: 0, backgroundColor: 'rgba(215,230,222,0.9)', fill: false, order: 5 },
            {
                label: 'Paciente', data: patientPts, borderColor: '#E8674E', backgroundColor: '#E8674E',
                borderWidth: 2.5, pointRadius: 5, pointHoverRadius: 7, showLine: true, tension: 0, fill: false, order: 1, spanGaps: true
            }
        ];
    }

    function renderChart() {
        const meta = DATA[state.metric];
        const ctx = document.getElementById('growthChartPedi').getContext('2d');
        const datasets = buildDatasets();

        if (chart) {
            chart.destroy();
        }

        chart = new Chart(ctx, {
            type: 'line',
            data: { labels: AGES, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'nearest', axis: 'x', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        filter: (item) => item.dataset.label === 'Paciente' || item.dataset.label === 'P50 (mediana)',
                        callbacks: {
                            label: (item) => `${item.dataset.label}: ${item.parsed.y} ${meta.unit}`
                        }
                    }
                },
                scales: {
                    x: { type: 'linear', title: { display: true, text: 'Idade (meses)' }, min: 0, max: 60 },
                    y: { title: { display: true, text: `${meta.label} (${meta.unit})` } }
                }
            }
        });
    }

    function updateChannelReadout(pct) {
        const row = document.getElementById('channelReadoutRowPedi');
        const el = document.getElementById('channelReadoutPedi');
        if (!pct) {
            row.style.display = 'none';
            return;
        }
        row.style.display = '';
        el.textContent = 'Última medida no canal ' + pct;
    }

    function renderPointsTable() {
        const body = document.getElementById('pointsBodyPedi');
        const pts = state.points[state.metric].slice().sort((a, b) => a.age - b.age);
        const meta = DATA[state.metric];

        if (pts.length === 0) {
            body.innerHTML = '<tr><td colspan="4" class="text-muted" style="font-style: italic;">Nenhuma medida adicionada ainda.</td></tr>';
            updateChannelReadout(null);
            renderChart();
            return;
        }

        body.innerHTML = pts.map((p) => {
            const pct = estimatePercentile(state.metric, state.sex, p.age, p.value);
            return `<tr>
                <td>${p.age}</td>
                <td>${p.value.toFixed(meta.decimals)}</td>
                <td>${pct}</td>
                <td style="text-align: center;">
                    <a href="javascript:void(0);" style="color: #d33; text-decoration: none;" class="del-point-pedi" data-id="${p.id}">
                        <i class="icon-close"></i>
                    </a>
                </td>
            </tr>`;
        }).join('');

        body.querySelectorAll('.del-point-pedi').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                swalWithBootstrapButtons.fire({
                    title: 'Confirmação',
                    html: 'Deseja excluir essa medida?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#22BAA0',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'Não',
                    confirmButtonText: 'Sim'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        return;
                    }
                    axios.delete(`/rpclinica/json/painel-pediatrico/${id}`)
                        .then(() => {
                            state.points[state.metric] = state.points[state.metric].filter(p => String(p.id) !== String(id));
                            renderPointsTable();
                        })
                        .catch((err) => {
                            toastr['error'](mensagemErroPedi(err, 'Erro ao excluir medida'), 'Erro');
                        });
                });
            });
        });

        const last = pts[pts.length - 1];
        updateChannelReadout(estimatePercentile(state.metric, state.sex, last.age, last.value));
        renderChart();
    }

    function updateLabels() {
        const meta = DATA[state.metric];
        document.getElementById('panelTitlePedi').textContent = meta.label + ' por Idade';
        document.getElementById('valueLabelPedi').textContent = `${meta.label} (${meta.unit})`;
        document.getElementById('colValueLabelPedi').textContent = `${meta.label} (${meta.unit})`;
        document.getElementById('valueInputPedi').step = meta.decimals === 1 ? '0.1' : '0.01';
    }

    root.querySelectorAll('.metric-btn-pedi').forEach((btn) => {
        btn.addEventListener('click', () => {
            root.querySelectorAll('.metric-btn-pedi').forEach(b => b.classList.remove('active'));
            console.log('Metric changed to:', btn.dataset.metric);
            btn.classList.add('active');
            state.metric = btn.dataset.metric;
            updateLabels();
            renderPointsTable();
        });
    });

    root.querySelectorAll('.sex-btn-pedi').forEach((btn) => {
        if (btn.dataset.sex === state.sex) {
            btn.classList.add('active');
        }
        btn.addEventListener('click', () => {
            root.querySelectorAll('.sex-btn-pedi').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state.sex = btn.dataset.sex;
            renderPointsTable();
        });
    });

    document.getElementById('addBtnPedi').addEventListener('click', () => {
        const ageInput = document.getElementById('ageInputPedi');
        const valueInput = document.getElementById('valueInputPedi');
        const age = parseFloat(ageInput.value);
        const value = parseFloat(valueInput.value);

        if (Number.isNaN(age) || Number.isNaN(value) || age < 0 || age > 60) {
            ageInput.style.borderColor = (Number.isNaN(age) || age < 0 || age > 60) ? '#E8674E' : '';
            valueInput.style.borderColor = Number.isNaN(value) ? '#E8674E' : '';
            return;
        }
        ageInput.style.borderColor = '';
        valueInput.style.borderColor = '';

        axios.post('/rpclinica/json/painel-pediatrico', {
            cd_agendamento: idAgendamento,
            tipo: TIPO_POR_METRIC[state.metric],
            idade: age,
            valor: value,
        })
            .then((res) => {
                state.points[state.metric].push(res.data.ponto);
                ageInput.value = '';
                valueInput.value = '';
                renderPointsTable();
            })
            .catch((err) => {
                toastr['error'](mensagemErroPedi(err, 'Erro ao salvar medida'), 'Erro');
            });
    });

    function carregarPontos() {
        axios.get(`/rpclinica/json/painel-pediatrico/${idAgendamento}`)
            .then((res) => {
                state.points = res.data.points;
                renderPointsTable();
            })
            .catch((err) => {
                toastr['error'](mensagemErroPedi(err, 'Erro ao carregar medidas'), 'Erro');
            });
    }

    function init() {
        if (initialized) {
            if (chart) {
                chart.resize();
            }
            return;
        }
        initialized = true;
        if (!Number.isNaN(idadeInicial)) {
            document.getElementById('ageInputPedi').value = idadeInicial;
        }
        updateLabels();
        carregarPontos();
    }

    $('a[href="#tabPainelPediatrico"]').on('shown.bs.tab', init);

    if ($('#tabPainelPediatrico').hasClass('active')) {
        init();
    }
});
