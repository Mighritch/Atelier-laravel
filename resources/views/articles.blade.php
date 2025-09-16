<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles</title>
    <style>
        /* Styles globaux */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f7fafc;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color: #2d3748;
        }
        
        /* Styles Article Card */
        .article-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .article-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .article-card__title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .article-card__author {
            color: #718096;
            font-style: italic;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .article-card__content {
            color: #4a5568;
            line-height: 1.6;
        }
        
        /* Styles Alert */
        .alert {
            display: flex;
            align-items: center;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .alert-success {
            background-color: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #22543d;
        }

        .alert-error {
            background-color: #fed7d7;
            border: 1px solid #feb2b2;
            color: #742a2a;
        }

        .alert-info {
            background-color: #ebf8ff;
            border: 1px solid #90cdf4;
            color: #2c5282;
        }

        .alert-warning {
            background-color: #fffbeb;
            border: 1px solid #faf089;
            color: #744210;
        }

        .alert__icon {
            font-size: 1.2rem;
            margin-right: 12px;
            font-weight: bold;
        }

        .alert__content {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="page-title">Nos Articles</h1>
        
        <!-- Affichage des messages d'alerte -->
        <x-alert type="success">
            Opération réussie ! Votre article a été publié.
        </x-alert>
        
        <x-alert type="error">
            Erreur : Impossible de charger certains articles.
        </x-alert>
        
        <x-alert type="info">
            Nouveauté : Découvrez nos derniers articles.
        </x-alert>
        
        <x-alert type="warning">
            Attention : Maintenance prévue ce weekend.
        </x-alert>
        
        <!-- Affichage des articles -->
        <div class="articles-list">
            @foreach($articles as $article)
                <x-article-card 
                    :title="$article['title']" 
                    :author="$article['author']"
                >
                    {{ $article['content'] }}
                </x-article-card>
            @endforeach
        </div>
    </div>
</body>
</html>