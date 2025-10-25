# Guide de l'Assistant Virtuel Care Connect

## Présentation

L'assistant virtuel Care Connect est un outil d'aide intégré à la plateforme qui permet aux utilisateurs d'obtenir rapidement des informations sur les fonctionnalités de l'application. Il est accessible depuis toutes les pages de l'application via un bouton flottant en bas à droite de l'écran.

## Fonctionnalités

### Accessibilité
- Présent sur toutes les pages de l'application
- Activation par un clic sur l'icône de chat en bas à droite
- Fermeture par clic sur le bouton de fermeture ou en cliquant à l'extérieur

### Assistance
- Aide contextuelle sur les fonctionnalités principales
- Réponses aux questions courantes
- Guide d'utilisation des différentes sections

## Utilisation

### Ouvrir l'assistant
1. Localisez le bouton de chat en bas à droite de l'écran (icône de bulle de discussion)
2. Cliquez sur le bouton pour ouvrir la fenêtre de chat
3. Posez votre question dans le champ de texte en bas de la fenêtre

### Exemples de questions
- "Comment ajouter un patient ?"
- "Où trouver les rendez-vous ?"
- "Comment fonctionne la facturation ?"
- "Quels rapports sont disponibles ?"
- "Comment programmer une séance de traitement ?"

### Fermer l'assistant
- Cliquez sur le bouton "×" dans l'en-tête de la fenêtre
- Cliquez en dehors de la fenêtre de chat
- Cliquez à nouveau sur le bouton de chat flottant

## Personnalisation

Les administrateurs peuvent personnaliser les réponses de l'assistant en modifiant le fichier :
`assets/chatbot.js`

Les règles de correspondance des questions se trouvent dans la fonction `processMessage()`.

## Support

Pour toute question sur l'utilisation de l'assistant virtuel, contactez :
support@careconnect.com