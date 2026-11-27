<?php


namespace App\Http\Controllers\app_rpclinic;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\rpclinica\procedimento\ProcedimentosRequest;
use App\Model\rpclinica\AppConfig;
use App\Model\rpclinica\Classificacao;
use App\Model\rpclinica\Procedimento;
use App\Model\rpclinica\Usuario;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Model\rpclinica\PerfilApp;

class Login extends Controller
{

    public function index(Request $request)
    {
        //$business = DB::connection('master')->table('empresas_app')->get();

        //echo $userName = request()->cookie('namesdsaaa');

        $business=[];
        return view('app_rpclinic.login.login', compact('business'));
    }

    public function login(Request $request) {

        $validator = Validator::make($request->all(), [
            'business' => 'nullable',
            'email' => 'required|string',
            'password' => 'required|string|min:2',
            'remember' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->route('app.login');
        }

        try {

            $telas = AppConfig::where('id','app')->first();
            if($telas==null){
              throw new Exception('App não configurado!');
            }

            if($telas->app=='nao'){
              throw new Exception('Base de dados não esta permitido para esse App!');
            }

            if (!Auth::guard('rpclinica')->attempt($request->only(['email', 'password']), ($request->remember ? true: false)))
                throw new Exception('Email ou senha inválidos!');

            // Pegar o usuário autenticado e verificar na tabela usuarios
            $user = Auth::guard('rpclinica')->user();

            if($user->cd_perfil_app==null){
              throw new Exception('Usuario não configurado para acesso o App!');
            }

            $database = DB::connection('master')->table('databases_clients')->select('*')->where('domain', request()->getHost())->first();
            Cookie::queue(
                'business',
                json_encode([
                    'name' => 'App',
                    'host' => $database->host,
                    'username' => $database->username,
                    'password' => $database->password,
                    'database' => $database->database
                ]),
                2628000
            );

            $telas = PerfilApp::find($user->cd_perfil_app);

            // Atualizar informações do usuário
            $user->update([
                'app_name' => $telas->perfil,
                'acesso_app' => now()
            ]);

            if($telas->perfil == 'localidade'){
                return redirect()->route('app.escala.localidade');
            } else {
                return redirect()->route('app.inicial');
            }

        }
        catch(Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function logout() {
        Auth::guard('rpclinica')->logout();
        Cookie::queue(Cookie::forget('business'));

        return redirect()->route('app.login');
    }
}
