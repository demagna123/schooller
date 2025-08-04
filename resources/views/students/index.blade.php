
@extends('layouts.app')

@section('content')
    
<h1>Listes des elèves</h1>

<style>
    
    table {
        border-collapse: collapse;
        width: 100%;
        margin: 20px 0;
        /* font-family: Arial, sans-serif;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
    }

    th, td {
        padding: 12px 15px;
        border: 1px solid #ddd;
    }

    thead {
        background-color: #f2f2f2;
    }

    /* tr:hover {
        background-color: #f9f9f9;
    } */

    h1 {
        margin-bottom: 20px;
        font-size: 24px;
    }
</style>
<div>
    <table>
        <thead>
            <tr>
                <td>Nom</td>
                <td>Prenom</td>
                <td>Age</td>
                <td>Genre</td>
                <td>Classe</td>
            </tr>
        </thead>
        <tbody>
          
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->firstname }}</td>
<td>{{ $student->lastname }}</td>
<td>{{ $student->age }}</td>
<td>{{ $student->gender }}</td>
<td>{{ $student->class }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection