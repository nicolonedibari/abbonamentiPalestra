<?php

    // --- DATI ---
    $nome = $_GET["nome"];
    $eta = (int)$_GET["eta"];
    $abbonamento = $_GET["abbonamento"];

    if ($eta < 18 || $eta > 64) {
        $prezzo_mensile = 35;
    } else {
        $prezzo_mensile = 45;
    }

    $prezzo_annuo = $prezzo_mensile * 12;

    $sconto = 0;
    switch ($abbonamento) {
        case "mensile":
            $sconto = 0;
            break;
        case "bimestrale":
            $sconto = 0.10;
            break;
        case "trimestrale":
            $sconto = 0.15;
            break;
        case "annuale":
            $sconto = 0.20;
            break;
        default:
            $sconto = 0;
            break;
    }

    $prezzo_finale = $prezzo_annuo - ($prezzo_annuo * $sconto);

    // --- OUTPUT ---
    echo "<h1>Dettagli Abbonamento Palestra</h1>";
    echo "<p>Nome: $nome</p>";
    echo "<p>Età: $eta</p>";
    echo "<p>Tipo di Abbonamento: $abbonamento</p>";

    echo "<h2>Prezzo finale:</h2>";
    echo "Il prezzo finale dell'abbonamento per un anno e' di: " . $prezzo_finale . " euro.";
?>