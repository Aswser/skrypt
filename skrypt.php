<?php
	
    $liczba1 = 7;
    $a = 10;
    $b = 5;
    $liczba2 = 18;
    $liczba3 = -2;
    $wiek = 15;
    $haslo = "tajne123";
    $dlugosc = strlen($haslo);
    $rok = 2000;
    $x = 5;
    $y = 3;
    $z = 8;
    $min = $x;
    $p = 4;
    $q = 7;
    $r = 4;

if ($liczba1 % 2 == 0) {
    echo "1. Liczba jest parzysta";
} else {
    echo "1. Liczba jest nieparzysta";
}

    echo "\n";

if ($b != 0 && $a % $b == 0) {
    echo "2. Pierwsza liczba jest podzielna przez drugą";
} else {
    echo "2. Pierwsza liczba NIE jest podzielna przez drugą";
}

    echo "\n";

if (($liczba2 >= 1 && $liczba2 <= 10) || ($liczba2 >= 17 && $liczba2 <= 21)) {
    echo "3. Liczba jest w przedziale";
} else {
    echo "3. Liczba jest poza przedziałem";
}

    echo "\n";

if ($liczba3 > 0) {
    echo "4. Liczba jest większa od zera";
} elseif ($liczba3 < 0) {
    echo "4. Liczba jest mniejsza od zera";
} else {
    echo "4. Liczba jest równa zero";
}

    echo "\n";

if ($wiek < 11) {
    echo "5. dziecko";
} elseif ($wiek <= 17) {
    echo "5. nastolatek";
} else {
    echo "5. dorosły";
}

    echo "\n";

if ($dlugosc < 5) {
    echo "6. bardzo słabe";
} elseif ($dlugosc <= 8) {
    echo "6. słabe";
} elseif ($dlugosc <= 11) {
    echo "6. silne";
} else {
    echo "6. bardzo silne";
}

    echo "\n";

if ($rok < 1582) {
    echo "7. Rok przed reformą kalendarza";
} else {
    if (($rok % 4 == 0 && $rok % 100 != 0) || ($rok % 400 == 0)) {
        echo "7. Luty ma 29 dni";
    } else {
        echo "7. Luty ma 28 dni";
    }
}

    echo "\n";

if ($y < $min) {
    $min = $y;
}
if ($z < $min) {
    $min = $z;
}

echo "8. Najmniejsza liczba to: $min";

    echo "\n";

if ($p == $q || $p == $r || $q == $r) {
    echo "9. Co najmniej dwie liczby są takie same";
} else {
    echo "9. Wszystkie liczby są różne";
}
?>