<?php 

setcookie(name: "usuario", value: "Maria", expires_or_options: time() + 5); 
 
if (isset($_COOKIE['nome'])) { 
    echo "Olá, " . $_COOKIE['nome']; 
}
if(isset($_COOKIE['usuario'])){ 
    echo "Bem-vindo, " . $_COOKIE['usuario']; 
} else { 
    echo "Olá, visitante!"; 
} 
?>