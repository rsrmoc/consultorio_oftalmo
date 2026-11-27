<?php


namespace App\Http\Controllers\app_rpclinic;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\rpclinica\procedimento\ProcedimentosRequest;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\Classificacao;
use App\Model\rpclinica\EscalaMedica;
use App\Model\rpclinica\EscalaRepasse;
use App\Model\rpclinica\PerfilApp;
use App\Model\rpclinica\Procedimento;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Inicial extends Controller
{

    public function index(Request $request)
    {
        $user =   Auth::guard('rpclinica')->user();
        $perfis=PerfilApp::where('perfil_app.cd_perfil_app',$user->cd_perfil_app)->first();

        if($perfis->perfil=='localidade'){
            return redirect()->route('app.escala.localidade');
        }
        if($perfis->perfil=='escala'){
            $Opcao01=EscalaMedica::where('cd_profissional', $user->cd_profissional)
                ->whereIn('situacao', ['Agendado','Confirmado','Finalizado'])->count();
            $Opcao02=EscalaRepasse::where('cd_profissional', $user->cd_profissional)
                ->whereIn('situacao', ['Aberta','Fechada'])->count();
        }
        if($perfis->perfil=='consultorio'){
            $query=Agendamento::where('cd_profissional', $user->cd_profissional)
                ->selectRaw("
                count(case when ifnull(sn_atendimento,'')<>'S' then 1 else 0 end) as agendado,
                count(case when ifnull(sn_atendimento,'')='S' then 1 else 0 end) as atendimento ")
                ->whereRaw("ifnull(sn_atendimento,'')<>'S'")
                ->whereRaw("date_format(dt_agenda,'%Y-%m')='".date('Y-m')."'")
                ->first();
                $Opcao01=$query->agendado ?? 0;
                $Opcao02=$query->atendimento ?? 0;
        }



        return view('app_rpclinic.inicial.inicial',compact('perfis','Opcao01','Opcao02'));
    }

    public function permission(Request $request)
    {
        $attemptedUrl = $request['path'] ?? 'erro desconhecido';
        return view('app_rpclinic.permission.permission', [
            'attemptedUrl' => $attemptedUrl
        ]);
    }

    public function notFound(Request $request)
    {
        return view('app_rpclinic.errors.not-found');
    }

    public function alterar(Request $request)
    {
        return view('app_rpclinic.inicial.alterar_senha');
    }

    public function updateSenha(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'senha_atual' => 'required|string',
            'senha' => 'required|string|min:6',
            'senha_confirmacao' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {

                return response()->json(['message' => $validator->errors()->first()], 500);
        }

        if ($request->senha !== $request->senha_confirmacao) {
                return response()->json(['message' => 'A confirmação de senha não corresponde.'], 500);
        }

        try {

            $user = Auth::guard('rpclinica')->user();

            if (!Hash::check($request->senha_atual, $user->password)) {

                return response()->json(['message' => 'A senha atual está incorreta.'], 500);
            }

            DB::beginTransaction();

            $user->password =  Hash::make($request->senha);
            $user->primeiro_acesso = now();
            $user->save();

            DB::commit();

            return response()->json(['message' => 'Senha alterada com sucesso!']);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Ocorreu um erro ao alterar a senha. Tente novamente. <br>' .$e->getMessage()], 500);
        }
    }

}
