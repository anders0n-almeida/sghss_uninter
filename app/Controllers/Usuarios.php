<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\RESTful\ResourceController;

class Usuarios extends ResourceController
{
    protected $modelName = UsuariosModel::class;
    protected $format    = 'json';

    // Requisição GET /usuarios
    public function index() {
        // Por questões de segurança, o mais adequado seria não retornar as senhas dos usuários nos métodos GET da API, por isso o 'select' personalizado considerando todos os campos da tabela com exceção da senha
        // Porém, para fins de demonstração, irei capturar todas as informações disponíveis, inclusive a senha
        // $usuarios = $this->model->select('id, usuario, email, perfil')->findAll();

        $usuarios = $this->model->findAll();

        return $this->respond([
            'status' => 'success',
            'data'   => $usuarios
        ]);
    }

    // Requisição /usuarios/{id}
    public function show($id = null) {
        // $usuario = $this->model->select('id, usuario, email, perfil')->find($id);

        $usuario = $this->model->find($id);

        if (!$usuario) {
            return $this->failNotFound("Usuário não encontrado.");
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $usuario
        ]);
    }

    // Requisição POST /usuarios [CADASTRO]
    public function create() {
        $dados = $this->request->getJSON(true);

        if (!$dados) {
            return $this->failValidationErrors("JSON inválido.");
        }

        $rules = [
            'usuario' => 'required|min_length[3]|is_unique[usuarios.usuario]',
            'email'   => 'required|valid_email|is_unique[usuarios.email]',
            'senha'   => 'required|min_length[6]',
            'perfil'  => 'required|in_list[paciente,profissional_saude,administrador]'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Convertendo a senha em uma hash segura
        $dados['senha'] = password_hash($dados['senha'], PASSWORD_DEFAULT);

        $id = $this->model->insert($dados);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => "Usuário cadastrado com sucesso!",
            'id'      => $id
        ]);
    }

    // Requisição PUT /usuarios/{id}
    public function update($id = null) {
        $dados = $this->request->getJSON(true);

        if (!$dados) return $this->failValidationErrors("JSON inválido.");

        $rules = [
            'usuario' => "permit_empty|min_length[3]|is_unique[usuarios.usuario,id,{$id}]",
            'email'   => "permit_empty|valid_email|is_unique[usuarios.email,id,{$id}]",
            'perfil'  => 'permit_empty|in_list[paciente,profissional_saude,administrador]'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Atualização opcional de senha
        if (!empty($dados['senha'])) {
            $dados['senha'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
        } else {
            unset($dados['senha']);
        }

        $this->model->update($id, $dados);

        return $this->respond([
            'status'  => 'success',
            'message' => "Usuário atualizado."
        ]);
    }

    // Requisição DELETE /usuarios/{id}
    public function delete($id = null) {
        if (!$this->model->find($id)) {
            return $this->failNotFound("Usuário não encontrado.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => "Usuário removido."
        ]);
    }
}
