<?php

class ProdutoRepositorio
{
    private PDO $pdo;

    /**
     * @param PDO $pdo
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    
    private function formarObjeto($dados)
    {
        return new Produto($dados['id'],
            $dados['tipo'],
            $dados['nome'],
            $dados['descricao'],
            $dados['preco'],
            $dados['imagem']);
    }

    public function opcoesCelular(): array {
        $sql1 = "SELECT * FROM produtos WHERE tipo = 'Celular' ORDER BY preco";
        $statement = $this->pdo->query($sql1);
        $produtosCelulares = $statement->fetchAll(PDO::FETCH_ASSOC);

        $dadosCelulares = array_map(function ($celular) {
            return $this->formarObjeto($celular);
        }, $produtosCelulares);
        return $dadosCelulares;
    }
    
    public function opcoesPerifericos(): array 
    {
    $sql2 = "SELECT * FROM produtos WHERE tipo = 'Periférico' ORDER BY preco";
    $statement = $this->pdo->query($sql2);
    $produtosPerifericos = $statement->fetchAll(PDO::FETCH_ASSOC);

    $dadosPerifericos = array_map(function ($perifericos) {
        return $this->formarObjeto($perifericos);
        }, $produtosPerifericos);
        return $dadosPerifericos;
    }

    public function buscarTodos()
{
    $sql = "SELECT * FROM produtos ORDER BY preco";
    $statement = $this->pdo->query($sql);
    $dados = $statement->fetchAll(PDO::FETCH_ASSOC);

    $todosOsDados = array_map(function ($produto){
        return $this->formarObjeto($produto);
    },$dados);

    return $todosOsDados;
}

    public function deletar(int $id)
    {
        $sql = "DELETE FROM produtos WHERE id = ?";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(1,$id);
        $statement->execute();
    }

    public function salvar(Produto $produto)
    {
        $sql = "INSERT INTO produtos (tipo, nome, descricao, preco, imagem) VALUES (?,?,?,?,?)";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(1, $produto->getTipo());
        $statement->bindValue(2, $produto->getNome());
        $statement->bindValue(3, $produto->getDescricao());
        $statement->bindValue(4, $produto->getPreco());
        $statement->bindValue(5, $produto->getImagem());
        $statement->execute();
    }

    public function buscar(int $id)
    {
        $sql = "SELECT * FROM produtos WHERE id = ?";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(1, $id);
        $statement->execute();

        
        $dados = $statement->fetch(PDO::FETCH_ASSOC);

        return $this->formarObjeto($dados);
                
    }

    public function atualizar(Produto $produto)
    {
        $sql = "UPDATE produtos SET tipo = ?, nome = ?, descricao = ?, preco = ? WHERE id = ?";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(1, $produto->getTipo());
        $statement->bindValue(2, $produto->getNome());
        $statement->bindValue(3, $produto->getDescricao());
        $statement->bindValue(4,$produto->getPreco());
        $statement->bindValue(5, $produto->getId());
        $statement->execute();

        if($produto->getImagem() !== 'logo-serenatto.png'){
            
            $this->atualizarFoto($produto);
        }
    }

    private function atualizarFoto(Produto $produto)
    {
        $sql = "UPDATE produtos SET imagem = ? WHERE id = ?";
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(1, $produto->getImagem());
        $statement->bindValue(2, $produto->getId());
        $statement->execute();
    }
}