<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// GET / → Exibe o formulário de encurtamento (método index do controller Shortener)
$routes->get('/', 'Shortener::index');

// POST / → Processa o formulário, valida a URL e gera o link encurtado (método create)
$routes->post('/', 'Shortener::create');

// GET /{qualquer-coisa} → Captura qualquer path e tenta decodificar como link encurtado
// (:any) é um placeholder do CI4 que aceita qualquer sequência de caracteres
// O valor capturado é passado como parâmetro $code para o método redirect
$routes->get('(:any)', 'Shortener::redirect/$1');
