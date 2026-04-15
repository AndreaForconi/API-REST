<?php

header("Content-Type: application/json");


$libri = [
    [
        'id' => 1,
        'titolo' => "1984"
    ],
    [
        'id' => 2,
        'titolo' => "Guida Fortnite by Cicciogamer89"
    ],
    [
        'id' => 3,
        'titolo' => "Dov'è il centro?: Sessantasette"
    ]
];

$request_method = $_SERVER["REQUEST_METHOD"];


if ($request_method == 'GET') {
    
    $id = isset($_GET['id']) ? $_GET['id'] : null;

    if ($id) {
        $libro_trovato = null;

        for ($i = 0; $i < count($libri); $i++) {
            if ($libri[$i]['id'] == $id) {
                $libro_trovato = $libri[$i];
                break;
            }   
        }

        if ($libro_trovato) {
            echo json_encode($libro_trovato);
        } else {
            echo json_encode(["errore" => "Libro non trovato"]);
        }

    } else {
        echo json_encode($libri);
    }
}


elseif ($request_method == 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id']) || !isset($data['titolo'])) {
        echo json_encode(["errore" => "Dati mancanti"]);
        exit;
    }

    $nuovo_libro = [
        "id" => $data['id'],
        "titolo" => $data['titolo']
    ];

    $libri[] = $nuovo_libro;

    echo json_encode([
        "messaggio" => "Libro aggiunto",
        "libro" => $nuovo_libro
    ]);
}


elseif ($request_method == 'DELETE') {

    $id = isset($_GET['id']) ? $_GET['id'] : null;

    if (!$id) {
        echo json_encode(["errore" => "ID mancante"]);
        exit;
    }

    $trovato = false;

    for ($i = 0; $i < count($libri); $i++) {
        if ($libri[$i]['id'] == $id) {
            unset($libri[$i]);
            $trovato = true;
            break;
        }
    }

    if ($trovato) {
        echo json_encode(["messaggio" => "Libro eliminato"]);
    } else {
        echo json_encode(["errore" => "Libro non trovato"]);
    }
}


elseif ($request_method == 'PUT') {

    $id = isset($_GET['id']) ? $_GET['id'] : null;

    if (!$id) {
        echo json_encode(["errore" => "ID mancante"]);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    $trovato = false;

    for ($i = 0; $i < count($libri); $i++) {
        if ($libri[$i]['id'] == $id) {
            $libri[$i]['titolo'] = $data['titolo'];
            $trovato = true;
            break;
        }
    }

    if ($trovato) {
        echo json_encode(["messaggio" => "Libro aggiornato"]);
    } else {
        echo json_encode(["errore" => "Libro non trovato"]);
    }
}


else {
    echo json_encode([
        'status' => 'error',
        'message' => "Metodo non supportato"
    ]);
}

?>