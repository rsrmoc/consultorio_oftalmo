@extends('rpclinica.layout.layout')

@section('content')
    <div class="page-title">
        <h3>Notícias</h3>
        <div class="page-breadcrumb">
            <ol class="breadcrumb">
                <li><a href="{{ route('motivo.listar') }}">Principais notícias do Momento</a></li>
            </ol>
        </div>
    </div>
 
    <div id="main-wrapper">
        <div class="row">
            @if(count($noticias) > 0)
                @foreach($noticias as $noticia)
                    <div class="col-md-6">
                        <div class="panel panel-white">
                            <div class="panel-body">
                                @if(isset($noticia['image']))
                                    <div class="mb-3">
                                        <img src="{{ $noticia['image'] }}" alt="{{ $noticia['title'] }}" class="img-responsive" style="width: 100%; height: 200px; object-fit: cover;">
                                    </div>
                                @endif
                                <h4><a href="{{ $noticia['url'] }}" target="_blank">{{ $noticia['title'] }}</a></h4>
                                <p>{{ $noticia['description'] }}</p>
                                <small class="text-muted">
                                    Fonte: {{ $noticia['source']['name'] ?? 'N/A' }} | 
                                    {{ \Carbon\Carbon::parse($noticia['publishedAt'])->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-md-12">
                    <div class="alert alert-info">
                        Nenhuma notícia encontrada no momento.
                    </div>
                </div>
            @endif
        </div>

        @if(count($noticias) > 0 && $pagination['last_page'] > 1)
            <div class="row">
                <div class="col-md-12">
                    <div class="text-center">
                        <ul class="pagination">
                            {{-- Botão Anterior --}}
                            @if($pagination['current_page'] > 1)
                                <li>
                                    <a href="?page={{ $pagination['current_page'] - 1 }}" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            @else
                                <li class="disabled">
                                    <span aria-hidden="true">&laquo;</span>
                                </li>
                            @endif

                            {{-- Números das páginas --}}
                            @for($i = 1; $i <= $pagination['last_page']; $i++)
                                <li class="{{ $i == $pagination['current_page'] ? 'active' : '' }}">
                                    <a href="?page={{ $i }}">{{ $i }}</a>
                                </li>
                            @endfor

                            {{-- Botão Próximo --}}
                            @if($pagination['current_page'] < $pagination['last_page'])
                                <li>
                                    <a href="?page={{ $pagination['current_page'] + 1 }}" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            @else
                                <li class="disabled">
                                    <span aria-hidden="true">&raquo;</span>
                                </li>
                            @endif
                        </ul>
                        
                        <p class="text-muted">
                            Mostrando {{ $pagination['from'] }} até {{ $pagination['to'] }} de {{ $pagination['total'] }} notícias
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
