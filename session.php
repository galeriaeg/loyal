<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
  echo "sessao aberta";
} else {
  echo "sem seessao";
}
