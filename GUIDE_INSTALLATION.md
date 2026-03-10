# 📖 Guide d'Installation Complet

## ⚠️ Problème Actuel

PHP et Composer sont installés mais **non accessibles** dans le PATH de votre terminal actuel.

## ✅ Solution

### Option 1 : Redémarrer le Terminal (Recommandé)

1. **Fermez complètement** votre terminal actuel
2. **Ouvrez un nouveau terminal**
3. Testez que PHP et Composer fonctionnent :

```bash
php --version
composer --version
```

4. Si les commandes fonctionnent, continuez avec l'installation ci-dessous

### Option 2 : Recharger le Profil Shell

```bash
source ~/.zshrc
# ou
source ~/.bash_profile
```

Puis testez à nouveau `php --version` et `composer --version`

---

## 🚀 Installation du Backend

Une fois PHP et Composer accessibles :

```bash
cd "/Users/junioras/Documents/Dev/Franklin AWS/backend"
chmod +x setup-backend.sh
./setup-backend.sh
```

Le script va automatiquement :
- ✅ Installer toutes les dépendances Composer
- ✅ Configurer JWT Auth pour l'authentification
- ✅ Installer Maatwebsite Excel pour l'import de fichiers
- ✅ Installer Swagger pour la documentation API
- ✅ Générer toutes les clés de sécurité
- ✅ Créer les tables de base de données

**Durée estimée :** 2-3 minutes

---

## 📧 Configuration Email (Optionnel mais recommandé)

Pour tester l'envoi d'invitations :

1. Créez un compte gratuit sur **Mailtrap** : https://mailtrap.io
2. Récupérez vos identifiants SMTP dans votre inbox Mailtrap
3. Éditez `backend/.env` et ajoutez :

```env
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap
```

---

## 🎯 Lancement de l'Application

### Terminal 1 : Serveur Backend

```bash
cd "/Users/junioras/Documents/Dev/Franklin AWS/backend"
php artisan serve
```

✅ Backend disponible sur : **http://localhost:8000**

### Terminal 2 : Worker de Queue (pour les emails)

```bash
cd "/Users/junioras/Documents/Dev/Franklin AWS/backend"
php artisan queue:work
```

### Terminal 3 : Frontend React

```bash
cd "/Users/junioras/Documents/Dev/Franklin AWS/frontend"
npm install
npm run dev
```

✅ Frontend disponible sur : **http://localhost:5173**

---

## 📚 Documentation API

Une fois le backend lancé : **http://localhost:8000/api/documentation**

---

## 🧪 Test de l'Application

1. Ouvrez **http://localhost:5173**
2. Cliquez sur **"S'inscrire"**
3. Créez un compte
4. Créez un événement avec :
   - Titre, description, lieu, date, heure
   - Fichier Excel avec colonnes **Nom** et **Email**
5. Vérifiez les emails sur **Mailtrap**

---

## 📁 Fichiers Déjà Créés

✅ Migrations pour les tables `events` et `guests`  
✅ Script d'installation automatique `setup-backend.sh`  
✅ Configuration SQLite dans `.env`  
✅ Guides détaillés :
   - `ETAPES_BACKEND.md` (21 étapes)
   - `ETAPES_FRONTEND.md` (23 étapes)
   - `ETAPES_INTEGRATION.md` (11 étapes)

---

## 🔧 Prochaines Étapes

Une fois que `php --version` fonctionne dans votre terminal :

```bash
cd "/Users/junioras/Documents/Dev/Franklin AWS/backend"
./setup-backend.sh
```

Le script créera automatiquement tous les fichiers manquants et configurera le projet.

---

## ❓ Besoin d'Aide ?

Si vous rencontrez des problèmes, consultez les guides détaillés :
- **ETAPES_BACKEND.md** : Explications pédagogiques de chaque étape backend
- **ETAPES_FRONTEND.md** : Explications pédagogiques de chaque étape frontend
- **ETAPES_INTEGRATION.md** : Comment connecter le frontend au backend
