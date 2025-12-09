<?php

namespace App\Controllers;

use App\Models\ConsultasModel;
use CodeIgniter\RESTful\ResourceController;

class Consultas extends ResourceController
{
    protected $modelName = ConsultasModel::class;
    protected $format    = 'json';

    // Requisição GET /consultas
    public function index()
    {
        $consultas = $this->model->findFullData();

        return $this->respond([
            'status' => 'success',
            'data'   => $consultas
        ]);
    }

    // Requisição GET /consultas/{id}
    public function show($id = null)
    {
        $consulta = $this->model->findFullData($id);

        if (!$consulta) {
            return $this->failNotFound("Consulta não encontrado.");
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $consulta
        ]);
    }

    // Requisição GET /consultas/paciente/{id}
    public function porPaciente($id_paciente) {
        $consultas = $this->model->findFullData(null, $id_paciente);

        if (!$consultas) {
            return $this->failNotFound("Nenhuma consulta encontrada para o paciente ID $id_paciente.");
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $consultas
        ]);
    }

    // GET /consultas/profissional/{id}
    public function porProfissional($id_profissional) {
        $consultas = $this->model->findFullData(null, null, $id_profissional);

        if (!$consultas) {
            return $this->failNotFound("Nenhuma consulta encontrada para o profissional ID $id_profissional.");
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $consultas
        ]);
    }

    // Requisição POST /consultas
    public function create() {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->failValidationErrors("JSON inválido.");
        }

        $rules = [
            'id_paciente'           => 'required|is_not_unique[pacientes.id]',
            'id_profissional_saude' => 'required|is_not_unique[profissionais_saude.id]',
            'data_hora'             => 'required|valid_date[Y-m-d H:i:s]',
            'tipo'                  => 'required|in_list[presencial,telemedicina]'
        ];

        if (!$this->validate($rules, [], $data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->model->insert($data);

        $consulta_agendada = $this->model->findFullData($id);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Consulta agendada com sucesso.',
            'data'    => $consulta_agendada
        ]);
    }

    // Requisição PATCH /consultas/{id}/status
    public function updateStatus($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$data || !isset($data['status'])) {
            return $this->failValidationErrors("Campo 'status' é obrigatório.");
        }

        $rules = [
            'status' => 'required|in_list[agendada,cancelada,realizada]'
        ];

        if (!$this->validate($rules, [], $data)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $consulta = $this->model->find($id);

        if (!$consulta) {
            return $this->failNotFound("Consulta não encontrada.");
        }

        $this->model->update($id, ['status' => $data['status']]);

        $consultaAtualizada = $this->model->findFullData($id);

        return $this->respond([
            'status'  => 'success',
            'message' => "Status da consulta #$id atualizado para '" . $data['status'] . "'.",
            'data'    => $consultaAtualizada
        ]);
    }

    // Requisição DELETE /consultas/{id}
    public function delete($id = null)
    {
        $consulta = $this->model->find($id);

        if (!$consulta) return $this->failNotFound("Consulta não encontrada.");

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => "Consulta #$id removida."
        ]);
    }
}