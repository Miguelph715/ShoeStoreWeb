<?php

declare(strict_types=1);

//Cria os roles e as permissoes do RBAC: php yii rbac/init

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\db\Query;

class RbacController extends Controller
{
    // php yii rbac/init
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        //guardar os roles ja atribuidos (o removeAll tambem os apaga)
        $atribuicoes = (new Query())->select(['item_name', 'user_id'])->from($auth->assignmentTable)->all($auth->db);
        $auth->removeAll();

        //---------- permissoes do cliente

        //perfil
        $verPerfil = $auth->createPermission('verPerfil');
        $verPerfil->description = 'Ver o proprio perfil';
        $auth->add($verPerfil);
        $editarPerfil = $auth->createPermission('editarPerfil');
        $editarPerfil->description = 'Editar o proprio perfil';
        $auth->add($editarPerfil);
        $alterarPassword = $auth->createPermission('alterarPassword');
        $alterarPassword->description = 'Mudar a propria password';
        $auth->add($alterarPassword);

        //favoritos
        $verFavoritos = $auth->createPermission('verFavoritos');
        $verFavoritos->description = 'Listar os favoritos';
        $auth->add($verFavoritos);
        $adicionarFavorito = $auth->createPermission('adicionarFavorito');
        $adicionarFavorito->description = 'Marcar um produto como favorito';
        $auth->add($adicionarFavorito);
        $removerFavorito = $auth->createPermission('removerFavorito');
        $removerFavorito->description = 'Tirar um produto dos favoritos';
        $auth->add($removerFavorito);

        //carrinho
        $verCarrinho = $auth->createPermission('verCarrinho');
        $verCarrinho->description = 'Ver o carrinho';
        $auth->add($verCarrinho);
        $adicionarAoCarrinho = $auth->createPermission('adicionarAoCarrinho');
        $adicionarAoCarrinho->description = 'Adicionar ao carrinho';
        $auth->add($adicionarAoCarrinho);
        $atualizarCarrinho = $auth->createPermission('atualizarCarrinho');
        $atualizarCarrinho->description = 'Mudar a quantidade no carrinho';
        $auth->add($atualizarCarrinho);
        $removerDoCarrinho = $auth->createPermission('removerDoCarrinho');
        $removerDoCarrinho->description = 'Tirar do carrinho';
        $auth->add($removerDoCarrinho);

        //encomendas do cliente
        $criarEncomenda = $auth->createPermission('criarEncomenda');
        $criarEncomenda->description = 'Finalizar uma encomenda';
        $auth->add($criarEncomenda);
        $verEncomendasProprias = $auth->createPermission('verEncomendasProprias');
        $verEncomendasProprias->description = 'Ver o historico e o detalhe das proprias encomendas';
        $auth->add($verEncomendasProprias);
        $cancelarEncomendaPropria = $auth->createPermission('cancelarEncomendaPropria');
        $cancelarEncomendaPropria->description = 'Cancelar uma encomenda propria que esteja Pendente';
        $auth->add($cancelarEncomendaPropria);

        //---------- permissoes do gestor

        //back-office
        $acederBackoffice = $auth->createPermission('acederBackoffice');
        $acederBackoffice->description = 'Entrar no back-office';
        $auth->add($acederBackoffice);
        $verDashboard = $auth->createPermission('verDashboard');
        $verDashboard->description = 'Ver o dashboard do back-office';
        $auth->add($verDashboard);

        //marcas
        $verMarcas = $auth->createPermission('verMarcas');
        $verMarcas->description = 'Ver marcas';
        $auth->add($verMarcas);
        $criarMarca = $auth->createPermission('criarMarca');
        $criarMarca->description = 'Criar marcas';
        $auth->add($criarMarca);
        $editarMarca = $auth->createPermission('editarMarca');
        $editarMarca->description = 'Editar marcas';
        $auth->add($editarMarca);
        $eliminarMarca = $auth->createPermission('eliminarMarca');
        $eliminarMarca->description = 'Eliminar marcas';
        $auth->add($eliminarMarca);

        //categorias
        $verCategorias = $auth->createPermission('verCategorias');
        $verCategorias->description = 'Ver categorias';
        $auth->add($verCategorias);
        $criarCategoria = $auth->createPermission('criarCategoria');
        $criarCategoria->description = 'Criar categorias';
        $auth->add($criarCategoria);
        $editarCategoria = $auth->createPermission('editarCategoria');
        $editarCategoria->description = 'Editar categorias';
        $auth->add($editarCategoria);
        $eliminarCategoria = $auth->createPermission('eliminarCategoria');
        $eliminarCategoria->description = 'Eliminar categorias';
        $auth->add($eliminarCategoria);

        //tamanhos
        $verTamanhos = $auth->createPermission('verTamanhos');
        $verTamanhos->description = 'Ver tamanhos';
        $auth->add($verTamanhos);
        $criarTamanho = $auth->createPermission('criarTamanho');
        $criarTamanho->description = 'Criar tamanhos';
        $auth->add($criarTamanho);
        $editarTamanho = $auth->createPermission('editarTamanho');
        $editarTamanho->description = 'Editar tamanhos';
        $auth->add($editarTamanho);
        $eliminarTamanho = $auth->createPermission('eliminarTamanho');
        $eliminarTamanho->description = 'Eliminar tamanhos';
        $auth->add($eliminarTamanho);

        //produtos
        $verProdutos = $auth->createPermission('verProdutos');
        $verProdutos->description = 'Ver produtos';
        $auth->add($verProdutos);
        $criarProduto = $auth->createPermission('criarProduto');
        $criarProduto->description = 'Criar produtos';
        $auth->add($criarProduto);
        $editarProduto = $auth->createPermission('editarProduto');
        $editarProduto->description = 'Editar produtos';
        $auth->add($editarProduto);
        $eliminarProduto = $auth->createPermission('eliminarProduto');
        $eliminarProduto->description = 'Eliminar produtos';
        $auth->add($eliminarProduto);

        //stock
        $verStock = $auth->createPermission('verStock');
        $verStock->description = 'Ver o stock por tamanho';
        $auth->add($verStock);
        $editarStock = $auth->createPermission('editarStock');
        $editarStock->description = 'Alterar o stock por tamanho';
        $auth->add($editarStock);

        //encomendas
        $verEncomendas = $auth->createPermission('verEncomendas');
        $verEncomendas->description = 'Listar e ver encomendas';
        $auth->add($verEncomendas);
        $alterarEstadoEncomenda = $auth->createPermission('alterarEstadoEncomenda');
        $alterarEstadoEncomenda->description = 'Confirmar, enviar e entregar encomendas';
        $auth->add($alterarEstadoEncomenda);
        $cancelarEncomenda = $auth->createPermission('cancelarEncomenda');
        $cancelarEncomenda->description = 'Cancelar encomendas';
        $auth->add($cancelarEncomenda);

        //---------- permissoes do admin

        //utilizadores
        $verUtilizadores = $auth->createPermission('verUtilizadores');
        $verUtilizadores->description = 'Ver utilizadores';
        $auth->add($verUtilizadores);
        $criarUtilizador = $auth->createPermission('criarUtilizador');
        $criarUtilizador->description = 'Criar utilizadores';
        $auth->add($criarUtilizador);
        $editarUtilizador = $auth->createPermission('editarUtilizador');
        $editarUtilizador->description = 'Editar utilizadores';
        $auth->add($editarUtilizador);
        $eliminarUtilizador = $auth->createPermission('eliminarUtilizador');
        $eliminarUtilizador->description = 'Eliminar utilizadores';
        $auth->add($eliminarUtilizador);
        $atribuirRoles = $auth->createPermission('atribuirRoles');
        $atribuirRoles->description = 'Atribuir e alterar roles dos utilizadores';
        $auth->add($atribuirRoles);

        //metodos de pagamento
        $verMetodosPagamento = $auth->createPermission('verMetodosPagamento');
        $verMetodosPagamento->description = 'Ver metodos de pagamento';
        $auth->add($verMetodosPagamento);
        $criarMetodoPagamento = $auth->createPermission('criarMetodoPagamento');
        $criarMetodoPagamento->description = 'Criar metodos de pagamento';
        $auth->add($criarMetodoPagamento);
        $editarMetodoPagamento = $auth->createPermission('editarMetodoPagamento');
        $editarMetodoPagamento->description = 'Editar metodos de pagamento';
        $auth->add($editarMetodoPagamento);
        $eliminarMetodoPagamento = $auth->createPermission('eliminarMetodoPagamento');
        $eliminarMetodoPagamento->description = 'Eliminar metodos de pagamento';
        $auth->add($eliminarMetodoPagamento);

        //---------- roles

        //role cliente
        $cliente = $auth->createRole('cliente');
        $cliente->description = 'Cliente: usa o front-office e a aplicacao Android';
        $auth->add($cliente);
        $auth->addChild($cliente, $verPerfil);
        $auth->addChild($cliente, $editarPerfil);
        $auth->addChild($cliente, $alterarPassword);
        $auth->addChild($cliente, $verFavoritos);
        $auth->addChild($cliente, $adicionarFavorito);
        $auth->addChild($cliente, $removerFavorito);
        $auth->addChild($cliente, $verCarrinho);
        $auth->addChild($cliente, $adicionarAoCarrinho);
        $auth->addChild($cliente, $atualizarCarrinho);
        $auth->addChild($cliente, $removerDoCarrinho);
        $auth->addChild($cliente, $criarEncomenda);
        $auth->addChild($cliente, $verEncomendasProprias);
        $auth->addChild($cliente, $cancelarEncomendaPropria);

        //role gestor
        $gestor = $auth->createRole('gestor');
        $gestor->description = 'Gestor de loja: catalogo, stock e encomendas no back-office';
        $auth->add($gestor);
        $auth->addChild($gestor, $acederBackoffice);
        $auth->addChild($gestor, $verDashboard);
        $auth->addChild($gestor, $verMarcas);
        $auth->addChild($gestor, $criarMarca);
        $auth->addChild($gestor, $editarMarca);
        $auth->addChild($gestor, $eliminarMarca);
        $auth->addChild($gestor, $verCategorias);
        $auth->addChild($gestor, $criarCategoria);
        $auth->addChild($gestor, $editarCategoria);
        $auth->addChild($gestor, $eliminarCategoria);
        $auth->addChild($gestor, $verTamanhos);
        $auth->addChild($gestor, $criarTamanho);
        $auth->addChild($gestor, $editarTamanho);
        $auth->addChild($gestor, $eliminarTamanho);
        $auth->addChild($gestor, $verProdutos);
        $auth->addChild($gestor, $criarProduto);
        $auth->addChild($gestor, $editarProduto);
        $auth->addChild($gestor, $eliminarProduto);
        $auth->addChild($gestor, $verStock);
        $auth->addChild($gestor, $editarStock);
        $auth->addChild($gestor, $verEncomendas);
        $auth->addChild($gestor, $alterarEstadoEncomenda);
        $auth->addChild($gestor, $cancelarEncomenda);

        //role admin
        $admin = $auth->createRole('admin');
        $admin->description = 'Administrador: utilizadores, roles e metodos de pagamento (e tudo o que o gestor faz)';
        $auth->add($admin);
        //o admin herda as permissoes do gestor
        $auth->addChild($admin, $gestor);
        $auth->addChild($admin, $verUtilizadores);
        $auth->addChild($admin, $criarUtilizador);
        $auth->addChild($admin, $editarUtilizador);
        $auth->addChild($admin, $eliminarUtilizador);
        $auth->addChild($admin, $atribuirRoles);
        $auth->addChild($admin, $verMetodosPagamento);
        $auth->addChild($admin, $criarMetodoPagamento);
        $auth->addChild($admin, $editarMetodoPagamento);
        $auth->addChild($admin, $eliminarMetodoPagamento);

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
        $role = $auth->getRole($nomeRole);
        if ($role === null) {
            echo "O role $nomeRole nao existe. Corre primeiro: php yii rbac/init\n";
            return;
        }
        //grava na tabela auth_assignment
        $auth->assign($role, $idUtilizador);
        echo "Role $nomeRole atribuido ao utilizador $idUtilizador.\n";
    }
}
