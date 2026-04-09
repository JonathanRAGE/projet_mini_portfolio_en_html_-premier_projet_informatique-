<?php
//début du php

//affichage de toutes les données reçues
print_r($_POST);
print $_POST['nom']."<br/>";
print $_POST['prenom'];
print "<br/>";
print $_POST['email'];

print date('d/m/Y H:i:s')."<br/>";


//avec opérateur ternaire
$toto =57;
$nbr = ($toto<10)?(toto):($toto%10);
print $nbr;

//sans opérateur ternaire
$toto =57;
if ($toto<10){
    $nbr = $toto;
}else{
    $nbr = $toto%10;
}
print $nbr;

define("auteur","ADINGRA");
echo auteur;

$toto = 100;
// la variable $toto est initialisée à la valeur 100
$testvar = &$toto; // la variable $testvar fait référence à $toto
$toto++;
// on change la valeur de $toto
echo $testvar;
print number_format (1000000.3333,2,","," "); // affiche 1.000.000,33

$tab = array('Benjamin', 'Jean', 'Mario');
$i=0;
while($i < count($tab)) {          
echo $tab[$i].'\n';
$i++;
}
foreach($tab as $elem) {
echo $elem."\n";
}
print "</br>";print "</br>";

function essai($user, $pass) {
// fonction à appeler
echo "USER: $user PASSWORD: $pass";
}
$params = array("Benjamin","1975");
// création du tableau de 
call_user_func_array("essai", $params);



?>
