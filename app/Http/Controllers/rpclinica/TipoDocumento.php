<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\Motivo as RpclinicaMotivo;
use App\Model\rpclinica\TipoDocumento as RpclinicaTipoDocumento;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TipoDocumento extends Controller
{
    public function index(Request $request) {

        if ($request->query('b')) {
            $tipos = RpclinicaTipoDocumento::where('cd_motivo', $request->b)
                ->orWhere('motivo', 'LIKE', "%{$request->b}%")
                ->get();
        }
        else {
            $tipos = RpclinicaTipoDocumento::all();
        }

        return view('rpclinica.tipo_documento.lista', compact('tipos'));
    }

    public function create()
    {
        return view('rpclinica.tipo_documento.add');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors(['error' => $validator->errors()->first()]);
        }

        try {

            RpclinicaTipoDocumento::create([
                'nm_tipo_doc' => $request->post('descricao'),
                'sn_ativo' => 'S',
                'cd_usuario' => $request->user()->cd_usuario
            ]);

            return redirect()->route('tipo.documento.listar')->with('success', 'Tipo de Documento cadastrado com sucesso!');
        }
        catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Não foi possivel cadastrar o Tipo de Documento.'. $e]);
        }
    }

    public function edit(Request $request, RpclinicaTipoDocumento $tipo) {
        return view('rpclinica.tipo_documento.edit', compact('tipo'));
    }

    public function update(Request $request, RpclinicaTipoDocumento $tipo) {
         $validator = Validator::make($request->all(), [
            'descricao' => 'required|string'
        ]);


        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        try {
            $tipo->update([
                'nm_tipo_doc' => $request->descricao,
                'sn_ativo' => $request->ativo,
                'up_usuario' => $request->user()->cd_usuario
            ]);

             return redirect()->route('tipo.documento.listar')->with('success', 'Tipo de Documento atualizado com sucesso!');
        }
        catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Não foi possivel atualizar o Tipo de Documento.'. $e]);
        }
    }

    public function destroy(RpclinicaTipoDocumento $tipo)
    {
        try {
            $tipo->delete();
        } catch (\Exception $e) {
            abort(500);
        }
    }
}
