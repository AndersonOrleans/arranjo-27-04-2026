<?php

require_once "enums/ETipoDeAula.php";
require_once "Professores/Professor.php";
require_once "Frequência/Frequencia.php";

class Aula {

    private int $idAula;
    private string $data;
    private string $horaInicio;
    private int $duracao;
    private string $observacao;
    private ETipoDeAula $tipoAula;

    private Professor $professor;
    private array $frequencias;

    public function __construct(
        int $idAula,
        string $data,
        string $horaInicio,
        int $duracao,
        string $observacao,
        ETipoDeAula $tipoAula,
        Professor $professor
    ){
        $this->idAula = $idAula;
        $this->data = $data;
        $this->horaInicio = $horaInicio;
        $this->duracao = $duracao;
        $this->observacao = $observacao;
        $this->tipoAula = $tipoAula;
        $this->professor = $professor;
        $this->frequencias = [];
    }

    public function getIdAula(): int {
        return $this->idAula;
    }

    public function setIdAula(int $id): void {
        $this->idAula = $id;
    }

    public function getData(): string {
        return $this->data;
    }

    public function setData(string $data): void {
        $this->data = $data;
    }

    public function getHoraInicio(): string {
        return $this->horaInicio;
    }

    public function setHoraInicio(string $hora): void {
        $this->horaInicio = $hora;
    }

    public function getDuracao(): int {
        return $this->duracao;
    }

    public function setDuracao(int $duracao): void {
        $this->duracao = $duracao;
    }

    public function getObservacao(): string {
        return $this->observacao;
    }

    public function setObservacao(string $observacao): void {
        $this->observacao = $observacao;
    }

    public function getTipoAula(): ETipoDeAula {
        return $this->tipoAula;
    }

    public function setTipoAula(ETipoDeAula $tipoAula): void {
        $this->tipoAula = $tipoAula;
    }

    public function getProfessor(): Professor {
        return $this->professor;
    }

    public function setProfessor(Professor $professor): void {
        $this->professor = $professor;
    }

    public function getFrequencias(): array {
        return $this->frequencias;
    }

    public function adicionarFrequencia(Frequencia $frequencia): void {

        foreach ($this->frequencias as $f) {
            if ($f->getAluno() === $frequencia->getAluno()) {
                throw new Exception("Aluno já vinculado à aula");
            }
        }

        $this->frequencias[] = $frequencia;
    }

    public function removerFrequencia(Frequencia $frequencia): void {

        foreach ($this->frequencias as $key => $f) {
            if ($f === $frequencia) {
                unset($this->frequencias[$key]);
            }
        }

        $this->frequencias = array_values($this->frequencias);
    }
}