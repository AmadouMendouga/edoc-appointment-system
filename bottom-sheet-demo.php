<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/bottom-sheet.css">
    <title>Bottom sheet — démo</title>
    <style>
        .demo-page {
            max-width: 480px;
            margin: 60px auto;
            padding: 0 24px;
            text-align: center;
        }
        .demo-page h1 {
            font-size: 22px;
            margin-bottom: 8px;
        }
        .demo-page p {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }
        .demo-page ul {
            text-align: left;
            font-size: 14px;
            color: #374151;
            line-height: 1.8;
        }
    </style>
</head>
<body>
    <div class="demo-page">
        <h1>Bottom sheet</h1>
        <p>Composant construit selon les règles de motion d'Apple (WWDC 2018) : suivi 1:1 au doigt, résistance progressive au bord haut, fermeture décidée par la vitesse du geste, et interruptible à tout moment.</p>

        <button type="button" class="btn btn-primary" id="open-sheet" style="margin-top: 20px;">Ouvrir le panneau</button>

        <ul style="margin-top: 32px;">
            <li>Glissez la poignée vers le bas pour fermer.</li>
            <li>Un geste lent et court rouvre le panneau ; un geste rapide vers le bas le ferme, même sur une courte distance.</li>
            <li>Tirez au-delà du bord haut : le panneau résiste, il ne se bloque pas net.</li>
            <li>Rattrapez le panneau en pleine fermeture (touchez-le pendant qu'il descend) : il repart avec votre doigt sans attendre la fin de l'animation.</li>
        </ul>
    </div>

    <div class="sheet-backdrop" id="sheet-backdrop"></div>
    <div class="bottom-sheet" id="bottom-sheet" aria-hidden="true">
        <div class="bottom-sheet__handle" id="sheet-handle">
            <div class="bottom-sheet__grip"></div>
        </div>
        <div class="bottom-sheet__body">
            <p class="header-text" style="font-size: 18px;">Choisir un créneau</p>
            <p class="sub-text">Cette zone représente le contenu réel du panneau (formulaire, liste, détails d'un rendez-vous...).</p>
            <p class="sub-text">Le corps défile normalement si le contenu dépasse la hauteur visible ; le geste de fermeture reste piloté par la poignée du haut.</p>
        </div>
    </div>

    <script type="module">
        import { BottomSheet } from './js/bottom-sheet.js';

        const sheet = new BottomSheet(
            document.getElementById('bottom-sheet'),
            document.getElementById('sheet-backdrop'),
            document.getElementById('sheet-handle')
        );

        document.getElementById('open-sheet').addEventListener('click', () => sheet.open());
    </script>
</body>
</html>
