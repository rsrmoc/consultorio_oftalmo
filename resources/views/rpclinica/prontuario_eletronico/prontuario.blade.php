@extends('rpclinica.layout.layout')

@section('content')
    <link href="{{ asset('assets/plugins/checkoutconcepts/css/checkout-cornerflat.css') }}" rel="stylesheet" type="text/css" />

    <style>
        .input-group-addon {
            border-radius: 0 !important;
            background: #eef5f5;
            border-color: #dce1e4;
            font-weight: 600;
        }

        .form-control[disabled],
        .form-control[readonly],
        fieldset[disabled] .form-control {
            background-color: #eef5f5;
            opacity: 1;
        }

        .prontuario-header {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .prontuario-header-paciente {
            display: flex;
            align-items: center;
        }

        .prontuario-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #f1f1f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #888;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .prontuario-header-paciente h4 {
            margin: 0;
            font-weight: 600;
        }

        .prontuario-header-paciente small {
            color: #888;
        }

        .prontuario-chat {
            margin-left: 15px;
            color: #888;
            font-size: 16px;
        }

        .prontuario-timer {
            background: #f1f1f1;
            color: #555;
            font-weight: 600;
            padding: 6px 10px;
            margin-right: 10px;
        }

        .prontuario-sidebar .panel-body {
            padding-top: 12px;
            flex: 1;
            height: 100%;
            overflow-y: auto;
        }

        .prontuario-sidebar {
            position: fixed;
            top: calc(60px + var(--prontuario-title-h, 125px));
            left: 65px;
            z-index: 400;
            overflow: hidden;
            height: calc(100vh - 60px - var(--prontuario-title-h, 125px));
            display: flex;
            flex-direction: column;
        }

        .prontuario-historico {
            position: fixed;
            top: calc(60px + var(--prontuario-title-h, 125px));
            right: 0;
            z-index: 400;
            overflow: hidden;
            height: calc(100vh - 60px - var(--prontuario-title-h, 125px));
            display: flex;
            flex-direction: column;
        }

        .prontuario-historico .panel-body {
            flex: 1;
            height: 100%;
            overflow-y: auto;
        }

        /* ---------- Histórico de atendimentos (coluna da direita) ---------- */
        .prontuario-historico .historico-vazio {
            font-style: italic;
            margin: 0;
        }

        .prontuario-historico .historico-item {
            position: relative;
            background: #fbfbfb;
            border: 1px solid #eee;
            border-left: 3px solid #dbf5f3;
            border-radius: 6px;
            padding: 4px 26px 4px 8px;
            margin-bottom: 5px;
            line-height: 1.25;
        }

        .prontuario-historico .historico-abrir {
            position: absolute;
            top: 4px;
            right: 8px;
            color: #009688;
            font-size: 13px;
        }

        .prontuario-historico .historico-abrir:hover {
            color: #00796b;
        }

        .prontuario-historico .historico-data {
            font-weight: 600;
            color: #111827;
        }

        .prontuario-historico .historico-codigo,
        .prontuario-historico .historico-profissional {
            font-size: 12px;
            color: #6b7280;
            word-break: break-word;
        }

        /* Nome longo: corta com "..." em vez de quebrar a linha (nome completo no title) */
        .prontuario-historico .historico-profissional {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            word-break: normal;
        }

        .prontuario-historico .historico-situacao {
            display: inline-block;
            margin-top: 0;
            font-size: 11px;
            font-weight: 600;
        }

        /* Cabeçalho compacto numa linha (o tema fixa .modal-header em 55px com overflow hidden) */
        .modal-historico-atendimento .modal-header {
            height: auto;
            min-height: 0;
            overflow: visible;
            padding: 12px 20px 10px 20px;
            border-bottom: 1px solid #eee !important;
        }

        .modal-historico-atendimento .modal-header .close {
            margin-top: 0;
        }

        .modal-historico-atendimento .modal-title {
            font-size: 15px;
            line-height: 1.2;
            padding-right: 20px;
        }

        .modal-historico-atendimento .historico-atendimento-info {
            display: block;
            margin-top: 0;
            line-height: 1.2;
            font-size: 13px;
            font-weight: normal;
            color: #6b7280;
        }

        .modal-historico-atendimento .modal-header+.modal-body {
            padding-top: 12px;
        }

        .modal-historico-atendimento .modal-body {
            max-height: calc(100vh - 220px);
            overflow-y: auto;
        }

        .modal-historico-atendimento .historico-atendimento-grupo {
            margin: 18px 0 10px;
            padding-bottom: 6px;
            border-bottom: 2px solid #dbf5f3;
            color: #009688;
            font-size: 15px;
            font-weight: 600;
        }

        .modal-historico-atendimento .historico-atendimento-grupo:first-child {
            margin-top: 0;
        }

        .modal-historico-atendimento .historico-atendimento-bloco {
            margin-bottom: 14px;
        }

        .modal-historico-atendimento .historico-atendimento-titulo {
            font-weight: 600;
            color: #111827;
            margin-bottom: 6px;
        }

        .modal-historico-atendimento .historico-atendimento-titulo {
            position: relative;
            padding-right: 30px;
        }

        .modal-historico-atendimento .historico-atendimento-imprimir {
            position: absolute;
            top: 0;
            right: 4px;
            color: #009688;
            font-size: 14px;
        }

        .modal-historico-atendimento .historico-atendimento-imprimir:hover {
            color: #00796b;
        }

        .modal-historico-atendimento .historico-atendimento-corpo .table {
            margin-bottom: 0;
        }

        .prontuario-conteudo {
            position: fixed;
            top: calc(60px + var(--prontuario-title-h, 125px));
            z-index: 300;
            max-height: calc(100vh - 60px - var(--prontuario-title-h, 125px));
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 3px;
            scrollbar-width: none;
        }

        .prontuario-conteudo .panel {
            margin-left: 10px;
        }

        .prontuario-conteudo::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        .prontuario-nav {
            list-style: none;
            margin: 15px 0 0;
            padding: 0;
            max-height: calc(100vh - 180px - var(--prontuario-title-h, 125px));
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
        }

        .prontuario-nav::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        .prontuario-nav-group {
            margin-bottom: 10px;
        }

        .prontuario-nav-group-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 4px;
            cursor: pointer;
        }

        .prontuario-nav-group-title .badge {
            background: #f1f1f1;
            color: #555;
            font-weight: 400;
            margin-left: 4px;
        }

        .prontuario-nav-group>ul {
            list-style: none;
            margin: 0;
            padding: 0;
            max-height: 2000px;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .prontuario-nav-group.collapsed>ul {
            max-height: 0;
        }

        .prontuario-nav-group-caret {
            transition: transform 0.2s ease;
        }

        .prontuario-nav-group.collapsed .prontuario-nav-group-caret {
            transform: rotate(-90deg);
        }

        .prontuario-nav-group-visibility {
            cursor: pointer;
            margin-right: 6px;
        }

        /* Grupo escondido pelo olho fica com o nome esmaecido no menu */
        .prontuario-nav-group.oculto .prontuario-nav-group-title>span:first-child {
            opacity: .45;
        }

        /* Item com o bloco escondido: ícone fa-plus em cinza (trocado no script); clicar mostra o bloco de novo */
        .prontuario-nav-group>ul>li.done.oculto i {
            color: #b2b2b2;
        }

        .prontuario-nav-group>ul>li {
            padding: 6px 8px 6px 4px;
            font-size: 13px;
            color: #555;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .prontuario-nav-group>ul>li:hover {
            background: #f7f7f7;
        }

        .prontuario-nav-group>ul>li i {
            width: 18px;
            flex-shrink: 0;
            font-size: 11px;
        }

        .prontuario-nav-label {
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            min-width: 0;
        }

        .prontuario-nav-group>ul>li.done i {
            color: #22baa0;
        }

        /* Item fora do perfil (fa-plus): mesmo cinza dos itens escondidos */
        .prontuario-nav-group>ul>li.done i.fa-plus {
            color: #b2b2b2;
        }

        .prontuario-nav-group>ul>li.active {
            background: #eaf8f5;
            color: #1b9c87;
            font-weight: 600;
        }

        .prontuario-tabs {
            margin-bottom: 15px;
        }

        .prontuario-tabs .btn+.btn {
            margin-left: 6px;
        }

        .prontuario-section-title {
            margin: 25px 0 15px;
            font-weight: 600;
            color: #555;
        }

        .prontuario-chip-group .btn {
            border-radius: 20px;
            margin: 0 6px 6px 0;
        }

        .prontuario-chip-group .btn.active {
            background: #eaf8f5;
            border-color: #22baa0;
            color: #1b9c87;
        }

        .prontuario-antecedente-dropdown {
            position: absolute;
            z-index: 50;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 220px;
            overflow-y: auto;
            margin: 2px 0 0;
            padding: 4px 0;
            list-style: none;
            background: #fff;
            border: 1px solid #e2e2e2;
            border-radius: 4px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .prontuario-antecedente-dropdown li {
            padding: 8px 12px;
            font-size: 13px;
            cursor: pointer;
        }

        .prontuario-antecedente-dropdown li:hover {
            background: #f5f5f5;
        }

        .prontuario-antecedente-add {
            color: #1b9c87;
            font-weight: 600;
        }

        .prontuario-antecedente-add:hover {
            background: #eaf8f5 !important;
        }

        .prontuario-acuidade-wrapper {
            position: relative;
        }

        .prontuario-acuidade-dropdown {
            position: absolute;
            z-index: 50;
            top: 100%;
            left: 0;
            right: 0;
            margin: 2px 0 0;
            padding: 10px 12px;
            background: #fff;
            border: 1px solid #e2e2e2;
            border-radius: 4px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .prontuario-acuidade-linha {
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }

        .prontuario-acuidade-linha+.prontuario-acuidade-linha {
            margin-top: 6px;
        }

        .prontuario-acuidade-opcao {
            flex: 1;
            text-align: center;
            padding: 6px 4px;
            font-size: 13px;
            color: #4a4a4a;
            cursor: pointer;
            border-radius: 4px;
            white-space: nowrap;
        }

        .prontuario-acuidade-opcao:hover {
            background: #eaf8f5;
            color: #1b9c87;
        }

        .prontuario-acuidade-opcao.selecionado {
            background: #1b9c87;
            color: #fff;
        }

        .prontuario-refracao-dropdown {
            width: 260px;
            right: auto;
        }

        .prontuario-dropdown-direita {
            left: auto;
            right: 0;
        }

        .prontuario-eixo-dropdown {
            width: 300px;
        }

        .prontuario-av-dropdown {
            width: 300px;
        }

        .prontuario-switch-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 400;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .prontuario-switch {
            all: unset;
            display: inline-flex;
            align-items: center;
            width: 36px;
            height: 16px;
            flex-shrink: 0;
            border-radius: 9999px;
            background: #d9d9e3;
            position: relative;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .prontuario-switch[aria-checked="true"] {
            background: #22BAA0;
        }

        .prontuario-switch-thumb {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
            transition: transform 0.15s ease;
        }

        .prontuario-switch[aria-checked="true"] .prontuario-switch-thumb {
            transform: translateX(20px);
        }

        .prontuario-av-dropdown .prontuario-acuidade-linha {
            gap: 2px;
        }

        .prontuario-av-dropdown .prontuario-acuidade-opcao {
            font-size: 11px;
            padding: 6px 2px;
        }

        .prontuario-refracao-topo {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .prontuario-refracao-botoes {
            display: flex;
            gap: 4px;
        }

        .prontuario-refracao-botoes .btn.active {
            background: #1b9c87;
            color: #fff;
            border-color: #1b9c87;
        }

        .prontuario-refracao-dica {
            font-size: 11px;
            color: #9a9a9a;
            white-space: nowrap;
        }

        .prontuario-chip-list {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 0;
            margin: 0 0 15px;
        }

        .prontuario-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 100%;
            padding: 4px 6px 4px 12px;
            border-radius: 999px;
            background-color: #f3f9f8;
            border: 1px solid #b7e4d8;
            color: #1b9c87;
            font-size: 13px;
            font-weight: 500;
        }

        .prontuario-chip-situacao {
            color: #7e837e;
        }

        .prontuario-chip-remove {
            display: grid;
            place-items: center;
            width: 20px;
            height: 20px;
            padding: 0;
            border: none;
            background: transparent;
            border-radius: 50%;
            color: #1b9c87;
            cursor: pointer;
            flex-shrink: 0;
        }

        .prontuario-chip-remove:hover {
            background-color: rgba(27, 156, 135, 0.15);
        }

        .prontuario-chip-remove svg {
            width: 14px;
            height: 14px;
        }

        .prontuario-chip-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: none;
            border-radius: 999px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .prontuario-chip-status svg {
            width: 12px;
            height: 12px;
        }

        .prontuario-chip-status.em-uso {
            background-color: rgba(34, 186, 160, 0.15);
            color: #1b9c87;
        }

        .prontuario-chip-status.cessado {
            background-color: rgba(0, 0, 0, 0.06);
            color: #9a9a9a;
        }

        .prontuario-scroll-target {
            scroll-margin-top: 80px;
        }

        .prontuario-bloco-ativo {
            border: 1px solid #22baa0;
            --tw-shadow: 0 0 10px 2px rgb(0 0 0 / .2);
            --tw-shadow-colored: 0 0 10px 2px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
        }

        .panel-white {
            --tw-shadow: 0 0 10px 2px rgb(0 0 0 / .2);
            --tw-shadow-colored: 0 0 10px 2px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);

        }

        html,
        body {
            overflow: hidden;
        }

        .prontuario-page-title {
            position: fixed;
            top: 60px;
            left: 65px;
            right: 0;
            z-index: 500;
            margin: 0;
            /* espaço dos 3 botões do lado direito (Status, Imprimir, Finalizar: 84px cada) */
            padding-right: 272px;
        }

        .checkout {
            position: fixed;
            top: 60px;
            right: 0;
            z-index: 600;
        }

        .checkout .checkout__text {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        .checkout .glyphicon-check {
            font-size: 2.5em !important;
        }

        .prontuario-checkout-btn {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 84px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-left: 1px solid #e2e2e2;
            background-color: transparent;
            transition: background-color 0.2s ease;
        }

        .prontuario-checkout-btn:hover {
            background-color: rgba(0, 0, 0, 0.03);
        }

        /* ---------- Modal "Impressão de documentos" ---------- */
        .modal-impressao-documentos {
            width: 500px;
            max-width: calc(100% - 20px);
        }



        .modal-impressao-documentos .modal-header {
            text-align: center;
            border-bottom: 0;
            padding: 22px 25px 4px 25px;
        }

        .modal-impressao-documentos .modal-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .modal-impressao-documentos .impressao-subtitulo {
            margin: 4px 0 0 0;
            color: #6b7280;
            font-size: 14px;
        }

        .modal-impressao-documentos .modal-body {
            padding: 14px 25px 0 25px;
        }

        .modal-impressao-documentos .impressao-aviso {
            background: #f1f3f5;

            padding: 12px 16px;
            color: #4b5563;
            font-size: 13px;
            line-height: 1.45;
            margin-bottom: 16px;
        }

        .modal-impressao-documentos .impressao-aviso b {
            color: #374151;
        }

        .modal-impressao-documentos .impressao-tabela {
            width: 100%;
            border-collapse: collapse;
        }

        .modal-impressao-documentos .impressao-tabela th {
            font-weight: normal;
            color: #4b5563;
            font-size: 13px;
            padding: 6px 0 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-impressao-documentos .impressao-tabela td {
            color: #374151;
            font-size: 13px;
            padding: 9px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-impressao-documentos .impressao-tabela label {
            font-weight: normal;
            margin: 0;
            cursor: pointer;
        }

        .modal-impressao-documentos .impressao-coluna-check {
            width: 80px;
            text-align: center;
        }

        /* Visual do checkbox: classe global .prontuario-checkbox; aqui só centraliza na coluna */
        .modal-impressao-documentos .impressao-coluna-check input[type=checkbox].prontuario-checkbox {
            margin: 0;
        }

        .modal-impressao-documentos .modal-footer {
            border-top: 0;
            padding: 18px 25px 20px 25px;
        }

        .modal-impressao-documentos .impressao-botao {
            background: #1d4ed8;
            border-color: #1d4ed8;
            border-radius: 6px;
            font-weight: 600;
            padding: 8px 16px;
        }

        .modal-impressao-documentos .impressao-botao:hover,
        .modal-impressao-documentos .impressao-botao:focus {
            background: #1e40af;
            border-color: #1e40af;
        }

        /* Modal "Trocar o tipo de consulta?" (troca de perfil no select da barra lateral) */
        .modal-trocar-perfil {
            width: 455px;
            max-width: calc(100% - 20px);
        }



        /* ---------- Modal "Finalizar depois" ---------- */
        .modal-finalizar-depois {
            width: 420px;
            max-width: calc(100% - 20px);
        }

        .modal-finalizar-depois .modal-header {
            height: auto;
            text-align: center;
            padding: 20px 25px 4px 25px;
        }

        .modal-finalizar-depois .modal-title {
            font-size: 16px;
            color: #111827;
        }

        .modal-finalizar-depois .finalizar-depois-subtitulo {
            margin: 4px 0 0;
            color: #4b5563;
            font-size: 13px;
        }

        .modal-finalizar-depois .modal-header+.modal-body {
            padding: 16px 25px 6px 25px;
        }

        .modal-finalizar-depois .finalizar-depois-opcao {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 6px;
            font-weight: normal;
            font-size: 13px;
            color: #111827;
            cursor: pointer;
        }

        .modal-finalizar-depois .finalizar-depois-opcao input {
            width: 16px;
            height: 16px;
            margin: 0;
            cursor: pointer;
        }

        /* Botões centralizados */
        .modal-finalizar-depois .modal-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 25px 20px 25px;
            border-top: 0;
        }

        /* clearfix do Bootstrap viraria item do flex e desalinharia os botões */
        .modal-finalizar-depois .modal-footer:before,
        .modal-finalizar-depois .modal-footer:after {
            display: none;
        }

        /* Confirmar (esquerda) e Cancelar consulta (direita) com a mesma largura */
        .modal-finalizar-depois .modal-footer .btn {
            width: 150px;
            margin: 0;
            height: 26px;
            padding: 0 10px;
            font-size: 13px;
            line-height: 24px;
        }

        .modal-trocar-perfil .modal-header {
            text-align: center;
            border-bottom: 0;
            padding: 22px 25px 4px 25px;
        }

        .modal-trocar-perfil .modal-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .modal-trocar-perfil .modal-body {
            padding: 4px 25px 0 25px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.45;
        }

        .modal-trocar-perfil .modal-footer {
            border-top: 0;
            padding: 20px 25px 20px 25px;
        }

        .modal-trocar-perfil .trocar-perfil-cancelar {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            color: #111827;
            padding: 8px 16px;
        }

        .modal-trocar-perfil .trocar-perfil-cancelar:hover,
        .modal-trocar-perfil .trocar-perfil-cancelar:focus {
            background: #f9fafb;
        }

        .modal-trocar-perfil .trocar-perfil-confirmar {
            background: #1d4ed8;
            border-color: #1d4ed8;
            border-radius: 6px;
            color: #fff;
            font-weight: 600;
            padding: 8px 16px;
            margin-left: 8px;
        }

        .modal-trocar-perfil .trocar-perfil-confirmar:hover,
        .modal-trocar-perfil .trocar-perfil-confirmar:focus {
            background: #1e40af;
            border-color: #1e40af;
            color: #fff;
        }

        /* Botões do topo, da direita para a esquerda: Finalizar, Imprimir, Status */
        .prontuario-print-btn {
            right: 84px;
        }

        .prontuario-status-btn {
            right: 168px;
        }

        .prontuario-checkout-icon {
            display: block;
            width: 20px;
            height: 20px;
        }

        .prontuario-checkout-icon path {
            fill: #8c8c8c;
        }

        #prontuarioEletronico {
            margin-top: var(--prontuario-title-h, 125px);
            height: calc(100vh - 60px - var(--prontuario-title-h, 125px));
            overflow: hidden;
            position: relative;
        }

        .prontuario-loading-overlay {
            position: fixed;
            top: calc(60px + var(--prontuario-title-h, 125px));
            left: 65px;
            right: 0;
            bottom: 0;
            z-index: 700;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #fff;
        }

        .prontuario-loading-overlay i {
            font-size: 2.5em;
            color: #22baa0;
        }

        .prontuario-loading-overlay span {
            margin-top: 10px;
            color: #8c8c8c;
            font-size: 13px;
        }

        .panel .panel-heading+.panel-body {
            padding: 0 10px 10px;
        }

        /* Checkbox padrão do prontuário: verde #22BAA0 com check branco.
               Usar com class="switchery prontuario-checkbox" ("switchery" evita o plugin Uniform do tema). */
        input[type=checkbox].prontuario-checkbox {
            -webkit-appearance: none;
            appearance: none;
            position: relative;
            display: inline-block;
            margin: 0 4px 0 0;
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            vertical-align: middle;
            cursor: pointer;
            border: 1px solid #bbb;
            border-radius: 3px;
            background: #fff;
        }

        input[type=checkbox].prontuario-checkbox:checked {
            background: #22BAA0;
            border-color: #22BAA0;
        }

        input[type=checkbox].prontuario-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 4px;
            top: 1px;
            width: 6px;
            height: 10px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        input[type=checkbox].prontuario-checkbox:focus-visible {
            outline: 2px solid rgba(34, 186, 160, .4);
            outline-offset: 2px;
        }

        input[type=checkbox].prontuario-checkbox:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .summernote-prontuario+.note-editor .note-editable,
        .summernote-prontuario+.note-editor .note-editable * {
            font-family: 'Open Sans', sans-serif !important;
        }

        .summernote-prontuario+.note-editor .note-editable {
            line-height: 1.2;
        }

        a:focus,
        a:hover {
            text-decoration: none;
            outline: none;
            color: inherit;
        }
        .checkout__summary tbody td {
            padding: 0.10em 0;
            font-weight: 700;
            font-size: 1em;
        }
    </style>

    <div x-data="appProntuario({{ $agendamento }})">

        <div class="checkout">
            <a class="checkout__button" href="#">
                <span class="checkout__text">
                    <span class="glyphicon glyphicon-check" aria-hidden="true"
                        style="font-size: 2.5em; color: #acb3b7;"></span>
                </span>
            </a>
            <div class="checkout__order">
                <div class="checkout__order-inner">
                    <table class="checkout__summary">

                        <tbody>
                            <tr>
                                <td colspan="2" style="text-align: -webkit-left;"> &nbsp;</td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: -webkit-left;"> <span>Prontuário:</span>  <b x-html="dadosAgendamento.paciente.cd_paciente"></b> </td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: -webkit-left;"> <span>Paciente:</span> <b x-html="dadosAgendamento.paciente.nm_paciente"></b></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: -webkit-left;"> <span>Atendimento:</span> <b x-html="dadosAgendamento.cd_agendamento ?? ''"></b></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: -webkit-left;"> <span>Profissional:</span> <b x-html="dadosAgendamento.profissional.nm_profissional ?? ''"></b></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align: -webkit-left;"> <span>Data Atend.:</span> <b x-text="formatarData(dadosAgendamento.dt_agenda)"></b></td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- <a href="javascript:void(0);" class="btn btn-default checkout__cancel"><i class="fa fa-print"></i>
                        Imprimir</a> --}}
                    <a href="javascript:void(0);" x-on:click="finalizarConsulta" class="btn btn-success"><i class="fa fa-check"></i> Finalizar</a>
                    <a href="javascript:void(0);" x-on:click="abrirFinalizarDepois()" class="btn btn-default"><i class="fa fa-clock-o"></i> Finalizar depois</a>
                    <a href="javascript:void(0);" class="checkout__close checkout__cancel"><i
                            class="icon fa fa-times"></i>Close</a>
                </div>
            </div>
        </div>

        <div class="page-title prontuario-page-title">
            <h3 x-html="dadosAgendamento.paciente.nm_paciente"></h3>
            <div class="page-breadcrumb">
                <ol class="breadcrumb">
                    <li><a href="#"
                            x-text="(dadosAgendamento.paciente.idade_paciente ?? '') + ' ' + '·' + ' ' + (dadosAgendamento.paciente.sexo === 'H' ? 'Masculino' : (dadosAgendamento.paciente.sexo === 'M' ? 'Feminino' : '')) + ' ' + '·' + ' Prontuário: ' + (dadosAgendamento.paciente.cd_paciente ?? '')"></a>
                    </li>
                </ol>
            </div>



            <a class="prontuario-checkout-btn prontuario-status-btn" href="#" title="Status"
                style="border-left: none;">
                <template x-if="loading === 'neutro'">
                    <span class="glyphicon glyphicon-ok" aria-hidden="true"
                        style="font-size: 2.5em; color: #acb3b7;"></span>
                </template>
                <template x-if="loading === 'salvando'">
                    <i class="fa fa-circle-o-notch fa-spin"
                        style="--fa-animation-duration: 3s; font-size: 2.5em; color: #22baa0; "></i>
                </template>
                <template x-if="loading === 'salvo'">
                    <span class="glyphicon glyphicon-ok" aria-hidden="true"
                        style="font-size: 2.5em; color: #22baa0;"></span>
                </template>
                <template x-if="loading === 'erro'">
                    <span class="glyphicon glyphicon-ok" aria-hidden="true"
                        style="font-size: 2.5em; color: #f57878;"></span>
                </template>
            </a>

            <a class="prontuario-checkout-btn prontuario-print-btn" href="javascript:void(0);" title="Imprimir Documentos"
                data-toggle="modal" data-target="#modal-imprimir-documentos" x-on:click="abrirModalImpressao()">
                <span class="glyphicon glyphicon-print" aria-hidden="true" style="font-size: 2.5em; color: #acb3b7;"></span>
            </a>


            <a class="prontuario-checkout-btn" href="#" title="Finalizar atendimento">
                <span class="glyphicon glyphicon-check" aria-hidden="true" style="font-size: 2.5em; color: #acb3b7;"></span>
            </a>

        </div>
        <div id="prontuarioEletronico">

            <div class="prontuario-loading-overlay" x-show="carregandoPagina" style="display: none;">
                <i class="fa fa-circle-o-notch fa-spin" aria-hidden="true"></i>

            </div>

            {{-- Cabeçalho do paciente --}}

            <div class="row">

                {{-- Sidebar --}}
                <div class="col-md-2 col-sm-3 prontuario-sidebar-col">
                    <div class="panel panel-white prontuario-sidebar">
                        <div class="panel-heading">
                            <h3 class="panel-title">Consulta</h3>
                        </div>
                        <div class="panel-body">
                            {{-- perfilSelecionado: carregar() preenche com o perfil sn_padrao = 'S'.
                                 Trocar pede confirmação (modal-trocar-perfil) antes de atualizar os blocos do menu --}}
                            <select class="form-control" style="width: 100%;" x-model="perfilSelecionado"
                                x-on:change="pedirTrocaPerfil()">
                                <template x-for="perfil in (tabelas.perfilPersonalizado.length ? tabelas.perfilPersonalizado : [{ cd_pronturario_perfil: '', nm_perfil: 'Personalizada' }])"
                                    :key="perfil.cd_pronturario_perfil">
                                    <option :value="perfil.cd_pronturario_perfil" x-text="perfil.nm_perfil"></option>
                                </template>
                            </select>


                            <ul class="prontuario-nav">

                                <template x-for="item in menu_prontuario">
                                    <li class="prontuario-nav-group">
                                        <div class="prontuario-nav-group-title">
                                            <span x-html="item.menu"> </span>
                                            <span>
                                                <i class="fa fa-eye-slash text-muted prontuario-nav-group-visibility"></i>
                                                <i class="fa fa-chevron-down prontuario-nav-group-caret"></i>
                                            </span>
                                        </div>
                                        <ul>
                                            <template x-for="subitem in item.itens">
                                                {{-- Ao carregar e ao trocar o perfil (aplicarPerfilSelecionado), o bloco fora do perfil e não
                                                     preenchido fica escondido com o ícone fa-plus (trocado no script do menu); os do perfil e os
                                                     preenchidos ficam visíveis com fa-check. Clicar no item mostra o bloco. --}}
                                                <li class="done" x-bind:data-target="subitem.div_id"
                                                    x-bind:title="subitem.title">
                                                    <i class="fa fa-check"></i>
                                                    <span class="prontuario-nav-label" x-html="subitem.itens"></span>
                                                </li>
                                            </template>
                                        </ul>
                                    </li>
                                </template>

                                {{-- <li class="prontuario-nav-group">
                                    <div class="prontuario-nav-group-title">
                                        <span>Anamnese oftalmológica </span>
                                        <span>
                                            <i class="fa fa-eye-slash text-muted prontuario-nav-group-visibility"></i>
                                            <i class="fa fa-chevron-down prontuario-nav-group-caret"></i>
                                        </span>
                                    </div>
                                    <ul>

                                        <li class="done" data-target="#bloco-historia-doenca-atual"
                                            title="História da doença atual"><i class="fa fa-check"></i>
                                            <span class="prontuario-nav-label">História da doença atual</span>
                                        </li>

                                        <li data-target="#bloco-anamnese" title="Anamnese"><i class="fa fa-plus"></i> <span
                                                class="prontuario-nav-label">Anamnese</span></li>

                                        <li class="done" data-target="#bloco-antecedentes-oftalmologicos"
                                            title="Antecedentes oftalmológicos"><i class="fa fa-check"></i> <span
                                                class="prontuario-nav-label">Antecedentes oftalmológicos</span></li>

                                        <li data-target="#bloco-cirurgias-oftalmologicas-anteriores"
                                            title="Cirurgias oftalmológicas anteriores"><i class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Cirurgias oftalmológicas anteriores</span>
                                        </li>
                                        <li data-target="#bloco-habitos-de-vida" title="Hábitos de vida"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Hábitos de vida</span>
                                        </li>
                                        <li data-target="#bloco-outros-medicamentos-em-uso" title="Outros medicamentos em uso">
                                            <i class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Outros medicamentos em uso</span>
                                        </li>
                                        <li data-target="#bloco-alergias" title="Alergias"><i class="fa fa-plus"></i> <span
                                                class="prontuario-nav-label">Alergias</span></li>

                                    </ul>
                                </li>
                                <li class="prontuario-nav-group">
                                    <div class="prontuario-nav-group-title">
                                        <span>Exames oftalmológicos </span>
                                        <span>
                                            <i class="fa fa-eye-slash text-muted prontuario-nav-group-visibility"></i>
                                                <i class="fa fa-chevron-down prontuario-nav-group-caret"></i>
                                        </span>
                                    </div>
                                    <ul>
                                        <li data-target="#bloco-exame-fisico" title="Exame físico"><i class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Exame físico</span>
                                        </li>
                                        <li data-target="#bloco-ectoscopia" title="Ectoscopia"><i class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Ectoscopia</span>
                                        </li>
                                        <li data-target="#bloco-avsc" title="AVSC - Acuidade visual sem correção"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">AVSC - Acuidade visual sem correção</span>
                                        </li>
                                        <li data-target="#bloco-avcc" title="AVCC - Acuidade visual com correção"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">AVCC - Acuidade visual com correção</span>
                                        </li>
                                        <li data-target="#bloco-avppsc"
                                            title="AVPPSC - Acuidade visual para perto sem correção"><i class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">AVPPSC - Acuidade visual para perto sem
                                                correção</span>
                                        </li>
                                        <li data-target="#bloco-refracao-dinamica" title="Refração dinâmica"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Refração dinâmica</span>
                                        </li>
                                        <li data-target="#bloco-refracao-dinamica" title="Refração dinâmica"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Refração dinâmica</span>
                                        </li>
                                        <li data-target="#bloco-refracao-dinamica" title="Refração dinâmica"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Refração dinâmica</span>
                                        </li>
                                        <li data-target="#bloco-refracao-dinamica" title="Refração dinâmica"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Refração dinâmica</span>
                                        </li>
                                        <li data-target="#bloco-refracao-dinamica" title="Refração dinâmica"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Refração dinâmica</span>
                                        </li>
                                        <li data-target="#bloco-refracao-dinamica" title="Refração dinâmica"><i
                                                class="fa fa-plus"></i>
                                            <span class="prontuario-nav-label">Refração dinâmica</span>
                                        </li>
                                    </ul>
                                </li> --}}

                            </ul>
                        </div>
                    </div>
                </div>


                {{-- Conteúdo --}}
                <div class="col-md-8 col-sm-7 prontuario-conteudo-col">
                    <div class="prontuario-conteudo">

                        {{-- BLOCO Anamnese oftalmológica --}}
                        @include('rpclinica.prontuario_eletronico.anamnese_oftalmologica.bloco_anamnese_oftalmologica')

                        {{-- BLOCO Exames oftalmológicos --}}
                        @include('rpclinica.prontuario_eletronico.exames_oftalmologica.bloco_exames_oftalmologica')

                        {{-- BLOCO Exames complementares --}}
                        @include('rpclinica.prontuario_eletronico.exames_complementares.bloco_exames_complementares')

                        {{-- BLOCO Dados da cirurgia --}}
                        @include('rpclinica.prontuario_eletronico.dados_cirurgia.bloco_informacoes_cirurgicas')

                        {{-- BLOCO Dados da cirurgia --}}
                        @include('rpclinica.prontuario_eletronico.diagnostico.bloco_diagnostico')

                        {{-- BLOCO Conduta --}}
                        @include('rpclinica.prontuario_eletronico.conduta.bloco_conduta')




                    </div>
                </div>

                <div class="col-md-2 col-sm-3 prontuario-sidebar-historico">
                    <div class="panel panel-white prontuario-historico">
                        <div class="panel-heading">
                            <h3 class="panel-title">Historico</h3>
                        </div>
                        <div class="panel-body">
                            <template x-if="!historicoGeral.length">
                                <p class="text-muted historico-vazio">Nenhum atendimento anterior.</p>
                            </template>

                            <template x-for="item in historicoGeral" :key="item.cd_agendamento">
                                <div class="historico-item">
                                    <a href="javascript:void(0);" class="historico-abrir" title="Ver atendimento"
                                        x-on:click="abrirHistoricoAtendimento(item)">
                                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                                    </a>
                                    <div class="historico-data" x-text="   'Atd.: ' + item.cd_agendamento + ' - ' + formatarData(item.dt_agenda)"></div>
                                    <div class="historico-profissional" style="text-transform: capitalize;" x-text="(item.profissional?.nm_profissional ?? '—').toLowerCase()" x-bind:title="item.profissional?.nm_profissional ?? ''"></div>
                                    <span class="historico-situacao" style="padding-right: 5px;"
                                        x-bind:style="'color: ' + (item.situacao?.color ?? '#6b7280')"
                                        x-html="(item.situacao?.icone ?? '') + ' ' + (item.situacao?.nm_situacao ?? '')"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- modal Trocar o tipo de consulta (troca de perfil no select da barra lateral) --}}
        {{-- modal Finalizar depois: sair do prontuário sem finalizar a consulta --}}
        <div class="modal fade" id="modal-finalizar-depois" tabindex="-1" role="dialog"
            aria-labelledby="titulo-finalizar-depois" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-finalizar-depois">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span
                                aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="titulo-finalizar-depois">Finalizar depois</h4>
                        <p class="finalizar-depois-subtitulo">Selecione uma situação para essa consulta</p>
                    </div>
                    <div class="modal-body">
                        <template x-for="opcao in opcoesFinalizarDepois" :key="opcao.acao">
                            <label class="finalizar-depois-opcao">
                                <input type="radio" name="finalizar_depois_acao" x-bind:value="opcao.acao"
                                    x-model="finalizarDepoisAcao">
                                <span x-text="opcao.titulo"></span>
                            </label>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" x-bind:disabled="salvandoFinalizarDepois"
                            x-on:click="confirmarFinalizarDepois()">
                            <i class="fa fa-circle-o-notch fa-spin" x-show="salvandoFinalizarDepois"></i>
                            Confirmar
                        </button>
                        <button type="button" class="btn btn-danger" x-bind:disabled="salvandoFinalizarDepois"
                            x-on:click="cancelarConsultaFinalizarDepois()">Cancelar consulta</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-trocar-perfil" tabindex="-1" role="dialog" aria-labelledby="titulo-trocar-perfil"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-trocar-perfil">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span
                                aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="titulo-trocar-perfil">Trocar o tipo de consulta?</h4>
                    </div>
                    <div class="modal-body">
                        A lista de fichas volta ao padrão do novo tipo de consulta: a ficha que você abriu e ainda não
                        preencheu será oculta. Os dados já preenchidos continuam salvos.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success"
                            x-on:click="confirmarTrocaPerfil()">Trocar</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- modal Imprimir Documentos --}}
        <div class="modal fade" id="modal-imprimir-documentos" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-impressao-documentos">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="myModalLabel">Impressão de documentos</h4>
                        <p class="impressao-subtitulo">Selecione quais documentos deseja imprimir.</p>
                    </div>
                    <div class="modal-body">
                        <div class="impressao-aviso">
                            No modo impressão rápida os documentos impressos <b>não são assinados</b> mesmo com o certificado ativo.
                        </div>

                        <template x-if="carregandoDocumentosImpressao">
                            <div class="text-center" style="padding: 25px 0; color: #9ca3af;">
                                <i class="fa fa-circle-o-notch fa-spin"></i> Carregando documentos...
                            </div>
                        </template>

                        <template x-if="!carregandoDocumentosImpressao">
                            <table class="impressao-tabela">
                                <thead>
                                    <tr>
                                        <th>Documentos</th>
                                        <th class="impressao-coluna-check">Imprimir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="doc in documentosImpressao" :key="doc.tipo">
                                        <tr>
                                            <td>
                                                <label :for="'imprimir-' + doc.tipo" x-text="doc.titulo"></label>
                                            </td>
                                            <td class="impressao-coluna-check">
                                                <input type="checkbox" class="switchery prontuario-checkbox" :id="'imprimir-' + doc.tipo" x-model="doc.selecionado">
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" x-on:click="imprimirDocumentosSelecionados()"
                            x-bind:disabled="carregandoDocumentosImpressao || !documentosImpressao.some(d => d.selecionado)">
                            <i class="fa fa-print"></i> Imprimir
                        </button>
                    </div>
                </div>
            </div>
        </div>


        {{-- modal Historico --}}
        {{-- Histórico: conteúdo completo de um atendimento anterior (Registro de atendimento clínico em PDF) --}}
        <div class="modal fade modal-historico-atendimento" id="modal-historico-atendimento" tabindex="-1" role="dialog"
            aria-labelledby="titulo-historico-atendimento" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="titulo-historico-atendimento">
                            <span x-text="'Atendimento ' + (historicoAtendimento?.cd_agendamento ?? '')"></span>
                            <small x-text="formatarData(historicoAtendimento?.dt_agenda)"></small>
                            <span class="historico-atendimento-info">
                                <span style="text-transform: capitalize;"
                                    x-text="(historicoAtendimento?.profissional?.nm_profissional ?? '—').toLowerCase()"></span>
                                <template x-if="historicoAtendimento?.situacao">
                                    <span>
                                        &middot;
                                        <span x-bind:style="'font-weight: 600; color: ' + (historicoAtendimento.situacao.color ?? '#6b7280')"
                                            x-html="(historicoAtendimento.situacao.icone ?? '') + ' ' + (historicoAtendimento.situacao.nm_situacao ?? '')"></span>
                                    </span>
                                </template>
                            </span>
                        </h4>
                    </div>
                    <div class="modal-body">
                        <template x-if="historicoAtendimentoCarregando">
                            <div class="text-center text-muted" style="padding: 30px 0;">
                                <i class="fa fa-circle-o-notch fa-spin"></i> Carregando atendimento...
                            </div>
                        </template>
                        <template x-if="!historicoAtendimentoCarregando">
                            <div x-html="historicoAtendimentoHtml"></div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <a class="btn btn-default" x-bind:href="historicoAtendimentoUrl" target="_blank"
                            x-show="historicoAtendimentoUrl">
                            <i class="fa fa-print"></i> Imprimir registro do atendimento
                        </a>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade modal-historico" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title" id="myLargeModalLabel" x-html="historicoModalTitle"></h4>
                    </div>
                    <div class="modal-body">
                        <template x-if="historicoModalHtml">
                            <div x-html="historicoModalHtml"></div>
                        </template>
                        <template x-if="!historicoModalHtml">
                            <div class="text-center"
                                style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 30px 0;">
                                <img src="/assets/images/vazio.png" alt="Sem histórico" style="margin: 0 auto;">
                                <div style="font-style: italic;">Sem histórico disponível.</div>
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ***Anotação cirúrgica*** Modal Criar/Editar modelo de anotação cirúrgica --}}
        <div class="modal fade modal-template-anotacao-cirurgica" tabindex="-1" role="dialog" aria-hidden="true"
            style="display: none; z-index: 100000;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="padding-bottom: 10px;padding-top: 10px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title"
                            x-text="modalTemplateCirurModo === 'editar' ? 'Editar modelo de anotação cirúrgica' : 'Criar modelo de anotação cirúrgica'">
                        </h4>
                        <p class="text-muted" style="margin-bottom: 0; font-style: italic;">O modelo fica salvo na
                            biblioteca e já é aplicado ao campo.</p>
                    </div>
                    <div class="modal-body">
                        <div class="form-group" style="margin-top: 10px;     margin-bottom:5px;">
                            <label class="control-label">Nome do modelo</label>
                            <input type="text" class="form-control" x-model="modalTemplateCirurNome">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Anotação</label>
                            <textarea class="summernote-prontuario" name="modelo_anotacao_cirurgica" data-placeholder="Digite o conteúdo..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" @click="salvarModalTemplate()"><i
                                class="fa fa-check"></i> Salvar modelo</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ***Orientação ao paciente*** Modal Criar/Editar modelo de orientação --}}
        <div class="modal fade modal-modelo-orientacao-paciente" tabindex="-1" role="dialog" aria-hidden="true"
            style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="padding-bottom: 10px; padding-top: 10px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title"
                            x-text="modalOrientacaoModo === 'editar' ? 'Editar modelo de orientação' : 'Criar modelo de orientação'">
                        </h4>
                        <p class="text-muted" style="margin-bottom: 0;">As alterações valem para o modelo na biblioteca,
                            não só para esta consulta.</p>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="control-label">Nome do modelo</label>
                            <input type="text" class="form-control" maxlength="255" x-model="modalOrientacaoNome">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="control-label">Texto da orientação</label>
                            <textarea class="summernote-prontuario" name="modelo_orientacao_paciente" data-placeholder="Digite o conteúdo..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" :disabled="modalOrientacaoSalvando"
                            @click="salvarModeloOrientacao()">
                            <i class="fa fa-spinner fa-spin" x-show="modalOrientacaoSalvando"></i>
                            <span x-text="modalOrientacaoModo === 'editar' ? 'Salvar alterações' : 'Criar modelo'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ***Laudos*** Modal Criar/Editar modelo de laudo --}}
        <div class="modal fade modal-modelo-laudo" tabindex="-1" role="dialog" aria-hidden="true"
            style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="padding-bottom: 10px; padding-top: 10px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title"
                            x-text="modalLaudoModo === 'editar' ? 'Editar modelo de laudo' : 'Criar modelo de laudo'"></h4>
                        <p class="text-muted" style="margin-bottom: 0;">As alterações valem para o modelo na biblioteca,
                            não só para esta consulta.</p>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="control-label">Nome do modelo</label>
                            <input type="text" class="form-control" maxlength="255" x-model="modalLaudoNome">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="control-label">Texto do laudo</label>
                            <textarea class="summernote-prontuario" name="modelo_laudo" data-placeholder="Digite o conteúdo..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" :disabled="modalLaudoSalvando"
                            @click="salvarModeloLaudo()">
                            <i class="fa fa-spinner fa-spin" x-show="modalLaudoSalvando"></i>
                            <span x-text="modalLaudoModo === 'editar' ? 'Salvar alterações' : 'Criar modelo'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ***Prescrição medicamentosa*** Modal Carregar protocolos --}}
        <div class="modal fade modal-carregar-protocolos-prescricao" tabindex="-1" role="dialog" aria-hidden="true"
            style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="padding-bottom: 10px; padding-top: 10px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title" style="text-align: center;">Carregar protocolos</h4>
                    </div>
                    <div class="modal-body">
                        <div class="input-group" style="margin-bottom: 15px;">
                            <span class="input-group-addon"><i class="fa fa-search"
                                    style="margin-right: 0px;"></i></span>
                            <input type="text" class="form-control" autocomplete="off" x-model="protocolosBusca"
                                @input="buscarProtocolosDebounced()"
                                placeholder="Pesquise pelo nome do protocolo ou medicamento">
                        </div>

                        <div style="max-height: 55vh; overflow-y: auto;">
                            <template x-if="protocolosCarregando && protocolosLista.length <= 0">
                                <p class="text-muted text-center"><i class="fa fa-spinner fa-spin"></i> Carregando...</p>
                            </template>
                            <template x-if="!protocolosCarregando && protocolosLista.length <= 0">
                                <p class="text-muted text-center">Nenhum protocolo encontrado.</p>
                            </template>

                            <template x-for="protocolo in protocolosLista" :key="protocolo.id">
                                <div style="border: 1px solid #e5e5e5; border-radius: 6px; margin-bottom: 8px;"
                                    :style="{ marginTop: '5px', backgroundColor: protocolosSelecionados.includes(protocolo.id) ?
                                            '#eef3ff' : '#f7f7f9', borderColor: protocolosSelecionados.includes(
                                            protocolo.id) ? '#9fb6f5' : '' }">
                                    <div style="display: flex; align-items: center; gap: 10px; padding: 10px 12px;">
                                        <a href="javascript:void(0);" @click="protocolo._aberto = !protocolo._aberto"
                                            style="color: #555;" title="Ver medicamentos">
                                            <i class="fa"
                                                :class="protocolo._aberto ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                        </a>
                                        <i class="fa text-muted"
                                            :class="protocolo.privacidade == 'clinica' ? 'fa-users' : 'fa-lock'"
                                            :title="protocolo.privacidade == 'clinica' ? 'Compartilhado com a clínica' :
                                                'Privado'"></i>
                                        <div style="flex: 1; min-width: 0; cursor: pointer;"
                                            @click="protocolo._aberto = !protocolo._aberto">
                                            <div>
                                                <strong style="text-transform: uppercase;"
                                                    x-text="protocolo.nome"></strong>
                                                <span class="text-muted" x-show="protocolo.usuario"
                                                    x-text="' | ' + (protocolo.usuario ? protocolo.usuario.nm_usuario : '')"></span>
                                            </div>
                                            <div class="text-muted" style="font-size: 12px;"
                                                x-text="protocolo.itens.length + (protocolo.itens.length == 1 ? ' medicamento' : ' medicamentos')">
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm"
                                            :class="protocolosSelecionados.includes(protocolo.id) ? 'btn-primary' :
                                                'btn-default'"
                                            @click="toggleProtocoloSelecionado(protocolo)">
                                            <i class="fa fa-check"
                                                x-show="protocolosSelecionados.includes(protocolo.id)"></i>
                                            <span
                                                x-text="protocolosSelecionados.includes(protocolo.id) ? 'Selecionado' : 'Selecionar'"></span>
                                        </button>
                                    </div>
                                    <div x-show="protocolo._aberto"
                                        style="border-top: 1px solid #e5e5e5; padding: 8px 12px 8px 44px; background: #fff; border-radius: 0 0 6px 6px;">
                                        <template x-for="med in protocolo.itens" :key="med.id">
                                            <div style="padding: 4px 0;">
                                                <strong x-text="med.titulo"></strong>
                                                <div class="text-muted" style="font-size: 12px;"
                                                    x-text="[med.via, med.olho ? med.olho.toUpperCase() : null, med.dose, med.frequencia, med.duracao, med.quantidade].filter(Boolean).join(' · ')">
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div class="text-center" x-show="protocolosRestantes > 0" style="margin-top: 10px;">
                                <button type="button" class="btn btn-default" :disabled="protocolosCarregando"
                                    @click="carregarProtocolos(true)">
                                    <i class="fa fa-spinner fa-spin" x-show="protocolosCarregando"></i>
                                    Carregar mais (<span x-text="protocolosRestantes"></span> restantes)
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success"
                            :disabled="protocolosSelecionados.length <= 0 || protocolosAplicando"
                            @click="aplicarProtocolosSelecionados()">
                            <i class="fa fa-spinner fa-spin" x-show="protocolosAplicando"></i>
                            Adicionar protocolos
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ***Prescrição medicamentosa*** Modal Salvar protocolo --}}
        <div class="modal fade modal-salvar-protocolo-prescricao" tabindex="-1" role="dialog" aria-hidden="true"
            style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="padding-bottom: 10px; padding-top: 10px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title" style=" ">Salvar protocolo</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="control-label">Nome do protocolo</label>
                            <input type="text" class="form-control" x-model="protocoloPrescricaoNome"
                                placeholder="Nome do Protocolo" maxlength="255"
                                @keydown.enter.prevent="salvarProtocoloPrescricao()">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="control-label" style="display: block;">Privacidade</label>
                            <label
                                style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; margin-bottom: 6px;">
                                <input type="radio" class="no-uniform" name="protocoloPrescricaoPrivacidade"
                                    value="privado" x-model="protocoloPrescricaoPrivacidade" style="margin: 0;">
                                Privado (somente eu vejo)
                            </label>
                            <label
                                style="display: flex; align-items: center; gap: 8px; font-weight: normal; cursor: pointer; margin-bottom: 0;">
                                <input type="radio" class="no-uniform" name="protocoloPrescricaoPrivacidade"
                                    value="clinica" x-model="protocoloPrescricaoPrivacidade" style="margin: 0;">
                                Compartilhado com a clínica
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" :disabled="protocoloPrescricaoSalvando"
                            @click="salvarProtocoloPrescricao()">
                            <i class="fa fa-spinner fa-spin" x-show="protocoloPrescricaoSalvando"></i> Salvar protocolo
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ***Solicitação de exames*** Modal Pacotes de exames (lista) --}}
        <div class="modal fade modal-pacotes-exames" tabindex="-1" role="dialog" aria-hidden="true"
            style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <template x-if="pacotesExamesModalView !== 'editor'">
                        <div>
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">×</span></button>
                                <h4 class="modal-title">Pacotes de exames</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <input type="text" class="form-control" x-model="pacotesExamesModalBusca"
                                        placeholder="Buscar pacote pelo nome">
                                </div>
                                <template x-if="pacotesExamesFiltrados().length <= 0">
                                    <p class="text-muted">Nenhum pacote cadastrado.</p>
                                </template>
                                <template x-for="pacote in pacotesExamesFiltrados()" :key="pacote.id">
                                    <div
                                        style="display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #eee;">
                                        <input type="checkbox" class="switchery prontuario-checkbox"
                                            :checked="pacotesExamesSelecionados.includes(pacote.id)"
                                            @change="toggleSelecaoPacoteExame(pacote.id)">
                                        <span style="flex: 1;"
                                            x-text="pacote.nome + ' (' + (pacote.itens ? pacote.itens.length : 0) + ')'"></span>
                                        <a href="javascript:void(0);" title="Editar"
                                            @click="abrirModalEditarPacoteExame(pacote)"><i class="fa fa-pencil"></i></a>
                                        <a href="javascript:void(0);" title="Excluir"
                                            @click="excluirPacoteExame(pacote.id)"><i
                                                class="fa fa-trash text-danger"></i></a>
                                    </div>
                                </template>
                            </div>
                            <div class="modal-footer" style=" ">
                                <button type="button" class="btn btn-default" @click="abrirModalCriarPacoteExame()"><i
                                        class="fa fa-plus"></i> Criar pacote</button>
                                <button type="button" class="btn btn-success" @click="usarPacotesNaConsulta()"><i
                                        class="fa fa-check"></i> Usar na consulta</button>
                            </div>
                        </div>
                    </template>

                    <template x-if="pacotesExamesModalView === 'editor'">
                        <div>
                            <div class="modal-header" style="padding-bottom: 10px; padding-top: 10px;">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">×</span></button>
                                <h4 class="modal-title">Pacote de exames</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="control-label">Nome do pacote</label>
                                    <input type="text" class="form-control" maxlength="70"
                                        x-model="modalPacoteExameNome">
                                    <small class="text-muted"
                                        x-text="(modalPacoteExameNome ? modalPacoteExameNome.length : 0) + '/70 caracteres'"></small>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Observação</label>
                                    <textarea class="form-control" rows="2" maxlength="16000" x-model="modalPacoteExameObservacao"
                                        placeholder="Observação do pacote (opcional)"></textarea>
                                    <small class="text-muted"
                                        x-text="(modalPacoteExameObservacao ? modalPacoteExameObservacao.length : 0) + '/16.000 caracteres'"></small>
                                </div>
                                <div class="form-group" style="position: relative;">
                                    <label class="control-label">Exames</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" autocomplete="off"
                                            x-model="modalPacoteExameExameBusca"
                                            @focus="modalPacoteExameExameAberto = true"
                                            @input="modalPacoteExameExameAberto = true"
                                            @click.outside="modalPacoteExameExameAberto = false"
                                            placeholder="Adicionar exame">
                                        <span class="input-group-addon"><i class="fa fa-search"
                                                style="margin-right: 0px;"></i></span>
                                    </div>
                                    <ul class="prontuario-antecedente-dropdown" x-show="modalPacoteExameExameAberto"
                                        style="display: none;">
                                        <template x-for="item in modalPacoteExameExameFiltrados()" :key="item.id">
                                            <li @click="adicionarExameAoPacote(item)" x-text="item.nm_exame"></li>
                                        </template>
                                        <template x-if="modalPacoteExameExameFiltrados().length <= 0">
                                            <li class="text-muted" style="cursor: default;">Nenhum exame encontrado.</li>
                                        </template>
                                    </ul>
                                </div>

                                <table class="table" x-show="modalPacoteExameItens.length > 0">
                                    <thead>
                                        <tr>
                                            <th>Exame</th>
                                            <th style="width: 180px;">Lateralidade</th>
                                            <th>Comentário</th>
                                            <th style="width: 40px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(item, index) in modalPacoteExameItens" :key="index">
                                            <tr>
                                                <td x-text="item.exame"></td>
                                                <td>
                                                    <select class="form-control" x-model="item.lateralidade">
                                                        <option value="">—</option>
                                                        <option value="od">Olho Direito</option>
                                                        <option value="oe">Olho Esquerdo</option>
                                                        <option value="ambos">Ambos os Olhos</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" x-model="item.comentario"
                                                        placeholder="Comentário">
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0);" title="Remover"
                                                        @click="removerExameDoPacote(index)">
                                                        <i class="fa fa-trash text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default"
                                    @click="fecharModalPacoteExame()">Voltar</button>
                                <button type="button" class="btn btn-success" @click="salvarPacoteExame()">
                                    <i class="fa fa-check"></i> <span
                                        x-text="modalPacoteExameModo === 'editar' ? 'Atualizar pacote' : 'Salvar pacote'"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- ***Solicitação de tratamento*** Modal Criar/Editar modelo (Outras informações) --}}
        <div class="modal fade modal-template-tratamento" tabindex="-1" role="dialog" aria-hidden="true"
            style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header" style="padding-bottom: 10px; padding-top: 10px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">×</span></button>
                        <h4 class="modal-title"
                            x-text="modalTemplateTratamentoModo === 'editar' ? 'Editar modelo' : 'Criar modelo'"></h4>
                        <p class="text-muted" style="margin-bottom: 0; font-style: italic;">O modelo fica salvo na
                            biblioteca e já é aplicado ao tratamento.</p>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="control-label">Nome do modelo</label>
                            <input type="text" class="form-control" maxlength="150"
                                x-model="modalTemplateTratamentoNome">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Conteúdo</label>
                            <textarea class="form-control" rows="4" x-model="modalTemplateTratamentoConteudo"
                                placeholder="Digite o conteúdo..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" @click="salvarModalTemplateTratamento()"><i
                                class="fa fa-check"></i> Salvar modelo</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script>
        (function() {
            var titulo = document.querySelector('.prontuario-page-title');

            function ajustarAlturaTitulo() {
                if (!titulo) return;
                document.documentElement.style.setProperty('--prontuario-title-h', titulo.offsetHeight + 'px');
            }

            ajustarAlturaTitulo();
            window.addEventListener('load', ajustarAlturaTitulo);
            window.addEventListener('resize', ajustarAlturaTitulo);
        })();

        (function() {
            var col = document.querySelector('.prontuario-sidebar-col');
            var painel = document.querySelector('.prontuario-sidebar');

            function ajustarSidebar() {
                if (!col || !painel) return;
                var rect = col.getBoundingClientRect();
                var largura = rect.width - 10;
                painel.style.width = largura + 'px';
                painel.style.maxWidth = largura + 'px';
            }

            ajustarSidebar();
            window.addEventListener('load', ajustarSidebar);
            window.addEventListener('resize', ajustarSidebar);
        })();

        (function() {
            var col = document.querySelector('.prontuario-sidebar-historico');
            var painel = document.querySelector('.prontuario-historico');

            function ajustarHistorico() {
                if (!col || !painel) return;
                var rect = col.getBoundingClientRect();
                var larguraTela = document.documentElement.clientWidth;
                // A coluna pode passar da borda da tela (margem negativa da .row);
                // limita o painel à área visível para não cortar o lado direito.
                var direita = Math.min(rect.right, larguraTela - 5);
                var largura = direita - rect.left - 5;
                painel.style.width = largura + 'px';
                painel.style.maxWidth = largura + 'px';
                painel.style.right = (larguraTela - direita) + 'px';
            }

            ajustarHistorico();
            window.addEventListener('load', ajustarHistorico);
            window.addEventListener('resize', ajustarHistorico);
        })();

        (function() {
            var col = document.querySelector('.prontuario-conteudo-col');
            var painel = document.querySelector('.prontuario-conteudo');

            function ajustarConteudo() {
                if (!col || !painel) return;
                var rect = col.getBoundingClientRect();
                painel.style.left = rect.left + 'px';
                painel.style.width = rect.width + 'px';
                painel.style.maxWidth = rect.width + 'px';
            }

            ajustarConteudo();
            window.addEventListener('load', ajustarConteudo);
            window.addEventListener('resize', ajustarConteudo);
        })();

        (function() {
            // Os grupos do menu são criados pelo Alpine (x-for em menu_prontuario) depois que este script roda,
            // por isso o clique é tratado por delegação no documento, e não ligado direto em cada título.
            // Olho do grupo: esconde/mostra no conteúdo o título da seção e todos os blocos do grupo
            // (os blocos são os data-target dos itens do grupo no menu).
            // Bloco do conteúdo ligado a um item do menu (o data-target pode apontar para um elemento dentro do bloco)
            function blocoDoItem(li) {
                var alvo = li.getAttribute('data-target');
                var el = alvo && alvo.length > 1 ? document.querySelector(alvo) : null;
                return el ? (el.closest('.prontuario-scroll-target') || el) : null;
            }

            function definirBlocoVisivel(li, visivel) {
                var bloco = blocoDoItem(li);
                if (!bloco) return;
                bloco.style.display = visivel ? '' : 'none';
                li.classList.toggle('oculto', !visivel);
                // Item escondido troca o ícone de "feito" (fa-check) por "adicionar" (fa-plus), em cinza
                var icone = li.querySelector('i');
                if (icone && li.classList.contains('done')) {
                    icone.classList.toggle('fa-check', visivel);
                    icone.classList.toggle('fa-plus', !visivel);
                }
            }

            // Grupo fica "oculto" (olho aberto = mostrar) só quando todos os seus blocos estão escondidos.
            // O título da seção (ex.: "Anamnese oftalmológica"), que fica logo antes do primeiro bloco do grupo,
            // aparece sempre que algum bloco do grupo estiver visível.
            function atualizarGrupo(grupo) {
                var itens = grupo.querySelectorAll('li[data-target]');
                var ocultos = grupo.querySelectorAll('li[data-target].oculto');
                var oculto = itens.length > 0 && ocultos.length === itens.length;
                itens.forEach(function(li) {
                    var bloco = blocoDoItem(li);
                    var titulo = bloco ? bloco.previousElementSibling : null;
                    if (titulo && titulo.classList.contains('prontuario-section-title')) {
                        titulo.style.display = oculto ? 'none' : '';
                    }
                });
                grupo.classList.toggle('oculto', oculto);
                var icone = grupo.querySelector('.prontuario-nav-group-visibility');
                if (icone) {
                    icone.classList.toggle('fa-eye-slash', !oculto);
                    icone.classList.toggle('fa-eye', oculto);
                    icone.setAttribute('title', oculto ? 'Mostrar grupo' : 'Esconder grupo');
                }
            }

            function alternarVisibilidadeGrupo(icone) {
                var grupo = icone.closest('.prontuario-nav-group');
                var mostrar = grupo.classList.contains('oculto');
                grupo.querySelectorAll('li[data-target]').forEach(function(li) {
                    definirBlocoVisivel(li, mostrar);
                });
                atualizarGrupo(grupo);
            }

            // Usado pelo clique nos itens do menu: se o bloco estiver escondido, volta a mostrá-lo antes de rolar até ele
            window.prontuarioMostrarBlocoDoItem = function(li) {
                if (!li.classList.contains('oculto')) return;
                definirBlocoVisivel(li, true);
                var grupo = li.closest('.prontuario-nav-group');
                if (grupo) atualizarGrupo(grupo);
            };

            // Chamado ao carregar e ao trocar o perfil (aplicarPerfilSelecionado), com { data-target: visível? }:
            // mostra os blocos do perfil e os preenchidos, esconde os demais e atualiza os grupos
            window.prontuarioAplicarPerfilMenu = function(visiveis) {
                document.querySelectorAll('.prontuario-nav li[data-target]').forEach(function(li) {
                    definirBlocoVisivel(li, visiveis[li.getAttribute('data-target')] !== false);
                });
                document.querySelectorAll('.prontuario-nav .prontuario-nav-group').forEach(atualizarGrupo);
            };

            // Usado pelo "Excluir" do formulário (excluirFormulario): fecha o bloco como se fosse escondido pelo menu
            window.prontuarioEsconderBloco = function(blocoId) {
                var alvo = document.getElementById(blocoId);
                if (!alvo) return;
                var bloco = alvo.closest('.prontuario-scroll-target') || alvo;
                // Item do menu ligado a este bloco (o data-target pode apontar para um elemento dentro do bloco)
                var li = Array.prototype.find.call(document.querySelectorAll('.prontuario-nav li[data-target]'), function(item) {
                    return blocoDoItem(item) === bloco;
                });
                if (li) {
                    definirBlocoVisivel(li, false);
                    var grupo = li.closest('.prontuario-nav-group');
                    if (grupo) atualizarGrupo(grupo);
                    return;
                }
                // Bloco sem item no menu: só esconde
                bloco.style.display = 'none';
            };

            document.addEventListener('click', function(event) {
                var icone = event.target.closest('.prontuario-nav-group-visibility');
                if (icone) {
                    alternarVisibilidadeGrupo(icone);
                    return;
                }
                var titulo = event.target.closest('.prontuario-nav-group-title');
                if (titulo) {
                    titulo.closest('.prontuario-nav-group').classList.toggle('collapsed');
                }
            });
        })();

        (function() {
            var btnSalvar = document.querySelector('.prontuario-save-btn');
            if (btnSalvar) {
                btnSalvar.addEventListener('click', function(ev) {
                    ev.preventDefault();
                    alert('Teste');
                });
            }
        })();

        (function() {
            document.querySelectorAll('.prontuario-chip-remove').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var li = btn.closest('li');
                    if (li) li.remove();

                    var root = document.querySelector('[x-data^="appProntuario"]');
                    if (root && window.Alpine) {
                        Alpine.$data(root).antecedenteAberto = false;
                    }
                });
            });
        })();

        (function() {
            document.querySelectorAll('.checkout').forEach(function(el) {
                var openCtrl = el.querySelector('.checkout__button');
                var closeCtrls = el.querySelectorAll('.checkout__cancel');

                if (openCtrl) {
                    openCtrl.addEventListener('click', function(ev) {
                        ev.preventDefault();
                        el.classList.add('checkout--active');
                    });
                }

                closeCtrls.forEach(function(ctrl) {
                    ctrl.addEventListener('click', function() {
                        el.classList.remove('checkout--active');
                    });
                });
            });
        })();

        (function() {
            var nav = document.querySelector('.prontuario-nav');
            var ultimoCliqueEm = 0;

            function itemDoBloco(alvo) {
                if (!alvo || !alvo.id) return null;
                return document.querySelector('.prontuario-nav li[data-target="#' + alvo.id + '"]');
            }

            function ativar(item, alvo) {
                document.querySelectorAll('.prontuario-nav li[data-target]').forEach(function(li) {
                    li.classList.remove('active');
                });
                document.querySelectorAll('.prontuario-scroll-target').forEach(function(b) {
                    b.classList.remove('prontuario-bloco-ativo');
                });
                if (item) item.classList.add('active');
                if (alvo) alvo.classList.add('prontuario-bloco-ativo');
            }

            if (nav) {
                nav.addEventListener('click', function(ev) {
                    var item = ev.target.closest('li[data-target]');
                    if (!item || !nav.contains(item)) return;
                    if (window.prontuarioMostrarBlocoDoItem) window.prontuarioMostrarBlocoDoItem(item);
                    var alvo = document.querySelector(item.getAttribute('data-target'));
                    if (!alvo) return;
                    ultimoCliqueEm = Date.now();
                    ativar(item, alvo);
                    alvo.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            }

            var blocos = document.querySelectorAll('.prontuario-scroll-target');

            blocos.forEach(function(alvo) {
                alvo.addEventListener('click', function() {
                    ultimoCliqueEm = Date.now();
                    ativar(itemDoBloco(alvo), alvo);
                });
            });

            if (!blocos.length || !('IntersectionObserver' in window)) return;

            var observer = new IntersectionObserver(function(entries) {
                if (Date.now() - ultimoCliqueEm < 700) return;
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        ativar(itemDoBloco(entry.target), entry.target);
                    }
                });
            }, {
                rootMargin: '-90px 0px -70% 0px',
                threshold: 0
            });

            blocos.forEach(function(bloco) {
                observer.observe(bloco);
            });
        })();
    </script>
@endsection

@section('scripts')
    <script>
        $(function() {
            $('.summernote-prontuario').each(function() {
                var $editor = $(this);
                var saveTimer = null;
                $editor.summernote({
                    height: 100,
                    placeholder: $editor.data('placeholder') || '',
                    fontNames: ['Open Sans'],
                    fontNamesIgnoreCheck: ['Open Sans'],
                    defaultFontName: 'Open Sans',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['height', ['height']],
                        ['table', ['table']],
                        ['insert', ['hr']],
                        ['view', ['fullscreen']]
                    ],
                    onChange: function(conteudo) {
                        $editor.next('.note-editor').find('.note-editable').children().each(
                            function() {
                                if (!this.style.lineHeight) {
                                    this.style.lineHeight = '1.2';
                                }
                            });

                        var root = document.querySelector('[x-data^="appProntuario"]');

                        // Editor com handler próprio (ex.: instruções da receita de óculos, salva em JSON)
                        var handler = $editor.data('onchange');
                        if (handler) {
                            if (root && window.Alpine) Alpine.$data(root)[handler](conteudo);
                            return;
                        }

                        var bloco = $editor.closest('.panel[id^="bloco-"]');
                        if (!bloco.length) return;

                        if (!root || !window.Alpine) return;

                        clearTimeout(saveTimer);
                        saveTimer = setTimeout(function() {
                            Alpine.$data(root).saveText(bloco.attr('id'), conteudo);
                        }, 1500);
                    },
                    onpaste: function(e) {
                        e.preventDefault();
                        var clipboardData = e.originalEvent.clipboardData || window
                            .clipboardData;
                        var html = clipboardData ? clipboardData.getData('text/html') : '';

                        if (!html) {
                            var texto = clipboardData ? clipboardData.getData('text/plain') :
                            '';
                            document.execCommand('insertText', false, texto);
                            return;
                        }

                        var tmp = document.createElement('div');
                        tmp.innerHTML = html;

                        tmp.querySelectorAll('[style]').forEach(function(el) {
                            el.style.removeProperty('font-family');
                        });
                        tmp.querySelectorAll('font').forEach(function(el) {
                            el.removeAttribute('face');
                        });

                        document.execCommand('insertHTML', false, tmp.innerHTML);
                    }
                });

                $editor.next('.note-editor').find('.note-recent-color')
                    .attr('data-value', '{"backColor":"#FFFFFF"}')
                    .find('i').css('background-color', '#FFFFFF');

                $editor.next('.note-editor').find('.note-editable').css('line-height', '1.2');
            });
        });
    </script>
    <script
        src="{{ asset('/js/rpclinica/prontuario-eletronico_blocos.js') }}?v={{ file_exists(public_path('js/rpclinica/prontuario-eletronico_blocos.js')) ? filemtime(public_path('js/rpclinica/prontuario-eletronico_blocos.js')) : time() }}">
    </script>
@endsection
