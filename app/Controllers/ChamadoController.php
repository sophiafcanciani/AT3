<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;
use Throwable;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        $this->chamadoModel = new Chamado();
    }

    // Listagem HTML principal
    public function index(): void
    {
        $chamados = $this->chamadoModel->listarTodos();

        $this->render('chamados/index', [
            'chamados' => $chamados,
            'sucesso'  => $this->getFlash('flash_sucesso'),
            'erro'     => $this->getFlash('flash_erro'),
        ]);
    }

    // Nível 1: Exibe o formulário de edição (GET /chamado/editar/1)
    public function editar(string $id = '0'): void
    {
        $chamadoId = (int) $id;

        if ($chamadoId <= 0) {
            $this->setFlash('flash_erro', 'ID de chamado inválido.');
            $this->redirect('/chamado/index');
        }

        $chamado = $this->chamadoModel->buscarPorId($chamadoId);

        if ($chamado === null) {
            $this->setFlash('flash_erro', 'Chamado não encontrado.');
            $this->redirect('/chamado/index');
        }

        $this->render('chamados/editar', [
            'chamado' => $chamado,
            'erro'    => $this->getFlash('flash_erro'),
            'old'     => $this->getFlash('flash_old', []),
        ]);
    }

    // Níveis 1 e 2: Processa a edição via POST + PRG + Regra de Negócio
    public function atualizar(): void
    {
        $this->exigirMetodoPost();

        $id         = (int) ($_POST['id'] ?? 0);
        $titulo     = trim((string) ($_POST['titulo'] ?? ''));
        $descricao  = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? ''));
        $status     = trim((string) ($_POST['status'] ?? ''));

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);

        if ($chamadoAtual === null) {
            $this->setFlash('flash_erro', 'Chamado não encontrado para atualização.');
            $this->redirect('/chamado/index');
        }

        // Validação de entrada + Preservação de dados digitados (flash_old)
        $erroValidacao = $this->validarDadosChamado($titulo, $descricao, $prioridade, $status);
        if ($erroValidacao !== null) {
            $this->setFlash('flash_erro', $erroValidacao);
            $this->setFlash('flash_old', $_POST);
            $this->redirect("/chamado/editar/{$id}");
        }

        // Nível 2 — Regra de Negócio: Chamado Concluído não pode ter prioridade alterada
        if ($chamadoAtual['status'] === 'Concluido' && $prioridade !== $chamadoAtual['prioridade']) {
            $this->setFlash(
                'flash_erro',
                'Regra de Auditoria: Chamados com status Concluído não podem ter sua prioridade alterada.'
            );
            $this->setFlash('flash_old', $_POST);
            $this->redirect("/chamado/editar/{$id}");
        }

        try {
            $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status);
            $this->setFlash('flash_sucesso', "Chamado #{$id} atualizado com sucesso!");
            $this->redirect('/chamado/index');
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->setFlash('flash_erro', 'Erro interno ao atualizar o chamado.');
            $this->setFlash('flash_old', $_POST);
            $this->redirect("/chamado/editar/{$id}");
        }
    }

    // Nível 2: Exclusão segura via POST + Bloqueio de Chamado Concluído
    public function excluir(string $id = '0'): void
    {
        $this->exigirMetodoPost();

        $chamadoId = (int) ($_POST['id'] ?? $id);
        $chamado = $this->chamadoModel->buscarPorId($chamadoId);

        if ($chamado === null) {
            $this->setFlash('flash_erro', 'Chamado não encontrado.');
            $this->redirect('/chamado/index');
        }

        // Nível 2 — Regra de Negócio: Chamado Concluído não pode ser excluído
        if ($chamado['status'] === 'Concluido') {
            $this->setFlash(
                'flash_erro',
                "Bloqueio de Auditoria: O chamado #{$chamadoId} está Concluído e não pode ser excluído."
            );
            $this->redirect('/chamado/index');
        }

        $this->chamadoModel->excluir($chamadoId);
        $this->setFlash('flash_sucesso', "Chamado #{$chamadoId} excluído com sucesso.");
        $this->redirect('/chamado/index');
    }

    // Nível 3: Endpoint REST JSON (GET /chamado/apiListar)
    public function apiListar(): void
    {
        $chamados = $this->chamadoModel->listarTodos();

        $this->jsonResponse([
            'status' => 'sucesso',
            'total'  => count($chamados),
            'dados'  => $chamados,
        ], 200);
    }

    // --- Métodos Auxiliares Privados (Clean Code) ---

    private function exigirMetodoPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Erro 405: Método HTTP não permitido. Utilize POST.');
        }
    }

    private function validarDadosChamado(
        string $titulo,
        string $descricao,
        string $prioridade,
        string $status
    ): ?string {
        if (mb_strlen($titulo) < 3 || mb_strlen($titulo) > 150) {
            return 'O título deve ter entre 3 e 150 caracteres.';
        }

        if ($descricao === '') {
            return 'A descrição do chamado é obrigatória.';
        }

        if (!in_array($prioridade, Chamado::PRIORIDADES_PERMITIDAS, true)) {
            return 'Selecione uma prioridade válida (Baixa, Media ou Alta).';
        }

        if (!in_array($status, Chamado::STATUS_PERMITIDOS, true)) {
            return 'Selecione um status válido.';
        }

        return null;
    }
}