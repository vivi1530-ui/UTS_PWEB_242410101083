<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur Kue Basah Vi'sYum</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
       body { font-family: 'Poppins', sans-serif;
       background-image: linear-gradient(rgba(253, 247, 242,0.5), rgba(253,247,242,0.5)),
       url('https://i.pinimg.com/736x/ae/e3/39/aee3393aca33306430479a36fbeea06e.jpg');
       background-size: cover;
       background-position:center;
       background-attachment: fixed; 
    }
    </style>    

</head>
<body class=" text-gray-800 min-h-screen">
    @include('navbar')

    <div class="container mx-auto mt-12 mb-16 px-4">
        <div class="max-w-5xl mx-auto bg-white p-10 rounded-3xl shadow-lg border border-orange-100">
            @yield('content')
        </div>
    </div>
</body>
</html>