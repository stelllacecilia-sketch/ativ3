<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrincipalController extends Controller
{
    /**
     * Exibe a página "Sobre Nós".
     *
     * @return \Illuminate\View\View
     */
    public function sobreNos()
    {
        return view('sobreNos');
    }

    /**
     * Exibe a página "Contato" com o formulário.
     *
     * @return \Illuminate\View\View
     */
    public function contato()
    {
        return view('contato');
    }

    /**
     * Recebe os dados do formulário de contato e os exibe na tela.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    public function salvarContato(Request $request)
    {
        // Aqui, o Laravel já coloca os dados do formulário na variável $request.
        // Você pode acessar os dados pelo nome do campo do formulário.
        $nome = $request->input('nome');
        $email = $request->input('email');
        $telefone = $request->input('telefone');
        $mensagem = $request->input('mensagem');

        // Retorna uma string com todos os dados para exibir na tela.
        // Isso cumpre o requisito de forma simples e direta.
        return "
            Nome: {$nome} <br>
            E-mail: {$email} <br>
            Telefone: {$telefone} <br>
            Mensagem: {$mensagem}
        ";
    }
}
