<?php

namespace App\Controllers;

use App\Models\ProfissionaisSaudeModel;
use CodeIgniter\RESTful\ResourceController;

class ProfissionaisSaude extends ResourceController
{
    protected $modelName = ProfissionaisSaudeModel::class;
    protected $format    = 'json';

    // Requisição GET /profissionais_saude
    public function index()
    {
        $profissionais_saude = $this->model->findAll();

        return $this->respond([
            'status' => 'success',
            'data'   => $profissionais_saude
        ]);
    }

    // Requisição GET /profissionais_saude/{id}
    public function show($id = null)
    {
        $profissional_saude = $this->model->find($id);

        if (!$profissional_saude)
            return $this->failNotFound("Profissional de saúde não encontrado.");

        return $this->respond([
            'status' => 'success',
            'data'   => $profissional_saude
        ]);
    }

    // Requisição POST /profissionais_saude
    public function create() {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->failValidationErrors("JSON inválido ou não enviado.");
        }

        // Formulando regras de validação
        $rules = [
            'nome'              => 'required|min_length[3]',
            'especialidade'     => 'required|min_length[3]',
            'crm'               => 'required|min_length[13]|is_unique[profissionais_saude.crm]',
        ];

        if (!$this->validate($rules, [], $data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->model->insert($data);

        if ($id) {
            return $this->respondCreated([
                'id'      => $id,
                'status'  => 'success',
                'message' => 'Profissional de saúde cadastrado com sucesso!',
                'created_data' => $data
            ]);
        }
        else {
            return $this->fail("Erro ao inserir profissional de saúde.");
        }
    }

    // Requisição PUT /profissionais_saude/{id}
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->failValidationErrors("JSON inválido.");
        }

        $old_data = $this->model->find($id);

        if (!$old_data) {
            return $this->failNotFound("Profissional de saúde não encontrado.");
        }

        unset($old_data['id']);

        $rules = [
            'nome'              => 'required|min_length[3]',
            'especialidade'     => 'required|min_length[3]',
            'crm'               => "required|min_length[13]|is_unique[profissionais_saude.crm,id,{$id}]",
        ];

        if (!$this->validate($rules, [], $data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $atualizado = $this->model->update($id, $data);

        if (!$atualizado) {
            return $this->fail("Erro ao atualizar profissional de saúde.");
        }

        return $this->respond([
            'status'  => 'success',
            'message' => "Profissional de saúde [ID: $id] atualizado com sucesso.",
            'old_data' => $old_data,
            'updated_data' => $data
        ]);
    }

    // Requisição DELETE /profissionais_saude/{id}
    public function delete($id = null)
    {
        $profissional_saude = $this->model->find($id);

        if (!$profissional_saude) {
            return $this->failNotFound("Profissional de saúde não encontrado.");
        }

        $nome_profissional_saude = $profissional_saude['nome'];

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => "Profissional de saúde [NOME: $nome_profissional_saude / ID: $id] removido com sucesso."
        ]);
    }
}