<?php
// :: quand la methode est static 
// id = :id  place older
//----------------------------------------------------------------------------------
// $id = ; on recupere l'id ailleurs il ne vas pas directement ici 
// !preparation d'une requete sql (pour une question de securité )

//instance pdo 3 paramettres 
//$pdo = new PDO("mysql:host=localhost;dbname=mini-mvc;",//adresse dsn(datasourcename)
//"root","");//useranme , password
// !  important ! $pdo->setAttribute (PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);//s'il ya une erreur tu me le renvoie l'erreur


//try{}catch ($e){ ____ $e->getMessage}; // tu englobe tout pour verifier s'il ya des erreurs 

// ------------------------------------------------------------------------------------------------------------------

//statement pour creer une requette sql (prepare la rquette )
//$query= "SELECT * FROM `user` "; // WHERE name=:id puis on le lie avec l'execute

//$stmt = $pdo->prepare($query);// reprend une requette sql ($query) avec la methode prepare()

//$stmt->execute();//on met la valeur utilisée (rentrée vrai valeur de id) par l'utilisateur 
//$stmt->execute( [':id=>;$id]');


// ------------------------------------------------------------------------------------------------
//$data= $stmt->fetchAll(PDO::FETCH_ASSOC); //on recupere ($query= "SELECT * FROM `user` ";) //definir comment recuperer la donnée
// fetchall pour tout recuperé

//var_dump($data);// var_dump est la juste pour tester , il donne tout les details 
//print_r($data);


// fermeture du trycatch







// !  important ! $pdo->setAttibute (PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);//s'il ya une erreur tu me le renvoie 


?>