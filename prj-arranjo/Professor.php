<?php

require_once "Pessoa.php";
require_once "Agenda.php";

class Professor extends Pessoa {
   
    private string $especialidade;
    private int $cargaHorariaSemanal;
    private Agenda $agenda;

    public function __construct(
        
        int $id,
        string $nome,
        string $email,
        string $telefone,
        string $especialidade,
        int $cargaHorariaSemanal,
        Agenda $agenda
    ){
        parent::__construct($id, $nome, $email, $telefone);

        $this->especialidade = $especialidade;
        $this->cargaHorariaSemanal = $cargaHorariaSemanal;
        $this->agenda = $agenda;
    }

    

    public function getEspecialidade(): string {
        return $this->especialidade;
    }

    public function setEspecialidade(string $especialidade): void {
        $this->especialidade = $especialidade;
    }

    public function getCargaHorariaSemanal(): int {
        return $this->cargaHorariaSemanal;
    }

    public function setCargaHorariaSemanal(int $carga): void{
        $this->cargaHorariaSemanal = $carga;
    }

    public function getAgenda(): Agenda{
        return $this->agenda;
    }

    public function setAgenda(Agenda $agenda): void{
        $this->agenda = $agenda;
    }

}