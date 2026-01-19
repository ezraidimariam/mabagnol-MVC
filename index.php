<?php
require 'config/database.php';

spl_autoload_register(function($class){
    $class=str_replace('\\','/',$class);
    require __DIR__.'/app/'.$class.'.php';
});

use Models\Categorie;
use Models\Vehicule;
use Models\User;

$pdo=Database::getInstance();

echo "<h2>TEST CATEGORIE</h2>";
$cat=new Categorie($pdo,1);
$cat->loadVehicules();
echo "<pre>"; var_dump($cat->getVehicules()); echo "</pre>";

$pdo = Database::getInstance();$pdo = Database::getInstance();

$user = new User($pdo);
$user->setUsername('admin');
$user->setPassword('1234');

if ($user->login()) {
    echo "Login OK: " . $user->getUsername();
} else {
    echo "Login FAIL";
}


echo "<h2>TEST FIND VEHICULE</h2>";
$vehicule=Vehicule::find(1);
if($vehicule) echo $vehicule->getModele().' - '.$vehicule->getPrix();
else echo "Vehicule not found";

require 'app/models/CategoryManager.php';

$pdo = Database::getInstance();

$catManager = new CategoryManager($pdo);
$categories = $catManager->getAllWithVehicules();

echo '<pre>';
var_dump($categories);
echo '</pre>';
