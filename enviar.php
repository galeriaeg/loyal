<?php
$config = require 'config/config.smtp.php';

ini_set('SMTP', $config['smtp_host']);
ini_set('smtp_port', $config['smtp_port']);
ini_set('sendmail_from', $config['de']);

if ($_POST) {
  $assunto = "Contato de {$_POST['nome']}";
  $corpo   = "Nome: {$_POST['nome']}\nEmail: {$_POST['email']}\n\n{$_POST['mensagem']}";
  $headers = "From: {$config['de']}\r\nReply-To: {$_POST['email']}";

  if (mail($config['para'], $assunto, $corpo, $headers)) {
    echo 'Enviado com mail()! Veja em http://localhost:8025';
  } else {
    echo 'Falha ao chamar mail().';
  }
}
