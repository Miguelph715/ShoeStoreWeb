<?php

declare(strict_types=1);

//Cria os roles e as permissoes do RBAC (DbManager) e liga uns aos outros.
//Corre-se na consola: php yii rbac/init

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\db\Query;

class RbacController extends Controller
{
    // php yii rbac/init
    public function actionInit()
    {
        //ponto de acesso ao RBAC: o componente authManager (common/config/main.php)
        $auth = Yii::$app->authManager;
        //guardar os roles ja atribuidos, porque o removeAll tambem os apaga
        $atribuicoes = (new Query())->select(['item_name', 'user_id'])->from($auth->assignmentTable)->all($auth->db);
        //apagar o que ja existir, para poder correr o comando mais do que uma vez
        $auth->removeAll();

        //permissoes do cliente (front-office e app Android)
        $perfil = [
            $this->permissao($auth, 'verPerfil', 'Ver o proprio perfil'),
            $this->permissao($auth, 'editarPerfil', 'Editar o proprio perfil'),
            $this->permissao($auth, 'alterarPassword', 'Mudar a propria password'),
        ];
        $favoritos = [
            $this->permissao($auth, 'verFavoritos', 'Listar os favoritos'),
            $this->permissao($auth, 'adicionarFavorito', 'Marcar um produto como favorito'),
            $this->permissao($auth, 'removerFavorito', 'Tirar um produto dos favoritos'),
        ];
        $carrinho = [
            $this->permissao($auth, 'verCarrinho', 'Ver o carrinho'),
            $this->permissao($auth, 'adicionarAoCarrinho', 'Adicionar ao carrinho'),
            $this->permissao($auth, 'atualizarCarrinho', 'Mudar a quantidade no carrinho'),
            $this->permissao($auth, 'removerDoCarrinho', 'Tirar do carrinho'),
        ];
        $criarEncomenda = $this->permissao($auth, 'criarEncomenda', 'Finalizar uma encomenda');
        $verEncomendasProprias = $this->permissao($auth, 'verEncomendasProprias', 'Ver o historico e o detalhe das proprias encomendas');
        $cancelarEncomendaPropria = $this->permissao($auth, 'cancelarEncomendaPropria', 'Cancelar uma encomenda propria que esteja Pendente');

        //permissoes do gestor (back-office)
        $acederBackoffice = $this->permissao($auth, 'acederBackoffice', 'Entrar no back-office');
        $verDashboard = $this->permissao($auth, 'verDashboard', 'Ver o dashboard do back-office');
        $marcas = $this->crud($auth, 'marcas', ['verMarcas', 'criarMarca', 'editarMarca', 'eliminarMarca']);
        $categorias = $this->crud($auth, 'categorias', ['verCategorias', 'criarCategoria', 'editarCategoria', 'eliminarCategoria']);
        $tamanhos = $this->crud($auth, 'tamanhos', ['verTamanhos', 'criarTamanho', 'editarTamanho', 'eliminarTamanho']);
        $produtos = $this->crud($auth, 'produtos', ['verProdutos', 'criarProduto', 'editarProduto', 'eliminarProduto']);
        $stock = [
            $this->permissao($auth, 'verStock', 'Ver o stock por tamanho'),
            $this->permissao($auth, 'editarStock', 'Alterar o stock por tamanho'),
        ];
        $encomendas = [
            $this->permissao($auth, 'verEncomendas', 'Listar e ver encomendas'),
            $this->permissao($auth, 'alterarEstadoEncomenda', 'Confirmar, enviar e entregar encomendas'),
            $this->permissao($auth, 'cancelarEncomenda', 'Cancelar encomendas'),
        ];

        //permissoes so do admin
        $utilizadores = $this->crud($auth, 'utilizadores', ['verUtilizadores', 'criarUtilizador', 'editarUtilizador', 'eliminarUtilizador']);
        $atribuirRoles = $this->permissao($auth, 'atribuirRoles', 'Atribuir e alterar roles dos utilizadores');
        $metodosPagamento = $this->crud($auth, 'metodos de pagamento', ['verMetodosPagamento', 'criarMetodoPagamento', 'editarMetodoPagamento', 'eliminarMetodoPagamento']);

        //roles e as permissoes de cada um
        $cliente = $auth->createRole('cliente');
        $cliente->description = 'Cliente: usa o front-office e a aplicacao Android';
        $auth->add($cliente);
        foreach ([...$perfil, ...$favoritos, ...$carrinho, $criarEncomenda, $verEncomendasProprias, $cancelarEncomendaPropria] as $p) {
            $auth->addChild($cliente, $p);
        }

        $gestor = $auth->createRole('gestor');
        $gestor->description = 'Gestor de loja: catalogo, stock e encomendas no back-office';
        $auth->add($gestor);
        foreach ([$acederBackoffice, $verDashboard, ...$marcas, ...$categorias, ...$tamanhos, ...$produtos, ...$stock, ...$encomendas] as $p) {
            $auth->addChild($gestor, $p);
        }

        $admin = $auth->createRole('admin');
        $admin->description = 'Administrador: utilizadores, roles e metodos de pagamento (e tudo o que o gestor faz)';
        $auth->add($admin);
        //o admin herda o gestor e acrescenta as suas permissoes
        $auth->addChild($admin, $gestor);
        foreach ([...$utilizadores, $atribuirRoles, ...$metodosPagamento] as $p) {
            $auth->addChild($admin, $p);
        }

        //repor os roles que os utilizadores ja tinham
        foreach ($atribuicoes as $atribuicao) {
            $role = $auth->getRole($atribuicao['item_name']);
            if ($role !== null) {
                $auth->assign($role, $atribuicao['user_id']);
            }
        }

        echo "RBAC criado: 3 roles e 45 permissoes. Atribuicoes repostas: " . count($atribuicoes) . ".\n";
    }

    // php yii rbac/atribuir admin 1
    public function actionAtribuir(string $nomeRole, int $idUtilizador)
    {
        $auth = Yii::$app->authManager;
        //buscar o role que ja foi criado no actionInit
        $role = $auth->getRole($nomeRole);
        if ($role === null) {
            echo "O role $nomeRole nao existe. Corre primeiro: php yii rbac/init\n";
            return;
        }
        //ligar o role ao utilizador (grava na tabela auth_assignment)
        $auth->assign($role, $idUtilizador);
        echo "Role $nomeRole atribuido ao utilizador $idUtilizador.\n";
    }

    //cria as 4 permissoes de um CRUD, pela ordem ver, criar, editar, eliminar
    private function crud($auth, string $recurso, array $nomes)
    {
        $permissoes = [];
        foreach (['Ver', 'Criar', 'Editar', 'Eliminar'] as $i => $verbo) {
            $permissoes[] = $this->permissao($auth, $nomes[$i], "$verbo $recurso");
        }
        return $permissoes;
    }

    //cria a permissao e grava-a na tabela auth_item
    private function permissao($auth, string $nome, string $descricao)
    {
        $p = $auth->createPermission($nome);
        $p->description = $descricao;
        $auth->add($p);
        return $p;
    }
}
