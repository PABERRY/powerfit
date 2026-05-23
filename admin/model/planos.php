<?php

require_once('banco.php');

class planos
{

    public $id;
    public $nome_plano;
    public $valor_mensal;
    public $duracao_meses;

    public function cadastrar()
    {

        $sql = "INSERT INTO planos
                (nome_plano, valor_mensal, duracao_meses)
                VALUES (?, ?, ?)";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome_plano,
            $this->valor_mensal,
            $this->duracao_meses

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

    public function listar()
    {

        $sql = "SELECT * FROM planos";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute();

        $resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $resultado;

    }

    public function listarPorId()
    {

        $sql = "SELECT * FROM planos WHERE id = ?";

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

        $sql = "UPDATE planos
                SET nome_plano = ?,
                    valor_mensal = ?,
                    duracao_meses = ?
                WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->nome_plano,
            $this->valor_mensal,
            $this->duracao_meses,
            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

    public function apagar()
    {

        $sql = "DELETE FROM planos WHERE id = ?";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([

            $this->id

        ]);

        Banco::desconectar();

        return $comando->rowCount();

    }

}

?>