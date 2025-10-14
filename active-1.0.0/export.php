<?php
// Connessione al database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "my_avid4008692";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

// Impostazioni header per CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=partecipanti.csv');

$output = fopen('php://output', 'w');

// intestazioni colonne
fputcsv($output, [
    'ID', 'Nome', 'Cognome', 'Residenza', 'Data di Nascita', 'Luogo di Nascita',
    'Email', 'Telefono', 'Regolamento Accettato', 'Data Registrazione'
]);

// query dati
$result = $conn->query("SELECT * FROM partecipanti ORDER BY data_creazione ASC");

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>