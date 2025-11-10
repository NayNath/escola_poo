<?php
abstract class Pessoa{
    //definição de uma classe abstrata com o nome 'Pessoa'
    protected string $nome;
    //declaração da variavel tipo string 'nome' que é protegida
    protected int $idade;
    //declaração da variavel tipo int 'idade' que é protegida
    public function __construct(string $nome,int $idade){
        //definição do metodo construtor que passa dois parametros 'nome' e 'idade'
        $this->nome = $nome;
        //atribui o valor do parâmetro $nome à propriedade $nome
        $this->idade = $idade;
        //atribui o valor do parâmetro $idade à propriedade $idade
    }
    public function getNome(){
        //definição da função getNome que mostra o valor de 'nome' quando chamado
        return $this->nome;
        //retorna o valor de 'nome'
    }
    public function getIdade(){
        //definição da função getIdade que mostra o valor de 'idade' quando chamado
        return $this->idade;
        //retorna o valor de 'idade'
    }
    abstract public function getDescricao();
    //Declara um método abstrato o que obriga a classe filha a inplementar esse metodo
}

?>