<?php
require './info_bdd.php';
$page_autorise=['acceuil','produit','contact','admin','connexion','connexionClient','inscription'];

if (isset($_GET['page'])){
    $page=$_GET['page'];
}else{
    $page='acceuil';
}

if (!in_array($page,$page_autorise)){
    $page='acceuil';
}

include './header.php';
include $page.'.php';
include './footer.php';
?>