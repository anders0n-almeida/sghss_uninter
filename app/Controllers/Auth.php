<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth extends ResourceController
{
    protected $format = 'json';

    // POST /login
    public function login()
    {
        $dados = $this->request->getJSON(true);

        if (!$dados || !isset($dados['email']) || !isset($dados['senha'])) {
            return $this->failValidationErrors("Email e senha são obrigatórios.");
        }

        $usuarioModel = new UsuariosModel();
        $usuario = $usuarioModel->where('email', $dados['email'])->first();

        if (!$usuario) {
            return $this->failUnauthorized("Usuário ou senha inválidos.");
        }

        // Valida senha (hash seguro)
        if (!password_verify($dados['senha'], $usuario['senha'])) {
            return $this->failUnauthorized("Usuário ou senha inválidos.");
        }

        // Payload do JWT
        $payload = [
            'sub'   => $usuario['id'],          // ID do usuário autenticado
            'email' => $usuario['email'],
            'perfil'=> $usuario['perfil'],
            'iat'   => time(),                  // token gerado em
            'exp'   => time() + 60*60*2         // expira em 2 horas
        ];

        $chave = getenv('JWT_SECRET');

        $token = JWT::encode($payload, $chave, 'HS256');

        return $this->respond([
            'status' => 'success',
            'token'  => $token
        ]);
    }
}
