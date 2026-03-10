<!DOCTYPE html>
<html lang="fr">
<head>
    {{-- Encodage UTF-8 pour les caractères spéciaux français --}}
    <meta charset="UTF-8">
    {{-- Viewport pour le responsive --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Titre du mail (visible dans certains clients mail) --}}
    <title>Invitation - {{ $event->title }}</title>
    {{-- Styles inline pour la compatibilité avec les clients mail --}}
    <style>
        /* Style général du body */
        body {
            font-family: Arial, Helvetica, sans-serif; /* Police lisible universellement */
            line-height: 1.6; /* Hauteur de ligne pour la lisibilité */
            color: #333333; /* Couleur de texte sombre */
            background-color: #f4f4f4; /* Fond gris clair */
            margin: 0; /* Pas de marge */
            padding: 20px; /* Espacement interne */
        }
        /* Conteneur principal du mail */
        .container {
            max-width: 600px; /* Largeur maximale standard pour les emails */
            margin: 0 auto; /* Centrage horizontal */
            background-color: #ffffff; /* Fond blanc */
            border-radius: 8px; /* Coins arrondis */
            overflow: hidden; /* Cache le débordement */
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Ombre légère */
        }
        /* En-tête du mail */
        .header {
            background-color: #4F46E5; /* Couleur indigo */
            color: #ffffff; /* Texte blanc */
            padding: 30px; /* Espacement interne */
            text-align: center; /* Texte centré */
        }
        /* Titre dans l'en-tête */
        .header h1 {
            margin: 0; /* Pas de marge */
            font-size: 24px; /* Taille du titre */
        }
        /* Corps du mail */
        .content {
            padding: 30px; /* Espacement interne */
        }
        /* Bloc d'information de l'événement */
        .event-info {
            background-color: #F3F4F6; /* Fond gris très clair */
            border-left: 4px solid #4F46E5; /* Bordure gauche colorée */
            padding: 15px; /* Espacement interne */
            margin: 20px 0; /* Marge verticale */
            border-radius: 0 4px 4px 0; /* Coins arrondis à droite */
        }
        /* Titre de l'événement dans le bloc */
        .event-info h2 {
            color: #4F46E5; /* Couleur indigo */
            margin-top: 0; /* Pas de marge en haut */
        }
        /* Paragraphe dans le bloc événement */
        .event-info p {
            margin: 5px 0; /* Marge verticale réduite */
        }
        /* Pied de page du mail */
        .footer {
            text-align: center; /* Texte centré */
            padding: 20px; /* Espacement interne */
            color: #9CA3AF; /* Couleur gris clair */
            font-size: 12px; /* Petite taille de police */
        }
    </style>
</head>
<body>
    {{-- Conteneur principal du mail --}}
    <div class="container">
        {{-- En-tête avec le titre de l'application --}}
        <div class="header">
            <h1>Event Manager</h1>
        </div>

        {{-- Corps du mail avec le message d'invitation --}}
        <div class="content">
            {{-- Salutation personnalisée avec le nom de l'invité --}}
            <p>Cher(e) <strong>{{ $guest->name }}</strong>,</p>

            {{-- Message d'introduction --}}
            <p>Vous êtes invité(e) à l'événement suivant :</p>

            {{-- Bloc d'information de l'événement --}}
            <div class="event-info">
                {{-- Titre de l'événement --}}
                <h2>{{ $event->title }}</h2>

                {{-- Description si elle existe --}}
                @if($event->description)
                    <p>{{ $event->description }}</p>
                @endif

                {{-- Lieu de l'événement --}}
                <p><strong>Lieu :</strong> {{ $event->location }}</p>

                {{-- Date formatée en français --}}
                <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</p>

                {{-- Heure de l'événement --}}
                <p><strong>Heure :</strong> {{ $event->time }}</p>
            </div>

            {{-- Message de clôture --}}
            <p>Nous espérons vous y voir !</p>

            {{-- Formule de politesse --}}
            <p>Cordialement,<br>L'équipe Event Manager</p>
        </div>

        {{-- Pied de page avec les mentions légales --}}
        <div class="footer">
            <p>Cet email a été envoyé automatiquement. Merci de ne pas répondre.</p>
        </div>
    </div>
</body>
</html>
