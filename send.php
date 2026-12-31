<?php

$email = "testeuser@uol.com";
$paramUrl = "My1icmF2YQ==";
$tokenHash = "97ef30b919ff7e5d7fdc19967a31387fa22ce42e";

#### envia email desenv #####
$config = require 'config/config.smtp.php';

$link = "http://localhost/loyal/validar-token?tkn=" . urlencode($tokenHash) . "&p=" . $paramUrl;
$assunto = "CADASTRO LOYAL TESTE";
$body = "
  <h2>Bem-vindo ao LOYAL!</h2>
  <p>Para concluir seu cadastro, clique abaixo:</p>
  <p><a href='$link'>Validar e-mail</a></p>
  ";

ini_set('SMTP', $config['smtp_host']);
ini_set('smtp_port', $config['smtp_port']);
ini_set('sendmail_from', $config['de']);

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: {$config['de']}\r\n";
@mail($email, $assunto, $body, $headers);

#### desenv #####
