{{-- Termo de Esclarecimento e Responsabilidade (PCDT Glaucoma). Impresso em duas vias.
     Usa $glaucoma, $campo e $cx do bloco_complemento_glaucoma. --}}
@php
    $p = $glaucoma['paciente'];
    $termoMedicamentos = [
        'acetazolamida' => 'Acetazolamida', 'bimatoprosta' => 'Bimatoprosta', 'brimonidina' => 'Brimonidina',
        'brinzolamida' => 'Brinzolamida', 'dorzolamida' => 'Dorzolamida', 'latanoprosta' => 'Latanoprosta',
        'pilocarpina' => 'Pilocarpina', 'timolol' => 'Timolol', 'travoprosta' => 'Travoprosta',
    ];
@endphp
@include('rpclinica.prontuario_eletronico.impressao.partials.sus_topo', [
    'tituloSus' => 'Termo de Esclarecimento e Responsabilidade',
    'subtituloSus' => 'Timolol, pilocarpina, acetazolamida, brimonidina, brinzolamida, dorzolamida, bimatoprosta, latanoprosta, travoprosta',
])

<div class="termo" style="margin-top: 14px;">
    <p>Eu, <b>{{ $p['nome'] }}</b> (nome do(a) paciente), declaro ter sido informado(a) claramente sobre benefícios, riscos, contraindicações e principais efeitos adversos relacionados ao uso de timolol, pilocarpina, acetazolamida, brimonidina, brinzolamida, dorzolamida, bimatoprosta, latanoprosta e travoprosta, indicados para o tratamento de glaucoma. Os termos médicos foram explicados e todas as dúvidas foram esclarecidas pelo médico&nbsp;<b>{{ $glaucoma['medico']['nome'] }}</b> (nome do médico que prescreve). Assim, declaro que fui claramente informado(a) de que o medicamento que passo a receber pode trazer os seguintes benefícios:</p>
    <ul>
        <li>Redução da pressão intra ocular;</li>
        <li>Preservação da visão.</li>
    </ul>
    <p>Fui também informado(a) a respeito das seguintes contraindicações, potenciais efeitos adversos e riscos:</p>
    <p>Timolol, pilocarpina, acetazolamida, brimonidina, brinzolamida, dorzolamida, latanoprosta, bimatoprosta e travoprosta são classificados na gestação como categoria C, ou seja, as pesquisas em animais mostraram anormalidades nos descendentes, porém não há estudos em humanos; o risco para o bebê não pode ser descartado, mas um benefício potencial pode ser maior do que os riscos;</p>
    <p><b>Efeitos adversos do timolol:</b> irritação no olho, vermelhidão, lacrimejamento, sangramento no olho, dor ocular, erosões na córnea, reações alérgicas oculares, coceira, inchaço, conjuntivite, visão dupla ou borrada, inflamação das pálpebras, desconforto ou queimação após a aplicação do medicamento, sensação de corpo estranho, olho seco, sensibilidade à luz (fotofobia), dor de cabeça, depressão, desmaio, ansiedade, insônia, tontura, enjoos, vômitos, gosto amargo e secura na boca, coriza, pressão alta, dor, diminuição dos batimentos cardíacos (bradicardia), batimentos cardíacos descompassados (arritmia), infarto, desmaio (síncope), falta de ar (espasmos e obstrução das vias respiratórias), perda de cabelos (alopecia) e manchas pelo corpo (erupções maculopapulares);</p>
    <p><b>Efeitos adversos da pilocarpina:</b> irritação no olho, vermelhidão, lacrimejamento, sangramento no olho, dor ocular, erosões na córnea, reações alérgicas oculares, coceira, inchaço, conjuntivite, visão dupla ou borrada, inflamação das pálpebras, desconforto ou queimação após a aplicação do medicamento, sensação de corpo estranho, olho seco, sensibilidade à luz (fotofobia), dor de cabeça, pupila fechada (miose), visão turva para longe (miopia), catarata, descolamento de retina e cistos oculares;</p>
    <p><b>Efeitos adversos da acetazolamida:</b> sensação de tremores (parestesias), dificuldade para ouvir (disfunção auditiva ou zumbido), perda da fome, alterações para sentir o sabor dos alimentos, enjoo, vômito e diarreia, urina em excesso (poliúria), sonolência e confusão, baixa de visão (miopia), alergia de pele (urticária), sangramento nas fezes e na urina, dificuldade na movimentação (paralisia flácida), sensibilidade à luz (fotossensibilidade) e convulsões; há também correlação com síndrome de Stevens Johnson (formação de bolhas e com perda de regiões da pele e de mucosas), falta de funcionamento do fígado (insuficiência e necrose hepáticas) e diminuição das células do sangue (discrasia sanguínea);</p>
    <p><b>Efeitos adversos da brimonidina:</b> irritação no olho, vermelhidão, lacrimejamento, sangramento no olho, dor ocular, erosões na córnea, reações alérgicas oculares, coceira, inchaço, conjuntivite, visão dupla ou borrada, inflamação das pálpebras, desconforto ou queimação após a aplicação do medicamento, sensação de corpo estranho, olho seco, sensibilidade à luz (fotofobia), dor de cabeça, depressão, desmaio, ansiedade, insônia, tontura, enjoo, vômitos, gosto amargo e secura na boca, coriza, pressão alta, dor e fraqueza muscular;</p>
    <p><b>Efeitos adversos da dorzolamida:</b> síndrome de Stevens- Johnson (formação de bolhas e perda de regiões da pele e de mucosas), inflamação no olho, irritação ocular, vermelhidão, lacrimejamento, dor ocular, reações alérgicas oculares, coceira, inchaço, conjuntivite, visão dupla ou borrada, inflamação das pálpebras, desconforto ou queimação após aplicação do medicamento, olho seco, sensibilidade à luz (fotofobia), dor de cabeça, tontura, necrose hepática fulminante, anemia ou outras alterações nas células sanguíneas, gosto amargo na boca e cansaço;</p>
    <p><b>Efeitos adversos da brinzolamida:</b> síndrome de Stevens- Johnson (formação de bolhas e perda de regiões da pele e de mucosas), dermatites, urticária, queda de cabelo (alopecia), sensação de corpo estranho no olho, vermelhidão, ceratite (vermelhidão, irritação e dor), lacrimejamento, dor ocular, reações alérgicas oculares (coceira, vermelhidão, inchaço), conjuntivite, visão dupla ou borrada, olho seco, inflamação das pálpebras, desconforto ou queimação após aplicação do medicamento, dor de cabeça, tontura, anemia ou outras alterações nas células sanguíneas, rinite, gosto amargo ou azedo na boca, dor nos rins, faringite, dor no peito e falta de ar;</p>
    <p><b>Efeitos adversos da latanoprosta:</b> aumento na pigmentação da íris e dos cílios, aumento do comprimento, da espessura e do número de cílios, visão dupla ou borrada, inflamação e inchaço no olho, olho seco, vermelhidão, dor e desconforto ocular, coceira, queimação, lacrimejamento, sensibilidade à luz (fotofobia), reações alérgicas, sensação de corpo estranho no olho, dor no peito, tosse, chiado no peito, dificuldade respiratória, infecções respiratórias, resfriado ou gripe, dor muscular, dor nas articulações e dor nas costas;</p>
    <p><b>Efeitos adversos da travoprosta:</b> dor e desconforto ocular, sensação de corpo estranho no olho, olho seco, coceira e vermelhidão, lacrimejamento, aumento da sensibilidade à luz (fotofobia), palpitações, dor no peito, tosse, dor de garganta, coriza, dor muscular, dor nas articulações, dor nas costas, indigestão, azia, sangue na urina, confusão, nervosismo, desmaios, febre, alterações de humor, dor para urinar, cansaço;</p>
    <p><b>Efeitos adversos da bimatoprosta:</b> visão borrada, diminuição da visão, diminuição das cores da visão, aumento na pigmentação da íris e da pele ao redor dos olhos, dificuldade de visão noturna, vermelhidão, dor e edema dos olhos e das pálpebras, coceira nos olhos, lacrimejamento, sensibilidade à luz (fotofobia) e sensação de corpo estranho no olho, febre, perda de força muscular, aumento do crescimento dos cabelos;</p>
    <p>Todos os medicamentos contraindicados em casos de hipersensibilidade (alergia) ao fármaco ou aos componentes da fórmula.</p>
    <p><b>Estou ciente de que esse(s) medicamento(s) somente pode(m) ser utilizado(s) por mim, comprometendo-me a devolvê-lo(s) caso não queira ou não possa utilizá-lo(s) ou se o tratamento for interrompido. Sei também que continuarei a ser atendido(a), inclusive em caso de desistir de usar o(s) medicamento(s).</b></p>
    <p>Autorizo o Ministério da Saúde e as Secretarias de Saúde a fazerem uso de informações relativas ao meu tratamento, desde que assegurado o anonimato. &nbsp;{!! $cx(false) !!}Sim &nbsp;&nbsp;{!! $cx(false) !!}Não</p>
    <p style="margin-bottom: 4px;"><b>Meu tratamento constará do(s) seguinte(s) medicamento(s):</b></p>
</div>

<div style="page-break-inside: avoid;">
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
        @foreach (array_chunk($termoMedicamentos, 3, true) as $trio)
            <tr>
                @foreach ($trio as $chave => $nome)
                    <td style="width: 33.3%; padding: 4px 0; font-size: 11px;">{!! $cx(isset($glaucoma['indicados'][$chave])) !!} {{ $nome }}</td>
                @endforeach
            </tr>
        @endforeach
    </table>

    <table class="form">
        <tr class="def"><td style="width: 36%;"></td><td style="width: 38%;"></td><td style="width: 26%;"></td></tr>
        <tr>
            <td colspan="2"><div class="r">Local</div><div class="v">{{ $glaucoma['empresa']['local'] }}</div></td>
            <td><div class="r">Data</div><div class="v">{{ $emitidoEm }}</div></td>
        </tr>
        <tr><td colspan="3"><div class="r">Nome do paciente</div><div class="v">{{ $p['nome'] }}</div></td></tr>
        <tr><td colspan="3"><div class="r">Cartão Nacional de Saúde</div>@if ($p['cns'])<div class="v">{{ $p['cns'] }}</div>@endif</td></tr>
        <tr><td colspan="3" style="height: 30px;"><div class="r">Nome do responsável legal</div>@if ($p['responsavel'])<div class="v">{{ $p['responsavel'] }}</div>@endif</td></tr>
        <tr><td colspan="3" style="height: 30px;"><div class="r">Documento de identificação do responsável legal</div>@if ($p['doc_responsavel'])<div class="v">{{ $p['doc_responsavel'] }}</div>@endif</td></tr>
        <tr>
            <td colspan="3" style="padding-top: 48px;">
                <div class="assinatura"></div>
                <div class="r" style="text-align: center; margin-top: 6px;">Assinatura do paciente ou do responsável legal</div>
            </td>
        </tr>
        <tr>
            <td><div class="r">Médico responsável</div><div class="v">{{ $glaucoma['medico']['nome'] }}</div></td>
            <td><div class="r">CRM</div>@if ($glaucoma['medico']['crm'])<div class="v">{{ $glaucoma['medico']['crm'] }}</div>@endif</td>
            <td><div class="r">UF</div></td>
        </tr>
        <tr>
            <td colspan="3" style="padding-top: 52px;">
                <div class="assinatura"></div>
                <div class="r" style="text-align: center; margin-top: 6px;">Assinatura e carimbo do médico &nbsp;&nbsp; Data: <span class="lb-inline" style="width: 105px;"></span></div>
            </td>
        </tr>
    </table>
    <div class="nota" style="margin-top: 10px; line-height: 1.4;"><b>Observação:</b> Este Termo é obrigatório ao se solicitar o fornecimento de medicamento do Componente Especializado da Assistência Farmacêutica e deverá ser preenchido em duas vias: uma será arquivada na farmácia, e a outra, entregue ao usuário ou ao seu responsável legal.</div>
</div>
