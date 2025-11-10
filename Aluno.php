<?php
require_once 'Pessoa.php';
//importa a classe 'Pessoa.php'
class Aluno extends Pessoa {
    // defini a classe 'Aluno' como herdeiro de 'Pessoa'
    private string $curso;
    //declaração da variavel tipo string 'curso' que é protegida
    private float $nota;
    //declaração da variavel tipo float 'nota' que é protegida
    public function __construct(string $nome, int $idade, string $curso, float $nota) {
    //definição do metodo construtor que passa dois parametros 'nome' e 'idade' (que vieram da classe 'Pessoa'), 'curso', 'nota'
        parent::__construct($nome, $idade);
        //Chama o construtor da classe pai passando os atributos $nome e $idade
        $this->curso = $curso;
        //atribui o valor do parâmetro $curso à propriedade $curso
        $this->nota = $nota;
        //atribui o valor do parâmetro $nota à propriedade $nota
    }
    public function getDescricao() {
        //definição da função getDescricao que mostra o valor de 'curso','nota' e 'status' quando chamado
        $status = $this->nota >= 6 ? "Aprovado" : "Reprovado";
        //compara o valor de nota e o classifica como 'aprovado' se a nota for maior ou igual a 6, e 'reprovado' se a nota for menor de 6
        return "Aluno do curso de {$this->curso} – Nota: {$this->nota} ({$status})";
        //retorma a mensagem + o curso + a nota e se o aluno foi aprovado ou reprovado 
    }
    public function getTipo() {
        //definição da função getTipo que mostra o valor de 'Aluno'
        return "Aluno";
        // retorna 'aluno'
    }
}
?>