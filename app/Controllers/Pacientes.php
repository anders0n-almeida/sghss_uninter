<?php

namespace App\Controllers;

use App\Models\PacientesModel;
use CodeIgniter\RESTful\ResourceController;

class Pacientes extends ResourceController
{
    protected $modelName = PacientesModel::class;
    protected $format    = 'json';

    // Requisição GET /pacientes
    public function index()
    {
        $pacientes = $this->model->findAll();

        return $this->respond([
            'status' => 'success',
            'data'   => $pacientes
        ]);
    }

    // Requisição GET /pacientes/{id}
    public function show($id = null)
    {
        $paciente = $this->model->find($id);

        if (!$paciente)
            return $this->failNotFound("Paciente não encontrado.");

        return $this->respond([
            'status' => 'success',
            'data'   => $paciente
        ]);
    }

    // Requisição POST /pacientes
    public function create() {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->failValidationErrors("JSON inválido ou não enviado.");
        }

        // Formulando regras de validação
        $rules = [
            'nome'              => 'required|min_length[3]',
            'cpf'               => 'required|exact_length[11]|is_unique[pacientes.cpf]',
            'data_nascimento'   => 'required|valid_date[Y-m-d]',
            'email'             => 'permit_empty|valid_email'
        ];

        if (!$this->validate($rules, [], $data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Tentando inserir o novo paciente na tabela de 'pacientes', o que corresponde ao ato de cadastro. Se o registro no banco de dados ocorrer com sucesso, o método 'insert()' irá retornar o 'id' gerado pela operação
        $id = $this->model->insert($data);

        if ($id) {
            return $this->respondCreated([
                'id'      => $id,
                'status'  => 'success',
                'message' => 'Paciente cadastrado com sucesso!',
                'created_data' => $data
            ]);
        }
        else {
            return $this->fail("Erro ao inserir paciente.");
        }
    }

    // Requisição PUT /pacientes/{id}
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->failValidationErrors("JSON inválido.");
        }

        // Capturando os dados antigos do paciente para que o array de resposta retornado possa apresentar uma comparação entre os dados antigos ($old_data) e os novos ($data)
        $old_data = $this->model->find($id);

        if (!$old_data) {
            return $this->failNotFound("Paciente não encontrado.");
        }

        // Não é necessário que seja enviado o campo 'id' para o array de comparação
        unset($old_data['id']);

        // Regras para update (desconsiderando a regra 'is_unique' para o cpf fruto da tentativa de atualização, senão sempre haverá o bloqueio da atualização do próprio registro)
        $rules = [
            'nome'            => 'required|min_length[3]',
            'cpf'             => "required|exact_length[11]|is_unique[pacientes.cpf,id,{$id}]",
            'data_nascimento' => 'required|valid_date[Y-m-d]',
            'email'           => 'permit_empty|valid_email'
        ];

        if (!$this->validate($rules, [], $data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $atualizado = $this->model->update($id, $data);

        if (!$atualizado) {
            return $this->fail("Erro ao atualizar paciente.");
        }

        return $this->respond([
            'status'  => 'success',
            'message' => "Paciente [ID: $id] atualizado com sucesso.",
            'old_data' => $old_data,
            'updated_data' => $data
        ]);
    }

    // Requisição DELETE /pacientes/{id}
    public function delete($id = null)
    {
        $paciente = $this->model->find($id);

        if (!$paciente) {
            return $this->failNotFound("Paciente não encontrado.");
        }

        $nome_paciente = $paciente['nome'];

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => "Paciente [NOME: $nome_paciente / ID: $id] removido com sucesso."
        ]);
    }
}