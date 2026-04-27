<?php

abstract class Pessoa  {

    protected int $id;
    protected string $nome;
    protected string $email;
    protected string $telefone;

    public function __construct(int $id, string $nome, string $email, string $telefone){
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;

    }

    public function getId(): int {
        return $this->id;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function setNome(string $nome): void {
        $this->nome = $nome;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getTelefone(): string{
        return $this->telefone;
    }

    public function setTelefone(string $telefone): void{
        $this->telefone = $telefone;
    }
}