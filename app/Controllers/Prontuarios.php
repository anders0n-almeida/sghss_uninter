<?php

namespace App\Controllers;

use App\Models\ProntuariosModel;
use CodeIgniter\RESTful\ResourceController;

class Prontuarios extends ResourceController
{
    protected $modelName = ProntuariosModel::class;
    protected $format    = 'json';

    // Requisição GET /prontuarios
    public function index()
    {
        $data = $this->model->findAll();

        if(!$data) {
            return $this->respond(['message' => 'Nenhum prontuário encontrado.'], 200);
        }

        return $this->respond($data, 200);
    }

    // Requisição GET /prontuarios/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if(!$data) {
            return $this->failNotFound("Prontuário não encontrado.");
        }

        return $this->respond($data, 200);
    }

    // Requisição POST /prontuarios
    public function create()
    {
        $dados = $this->request->getJSON(true);

        if(!$this->model->insert($dados)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated([
            'message' => 'Prontuário registrado com sucesso.',
            'data'    => $dados
        ]);
    }

    // Requisição PUT /prontuarios/{id}
    public function update($id = null)
    {
        if(!$this->model->find($id)) {
            return $this->failNotFound("Prontuário não encontrado.");
        }

        $dados = $this->request->getJSON(true);

        if(!$this->model->update($id, $dados)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond([
            'message' => 'Prontuário atualizado com sucesso.',
            'data'    => $dados
        ], 200);
    }

    // Requisição DELETE /prontuarios/{id}
    public function delete($id = null)
    {
        if(!$this->model->find($id)) {
            return $this->failNotFound("Prontuário não encontrado.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'message' => 'Prontuário excluído com sucesso.'
        ]);
    }
}