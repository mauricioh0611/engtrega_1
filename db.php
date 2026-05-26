<?php
/**
 * Conexión a la base de datos SQLite
 * Módulo: Integración Continua
 * CRUD Básico - PHP + SQLite
 */

$database_path = __DIR__ . '/database.sqlite';

try {
    // Crear/abrir la base de datos SQLite
    $db = new PDO("sqlite:$database_path");
    
    // Configurar PDO para que lance excepciones en errores
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Crear la tabla 'tareas' si no existe
    $db->exec("CREATE TABLE IF NOT EXISTS tareas (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        descripcion TEXT,
        estado TEXT NOT NULL DEFAULT 'pendiente',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
