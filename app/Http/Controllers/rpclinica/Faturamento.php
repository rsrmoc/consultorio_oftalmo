<?php


namespace App\Http\Controllers\rpclinica;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\Convenio;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Bibliotecas\SimpleXLSX;
use App\Model\rpclinica\Agenda;
use App\Model\rpclinica\AgendamentoGuia;
use App\Model\rpclinica\AgendamentoItens;
use App\Model\rpclinica\AgendamentoItensRec;
use App\Model\rpclinica\AgendamentoSituacao;
use App\Model\rpclinica\Exame;
use App\Model\rpclinica\GuiaSituacao;
use App\Model\rpclinica\Profissional;
use App\Model\rpclinica\SituacaoItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class Faturamento extends Controller
{

    public function contas(Request $request)
    {

        $parametros['dti']= date('Y-m-d',strtotime('-20 day', strtotime(date('Y-m-d'))));
        $parametros['dtf']= date('Y-m-d');
        $parametros['convenio']= Convenio::where('sn_ativo','S')->orderBy('nm_convenio')->get();
        $parametros['profissional']= Profissional::where('sn_ativo','S')->orderBy('nm_profissional')->get();
        $parametros['agenda']= Agenda::where('sn_ativo','S')->orderBy('nm_agenda')->get();
        $parametros['itens']= Exame::where('sn_ativo', 'S')->orderBy('nm_exame')->get()->keyBy('cd_exame');
        $parametros['situacao_guia']= GuiaSituacao::orderBy('nm_situacao')->get();
        $parametros['situacao_conta']= SituacaoItem::orderBy('nm_situacao_itens')->get();
        $parametros['situacao_atendimento']= AgendamentoSituacao::orderBy('nm_situacao')->where('sn_ativo','S')->get();


        return view('rpclinica.faturamento.contas', compact('parametros'));
    }

    public function jsonContas(Request $request)
    {

        try {

            $itemsPerPage = ($request['itemsPerPage']) ? $request['itemsPerPage'] : 50;

            $query=AgendamentoGuia::PainelFaturamento($request)
            ->selectRaw("agendamento_guias.*,
                        date_format(dt_solicitacao,'%d/%m/%Y') data_solicitacao,
                        date_format(created_at,'%d/%m/%Y') data_created")
            ->orderby("dt_solicitacao")
             ->paginate($itemsPerPage)->appends($request->query());


            return response()->json(['request'=>$request->toArray(),'query'=>$query ]);

        } catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Erro ao cadastrar o usuário. ' . $e->getMessage()]);
        }

    }

    public function jsonAtend(Request $request)
    {

        try {

            $request['tp_convenio'] = 'CO';
            $itemsPerPage = ($request['itemsPerPage']) ? $request['itemsPerPage'] : 50;
            $query = Agendamento::Agendamentos($request)

            ->selectRaw("agendamento.*,date_format(dt_agenda,'%d/%m/%Y') data,date_format(data_horario,'%Y-%m-%d %H:%i') start,date_format(data_horario,'%d/%m/%Y %H:%i') dt_start,
            date_format(data_horario,'%Y-%m-%d') data_start_end, concat(date_format(data_horario,'%Y-%m-%d'),' ',hr_final) end,
            concat(date_format(data_horario,'%d/%m/%Y'),' ',hr_final) dt_end,
            date_format(dt_atendimento,'%d/%m/%Y %H:%i') data_atendimento, date_format(created_at,'%d/%m/%Y %H:%i') data_agendamento ")

            ->join('agendamento_situacao','agendamento_situacao.cd_situacao','agendamento.situacao')
            ->where('permite_atender','S')
            ->orderby("cd_agendamento")
            ->paginate($itemsPerPage)->appends($request->query());
            //$query->load('valores_recebidos');

            return response()->json(['request'=>$request->toArray(),'query'=>$query]);

        } catch (Exception $e) {
            return response()->json(['error' => 'Erro ao cadastrar o usuário. ' . $e->getMessage()]);
        }

    }


    public function storeFaturamento(Request $request, AgendamentoGuia $item)
    {
        $validator = Validator::make($request->all(), [
            'nr_guia' => 'nullable|string|max:255',
            'senha' => 'nullable|string|max:255',
            'dt_solicitacao' => 'nullable|date',
            'tp_guia' => 'nullable|string|max:50',
            'situacao' => 'nullable|exists:guia_situacao,cd_situacao_guia',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }
        try {
            $codigo=$item->cd_agendamento_guia;
            db::beginTransaction();
            $item->update([
                'nr_guia' => $request->input('nr_guia'),
                'senha' => $request->input('senha'),
                'dt_solicitacao' => $request->input('dt_solicitacao'),
                'tp_guia' => $request->input('tp_guia'),
                'situacao' => $request->input('situacao'),
                'cd_usuario' => $request->user()->cd_usuario,
            ]);
            db::commit();

            $query = AgendamentoGuia::where('cd_agendamento_guia', $codigo)
            ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
            ->first();

            return response()->json(['message' => 'Registro atualizado com sucesso!',
                                     'request'=>$request->toArray(),
                                     'query'=>$query]);

        } catch (Exception $e) {
            db::rollBack();
             return response()->json(['message' => 'Erro ao atualizar registro. ' . $e->getMessage()],500);
        }

    }

    public function storeRecebeGuia(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dt_movimento' => 'required|date',
            'item_guia' => 'required|exists:agendamento_itens,cd_agendamento_item',
            'tp_movimento' => 'required|in:recebimento,glosa',
            'vl_movimento' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {
            DB::beginTransaction();
            $agendamento = AgendamentoItens::where('cd_agendamento_item', $request->item_guia)->value('cd_agendamento');
            AgendamentoItensRec::create([
                'cd_agendamento' => $agendamento,
                'cd_agendamento_item' => $request->item_guia,
                'tp_movimento' => $request->tp_movimento,
                'dt_movimento' => $request->dt_movimento,
                'vl_movimento' => $request->vl_movimento,
                'cd_usuario' => $request->user()->cd_usuario,
            ]);


            $valores = AgendamentoItensRec::where('cd_agendamento_item', $request->item_guia)->get();
            $total_recebido = $valores->where('tp_movimento', 'recebimento')->sum('vl_movimento');
            $total_glosa = $valores->where('tp_movimento', 'glosa')->sum('vl_movimento');
            AgendamentoItens::where('cd_agendamento_item', $request->item_guia)
                ->update(['vl_recebido'=> ($total_recebido ?? 0) ,
                          'vl_glosado'=> ($total_glosa ?? 0) ,
                          'dt_lacnc_fat' => date('Y-m-d H:i:s'),
                          'fat_user' => $request->user()->cd_usuario
                        ]);

            DB::commit();

            $query = AgendamentoGuia::where('cd_agendamento_guia', $request->cd_guia)
            ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
            ->first();

            $Itens = AgendamentoItens::where('cd_agendamento', $agendamento)
            ->with('img', 'exame.procedimento','usuario','historico','historico.usuario',)
            ->get();

            return response()->json(['message' => 'Registro atualizado com sucesso!',
                                     'request'=>$request->toArray(),
                                     'query'=>$query,
                                     'itens'=>$Itens]);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }

    }

    public function deleteMovimento(Request $request, $codigo, $cd_guia)
    {
        try {
            DB::beginTransaction();

            AgendamentoItensRec::where('cd_agendamento_rec', $codigo)->delete();

            DB::commit();

            $guia = AgendamentoGuia::find($cd_guia);
            $valores = AgendamentoItensRec::where('cd_agendamento_item', $guia->cd_agendamento_item)->get();
            $total_recebido = $valores->where('tp_movimento', 'recebimento')->sum('vl_movimento');
            $total_glosa = $valores->where('tp_movimento', 'glosa')->sum('vl_movimento');
            AgendamentoItens::where('cd_agendamento_item', $guia->cd_agendamento_item)
                ->update(['vl_recebido'=> ($total_recebido ?? 0),
                          'vl_glosado'=> ($total_glosa ?? 0),
                          'dt_lacnc_fat' => date('Y-m-d H:i:s'),
                          'fat_user' => $request->user()->cd_usuario
                        ]);

            $query = AgendamentoGuia::where('cd_agendamento_guia', $cd_guia)
            ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
            ->first();


            return response()->json(['message' => 'Movimento deletado com sucesso!',
                                    'request'=>$request->toArray(),
                                     'query'=>$query]);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function getItem(Request $request, $id)
    {
        try {
            $item = AgendamentoItens::find($id);
            return response()->json(['item' => $item]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function storeItensGuia(Request $request )
    {

        $validator = Validator::make($request->all(), [
            'cd_guia' => 'required|exists:agendamento_guias,cd_agendamento_guia',
            'cd_item' => 'required|exists:exames,cd_exame',
            'cd_agendamento' => 'required|exists:agendamento,cd_agendamento',
            'qtde' => 'required|numeric',
            'valor' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        if(AgendamentoItens::whereRaw("cd_exame = ".$request->cd_item . " and cd_agendamento = ".$request->cd_agendamento)->count()){
            return response()->json(['message' => 'Este item já foi adicionado a este agendamento.'], 400);
        }

        try {

            DB::beginTransaction();

            $item = Exame::find($request->cd_item);
            AgendamentoItens::create([
                'cd_agendamento' => $request->cd_agendamento,
                'cd_exame' => $request->cd_item,
                'cd_agendamento_guia' => $request->cd_guia,
                'cd_procedimento' => $item->cod_proc,
                'qtde' => $request->qtde,
                'vl_item' => $request->valor,
                'vl_total' => ( ($request->valor ?? 0) * $request->qtde ),
                'dt_valor' => date('Y-m-d H:i:s'),
                'usuario_valor' => $request->user()->cd_usuario,
                'cd_usuario' => $request->user()->cd_usuario,
            ]);

            DB::commit();

            $Itens = AgendamentoItens::where('cd_agendamento', $request->cd_agendamento)
            ->with('img', 'exame.procedimento','usuario','historico','historico.usuario',)
            ->get();

            return response()->json(['message' => 'Item adicionado com sucesso!',
                                     'request'=>$request->toArray(),
                                     'itens'=>$Itens]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function addItensGuia(Request $request, $agendamento )
    {

        $validator = Validator::make($request->all(), [
            'cd_item' => ['required', 'array', 'min:1'],
            'cd_item.*' => ['required', 'integer', Rule::exists('agendamento_itens', 'cd_agendamento_item')],
            'cd_guia' => ['required', 'integer', Rule::exists('agendamento_guias', 'cd_agendamento_guia')],
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {

            DB::beginTransaction();

            AgendamentoItens::where('cd_agendamento', $agendamento)
            ->where('cd_agendamento_guia', $request->cd_guia)
            ->update(['cd_agendamento_guia' => null]);

            AgendamentoItens::whereIn('cd_agendamento_item', $request->cd_item)
            ->update(['cd_agendamento_guia' => $request->cd_guia]);

            DB::commit();

            $query = AgendamentoGuia::where('cd_agendamento_guia', $request->cd_guia)
            ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
            ->first();

            $Itens = AgendamentoItens::where('cd_agendamento', $agendamento)
            ->with('img', 'exame.procedimento','usuario','historico','historico.usuario',)
            ->get();

            return response()->json(['message' => 'Item adicionado com sucesso!',
                                     'request'=>$request->toArray(),
                                     'query'=>$query,
                                     'itens'=>$Itens]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function storeContaItem(Request $request, Agendamento $agendamento)
    {
        $validator = Validator::make($request->all(), [
            'item' => 'required|integer|exists:exames,cd_exame',
            'qtde' => 'required|integer',
            'vl_item' => 'required|numeric',
            'guia' => 'nullable|exists:guia_situacao,cd_situacao_guia',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        if(AgendamentoItens::where('cd_agendamento', $agendamento->cd_agendamento)->where('cd_exame', $request->item)->count() > 0){
            return response()->json(['message' => 'Item já existe na Conta.'], 400);
        }
        try {

            DB::beginTransaction();

            $item = Exame::find($request->item);
            AgendamentoItens::create([
                'cd_agendamento' => $agendamento->cd_agendamento,
                'cd_exame' => $request->item,
                'cd_procedimento' => $item->cod_proc,
                'cd_agendamento_guia' => $request->guia ?? null,
                'qtde' => $request->qtde ?? 0,
                'vl_item' => $request->vl_item ?? 0,
                'vl_total' => (($request->qtde ?? 0) * ($request->vl_item ?? 0)),
                'dt_valor' => date('Y-m-d H:i:s'),
                'usuario_valor' => $request->user()->cd_usuario,
                'cd_usuario' => $request->user()->cd_usuario,
            ]);

            DB::commit();

            $Itens = AgendamentoItens::where('cd_agendamento', $agendamento->cd_agendamento)
            ->with('img', 'exame.procedimento','usuario','historico','historico.usuario',)
            ->get();

            $query = AgendamentoGuia::where('cd_agendamento',$agendamento->cd_agendamento)
            ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
            ->get();

            return response()->json(['message' => 'Item adicionado com sucesso!',
                                     'request'=>$request->toArray(),
                                     'query'=>$query,
                                     'itens'=>$Itens]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function deleteContaItem(Request $request, $codigo)
    {
        try {

            $item = AgendamentoItens::find($codigo);
            DB::beginTransaction();
            AgendamentoItens::where('cd_agendamento_item', $codigo)->delete();
            DB::commit();

            $Itens = AgendamentoItens::where('cd_agendamento', $item->cd_agendamento)
            ->with('img', 'exame.procedimento','usuario','historico','historico.usuario',)
            ->get();

            $query = AgendamentoGuia::where('cd_agendamento',$item->cd_agendamento)
            ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
            ->get();

            return response()->json(['message' => 'Movimento deletado com sucesso!',
                                    'request'=>$request->toArray(),
                                     'itens'=>$Itens,
                                     'query'=>$query]);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function storeGuiaItem(Request $request, Agendamento $agendamento)
    {
        $validator = Validator::make($request->all(), [
            'solicitacao' => 'required|date_format:Y-m-d',
            'nr_guia' => 'required|string|max:255',
            'senha' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'situacao' => 'required|string|max:255',
            'itens' => ['required', 'array', 'min:1'],
            'itens.*' => ['required', 'integer', Rule::exists('agendamento_itens', 'cd_agendamento_item')],
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {

            DB::beginTransaction();

            $guia=AgendamentoGuia::create([
                'cd_agendamento' => $agendamento->cd_agendamento,
                'nr_guia' => $request->nr_guia,
                'senha' => $request->senha,
                'dt_solicitacao' => $request->solicitacao,
                'tp_guia' => $request->tipo,
                'situacao' => $request->situacao,
                'cd_usuario' => $request->user()->cd_usuario,
            ]);

            AgendamentoItens::whereIn('cd_agendamento_item', $request->itens)
            ->where('cd_agendamento', $agendamento->cd_agendamento)
            ->update(['cd_agendamento_guia' => $guia->cd_agendamento_guia]);

            DB::commit();

            $Itens = AgendamentoItens::where('cd_agendamento', $agendamento->cd_agendamento)
            ->with('img', 'exame.procedimento','usuario','historico','historico.usuario',)
            ->get();

            $query = AgendamentoGuia::where('cd_agendamento',$agendamento->cd_agendamento)
            ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
            ->get();

            return response()->json(['message' => 'Item adicionado com sucesso!',
                                     'request'=>$request->toArray(),
                                     'itens'=>$Itens,
                                     'query'=>$query]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function deleteGuiaItem(Request $request, $codigo)
    {

       try {

            $guia = AgendamentoGuia::find($codigo);
            if(isset($guia->cd_agendamento)){
                if(AgendamentoItensRec::where('cd_agendamento', $guia->cd_agendamento)->count() >0){
                    return response()->json(['message' => 'Não é permitido excluir um item que possui movimentos de recebimento ou glosa.'], 400);
                }
            }

            DB::beginTransaction();
            AgendamentoItens::where('cd_agendamento_guia', $codigo)->update(['cd_agendamento_guia' => null]);
            AgendamentoGuia::where('cd_agendamento_guia', $codigo)->delete();
            DB::commit();

            if(isset($guia->cd_agendamento)){
                $Itens = AgendamentoItens::where('cd_agendamento', $guia->cd_agendamento)
                ->with('img', 'exame.procedimento','usuario','historico','historico.usuario',)
                ->get();

                $query = AgendamentoGuia::where('cd_agendamento',$guia->cd_agendamento)
                ->with('itens.exame.procedimento','movimento_guia','situacao_guia','situacao_guia')
                ->get();
            }



            return response()->json(['message' => 'Movimento deletado com sucesso!',
                                     'request'=>$request->toArray(),
                                     'itens'=>$Itens ?? [],
                                     'query'=>$query ?? [] ]);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 400);
        }


    }

    public function impressao_conta(Request $request, Agendamento $agendamento)
    {
        try {
            $agendamento->load(
                'profissional',
                'paciente',
                'convenio',
                'local',
                'itens.exame',
                'tipo_atend',
                'situacao',
                'agenda',
                'boleto.forma'
            );

            $empresa = optional($request->user())->empresa;

            $pdf = Pdf::loadView('rpclinica.faturamento.impressao_conta_pdf', compact('agendamento', 'empresa'));
            return $pdf->setPaper('a4', 'portrait')->stream('conta_' . ($agendamento->cd_agendamento ?? 'Atendimento') . '.pdf');

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }


    public function impressao_guia_receb(Request $request, AgendamentoGuia $guia)
    {
        try {
            $guia->load('agendamento.paciente','agendamento.profissional','agendamento.convenio',
                        'agendamento.especialidade','itens.exame.procedimento','situacao_guia' );

            $empresa =  $request->user()->empresa()->first();


            $pdf = Pdf::loadView('rpclinica.faturamento.impressao_guia_receb', compact('guia','empresa'));
            return $pdf->setPaper('a4', 'portrait')->stream('conta_' . ($guia->cd_agendamento_guia ?? 'Guia') . '.pdf');

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function impressaoGuia(Request $request, AgendamentoGuia $guia)
    {

       try {
            $guia->load('agendamento.paciente','agendamento.profissional','agendamento.convenio',
                        'agendamento.especialidade','itens.exame.procedimento','situacao_guia');
            $empresa = optional($request->user())->empresa;


           //  return view('rpclinica.faturamento.impressao_guia', compact('guia'));
            $pdf = Pdf::loadView('rpclinica.faturamento.impressao_guia', compact('guia','empresa'));
            return $pdf->setPaper('a4', 'portrait')->stream('conta_' . ($guia->cd_agendamento_guia ?? 'Guia' ) . '.pdf');

        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }


    }


}
