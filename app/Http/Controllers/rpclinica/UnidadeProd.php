<?php


namespace App\Http\Controllers\rpclinica;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\ProdutoUnidade;
use App\Model\rpclinica\TipoAjuste;
use Exception;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Route;

class UnidadeProd extends Controller
{

    public function index(Request $request) {


        if ($request->has('b') && $request->query('b')) {
            $tipos = ProdutoUnidade::where('cd_produto_unid', $request->b)
                ->orWhere('nm_unidade', 'LIKE', "%$request->b%")
                ->orWhere('cd_unidade', 'LIKE', "%$request->b%")
                ->get();
        } else {
            $tipos = ProdutoUnidade::all();
        }

        return view('rpclinica.unidade_prod.lista', compact('tipos'));
    }

    public function create(Request $request) {
        return view('rpclinica.unidade_prod.add');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|string',
            'unidade' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors(['error' => $validator->errors()->first()]);
        }

        try {
            ProdutoUnidade::create([
                'nm_unidade' => $request->post('descricao'),
                'cd_unidade' => $request->post('unidade'),
                'sn_ativo' => 'S',
                'cd_usuario' => $request->user()->cd_usuario,
            ]);

            return redirect()->route('unidade.prod.listar')->with('success', 'Unidade de estoque cadastrada com sucesso!');
        }
        catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Não foi possivel cadastrar a unidade de estoque. '.$e->getMessage()]);
        }
    }

    public function edit(ProdutoUnidade $unidade) {
        return view('rpclinica.unidade_prod.edit', compact('unidade'));
    }

    public function update(Request $request, ProdutoUnidade $unidade){
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|string',
            'unidade' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors(['error' => $validator->errors()->first()]);
        }

        try {
            $unidade->update([
                'nm_unidade' => $request->post('descricao'),
                'cd_unidade' => $request->post('unidade'),
                'sn_ativo' => ($request->post('sn_ativo')) ? 'S' : 'N',
                'up_cadastro' => date('Y-m-d H:i:s'),
                'up_usuario' => $request->user()->cd_usuario,
            ]);

            return redirect()->route('unidade.prod.listar')->with('success', 'Unidade de estoque atualizada com sucesso!');
        }
        catch (Exception $e) {
            return redirect()->back()->withInput()->withErrors(['error' => 'Não foi possivel atualizar a unidade de estoque. '.$e->getMessage()]);
        }
    }

    public function delete(ProdutoUnidade $unidade){
        try {
            $unidade->delete();
        }
        catch(Exception $e) {
            abort(500);
        }
    }
}
