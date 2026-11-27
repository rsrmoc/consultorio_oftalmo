<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;

use App\Model\rpclinica\Profissional;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\EscalaMedica;
use Barryvdh\DomPDF\Facade\Pdf;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Throwable;
use Illuminate\Support\Facades\DB;
use App\Model\rpclinica\EscalaRepasse;
use App\Model\rpclinica\EscalaRepasseConfig;
use Illuminate\Support\Facades\Storage;

class ProducaoMedica extends Controller
{

    public function index(Request $request)
    {

        $parametros['agenda'] = [];
        $parametros['profissionais'] = Profissional::where('sn_ativo', 'S')->where('sn_escala_medica', 'S')->orderBy('nm_profissional')->get();
        $request['dti'] = date('m/Y', strtotime('-1 month'));
        $request['dtf'] = date('m/Y');
        return view(
            'rpclinica.escalas_medica.painel_producao',
            compact('parametros', 'request')
        );
    }

    public function json(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:m/Y',
            'dtf' => 'required|date_format:m/Y',
            'profissional' => 'nullable|integer|exists:profissional,cd_profissional',
            'convenio' => 'nullable|integer|exists:convenio,cd_convenio',
            'localidade' => 'nullable|integer|exists:escala_localidade,cd_escala_localidade',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:5|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 422);
        }

        try {

            $perPage = $request->per_page ?? 30;
            $dti = \DateTime::createFromFormat('m/Y', $request->dti)->format('Y-m-01');
            $dtf = \DateTime::createFromFormat('m/Y', $request->dtf)->format('Y-m-01');
            $query = EscalaRepasse::whereBetween('dt_repasse', [$dti, $dtf])
                ->with('tab_escala_medica', 'profissional', 'usuario', 'tab_escala_medica.localidade', 'tab_rateio')
                ->withCount('tab_escala_medica as qtde_escalas');

            if ($request->profissional) {
                $query->where('cd_profissional', $request->profissional);
            }
            if ($request->repasse) {
                $query->where('cd_repasse', $request->repasse);
            }
            if ($request->situacao) {
                $query->where('situacao', $request->situacao);
            }
           //dd($query->toSql(), $query->getBindings());
            $pagination = $query
                ->selectRaw("escala_repasse.*,
                    date_format(dt_repasse,'%m/%Y') data,
                    date_format(created_at,'%d/%m/%Y') data_cadastro,
                    (SELECT COALESCE(SUM(qtde_final), 0) FROM escala_medica WHERE escala_medica.cd_repasse = escala_repasse.cd_repasse) as qtde_pacientes")
                ->orderByRaw("dt_repasse DESC")
                ->paginate($perPage);

            return response()->json([
                'data' => $pagination->items(),
                'current_page' => $pagination->currentPage(),
                'last_page' => $pagination->lastPage(),
                'per_page' => $pagination->perPage(),
                'total' => $pagination->total(),
                'from' => $pagination->firstItem(),
                'to' => $pagination->lastItem()
            ]);
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function get_rateios(Request $request, EscalaRepasse $EscalaRepasse) {}

    public function get_escalas(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'dti' => 'required|date_format:Y-m-d',
            'dtf' => 'required|date_format:Y-m-d',
            'profissional' => 'nullable|integer|exists:profissional,cd_profissional'
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {

            $request['query'] = EscalaMedica::GetEscalasMedicas($request)
                ->selectRaw("escala_medica.*, date_format(dt_escala,'%d/%m/%Y') data, date_format(hr_inicial,'%H:%i') hri, date_format(hr_final,'%H:%i') hrf")
                ->orderByRaw("dt_escala,cd_escala_localidade,hr_inicial")->get();

            return response()->json(['request' => $request->toArray()]);
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function storageRepasse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profissional' => 'required|integer|exists:profissional,cd_profissional',
            'comp' => 'required|date_format:m/Y',
            'obs' => 'nullable|string',
            'escalas' => 'required|array',
            'escalas.*' => 'integer|exists:escala_medica,cd_escala_medica'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {
            // Aqui você implementará a lógica de salvar o repasse
            // Por exemplo: criar registro na tabela de repasses

            DB::beginTransaction();

            $valorRepasse = EscalaMedica::whereIn('cd_escala_medica', $request->escalas)->sum('vl_escala');
            $valorLiquido = $valorRepasse * (1 - ((EscalaRepasseConfig::first()->perc_nf ?? 1) / 100));

            $Repasse = EscalaRepasse::create([
                'dt_repasse' => \DateTime::createFromFormat('m/Y', $request->comp)->format('Y-m-01'),
                'cd_profissional' => $request->profissional,
                'vl_repasse' => $valorRepasse,
                'vl_liquido' => $valorLiquido,
                'obs' => $request->obs,
                'situacao' => 'Aberta',
                'cd_usuario' => Auth::user()->cd_usuario,
            ]);

            foreach ($request->escalas as $cd_escala_medica) {
                EscalaMedica::where('cd_escala_medica', $cd_escala_medica)
                    ->update([
                        'cd_repasse' => $Repasse->cd_repasse,
                        'dt_cad_repasse' => now(),
                        'cd_usuario_repasse' => Auth::user()->cd_usuario,
                    ]);
            }

            DB::commit();

            return response()->json([
                'request' => $request->toArray(),
                'message' => 'Repasse criado com sucesso!',
                'success' => true
            ]);
        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function updateRepasse(Request $request, $cd_repasse)
    {
        $validator = Validator::make($request->all(), [
            'dt_previsao' => 'nullable|date',
            'vl_repasse' => 'nullable|string',
            'dt_pagamento' => 'required_if:situacao,Paga|nullable|date',
            'situacao' => 'required|string|in:Aberta,Fechada,Paga',
            'obs' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {
            $repasse = EscalaRepasse::findOrFail($cd_repasse);

            // Verificar se pode ser editado (ex: se está pago e quer mudar para aberto)
            if ($repasse->situacao === 'Paga' && $request->situacao !== 'Paga') {
                return response()->json([
                    'message' => ['Não é possível alterar a situação de um repasse que já foi pago.']
                ], 422);
            }


            DB::beginTransaction();

            $empresa = Empresa::find($request->user()->cd_empresa);

            $image = $request->image;
            if(isset($image)){

                $nomeArquivo = $image->getClientOriginalName();
                $path = $image->storeAs($empresa->storage_file . DIRECTORY_SEPARATOR . "comprovantes_repasse/" . $cd_repasse, $nomeArquivo,'s3');
                $repasse->caminho_comprovante = $path;
                $repasse->arq_comprovante = $nomeArquivo;

            }


            // Atualizar dados do repasse
            $repasse->dt_previsao = $request->dt_previsao;

            if ($request->has('dt_pagamento')) {
                $repasse->dt_pagamento = $request->dt_pagamento ?: null;
            }

            if ($request->has('situacao')) {
                $repasse->situacao = $request->situacao;
            }

            if ($request->has('obs')) {
                $repasse->obs = $request->obs;
            }

            $repasse->save();

            EscalaMedica::where('cd_repasse', $cd_repasse)
                ->update([
                    'situacao' => 'Pago',
                ]);

            DB::commit();

            return response()->json([
                'message' => 'Repasse atualizado com sucesso!',
                'success' => true
            ]);
        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deleteRepasse($cd_repasse)
    {
        try {
            $repasse = EscalaRepasse::findOrFail($cd_repasse);

            // Verificar se o repasse pode ser deletado (ex: se está pago, talvez não possa)
            if ($repasse->situacao === 'Paga') {
                return response()->json([
                    'message' => ['Não é possível deletar um repasse que já foi pago.']
                ], 422);
            }

            DB::beginTransaction();

            // Remover o cd_repasse das escalas vinculadas
            EscalaMedica::where('cd_repasse', $cd_repasse)
                ->update([
                    'cd_repasse' => null,
                    'dt_cad_repasse' => null,
                    'cd_usuario_repasse' => null,
                    'situacao' => 'Finalizado',
                ]);



            // Deletar o repasse
            $repasse->delete();

            DB::commit();

            return response()->json([
                'message' => 'Repasse deletado com sucesso!',
                'success' => true
            ]);
        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deletePagamento($cd_repasse)
    {
        try {
            $repasse = EscalaRepasse::findOrFail($cd_repasse);

            DB::beginTransaction();

            // Limpar a data de pagamento e alterar situação para Confirmada
            $repasse->dt_pagamento = null;
            $repasse->situacao = 'Fechada';
            $repasse->save();

            EscalaMedica::where('cd_repasse', $cd_repasse)
                ->update([
                    'situacao' => 'Finalizado',
                ]);


            DB::commit();

            return response()->json([
                'message' => 'Pagamento removido com sucesso! Situação alterada para Confirmada.',
                'success' => true
            ]);
        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }


    public function xls(Request $request)
    {
        try {

        $request['query'] = EscalaRepasse::GetEscalasRepasse($request)
            ->selectRaw("escala_repasse.*, date_format(dt_repasse,'%d/%m/%Y') data")
            ->orderByRaw("dt_repasse")->get();
        if($request['tipo_planilha'] == 1){

            return view(
                'rpclinica.escalas_medica.xls_relacao_producao',
                compact('request')
            );
        }

        if($request['tipo_planilha'] == 2){

            return view(
                'rpclinica.escalas_medica.xls_relacao_producao_detalhado',
                compact('request')
            );
        }

        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }



    public function documento_pdf(Request $request, EscalaRepasse $EscalaRepasse)
    {
        try {
            // Carregar os relacionamentos necessários
            $EscalaRepasse->load([
                'profissional',
                'usuario',
                'tab_rateio',
                'tab_escala_medica' => function ($query) {
                    $query->with('localidade')->orderBy('dt_escala');
                }
            ]);

            // Calcular totais
            $totalEscalas = $EscalaRepasse->tab_escala_medica->count();
            $totalPacientes = $EscalaRepasse->tab_escala_medica->sum('qtde_final');

            $pdf = Pdf::loadView('rpclinica.escalas_medica.producao_pdf', compact('EscalaRepasse', 'totalEscalas', 'totalPacientes'));
            return $pdf->setPaper('a4', 'portrait')->stream('repasse_' . $EscalaRepasse->cd_repasse . '.pdf');
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }


    public function getConfigRepasse(Request $request)
    {
        try {
            $config = EscalaRepasseConfig::first();
            return response()->json(['query' => $config]);
        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function storeConfigRepasse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'perc_nf' => 'required|min:0|max:100',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {
            DB::beginTransaction();

            $config = EscalaRepasseConfig::first();

            if ($config) {
                $config->update([
                    'perc_nf' => str_replace(',', '.', $request['perc_nf']),
                    'cd_usuario' => $request->user()->cd_usuario,
                ]);
            } else {
                EscalaRepasseConfig::create([
                    'perc_nf' => str_replace(',', '.', $request['perc_nf']),
                    'cd_usuario' => $request->user()->cd_usuario,
                ]);
            }

            DB::commit();

            $request['query'] = EscalaRepasseConfig::first();
            return response()->json(['request' => $request->toArray(), 'message' => 'Configuração salva com sucesso!']);
        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function deleteComprovante(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cd_repasse' => 'required|integer|exists:escala_repasse,cd_repasse',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => [$validator->errors()->first()]], 500);
        }

        try {
            DB::beginTransaction();

            $repasse = EscalaRepasse::findOrFail($request->cd_repasse);

            if (!empty($repasse->caminho_comprovante) && Storage::disk('s3')->exists($repasse->caminho_comprovante)) {
                Storage::disk('s3')->delete($repasse->caminho_comprovante);
            }

            $repasse->caminho_comprovante = null;
            $repasse->arq_comprovante = null;
            $repasse->save();

            DB::commit();

            return response()->json(['message' => 'Comprovante removido com sucesso!', 'success' => true]);
        } catch (Throwable $error) {
            DB::rollBack();
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }

    public function visualizarComprovante(Request $request, EscalaRepasse $EscalaRepasse) {
        try {
            if (empty($EscalaRepasse->caminho_comprovante) || !Storage::disk('s3')->exists($EscalaRepasse->caminho_comprovante)) {
                return response()->json(['message' => ['Comprovante não encontrado.']], 404);
            }


            $file = Storage::disk('s3')->get($EscalaRepasse->caminho_comprovante);
            $type = Storage::disk('s3')->mimeType($EscalaRepasse->caminho_comprovante);

            return response($file, 200)->header('Content-Type', $type);

        } catch (Throwable $error) {
            return response()->json(['message' => [$error->getMessage()]], 500);
        }
    }
}
