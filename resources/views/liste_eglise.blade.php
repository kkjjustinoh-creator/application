<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       body {

            background-color: lightblue;
          
        }
    </style>
</head>
<body>
    <h1>Voici la liste des Eglises</h1>

    <a href="{{ route("lucifer") }}"><button>Ajouter une eglise</button></a> <br><br>
    <table border="1">
        <thead>
            <th>Id de l'eglise</th>
             <th>Nom de l'Eglise</th>
            <th>Nom du Pasteur </th>
            <th>Nombre de fideles</th>
            <th>Option</th>

        </thead>
        <tbody >
           @foreach ($eglises as $eglise )
            <tr>
               <td>{{ $eglise->id }}</td>
               <td>{{ $eglise->nom}}</td>
               <td>{{ $eglise->nom_Pasteur }}</td>
               <td>{{$eglise->nom_des_fideles}}</td>
               <td>
              <a href="{{ route("modifier_eglise",["id"=>$eglise->id]) }}"><button>Modifier une eglise</button></a> 
              <a href="{{ route("suprimer_eglise",["id"=>$eglise->id]) }}"><button>Suprimer une eglise</button></a> 
               </td>

            </tr>
            @endforeach
        </tbody>
    </table>
    
</body>
</html>