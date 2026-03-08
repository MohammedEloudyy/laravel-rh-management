<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="container-fluid">
    <div class="row">        
        <div class="col-md-3 bg-dark text-white min-vh-100 p-3">
            <h4 class="text-center mb-4">RH Management</h4>

            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('employer.create') }}" class="nav-link text-white">Nouvelle Employé</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('employer.index') }}" class="nav-link text-white">Liste des Employés</a>
                </li>
            </ul>
        </div>

        <div class="col-md-9 p-4">
            @yield('content')
        </div>

    </div>
</div>

</body>
</html>