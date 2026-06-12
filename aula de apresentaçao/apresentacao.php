<?php

// Classe pai (superclasse)
class Veiculo
{
    // Atributo protegido:
    // Pode ser acessado pela própria classe e pelas classes filhas.
    protected $marca;

    // Método construtor
    // É executado automaticamente quando um objeto é criado.
    public function __construct($marca)
    {
        // Armazena a marca recebida no atributo da classe.
        $this->marca = $marca;
    }

    // Método que poderá ser herdado pelas classes filhas.
    public function ligar()
    {
        echo "Veículo ligado.";
    }
}

// Classe filha que herda tudo de Veiculo
class Carro extends Veiculo
{
    // Método exclusivo da classe Carro
    public function abrirPortaMalas()
    {
        echo "Porta-malas aberto.";
    }
}

// Criação de um objeto da classe Carro.
// O valor "Toyota" é enviado para o construtor da classe pai.
$carro = new Carro("Toyota");

// Chama o método herdado da classe Veiculo.
$carro->ligar();

echo "\n";

// Chama o método próprio da classe Carro.
$carro->abrirPortaMalas();