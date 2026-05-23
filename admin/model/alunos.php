<?php

require_once('banco.php');

class alunos
{

    public $id;
    public $nome_completo;
    public $cpf;
    public $data_nascimento;
    public $telefone;
    public $email;
    public $id_plano;

    public function cadastrar()
    {

        $sql = "INSERT INTO alunos
                (nome_completo, cpf, data_nascimento, telefone, email, id_plano)
                VALUES (?, ?, ?, ?, ?, ?)";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome_completo,
            $this->cpf,
            $this->data_nascimento,
            $this->telefone,
            $this->email,
            $this->id_plano

        ]);

        Banco::desconectar();

        return $comando->rowCount();
    }

    public function listar()
    {

        $sql = "SELECT alunos.*,
               planos.nome_plano,
               planos.valor_mensal
        FROM alunos
        INNER JOIN planos
        ON alunos.id_plano = planos.id";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute();

        $resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $resultado;
    }

    public function listarPorId()
    {

        $sql = "SELECT * FROM alunos WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->id

        ]);

        $resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $resultado;
    }

    public function atualizar()
    {

        $sql = "UPDATE alunos
                SET nome_completo = ?,
                    cpf = ?,
                    data_nascimento = ?,
                    telefone = ?,
                    email = ?,
                    id_plano = ?
                WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome_completo,
            $this->cpf,
            $this->data_nascimento,
            $this->telefone,
            $this->email,
            $this->id_plano,
            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();
    }

    public function apagar()
    {

        $sql = "DELETE FROM alunos WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();
    }
}
