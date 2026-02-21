<?php
require_once 'config/database.php';

header('Content-Type: application/xml; charset=utf-8');
header('Content-Disposition: attachment; filename=reporte_animes.xml');

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM animes ORDER BY titulo ASC";
$stmt = $db->prepare($query);
$stmt->execute();

$xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><biblioteca_anime/>');

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $anime = $xml->addChild('anime');
    $anime->addAttribute('id', $row['id']);
    $anime->addChild('titulo', htmlspecialchars($row['row']['titulo'] ?? $row['titulo']));
    $anime->addChild('genero', $row['genero']);
    $anime->addChild('estudio', $row['estudio']);
    $anime->addChild('puntuacion', $row['puntuacion']);
    $anime->addChild('estreno', $row['estreno']);
}

echo $xml->asXML();
