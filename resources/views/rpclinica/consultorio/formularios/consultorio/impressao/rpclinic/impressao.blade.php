@include('rpclinica.consultorio.formularios.consultorio.impressao.rpclinic.includes.header_footer_padrao',$relatorio)


  <main style="font-family:'OpenSans' ; font-size: 14px; ">
            <div style="margin-left: 15px;   line-height: 0.9; font-size: 12px; ">
                {!! HELPERformatTextoDocumento($relatorio['conteudo']) !!}
            </div>
  </main>
</body>
</html>
