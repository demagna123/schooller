<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Shooler</title>
</head>
<body>
    <style>
        nav{
            width: 500px;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-content: center;
        }

        ul{
            display: flex;
            flex-direction: row;
            gap: 20px;
        }
        li{
            list-style: none;
        }
        li a{
            text-decoration: none;
            color: black;
            font-size: 1.3rem;

        }
        li a:hover{
            color: rgb(18, 177, 18)
        }
    </style>
    
    <nav>
        <ul>
            <li>
                <a href="{{ route('articles.home') }}">Home</a>
            </li>
            <li>
                <a href="{{ route('students.create') }}">Creer un élève</a>
            </li>
            <li>
                <a href="{{ route('students.index') }}">Lister les eleves</a>
            </li>
        </ul>
    </nav>

    @yield('content')
</body>
</html>