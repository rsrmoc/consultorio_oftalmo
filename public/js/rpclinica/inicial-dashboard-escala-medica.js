/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!*******************************************************************!*\
  !*** ./resources/js/rpclinica/inicial-dashboard-escala-medica.js ***!
  \*******************************************************************/
Alpine.data('app', function () {
  return {
    panel: null,
    loadingPanel: false,
    data: data,
    dt: '',
    dt_extenso: '',
    nmProfissional: '',
    // Variáveis dos cards de escala
    escalaAberta: '0',
    escalaConfirmada: '0',
    escalaFinalizada: '0',
    repasseAberto: '0',
    repasseFechado: '0',
    repassePago: '0',
    topProfissionais: [],
    topLocalidades: [],
    init: function init() {
      if (msgWhast) {
        Swal.fire({
          title: "Atenção!",
          html: msgWhast,
          icon: "error",
          confirmButtonColor: '#22BAA0'
        });
      }

      this.getDataPanel();
    },
    getDataPanel: function getDataPanel() {
      var _this = this;

      this.loadingPanel = true;
      axios.get("/rpclinica/json/panel-dashboard-escala-medica/".concat(this.data)).then(function (res) {
        var _res$data$request, _res$data$request2, _res$data$request3, _res$data$escala, _res$data$escala2, _res$data$escala3, _res$data$repasse, _res$data$repasse2, _res$data$repasse3;

        _this.panel = res.data;
        _this.dt = ((_res$data$request = res.data.request) === null || _res$data$request === void 0 ? void 0 : _res$data$request.dt) || '';
        _this.dt_extenso = ((_res$data$request2 = res.data.request) === null || _res$data$request2 === void 0 ? void 0 : _res$data$request2.dt_extenso) || '';
        _this.nmProfissional = ((_res$data$request3 = res.data.request) === null || _res$data$request3 === void 0 ? void 0 : _res$data$request3.profissional) || ''; // Atualizar contadores dos cards

        _this.escalaAberta = ((_res$data$escala = res.data.escala) === null || _res$data$escala === void 0 ? void 0 : _res$data$escala.aberta) || '0';
        _this.escalaConfirmada = ((_res$data$escala2 = res.data.escala) === null || _res$data$escala2 === void 0 ? void 0 : _res$data$escala2.confirmada) || '0';
        _this.escalaFinalizada = ((_res$data$escala3 = res.data.escala) === null || _res$data$escala3 === void 0 ? void 0 : _res$data$escala3.finalizada) || '0';
        _this.repasseAberto = ((_res$data$repasse = res.data.repasse) === null || _res$data$repasse === void 0 ? void 0 : _res$data$repasse.aberto) || '0';
        _this.repasseFechado = ((_res$data$repasse2 = res.data.repasse) === null || _res$data$repasse2 === void 0 ? void 0 : _res$data$repasse2.fechado) || '0';
        _this.repassePago = ((_res$data$repasse3 = res.data.repasse) === null || _res$data$repasse3 === void 0 ? void 0 : _res$data$repasse3.pago) || '0';
        _this.topProfissionais = res.data.topProfissionais || [];
        _this.topLocalidades = res.data.topLocalidades || [];
        console.log('Dashboard Escala Médica:', res.data); // Renderizar gráficos de pizza

        _this.renderPieCharts(res.data);
      })["catch"](function (err) {
        console.error('Erro ao carregar dashboard:', err);
        toastr.error('Houve um erro ao obter os dados do painel', 'Erro');
      })["finally"](function () {
        _this.loadingPanel = false;
      });
    },
    renderPieCharts: function renderPieCharts(data) {
      var _data$escala, _data$escala2, _data$escala3, _data$repasse, _data$repasse2, _data$repasse3;

      // Gráfico de pizza - Escalas por Situação
      var dataEscala = [];

      if (parseInt((_data$escala = data.escala) === null || _data$escala === void 0 ? void 0 : _data$escala.aberta) > 0) {
        dataEscala.push({
          label: 'Aberta',
          data: parseInt(data.escala.aberta),
          color: '#7a6fbe'
        });
      }

      if (parseInt((_data$escala2 = data.escala) === null || _data$escala2 === void 0 ? void 0 : _data$escala2.confirmada) > 0) {
        dataEscala.push({
          label: 'Confirmada',
          data: parseInt(data.escala.confirmada),
          color: '#12AFCB'
        });
      }

      if (parseInt((_data$escala3 = data.escala) === null || _data$escala3 === void 0 ? void 0 : _data$escala3.finalizada) > 0) {
        dataEscala.push({
          label: 'Finalizada',
          data: parseInt(data.escala.finalizada),
          color: '#22BAA0'
        });
      } // Gráfico de pizza - Repasses por Situação


      var dataRepasse = [];

      if (parseInt((_data$repasse = data.repasse) === null || _data$repasse === void 0 ? void 0 : _data$repasse.aberto) > 0) {
        dataRepasse.push({
          label: 'Aberto',
          data: parseInt(data.repasse.aberto),
          color: '#f39c12'
        });
      }

      if (parseInt((_data$repasse2 = data.repasse) === null || _data$repasse2 === void 0 ? void 0 : _data$repasse2.fechado) > 0) {
        dataRepasse.push({
          label: 'Fechado',
          data: parseInt(data.repasse.fechado),
          color: '#f25656'
        });
      }

      if (parseInt((_data$repasse3 = data.repasse) === null || _data$repasse3 === void 0 ? void 0 : _data$repasse3.pago) > 0) {
        dataRepasse.push({
          label: 'Pago',
          data: parseInt(data.repasse.pago),
          color: '#009b88'
        });
      } // Opções comuns para os gráficos


      var pieOptions = {
        series: {
          pie: {
            show: true,
            radius: 1,
            label: {
              show: true,
              radius: 0.6,
              formatter: function formatter(label, series) {
                return '<div style="font-size:12px; text-align:center; padding:4px; color:white; font-weight:bold;">' + Math.round(series.percent) + '%</div>';
              },
              background: {
                opacity: 0.8
              }
            }
          }
        },
        legend: {
          show: true,
          labelBoxBorderColor: null,
          position: 'nw'
        },
        grid: {
          hoverable: true,
          clickable: true,
          borderWidth: 0
        }
      }; // Renderizar gráfico de escalas

      if (dataEscala.length > 0) {
        $.plot('#flotPieEscala', dataEscala, pieOptions); // Adicionar tooltip ao passar o mouse

        $('#flotPieEscala').bind('plothover', function (event, pos, item) {
          if (item) {
            var percent = parseFloat(item.series.percent).toFixed(2);
            $('#tooltip').remove();
            $('<div id="tooltip">' + item.series.label + ': ' + item.series.data[0][1] + ' (' + percent + '%)</div>').css({
              position: 'absolute',
              display: 'none',
              top: item.pageY + 10,
              left: item.pageX + 10,
              border: '1px solid #333',
              padding: '5px 10px',
              'background-color': '#fff',
              'border-radius': '4px',
              'box-shadow': '0 2px 4px rgba(0,0,0,0.2)',
              'z-index': 9999
            }).appendTo('body').fadeIn(200);
          } else {
            $('#tooltip').remove();
          }
        });
      } else {
        $('#flotPieEscala').html('<div style="text-align:center; padding-top:130px; color:#999;">Sem dados para exibir</div>');
      } // Renderizar gráfico de repasses


      if (dataRepasse.length > 0) {
        $.plot('#flotPieRepasse', dataRepasse, pieOptions); // Adicionar tooltip ao passar o mouse

        $('#flotPieRepasse').bind('plothover', function (event, pos, item) {
          if (item) {
            var percent = parseFloat(item.series.percent).toFixed(2);
            $('#tooltip').remove();
            $('<div id="tooltip">' + item.series.label + ': ' + item.series.data[0][1] + ' (' + percent + '%)</div>').css({
              position: 'absolute',
              display: 'none',
              top: item.pageY + 10,
              left: item.pageX + 10,
              border: '1px solid #333',
              padding: '5px 10px',
              'background-color': '#fff',
              'border-radius': '4px',
              'box-shadow': '0 2px 4px rgba(0,0,0,0.2)',
              'z-index': 9999
            }).appendTo('body').fadeIn(200);
          } else {
            $('#tooltip').remove();
          }
        });
      } else {
        $('#flotPieRepasse').html('<div style="text-align:center; padding-top:130px; color:#999;">Sem dados para exibir</div>');
      } // Gráfico de pizza - Escalas por Localidade


      var dataLocalidade = [];
      var cores = ['#7a6fbe', '#12AFCB', '#22BAA0', '#f39c12', '#f25656', '#009b88', '#4e5e6f', '#D6464B', '#3498db', '#e74c3c', '#9b59b6', '#1abc9c', '#f1c40f', '#e67e22', '#34495e', '#95a5a6', '#16a085', '#c0392b', '#8e44ad', '#2980b9'];

      if (data.localidades && data.localidades.length > 0) {
        data.localidades.forEach(function (item, index) {
          dataLocalidade.push({
            label: item.nm_localidade,
            data: parseInt(item.total),
            color: cores[index % cores.length]
          });
        });
      } // Renderizar gráfico de localidades


      if (dataLocalidade.length > 0) {
        $.plot('#flotPieLocalidade', dataLocalidade, pieOptions); // Adicionar tooltip ao passar o mouse

        $('#flotPieLocalidade').bind('plothover', function (event, pos, item) {
          if (item) {
            var percent = parseFloat(item.series.percent).toFixed(2);
            $('#tooltip').remove();
            $('<div id="tooltip">' + item.series.label + ': ' + item.series.data[0][1] + ' (' + percent + '%)</div>').css({
              position: 'absolute',
              display: 'none',
              top: item.pageY + 10,
              left: item.pageX + 10,
              border: '1px solid #333',
              padding: '5px 10px',
              'background-color': '#fff',
              'border-radius': '4px',
              'box-shadow': '0 2px 4px rgba(0,0,0,0.2)',
              'z-index': 9999
            }).appendTo('body').fadeIn(200);
          } else {
            $('#tooltip').remove();
          }
        });
      } else {
        $('#flotPieLocalidade').html('<div style="text-align:center; padding-top:130px; color:#999;">Sem dados para exibir</div>');
      } // Gráfico de pizza - Repasses por Profissional


      var dataRepasseProf = [];

      if (data.repasseProfissionais && data.repasseProfissionais.length > 0) {
        data.repasseProfissionais.forEach(function (item, index) {
          dataRepasseProf.push({
            label: item.label,
            data: parseFloat(item.value),
            color: cores[index % cores.length]
          });
        });
      } // Renderizar gráfico de repasses por profissional


      if (dataRepasseProf.length > 0) {
        $.plot('#flotPieRepasseProfissional', dataRepasseProf, pieOptions); // Adicionar tooltip ao passar o mouse

        $('#flotPieRepasseProfissional').bind('plothover', function (event, pos, item) {
          if (item) {
            var percent = parseFloat(item.series.percent).toFixed(2);
            var valor = 'R$ ' + parseFloat(item.series.data[0][1]).toLocaleString('pt-BR', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            $('#tooltip').remove();
            $('<div id="tooltip">' + item.series.label + ': ' + valor + ' (' + percent + '%)</div>').css({
              position: 'absolute',
              display: 'none',
              top: item.pageY + 10,
              left: item.pageX + 10,
              border: '1px solid #333',
              padding: '5px 10px',
              'background-color': '#fff',
              'border-radius': '4px',
              'box-shadow': '0 2px 4px rgba(0,0,0,0.2)',
              'z-index': 9999
            }).appendTo('body').fadeIn(200);
          } else {
            $('#tooltip').remove();
          }
        });
      } else {
        $('#flotPieRepasseProfissional').html('<div style="text-align:center; padding-top:130px; color:#999;"><i class="fa fa-folder-open-o" style="font-size: 48px; display: block; margin-bottom: 10px;"></i>Sem dados para exibir</div>');
      } // Gráfico de pizza - Repasses por Localidade


      var dataRepasseLoc = [];

      if (data.repasseLocalidades && data.repasseLocalidades.length > 0) {
        data.repasseLocalidades.forEach(function (item, index) {
          dataRepasseLoc.push({
            label: item.label,
            data: parseFloat(item.value),
            color: cores[index % cores.length]
          });
        });
      } // Renderizar gráfico de repasses por localidade


      if (dataRepasseLoc.length > 0) {
        $.plot('#flotPieRepasseLocalidade', dataRepasseLoc, pieOptions); // Adicionar tooltip ao passar o mouse

        $('#flotPieRepasseLocalidade').bind('plothover', function (event, pos, item) {
          if (item) {
            var percent = parseFloat(item.series.percent).toFixed(2);
            var valor = 'R$ ' + parseFloat(item.series.data[0][1]).toLocaleString('pt-BR', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
            $('#tooltip').remove();
            $('<div id="tooltip">' + item.series.label + ': ' + valor + ' (' + percent + '%)</div>').css({
              position: 'absolute',
              display: 'none',
              top: item.pageY + 10,
              left: item.pageX + 10,
              border: '1px solid #333',
              padding: '5px 10px',
              'background-color': '#fff',
              'border-radius': '4px',
              'box-shadow': '0 2px 4px rgba(0,0,0,0.2)',
              'z-index': 9999
            }).appendTo('body').fadeIn(200);
          } else {
            $('#tooltip').remove();
          }
        });
      } else {
        $('#flotPieRepasseLocalidade').html('<div style="text-align:center; padding-top:130px; color:#999;"><i class="fa fa-folder-open-o" style="font-size: 48px; display: block; margin-bottom: 10px;"></i>Sem dados para exibir</div>');
      }
    }
  };
});
/******/ })()
;