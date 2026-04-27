<?php

$senha = "123456";

$hash = '$2y$10$r0gu09/6294MNXB/AfHUyuKlW43HSCCgvFzAo8wfYvvQkO/f9da7S';

if (password_verify($senha, $hash)) {
    echo "OK - senha confere";
} else {
    echo "ERRO - senha não confere";
}