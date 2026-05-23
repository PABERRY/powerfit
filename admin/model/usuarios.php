<?php

require_once('banco.php');

class usuarios
{
    // atributos (id. nome. email. senha)
    public $id;
    public $nome_completo;
    public $email;
    public $senha;
    public $tipo;
    // metodos: cadastrar(insert) e logar(select)

    public function cadastrar()
    {
        $sql = "INSERT INTO usuarios
            (nome_completo, email, senha, tipo)
            VALUES (?, ?, ?, ?)";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute([
            $this->nome_completo,
            $this->email,
            hash('sha256', $this->senha),
            $this->tipo
        ]);

        Banco::desconectar();

        return $comando->rowCount();
    }

    public function logar()
    {
        $sql = "SELECT * FROM usuarios WHERE email = ? AND senha = ?";
        $banco = Banco::conectar();
        $comando = $banco->prepare($sql);
        $comando->execute([
            $this->email,
            hash('sha256', $this->senha)
        ]);
        $arr_resultado = $comando->fetchAll(PDO::FETCH_ASSOC);
        Banco::desconectar();
        return $arr_resultado;
    }
    public function listar()
    {

        $sql = "SELECT * FROM usuarios";

        $banco = Banco::conectar();

        $comando = $banco->prepare($sql);

        $comando->execute();

        $resultado = $comando->fetchAll(PDO::FETCH_ASSOC);

        Banco::desconectar();

        return $resultado;
    }
   
public function listarPorId()
{

    $sql = "SELECT * FROM usuarios WHERE id = ?";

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

    $sql = "UPDATE usuarios
            SET nome_completo = ?,
                email = ?,
                senha = ?,
                tipo = ?
            WHERE id = ?";

    $banco = Banco::conectar();

    $comando = $banco->prepare($sql);

    $comando->execute([

        $this->nome_completo,
        $this->email,
        hash('sha256', $this->senha),
        $this->tipo,
        $this->id

    ]);

    Banco::desconectar();

    return $comando->rowCount();

}

public function apagar()
{

    $sql = "DELETE FROM usuarios WHERE id = ?";

    $banco = Banco::conectar();

    $comando = $banco->prepare($sql);

    $comando->execute([

        $this->id

    ]);

    Banco::desconectar();

    return $comando->rowCount();

}
}
