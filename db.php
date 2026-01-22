<?php
require_once "db.conn.php";

$pdo = FactorSeguridadInge::connect();
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);