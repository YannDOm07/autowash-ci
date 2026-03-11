# 🎤 Discours de Soutenance Orale : AutoWash CI

Ce document est un script détaillé ("pitch") conçu pour ta soutenance orale. Il est divisé en 4 grandes parties avec des indications scéniques (ce que tu dois montrer à l'écran). N'hésite pas à l'ajuster avec tes propres mots pour être le plus naturel possible.

---

## 1. Introduction et Présentation du Projet (Durée : ~2 à 3 min)

**Bonjour à toutes et à tous, honorables membres du jury.**

Je m'appelle **[Ton Nom et Prénom]**, et j'ai l'immense honneur de vous présenter aujourd'hui le fruit de mon travail : le projet **AutoWash CI**.

AutoWash CI est une application web métier, pensée et conçue pour digitaliser et optimiser la gestion des centres de lavage automobile et d'esthétique auto, particulièrement adaptée aux réalités de notre environnement en Côte d'Ivoire.

**Le constat de départ est simple :** Aujourd'hui, la grande majorité de nos centres de lavage gèrent encore leurs activités de manière artisanale, avec des cahiers et des calculatrices. Cela entraîne plusieurs problèmes majeurs :

1. Des erreurs de caisse et des pertes financières (vols, oublis).
2. Une impossibilité de fidéliser efficacement les clients.
3. Un manque total de visibilité pour le propriétaire sur la rentabilité de son affaire quand il n'est pas sur place.

**La solution :** C'est ici qu'intervient **AutoWash CI**. Mon objectif a été de créer une plateforme centralisée à 360 degrés qui permet de gérer les clients et leurs véhicules, de traiter les commandes avec précision, de sécuriser la caisse, tout en proposant un programme de fidélisation innovant.

---

## 2. Démonstration en Direct (Live Demo) (Durée : ~4 à 5 min)

_(Action : Tu ouvres ton navigateur sur la page de connexion de l'application)_

**"Pour vous montrer la puissance et la simplicité de l'outil, je vous propose une simulation en direct, au cœur de l'action."**

### A. Le quotidien du Caissier

"Imaginons que je suis le caissier qui commence sa journée. Je me connecte avec mes identifiants."

- _(Action : Connecte-toi avec l'email `caissier@autowash.ci` / mot de passe `password`)_
  "La première chose que je fais, c'est d'ouvrir ma **Session de Caisse** avec mon fond de roulement, ce qui garantit la traçabilité de ma journée."

_[Simulation d'une commande]_
"Un client fidèle, Monsieur Diallo, vient d'arriver avec son véhicule, un _Toyota Land Cruiser_.
Dans le système, je n'ai pas besoin de tout retaper. J'ouvre l'onglet **Commandes** et je clique sur _Nouvelle Commande_."

- _(Action : Montre la création d'une commande)_
  "Je sélectionne M. Diallo et son véhicule. Aujourd'hui, il demande notre service phare : le 'Lavage Complet' ainsi que le 'Forfait Abidjan Pluie'. Je valide."

_[Le Paiement]_
"Le véhicule est propre, il est temps de régler. M. Diallo souhaite payer par Orange Money. Je vais dans la facturation, je renseigne le numéro et la référence transaction.
Le système enregistre le paiement et, magie de l'outil, **attribue automatiquement des points de fidélité** à M. Diallo pour cette somme."

### B. La vue du Propriétaire / Gérant

"Maintenant, que voit le propriétaire de ce centre, qui peut être à distance sur son téléphone ?"

- _(Action : Déconnecte le caissier, connecte-toi avec `admin@autowash.ci` / `password`)_
  "Dès la connexion, le Gérant arrive sur son **Tableau de bord (Dashboard)**."
- _(Action : Montre le Dashboard)_
  "D'un seul coup d'œil, il connaît le chiffre d'affaires de la journée, il voit la répartition des revenus entre les espèces et le Mobile Money, et il peut identifier les services les plus rentables. C'est un véritable outil d'aide à la décision. Depuis son espace, il peut également créer de nouveaux services ou ajuster les tarifs."

### C. L'expérience du Client (via le portail web)

"Passons maintenant à une dimension innovante de notre application : **l'espace client**. Le client final a aussi son propre portail, accessible sans compte ni mot de passe, simplement avec son numéro de téléphone."

_[Catalogue de prix]_

- _(Action : Retourne sur `http://localhost/projetWeb/portail`, clique sur "Catalogue")_
  "D'abord, le client peut consulter notre **catalogue complet de services** avec les tarifs en FCFA, la durée estimée et les points de fidélité qu'il gagnera. C'est de la transparence totale."

_[Mon Espace Client]_

- _(Action : Reviens à l'accueil du portail, entre le téléphone `0701234567` dans le formulaire)_
  "Le client entre son numéro et accède à son **espace personnel**. Il voit immédiatement :
- Sa **carte de fidélité** avec son niveau (Bronze, Silver, Gold), ses points, et la barre de progression vers le niveau suivant.
- La liste de ses **véhicules** enregistrés.
- Son **historique de commandes** avec les montants et les statuts.
- Ses **rendez-vous à venir**."

_[Prise de rendez-vous en ligne]_

- _(Action : Clique sur "Prendre un Rendez-vous")_
  "C'est ici l'innovation majeure côté client. Le client peut **réserver un créneau en ligne**, choisir son véhicule, sélectionner les services souhaités en cliquant dessus, voir une estimation du prix, et même **payer directement via Orange Money ou Moov Money** pour confirmer son rendez-vous. Tout cela sans appeler ni se déplacer !"

---

## 3. Explication des Choix Techniques (Durée : ~2 à 3 min)

_(Action : Reviens sur tes slides PowerPoint ou reste sur l'application)_

"Du point de vue technique, j'ai voulu construire une application robuste, rapide et facile à maintenir."

- **Architecture PHP native (MVC) :** J'ai fait le choix de développer l'application en PHP natif en suivant le patron de conception **Modèle-Vue-Contrôleur (MVC)**. Ce choix structurant m'a permis de maîtriser chaque ligne de code, de séparer la logique métier de l'interface visuelle, et d'obtenir des temps de réponse très rapides sans la lourdeur d'un gros framework.
- **Base de données MySQL (MariaDB) :** Les données, qui sont le cœur du système, sont gérées via MySQL. Comme vous pourriez le voir sur mon schéma relationnel, la base est fortement normalisée et sécurisée. Par exemple, l'intégrité référentielle garantit que si on supprime un véhicule, on ne perd pas la trace comptable de ses lavages passés. L'architecture supporte un haut volume de transactions.
- **Interface Utilisateur (Frontend) :** L'interface a été conçue en HTML, CSS et JavaScript. J'ai mis un accent particulier sur le **Responsive Design** : l'application s'adapte parfaitement aux écrans de smartphones et tablettes, car les caissiers dans un centre de lavage sont souvent mobiles autour des véhicules.

---

## 4. Les Innovations et la Valeur Ajoutée (Durée : ~2 min)

"Pour terminer, qu'est-ce qui différencie véritablement AutoWash CI d'un simple logiciel de point de vente standard ?"

1. **L'adaptabilité aux réalités Ivoiriennes :** J'ai intégré nativement la gestion des flux **Mobile Money** (Orange/Moov Money). Ce n'est pas un système pensé pour l'Europe, c'est pensé pour nos réalités quotidiennes.
2. **La gestion par Session de Caisse :** C'est une réelle innovation sécuritaire. Un caissier a un fond de départ, et à la clôture, le système calcule le solde théorique. S'il manque 100 Francs, le gérant le sait immédiatement. Cela stoppe net les pertes financières.
3. **Une relation client orientée "Véhicule" :** Contrairement à un supermarché, ici l'historique d'achat est lié à la plaque d'immatriculation et à la couleur du véhicule. Le gérant sait exactement combien de fois est venu ce _Toyota Land Cruiser Blanc_.
4. **Le moteur de Fidélité Automatisé :** L'algorithme classe automatiquement les clients en niveaux (Bronze, Silver, Gold) selon leurs dépenses, ce qui pousse le client à toujours revenir au même endroit.

## Conclusion (Durée : ~30 secondes)

"En conclusion, **AutoWash CI** n'est pas simplement un projet de validation de compétences informatiques. C'est un véritable partenaire de croissance, fonctionnel et prêt à être déployé pour accompagner la transformation digitale des TPE de notre pays.

Je vous remercie de m'avoir prêté une oreille attentive, et je me tiens à votre entière disposition pour répondre à toutes vos questions."
