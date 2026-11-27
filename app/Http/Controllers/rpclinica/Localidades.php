<?php


namespace App\Http\Controllers\rpclinica;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\EscalaLocalidade;
use App\Model\rpclinica\EscalaLocalidadeUsuarios;
use Illuminate\Support\Facades\Validator;
use App\Model\rpclinica\Uf;
use App\Model\rpclinica\Usuario;
use Exception;

class Localidades extends Controller
{

    public function index(Request $request)
    {
        if ($request->query('b')) {
            $localidades = EscalaLocalidade::where('cd_escala_localidade', $request->b)
                ->orWhere('nm_localidade', 'LIKE', "%{$request->b}%")
                ->get();
        }
        else {
            $localidades = EscalaLocalidade::all();
        }
        $localidades->load('usuarios.user');
        //dd($localidades->toArray());
        $request['usuarios'] = Usuario::where('sn_ativo', 'S')
        ->whereRaw("cd_profissional is null or cd_profissional = ''")
        ->orderBy('nm_usuario')->get();
        return view('rpclinica.localidade.lista', \compact('request', 'localidades'));
    }

    public function create(Request $request)
    {
        $ufs = Uf::orderBy('nm_uf')->get();
        return view('rpclinica.localidade.add', compact('ufs'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'ativo' => 'required|in:S,N',
            'uf' => 'required|exists:uf,cd_uf',
            'cep' => 'required|string|max:50',
            'cor' => 'required|string|max:100',
            'cidade' => 'required|string|max:100'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors(['error' => $validator->errors()->first()]);
        }

        try {

            EscalaLocalidade::create([
                'nm_localidade' => $request->post('nome'),
                'cd_uf' => $request->post('uf'),
                'ds_cidade' => $request->post('cidade'),
                'sn_ativo' => $request->post('ativo'),
                'cep' => $request->post('cep'),
                'cor' => $request->post('cor'),
                'cd_usuario' => $request->user()->cd_usuario,
            ]);

            return redirect()->route('localidade.listar')->with('success', 'Localidade cadastrada.');

        } catch (Exception $exception) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Não foi possivel cadastrar.']);
        }
    }

    public function edit(EscalaLocalidade $localidade) {

        $ufs = Uf::orderBy('nm_uf')->get();
        return view('rpclinica.localidade.edit', compact('localidade', 'ufs'));

    }

    public function update(Request $request, EscalaLocalidade $localidade) {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'ativo' => 'required|in:S,N',
            'uf' => 'required|exists:uf,cd_uf',
            'cep' => 'required|string|max:50',
            'cor' => 'required|string|max:100',
            'cidade' => 'required|string|max:100'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors(['error' => $validator->errors()->first()]);
        }

        try {

            $localidade->update([
                'nm_localidade' => $request->post('nome'),
                'cd_uf' => $request->post('uf'),
                'ds_cidade' => $request->post('cidade'),
                'sn_ativo' => $request->post('ativo'),
                'cep' => $request->post('cep'),
                'cor' => $request->post('cor'),
                'cd_usuario' => $request->user()->cd_usuario,
            ]);

            return redirect()->route('localidade.listar')->with('success', 'Localidade atualizada.');

        } catch (Exception $exception) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Não foi possivel atualizar a Localidade.']);
        }
    }

    public function delete(EscalaLocalidade $localidade)
    {
        try {
            //dd($localidade->toArray());
            $localidade->delete();
        } catch (\Exception $e) {
            abort(500);
        }
    }

    public function usuarios(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'cd_localidade' => 'required|exists:escala_localidade,cd_escala_localidade',
                'usuario' => 'required|exists:usuarios,cd_usuario',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            EscalaLocalidadeUsuarios::create([
                'cd_escala_localidade' => $request->cd_localidade,
                'cd_usuario' => $request->usuario,
            ]);
            /*
            $usuario = Usuario::find($request->usuario);
            $usuario->localidade = $request->cd_localidade;
            $usuario->save();
            */

            /*
            // Buscar lista atualizada de usuários da localidade
            $usuarios = Usuario::where('localidade', $request->cd_localidade)
                ->where('sn_ativo', 'S')
                ->orderBy('nm_usuario')
                ->get();
            */

            $usuarios = EscalaLocalidadeUsuarios::where('cd_usuario',$request->usuario)->get();
            $Localidades = null;
            foreach ($usuarios as $idx => $usuario) {
                if($idx === 0) {
                    $Localidades = $usuario->cd_escala_localidade;
                }else{
                    $Localidades = $Localidades . ','.$usuario->cd_escala_localidade;
                }
            }

            $usuario = Usuario::find($request->usuario);
            $usuario->localidade = $Localidades;
            $usuario->save();

            $usuarios = EscalaLocalidadeUsuarios::where('cd_escala_localidade', $request->cd_localidade)
                ->with('user')->get();


            return response()->json([
                'success' => true,
                'message' => 'Usuário associado à localidade com sucesso!',
                'usuarios' => $usuarios
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao associar usuário à localidade.' .$e->getMessage()
            ], 500);
        }
    }

    public function removerUsuario(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'cd_usuario' => 'required|exists:usuarios,cd_usuario',
                'cd_localidade' => 'required|exists:escala_localidade,cd_escala_localidade',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            EscalaLocalidadeUsuarios::where('cd_escala_localidade', $request->cd_localidade)
                ->where('cd_usuario', $request->cd_usuario)
                ->delete();
            /*
            $usuario = Usuario::findOrFail($request->cd_usuario);
            $usuario->localidade = null;
            $usuario->save();
            */

            /*
            // Buscar lista atualizada de usuários da localidade
            $usuarios = Usuario::where('localidade', $request->cd_localidade)
                ->where('sn_ativo', 'S')
                ->orderBy('nm_usuario')
                ->get();
            */
            $usuarios = EscalaLocalidadeUsuarios::where('cd_usuario',$request->cd_usuario)->get();
            $Localidades = null;
            foreach ($usuarios as $idx => $usuario) {
                if($idx == 0) {
                    $Localidades = $usuario->cd_escala_localidade;
                }else{
                    $Localidades = $Localidades . ','.$usuario->cd_escala_localidade;
                }
            }
            $usuario = Usuario::find($request->cd_usuario);
            $usuario->localidade = $Localidades;
            $usuario->save();

            $usuarios = EscalaLocalidadeUsuarios::where('cd_escala_localidade', $request->cd_localidade)
                ->with('user')->get();


            return response()->json([
                'success' => true,
                'message' => 'Usuário removido da localidade com sucesso!',
                'usuarios' => $usuarios
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover usuário da localidade: ' . $e->getMessage()
            ], 500);
        }
    }

}
