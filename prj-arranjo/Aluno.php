<?php

require_once "Usuarios/Pessoa.php";
require_once "enums/ENivel.php";
require_once "Frequência/Frequencia.php";

class Aluno extends Pessoa {

    private string $dataNascimento;
    private bool $status;
    private ENivel $nivel;
    private int $quantidadeAulasDisponiveis;
    private int $quantidadeAulasMinistradas;
    private float $mensalidade;

    private array $frequencias;

    public function __construct(
        int $id,
        string $nome,
        string $email,
        string $telefone,
        string $dataNascimento,
        ENivel $nivel,
        int $quantidadeAulasDisponiveis,
        int $quantidadeAulasMinistradas,
        float $mensalidade
    ){
        parent::__construct($id, $nome, $email, $telefone);

        $this->dataNascimento = $dataNascimento;
        $this->status = true;
        $this->nivel = $nivel;
        $this->quantidadeAulasDisponiveis = $quantidadeAulasDisponiveis;
        $this->quantidadeAulasMinistradas = $quantidadeAulasMinistradas;
        $this->mensalidade = $mensalidade;
        $this->frequencias = [];
    }

    public function getDataNascimento(): string {
        return $this->dataNascimento;
    }

    public function setDataNascimento(string $dataNascimento): void {
        $this->dataNascimento = $dataNascimento;
    }

    public function getStatus(): bool {
        return $this->status;
    }

    public function setStatus(bool $status): void {
        $this->status = $status;
    }

    public function getNivel(): ENivel {
        return $this->nivel;
    }

    public function setNivel(ENivel $nivel): void {
        $this->nivel = $nivel;
    }

    public function getQuantidadeAulasDisponiveis(): int {
        return $this->quantidadeAulasDisponiveis;
    }

    public function setQuantidadeAulasDisponiveis(int $quantidade): void {
        $this->quantidadeAulasDisponiveis = $quantidade;
    }

    public function getQuantidadeAulasMinistradas(): int {
        return $this->quantidadeAulasMinistradas;
    }

    public function setQuantidadeAulasMinistradas(int $quantidade): void {
        $this->quantidadeAulasMinistradas = $quantidade;
    }

    public function getMensalidade(): float {
        return $this->mensalidade;
    }

    public function setMensalidade(float $mensalidade): void {
        $this->mensalidade = $mensalidade;
    }

    public function getFrequencias(): array {
        return $this->frequencias;
    }

    public function adicionarFrequencia(Frequencia $frequencia): void {
        $this->frequencias[] = $frequencia;
    }

    public function consumirAula(): void {
        if ($this->quantidadeAulasDisponiveis <= 0) {
            throw new Exception("Aluno sem aulas disponíveis");
        }

        $this->quantidadeAulasDisponiveis--;
        $this->quantidadeAulasMinistradas++;
    }
}