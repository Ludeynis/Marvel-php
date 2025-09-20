<?php

    $isLu = true;
    $name = "Ludeynis ";
    $age = 3;

    $isOld= $age > 40;

    define('LOGO_URL', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGkPveNlKU_96pXG8rdd64pONpcx0dTh5m6g&s');

    $output = "Hola $name, con una edad de $age";
    const NOMBRE = 'Ludeynis';

//el match es la version mejorada de switch, aquí un ejemplo:
$outputAge = match (true) {
    $age < 20 => "eres un bebe, $name",
    $age > 20 => "eres una grande, $name",
    $age == 18 => "eres mayor de edad",
    default    => "iukkkkkkkkkkkkkkkkk"

};

$bestLanguages = ["PHP", "JavaScript", "Python"];
$bestLanguages [] = "Java";
$bestLanguages [] = "TypeScript";

//para hacer como un diccionario o lo que seria como un objeto:
$person = [
    "name" => "Ludeynis",
    "age" => "23",
    "isLu" => true,
    "languages" => $bestLanguages
];

//se puede hacer con ternarias tambien:
//$outputAge = $isOld
//    ? 'eres viejo lo siento'
//    :'Eres joven, felicidades';
?>


<!-- para iterar en lps arrays: -->
<ul>
    <?php foreach ($bestLanguages as $key => $language) : ?>
        <li><?= $key . " " . $language ?> </li>
    <?php endforeach; ?>
</ul>
<h3>
    El mejor lenguaje es <?= $bestLanguages[3] ?>
</h3>

<h2><?= $outputAge ?></h2>
<!-- esta forma es como una plantilla de if -->
<?php if ($isOld) : ?>
    <h2>Eres viejo viejo</h2>
<?php elseif ($isLu) : ?>
    <h2>eres lusdeynis wao</h2>
<?php else : ?>
    <h2>eres joven jiji</h2>
<?php endif; ?>
















<img src="<?= LOGO_URL ?> "alt="PHP Logo" width="200">
<h1>
<?= NOMBRE?>
</h1>

<style>
    :root {
        color-scheme: light dark;
    }

    body{
        display: grid;
        place-content: center;
    }
</style>