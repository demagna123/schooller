
@extends('layouts.app')

@section('content')
    


<style>
    .form-cont {
        width: 600px;
        margin: 50px auto;
        padding: 30px;
        background-color: #f7f7f7;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    form div {
        margin-bottom: 15px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #555;
    }

    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
    }

    input[type="text"]:focus,
    input[type="number"]:focus {
        border-color: #007BFF;
        outline: none;
    }

    button {
        padding: 12px;
        background-color:  rgb(18, 177, 18);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color:rgb(18, 177, 18);
    }
</style>

<div class="form-cont">
    <h1>Creer un élève</h1>
    <form action="{{ route('students.store') }}" method="post">
    @csrf
    <div>
        <label for="firstname">Prenom</label>
        <input type="text" name="firstname" id="firstname" placeholder="Saisir le prenom ...">
    </div>
    <div>
        <label for="lastname">Nom</label>
        <input type="text" name="lastname" id="lastname" placeholder="Saisir le nom ...">
    </div>
    <div>
        <label for="gender">Genre</label>
        <select name="gender" id="gender">
            <option value="masculin">Masculin</option>
            <option value="feminin">Feminin</option>
        </select>
    </div>
    <div>
        <label for="age">Age</label>
        <input type="number" name="age" id="age" placeholder="Saisir votre age ...">
    </div>
    <div>
        <label for="class">Classe</label>
        <input type="text" name="class" id="class" placeholder="Saisir votre classe ...">
    </div>
    <button type="submit">
        Valider
    </button>
</form>
</div>
@endsection