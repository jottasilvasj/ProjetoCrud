<?php
$servidor = "localhost";
$banco    = "dbteste";
$usuario  = "root";
$senha    = "267117";
$porta    = "3306";
$cmd = new PDO("mysql:host=$servidor;port=$porta;dbname=$banco",$usuario,$senha);
?>