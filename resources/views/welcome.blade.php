<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirection - ÉLÉGANCE</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            background: #f9f7f4;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }
        
        .redirect-content {
            max-width: 500px;
            padding: 2rem;
        }
        
        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            letter-spacing: 4px;
            color: #1a1a1a;
            margin-bottom: 2rem;
            display: block;
        }
        
        h1 {
            font-size: 2rem;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
            font-weight: 300;
        }
        
        p {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .redirect-link {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: #1a1a1a;
            color: white;
            text-decoration: none;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
            transition: background 0.3s;
            text-transform: uppercase;
        }
        
        .redirect-link:hover {
            background: #333;
            color: white;
            text-decoration: none;
        }
        
        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #1a1a1a;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 2rem auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <script>
        // Redirection automatique après 3 secondes
        setTimeout(function() {
            window.location.href = '/';
        }, 3000);
    </script>
</head>
<body>
    <div class="redirect-content">
        <span class="logo">ÉLÉGANCE</span>
        <h1>Bienvenue sur ÉLÉGANCE</h1>
        <p>Vous serez redirigé automatiquement vers notre site e-commerce de luxe.</p>
        <div class="loader"></div>
        <p>Si la redirection ne fonctionne pas, cliquez sur le lien ci-dessous :</p>
        <a href="/" class="redirect-link">Accéder au site</a>
    </div>
</body>
</html>