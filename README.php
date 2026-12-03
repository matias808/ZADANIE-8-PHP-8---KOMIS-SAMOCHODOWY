<?php

$samochody = [
    [
        "marka" => "BMW",
        "model" => "320d",
        "rok" => 2018,
        "cena" => 85000,
        "przebieg" => 120000,
        "paliwo" => "diesel",
        "moc" => 190
    ],
    [
        "marka" => "Audi",
        "model" => "A4",
        "rok" => 2020,
        "cena" => 110000,
        "przebieg" => 80000,
        "paliwo" => "benzyna",
        "moc" => 150
    ],
    [
        "marka" => "Toyota",
        "model" => "Corolla",
        "rok" => 2022,
        "cena" => 98000,
        "przebieg" => 42000,
        "paliwo" => "hybryda",
        "moc" => 140
    ],
    [
        "marka" => "Volkswagen",
        "model" => "Golf",
        "rok" => 2016,
        "cena" => 54000,
        "przebieg" => 165000,
        "paliwo" => "benzyna",
        "moc" => 125
    ],
    [
        "marka" => "Skoda",
        "model" => "Octavia",
        "rok" => 2019,
        "cena" => 72000,
        "przebieg" => 110000,
        "paliwo" => "diesel",
        "moc" => 150
    ],
    [
        "marka" => "Ford",
        "model" => "Focus",
        "rok" => 2012,
        "cena" => 31000,
        "przebieg" => 195000,
        "paliwo" => "benzyna",
        "moc" => 125
    ],
    [
        "marka" => "Mercedes-Benz",
        "model" => "C220",
        "rok" => 2023,
        "cena" => 165000,
        "przebieg" => 28000,
        "paliwo" => "diesel",
        "moc" => 200
    ],
    [
        "marka" => "Mazda",
        "model" => "MX-5",
        "rok" => 2005,
        "cena" => 39000,
        "przebieg" => 148000,
        "paliwo" => "benzyna",
        "moc" => 126
    ],
    [
        "marka" => "Hyundai",
        "model" => "i30",
        "rok" => 2021,
        "cena" => 68000,
        "przebieg" => 55000,
        "paliwo" => "benzyna",
        "moc" => 120
    ],
    [
        "marka" => "Opel",
        "model" => "Astra",
        "rok" => 2015,
        "cena" => 42000,
        "przebieg" => 178000,
        "paliwo" => "diesel",
        "moc" => 136
    ]
];

$nl = (PHP_SAPI === 'cli') ? PHP_EOL : "<br>";

function obliczWiek($rokProdukcji)
{
    $aktualnyRok = (int)date("Y");
    return $aktualnyRok - $rokProdukcji;
}

function okreslKategorieWieku($wiek)
{
    if ($wiek <= 3) {
        return "samochód prawie nowy";
    } elseif ($wiek <= 7) {
        return "samochód kilkuletni";
    } elseif ($wiek <= 15) {
        return "samochód używany";
    } else {
        return "samochód zabytkowy lub starszy";
    }
}

function wyszukajSamochody($samochody, $maksymalnaCena)
{
    global $nl;
    $znaleziono = false;

    echo "WYNIKI WYSZUKIWANIA (DO " . $maksymalnaCena . " zł):" . $nl . $nl;

    foreach ($samochody as $auto) {
        if ($auto["cena"] <= $maksymalnaCena) {
            $znaleziono = true;
            echo $auto["marka"] . " " . $auto["model"] . " - " . $auto["cena"] . " zł (" . $auto["rok"] . ")" . $nl;
        }
    }

    if (!$znaleziono) {
        echo "Brak samochodów spełniających podane kryterium cenowe." . $nl;
    }

    echo $nl;
}

function najdrozszySamochod($samochody)
{
    if (empty($samochody)) {
        return null;
    }

    $najdrozszy = $samochody[0];
    foreach ($samochody as $auto) {
        if ($auto["cena"] > $najdrozszy["cena"]) {
            $najdrozszy = $auto;
        }
    }

    return $najdrozszy;
}

function najtanszySamochod($samochody)
{
    if (empty($samochody)) {
        return null;
    }

    $najtanszy = $samochody[0];
    foreach ($samochody as $auto) {
        if ($auto["cena"] < $najtanszy["cena"]) {
            $najtanszy = $auto;
        }
    }

    return $najtanszy;
}

function obliczSredniaCene($samochody)
{
    $liczba = count($samochody);
    if ($liczba === 0) {
        return 0;
    }

    $suma = 0;
    foreach ($samochody as $auto) {
        $suma += $auto["cena"];
    }

    return $suma / $liczba;
}

usort($samochody, function ($a, $b) {
    return $a["cena"] <=> $b["cena"];
});

echo "================================" . $nl;
echo "       KOMIS SAMOCHODOWY" . $nl;
echo "================================" . $nl . $nl;

$licznik = 0;
$total = count($samochody);

foreach ($samochody as $auto) {
    $licznik++;
    $wiek = obliczWiek($auto["rok"]);
    $kategoria = okreslKategorieWieku($wiek);

    echo $auto["marka"] . " " . $auto["model"] . $nl;
    echo "Rok produkcji: " . $auto["rok"] . $nl;
    echo "Cena: " . $auto["cena"] . " zł" . $nl;
    echo "Przebieg: " . $auto["przebieg"] . " km" . $nl;
    echo "Paliwo: " . $auto["paliwo"] . $nl;
    echo "Moc: " . $auto["moc"] . " KM" . $nl;
    echo "Wiek: " . $wiek . " lat" . $nl;
    echo "Kategoria: " . $kategoria . $nl;

    if ($licznik < $total) {
        echo $nl . "--------------------------------" . $nl . $nl;
    } else {
        echo $nl;
    }
}

wyszukajSamochody($samochody, 75000);

$liczbaSamochodow = count($samochody);
$sredniaCena = obliczSredniaCene($samochody);
$najdrozszy = najdrozszySamochod($samochody);
$najtanszy = najtanszySamochod($samochody);

$liczbaDiesel = 0;
$liczbaPo2020 = 0;
$liczbaPonizej100k = 0;

foreach ($samochody as $auto) {
    if (strtolower($auto["paliwo"]) === "diesel") {
        $liczbaDiesel++;
    }
    if ($auto["rok"] > 2020) {
        $liczbaPo2020++;
    }
    if ($auto["przebieg"] < 100000) {
        $liczbaPonizej100k++;
    }
}

echo "================================" . $nl;
echo "          STATYSTYKI" . $nl;
echo "================================" . $nl . $nl;
echo "Liczba samochodów: " . $liczbaSamochodow . $nl;
echo "Średnia cena: " . round($sredniaCena, 2) . " zł" . $nl;
echo "Najdroższy: " . ($najdrozszy ? $najdrozszy["marka"] . " " . $najdrozszy["model"] : "brak") . $nl;
echo "Najtańszy: " . ($najtanszy ? $najtanszy["marka"] . " " . $najtanszy["model"] : "brak") . $nl;
echo "Samochody diesel: " . $liczbaDiesel . $nl;
echo "Samochody po 2020 roku: " . $liczbaPo2020 . $nl;
echo "Przebieg poniżej 100000 km: " . $liczbaPonizej100k . $nl;
echo "================================" . $nl;
