<?php

require_once "ETipoMaterial.php";
require_once "Professor.php";

class Material {

    private int $idMaterial;
    private string $titulo;
    private ETipoMaterial $tipo;
    private string $descricao;
    private string $dataCadastro;

    private Professor $professor;

    public function __construct(int $idMaterial, string $titulo, ETipoMaterial $tipo, string $descricao,
        string $dataCadastro, Professor $professor)
    {
        $this->idMaterial = $idMaterial;
        $this->titulo = $titulo;
        $this->tipo = $tipo;
        $this->descricao = $descricao;
        $this->dataCadastro = $dataCadastro;
        $this->professor = $professor;
    }

    public function getIdMaterial(): int {
        return $this->idMaterial;
    }

    public function setIdMaterial(int $id): void {
        $this->idMaterial = $id;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void {
        $this->titulo = $titulo;
    }

    public function getTipo(): ETipoMaterial {
        return $this->tipo;
    }

    public function setTipo(ETipoMaterial $tipo): void {
        $this->tipo = $tipo;
    }

    public function getDescricao(): string {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): void {
        $this->descricao = $descricao;
    }

    public function getDataCadastro(): string {
        return $this->dataCadastro;
    }

    public function setDataCadastro(string $data): void {
        $this->dataCadastro = $data;
    }

    public function getProfessor(): Professor {
        return $this->professor;
    }

    public function setProfessor(Professor $professor): void {
        $this->professor = $professor;
    }

}