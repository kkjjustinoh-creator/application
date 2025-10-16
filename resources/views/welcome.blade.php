<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  </head>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-6">
               <a href="" class="btn btn-primary">test Bootstrap</a>
   <h1>La vie est un choix</h1> 
   <h3>Choisiser votre destination</h3>
   <a href="{{ route("paradi") }}"><button class="btn btn-primary">Aller Au Paradi </button></a>
   <a href="{{ route("enfer") }}"><button class="btn btn-danger">Aller En Enfer</button></a><br><br><br>
   <a href="{{ route("liste_eglise") }}"><button class="btn btn-success">Liste des Eglises</button></a>
   <h1>Enregistrer une eglise</h1>
   

   <form action="{{ route("eglise") }}" method="POST" >
       @csrf
       <label for="name" >Nom de l'eglise</label><br>
       <input type="text" name="nom" id="name"> <br>
       <label for="nom">Nom du Pasteur</label><br>
       <input type="text" name="nom_pasteur" id="name"><br>
       <label for="nom_des_fideles">Nombre des fidéles </label><br>
       <input type="number" name="nombre_des_fideles" ><br><br>
       <button type="submit" class="btn btn-warning">Enregistrer</button>
   </form>
       
       
            </div>
            <div class="col-6">
               <a href="" class="btn btn-primary">test Bootstrap</a>
   <h1>La vie est un choix</h1> 
   <h3>Choisiser votre destination</h3>
   <a href="{{ route("paradi") }}"><button class="btn btn-primary">Aller Au Paradi </button></a>
   <a href="{{ route("enfer") }}"><button class="btn btn-danger">Aller En Enfer</button></a><br><br><br>
   <a href="{{ route("liste_eglise") }}"><button class="btn btn-success">Liste des Eglises</button></a>
   <h1>Enregistrer une eglise</h1>
   

   <form action="{{ route("eglise") }}" method="POST" >
       @csrf
       <label for="name" >Nom de l'eglise</label><br>
       <input type="text" name="nom" id="name"> <br>
       <label for="nom">Nom du Pasteur</label><br>
       <input type="text" name="nom_pasteur" id="name"><br>
       <label for="nom_des_fideles">Nombre des fidéles </label><br>
       <input type="number" name="nombre_des_fideles" ><br><br>
       <button type="submit" class="btn btn-warning">Enregistrer</button>
   </form>
      
       
            </div>
         </div>
        
    </div>
   <script src="{{ asset("  assets/js/bootstrap.min.js") }}"></script>
</body>
</html>