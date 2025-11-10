<?php
require_once 'Pessoa.php'; 
//importa a classe 'Pessoa.php'
class Professor extends Pessoa {
    // defini a classe 'Professor' como herdeiro de 'Pessoa'
    private string $disciplina;
    //declaração da variavel tipo string 'disciplina' que é protegida
    private string $email;
    //declaração da variavel tipo string 'email' que é protegida
    private float $salario;
    //declaração da variavel tipo float 'salario' que é protegida
    public function __construct($nome, $idade, $email, $disciplina, $salario) {
        // Construtor da classe Professor
        parent::__construct($nome, $idade);
        //Chama o construtor da classe pai passando os atributos $nome e $idade
        $this->disciplina = $disciplina;
        //atribui o valor do parâmetro $curso à propriedade $disciplina
        $this->email = $email;
        //atribui o valor do parâmetro $curso à propriedade $email
        $this->salario = $salario;
        //atribui o valor do parâmetro $curso à propriedade $salario
    }
    public function getDisciplina() {
        return $this->disciplina;
        // Métodos getters
    }

    public function setDisciplina($disciplina) {
        $this->disciplina = $disciplina;
        // Métodos setters
    }

    public function getSalario() {
        return $this->salario;
        // Métodos getters
    }

    public function setSalario($salario) {
        $this->salario = $salario;
        // Métodos setters
    }

    public function apresentar() {
        //definição da função apresentar que vai retornar um texto com informações de nome, idade, e-mail, disciplina, salario 
        return "Professor: {$this->nome}, Idade: {$this->idade}, Email: {$this->email}, " .
               "Disciplina: {$this->disciplina}, Salário: R$ " . number_format($this->salario, 2, ',', '.');
    }
    public function darAula() {
        // Método próprio da classe Professor retornar o texto abaixo
        return "O professor {$this->nome} está ministrando a aula de {$this->disciplina}.";
    }
    public function getDescricao() {
        //metodo obrigatorio da classe 'Pessoa'
        return "Professor de {$this->disciplina} – Email: {$this->email}";
    }
    public function getTipo() {
        //definição da função getTipo que mostra o valor de 'Aluno'
        return "Professor";
        // retorna 'aluno'
    }
}
?>
