<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Modifier une eglise {{ $eglise->nom }} </h1>
     <form action="{{ route("save_eglise",["id"=>$eglise->id]) }}" method="post" >
         @csrf
         <label for="name">Nom de l'eglise</label><br>
         <input type="text" value="{{ $eglise->nom }}" name="nom" id="name"> <br>
        <label for="nom">Nom du Pasteur</label><br>
        <input type="text" value="{{ $eglise->nom_Pasteur}}" name="nom_pasteur" id="name"><br>
        <label for="nom_des_fideles" >Nombre des fidéles </label><br>
        <input type="number" value="{{ $eglise->nom_des_fideles }}" name="nombre_des_fideles" ><br><br>
        <button type="submit">Enregistrer</button>
     </form>
   
</body>
</html>