@extends('rpclinica.layout.layout')

@section('content')
<meta http-equiv="refresh" content="15">
<div id="app" x-data="app">
    <div class="page-title">
        <table style=" width: 100%">
            <tr>
                <td>
                    <h3>Cadastro de Comunicação</h3>
                    <div class="page-breadcrumb">
                            <ol class="breadcrumb">
                                <li><a href="index-2.html">Cadastrar</a></li>
                            </ol>
                    </div>
                </td>

            </tr>
        </table>

    </div>
    <div id="main-wrapper" style="text-align: center;">

        @if(isset($data['sn_api']))

            @if($data['sn_api']=='S')

                @if($data['phoneConnected'] == true)
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px;">
                    <img src="{{ asset('assets\images\logo-whatsapp.webp') }}" style="height: 120px; margin-bottom: 20px;">
                    <div class="alert alert-success" role="alert" style="max-width: 400px; width: 100%;">
                        <b>Telefone Conectado!</b>
                    </div>

                    <h3 style="font-weight: normal; font-size: 20px; margin-top: 15px; margin-bottom: 10px;">{{ $data['description'] }}</h3>
                    <h3 style="font-weight: 300; font-size: 15px; margin-bottom: 15px;">{{ $data['name'] }}</h3>
                    <img src="{{ $data['img'] }}" style="height: 80px; border-radius: 50%; margin-bottom: 15px;" alt="">
                    <h3 style="font-weight: 300; font-size: 15px; margin-bottom: 20px;"><code><b>API:</b> {{ $data['tp_api'] }}</code></h3>

                    <a href="{{ route('comunicacao.desc') }}" class="btn btn-danger btn-addon m-b-sm btn-rounded btn-sm">
                        <span class="glyphicon glyphicon-log-out" aria-hidden="true"></span> Desconetar do Whatsapp
                    </a>

                </div>
                @endif

                @if($data['phoneConnected'] == false)
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px;">
                    <img src="{{ asset('assets\images\logo-whatsapp.webp') }}" style="height: 120px; margin-bottom: 20px;">
                    @if($data['image_qrcode'])
                        <h3 style="font-weight: 300; font-size: 18px; margin-bottom: 20px;">Pareamento do Whatsapp</h3>
                        @if($data['tp_api']=='api-wa.me')
                            <img src="{{ $data['image_qrcode'] }}" style="max-width: 300px; height: auto;" alt="QR Code">
                        @endif
                        @if($data['tp_api']=='kentro')
                            @if($data['image_qrcode'] <> '{"message":"Qrcode not found"}')
                                <div style="display: flex; justify-content: center;">
                                    {!! $data['image_qrcode'] !!}
                                </div>
                            @endif
                        @endif
                    @else
                        <h3 class="red" style="font-weight: 300; font-size: 15px; margin-top: 20px;">Erro ao carregar QRcode <br> <b>Atualize a página.</b></h3>
                    @endif
                </div>
                @endif

            @else

                <img style="text-align: right; cursor: pointer; margin-left: 1px;" src="{{ asset('assets\images\logo-whatsapp.webp') }}"  height="150">
                <br>
                <code> {{ $data['msg']}} </code>
            @endif

        @else

                <div style="text-align: center;">
                    <img style="cursor: pointer; height: 250px; display: block; margin: 0 auto;" src="{{ asset('assets\images\logo-whatsapp.webp') }}">

                    <code> API não configurada! </code>
                </div>

        @endif


    </div>




</div>
@endsection

@section('scripts')

<script src="{{ asset('js/rpclinica/comunicacao.js') }}"></script>

@endsection
