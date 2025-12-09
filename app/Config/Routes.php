<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rotas com endpoints em padrão REST para PACIENTES
$routes->resource('pacientes');

// Rotas com endpoints em padrão REST para PROFISSIONAIS DE SAÚDE
$routes->resource('profissionaissaude');

// Rotas com endpoints em padrão REST para CONSULTAS
$routes->get('consultas', 'Consultas::index');
$routes->get('consultas/(:num)', 'Consultas::show/$1');
$routes->get('consultas/paciente/(:num)', 'Consultas::porPaciente/$1');
$routes->get('consultas/profissional/(:num)', 'Consultas::porProfissional/$1');
$routes->post('consultas', 'Consultas::create');
$routes->patch('consultas/(:num)/status', 'Consultas::updateStatus/$1');
$routes->delete('consultas/(:num)', 'Consultas::delete/$1');

// Rotas com endpoints em padrão REST para PRONTUÁRIOS
$routes->resource('prontuarios');

// Rotas com endpoints em padrão REST para RECEITAS DIGITAIS
$routes->resource('receitasdigitais');

// Rotas com endpoints em padrão REST para USUÁRIOS
$routes->resource('usuarios');

// Rota de AUTENTICAÇÃO
$routes->post('login', 'Auth::login');