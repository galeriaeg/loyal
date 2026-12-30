<?php


$config = require 'config/config.smtp.php';

ini_set('SMTP', $config['smtp_host']);
ini_set('smtp_port', $config['smtp_port']);
ini_set('sendmail_from', $config['de']);

$assunto = "Bem vindo";
$body = "
Bem-vindo ao LoyalCard!
Para concluir o seu cadastro você deve clicar no botão abaixo para validar o seu email.
";
$headers = "From: {$config['de']}\r\nReply-To: {$_POST['email']}";


if (mail($config['para'], $assunto, $body, $headers)) {
  echo 'Enviado com mail()! Veja em http://localhost:8025';
} else {
  echo 'Falha ao chamar mail().';
}
