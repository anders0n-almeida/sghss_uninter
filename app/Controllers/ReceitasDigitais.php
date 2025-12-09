<?php

namespace App\Controllers;

use App\Models\ReceitasDigitaisModel;
use CodeIgniter\RESTful\ResourceController;

class ReceitasDigitais extends ResourceController
{
    protected $modelName = ReceitasDigitaisModel::class;
    protected $format    = 'json';

    // Requisição GET /receitasdigitais
    public function index()
    {
        $data = $this->model->findAll();

        if (!$data) {
            return $this->respond(['message' => 'Nenhuma receita encontrada.'], 200);
        }

        return $this->respond($data, 200);
    }

    // Requisição GET /receitasdigitais/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Receita não encontrada.');
        }

        return $this->respond($data, 200);
    }

    // Requisição POST /receitasdigitais
    public function create()
    {
        $dados = $this->request->getJSON(true);

        if (!$this->model->insert($dados)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated([
            'message' => 'Receita digital registrada com sucesso.',
            'data'    => $dados
        ]);
    }

    // Requisição PUT /receitasdigitais/{id}
    public function update($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Receita não encontrada.');
        }

        $dados = $this->request->getJSON(true);

        if (!$this->model->update($id, $dados)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'message' => 'Receita digital atualizada com sucesso.',
            'data'    => $dados
        ], 200);
    }

    // Requisição DELETE /receitas-digitais/{id}
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Receita não encontrada.');
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'message' => 'Receita digital excluída com sucesso.'
        ]);
    }
}
