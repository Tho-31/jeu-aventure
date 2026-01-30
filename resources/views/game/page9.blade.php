<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monty Python - Pont de la Mort</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: white;
            text-align: center;
            background: url('https://images.unsplash.com/photo-1597764691341-5c5a6b5d6815?auto=format&fit=crop&w=1600&q=80') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.6);
            padding: 60px 20px;
            min-height: 100vh;
        }

        h1 {
            font-size: 3em;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.3em;
            margin-bottom: 40px;
        }

        iframe {
            border: 6px solid #fff;
            border-radius: 12px;
            box-shadow: 0 0 20px #000;
        }

        .btn-restart {
            margin-top: 30px;
            padding: 15px 30px;
            font-size: 1.2em;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-restart:hover {
            background-color: #c82333;
            color: white;
        }
    </style>
</head>
<body>
    <div class="overlay">
        <h1>Tu as échoué au Pont de la Mort !</h1>
        <p>Comme dans Monty Python, tu as donné la mauvaise réponse...</p>

        <iframe width="800" height="450"
                src="https://www.youtube.com/embed/Wpx6XnankZ8"
                title="Monty Python Bridge of Death"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen>
        </iframe>

        <br>
        <a href="{{ route('game.home') }}" class="btn-restart">Recommencer l'aventure</a>
    </div>
</body>
</html>
