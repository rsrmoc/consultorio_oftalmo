{{-- Triagem de enfermagem no modal do Histórico (informações adicionais + anexos do pré-exame) --}}
@if (trim(strip_tags((string) $informacoes)) !== '')
    <div style="background-color: #eee; padding: 15px; margin-bottom: 15px; border: 1px solid #dce1e4; white-space: pre-line;">{{ $informacoes }}</div>
@endif

@if (count($anexos ?? []) > 0)
    <table class="table table-striped">
        <thead>
            <tr class="bg-light">
                <th>Data</th>
                <th>Exame</th>
                <th>Descrição</th>
                <th>Usuario</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($anexos as $anexo)
                @php
                    $extensao = strtolower(pathinfo((string) $anexo->arquivo, PATHINFO_EXTENSION));
                    $imagem = in_array($extensao, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'], true);
                @endphp
                <tr>
                    <td>{{ $anexo->created_at ? \Carbon\Carbon::parse($anexo->created_at)->format('d/m/Y H:i') : '' }}</td>
                    <td>{{ $anexo->nm_exame ?? ' -- ' }}</td>
                    <td style="white-space: pre-line;">{{ $anexo->obs ?? '' }}</td>
                    <td>{{ $anexo->nm_usuario ?? ' -- ' }}</td>
                    <td class="text-right">
                        <a href="{{ url('/rpclinica/json/pre-exame-triagem-anexo/' . $anexo->id . '/arquivo') }}" target="_blank">
                            <i class="fa {{ $imagem ? 'fa-file-image-o' : 'fa-file-text-o' }}"></i>
                            {{ $imagem ? 'Abrir Imagem' : 'Abrir Documento' }}
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
