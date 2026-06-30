<?php

class Connexion {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        try {
            $this->pdo = new PDO(
                'mysql:host=localhost;dbname=bibliotheque;charset=utf8',
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch(PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getPdo() {
        return $this->pdo;
    }
}

abstract class Modele {
    protected $pdo;
    protected $table;
    
    public function __construct() {
        $this->pdo = Connexion::getInstance()->getPdo();
    }
    
    public function findAll() {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}

class Auteur extends Modele {
    protected $table = 'auteurs';
    
    public function ajouter($nom, $prenom, $nationalite) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO auteurs (nom, prenom, nationalite) 
             VALUES (:nom, :prenom, :nationalite)"
        );
        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':nationalite' => $nationalite
        ]);
    }
    
    public function modifier($id, $nom, $prenom, $nationalite) {
        $stmt = $this->pdo->prepare(
            "UPDATE auteurs 
             SET nom = :nom, prenom = :prenom, nationalite = :nationalite 
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':nationalite' => $nationalite
        ]);
    }
    
    public function rechercherParNom($nom) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM auteurs WHERE nom LIKE :nom"
        );
        $stmt->execute([':nom' => "%$nom%"]);
        return $stmt->fetchAll();
    }
}

class Categorie extends Modele {
    protected $table = 'categories';
    
    public function ajouter($libelle) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO categories (libelle) VALUES (:libelle)"
        );
        return $stmt->execute([':libelle' => $libelle]);
    }
    
    public function modifier($id, $libelle) {
        $stmt = $this->pdo->prepare(
            "UPDATE categories SET libelle = :libelle WHERE id = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':libelle' => $libelle
        ]);
    }
    
    public function rechercherParLibelle($libelle) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM categories WHERE libelle LIKE :libelle"
        );
        $stmt->execute([':libelle' => "%$libelle%"]);
        return $stmt->fetchAll();
    }
}


class Livre extends Modele {
    protected $table = 'livres';
    
    public function ajouter($titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id) 
             VALUES (:titre, :isbn, :annee, :quantite, :auteur_id, :categorie_id)"
        );
        return $stmt->execute([
            ':titre' => $titre,
            ':isbn' => $isbn,
            ':annee' => $annee,
            ':quantite' => $quantite,
            ':auteur_id' => $auteur_id,
            ':categorie_id' => $categorie_id
        ]);
    }
    
    public function modifier($id, $titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id) {
        $stmt = $this->pdo->prepare(
            "UPDATE livres 
             SET titre = :titre, isbn = :isbn, annee = :annee, 
                 quantite = :quantite, auteur_id = :auteur_id, categorie_id = :categorie_id 
             WHERE id = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':titre' => $titre,
            ':isbn' => $isbn,
            ':annee' => $annee,
            ':quantite' => $quantite,
            ':auteur_id' => $auteur_id,
            ':categorie_id' => $categorie_id
        ]);
    }
    
    public function findAllWithRelations() {
        $stmt = $this->pdo->query(
            "SELECT l.*, 
                    a.nom as auteur_nom, a.prenom as auteur_prenom,
                    c.libelle as categorie_libelle
             FROM livres l
             LEFT JOIN auteurs a ON l.auteur_id = a.id
             LEFT JOIN categories c ON l.categorie_id = c.id
             ORDER BY l.id DESC"
        );
        return $stmt->fetchAll();
    }
    
    public function rechercherParTitre($titre) {
        $stmt = $this->pdo->prepare(
            "SELECT l.*, 
                    a.nom as auteur_nom, a.prenom as auteur_prenom,
                    c.libelle as categorie_libelle
             FROM livres l
             LEFT JOIN auteurs a ON l.auteur_id = a.id
             LEFT JOIN categories c ON l.categorie_id = c.id
             WHERE l.titre LIKE :titre"
        );
        $stmt->execute([':titre' => "%$titre%"]);
        return $stmt->fetchAll();
    }
    
    public function verifierDisponibilite($id) {
        $stmt = $this->pdo->prepare(
            "SELECT quantite FROM livres WHERE id = :id"
        );
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result && $result['quantite'] > 0;
    }
}

$auteurModel = new Auteur();
$categorieModel = new Categorie();
$livreModel = new Livre();

if (isset($_POST['ajouter_auteur'])) {
    $auteurModel->ajouter(
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['nationalite']
    );
    header('Location: ?action=auteurs');
    exit();
}

if (isset($_POST['modifier_auteur'])) {
    $auteurModel->modifier(
        $_POST['id'],
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['nationalite']
    );
    header('Location: ?action=auteurs');
    exit();
}

if (isset($_GET['supprimer_auteur'])) {
    $auteurModel->delete($_GET['supprimer_auteur']);
    header('Location: ?action=auteurs');
    exit();
}

if (isset($_POST['ajouter_categorie'])) {
    $categorieModel->ajouter($_POST['libelle']);
    header('Location: ?action=categories');
    exit();
}

if (isset($_POST['modifier_categorie'])) {
    $categorieModel->modifier($_POST['id'], $_POST['libelle']);
    header('Location: ?action=categories');
    exit();
}

if (isset($_GET['supprimer_categorie'])) {
    $categorieModel->delete($_GET['supprimer_categorie']);
    header('Location: ?action=categories');
    exit();
}

if (isset($_POST['ajouter_livre'])) {
    $livreModel->ajouter(
        $_POST['titre'],
        $_POST['isbn'],
        $_POST['annee'],
        $_POST['quantite'],
        $_POST['auteur_id'],
        $_POST['categorie_id']
    );
    header('Location: ?action=livres');
    exit();
}

if (isset($_POST['modifier_livre'])) {
    $livreModel->modifier(
        $_POST['id'],
        $_POST['titre'],
        $_POST['isbn'],
        $_POST['annee'],
        $_POST['quantite'],
        $_POST['auteur_id'],
        $_POST['categorie_id']
    );
    header('Location: ?action=livres');
    exit();
}

if (isset($_GET['supprimer_livre'])) {
    $livreModel->delete($_GET['supprimer_livre']);
    header('Location: ?action=livres');
    exit();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Bibliothèque</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            color: #1a237e;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
            border-bottom: 3px solid #1a237e;
            padding-bottom: 10px;
        }
        
        .menu {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .menu a {
            background: #1a237e;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .menu a:hover {
            background: #0d47a1;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .menu a.active {
            background: #ff6f00;
        }
        
        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section h2 {
            color: #1a237e;
            margin-bottom: 20px;
            border-left: 4px solid #1a237e;
            padding-left: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group input:focus, .form-group select:focus {
            border-color: #1a237e;
            outline: none;
            box-shadow: 0 0 5px rgba(26, 35, 126, 0.3);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .btn {
            background: #1a237e;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #0d47a1;
            transform: scale(1.02);
        }
        
        .btn-danger {
            background: #c62828;
        }
        
        .btn-danger:hover {
            background: #b71c1c;
        }
        
        .btn-warning {
            background: #ff6f00;
        }
        
        .btn-warning:hover {
            background: #e65100;
        }
        
        .btn-success {
            background: #2e7d32;
        }
        
        .btn-success:hover {
            background: #1b5e20;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        table th {
            background: #1a237e;
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        
        table tr:hover {
            background: #f5f5f5;
        }
        
        .actions {
            display: flex;
            gap: 10px;
        }
        
        .actions a {
            padding: 5px 12px;
            border-radius: 3px;
            text-decoration: none;
            color: white;
            font-size: 12px;
        }
        
        .edit {
            background: #ff6f00;
        }
        
        .delete {
            background: #c62828;
        }
        
        .edit:hover {
            background: #e65100;
        }
        
        .delete:hover {
            background: #b71c1c;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #c8e6c9;
            color: #1b5e20;
            border-left: 4px solid #2e7d32;
        }
        
        .alert-error {
            background: #ffcdd2;
            color: #b71c1c;
            border-left: 4px solid #c62828;
        }
        
        .stat {
            display: inline-block;
            background: #e3f2fd;
            padding: 5px 15px;
            border-radius: 20px;
            color: #1a237e;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .menu a {
                padding: 8px 15px;
                font-size: 14px;
            }
            
            table {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Gestion de Bibliothèque</h1>
        
        <div class="menu">
            <a href="?action=auteurs" class="<?= isset($_GET['action']) && $_GET['action'] == 'auteurs' ? 'active' : '' ?>">👤 Auteurs</a>
            <a href="?action=categories" class="<?= isset($_GET['action']) && $_GET['action'] == 'categories' ? 'active' : '' ?>">📂 Catégories</a>
            <a href="?action=livres" class="<?= isset($_GET['action']) && $_GET['action'] == 'livres' ? 'active' : '' ?>">📖 Livres</a>
            <a href="?action=accueil" class="<?= !isset($_GET['action']) || $_GET['action'] == 'accueil' ? 'active' : '' ?>">🏠 Accueil</a>
        </div>
        
        <?php
        $action = isset($_GET['action']) ? $_GET['action'] : 'accueil';
        
        if ($action == 'accueil' || !isset($_GET['action'])) {
            $totalAuteurs = count($auteurModel->findAll());
            $totalCategories = count($categorieModel->findAll());
            $totalLivres = count($livreModel->findAll());
            ?>
            <div class="section">
                <h2>🏠 Tableau de bord</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background: #e3f2fd; padding: 20px; border-radius: 10px; text-align: center;">
                        <h3 style="color: #1a237e; font-size: 3em;"><?= $totalAuteurs ?></h3>
                        <p style="color: #333;">Auteurs</p>
                    </div>
                    <div style="background: #f3e5f5; padding: 20px; border-radius: 10px; text-align: center;">
                        <h3 style="color: #4a148c; font-size: 3em;"><?= $totalCategories ?></h3>
                        <p style="color: #333;">Catégories</p>
                    </div>
                    <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; text-align: center;">
                        <h3 style="color: #1b5e20; font-size: 3em;"><?= $totalLivres ?></h3>
                        <p style="color: #333;">Livres</p>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2>📖 Derniers livres ajoutés</h2>
                <?php
                $derniersLivres = $livreModel->findAllWithRelations();
                if (count($derniersLivres) > 0) {
                    ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Auteur</th>
                                <th>Catégorie</th>
                                <th>Quantité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($derniersLivres, 0, 5) as $livre): ?>
                            <tr>
                                <td><?= htmlspecialchars($livre['titre']) ?></td>
                                <td><?= htmlspecialchars($livre['auteur_prenom'] . ' ' . $livre['auteur_nom']) ?></td>
                                <td><?= htmlspecialchars($livre['categorie_libelle']) ?></td>
                                <td><span class="stat"><?= $livre['quantite'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php
                } else {
                    echo "<p style='color: #666;'>Aucun livre disponible.</p>";
                }
                ?>
            </div>
            <?php
        }
        
        if ($action == 'auteurs') {
            $auteurs = $auteurModel->findAll();
            ?>
            <div class="section">
                <h2>➕ Ajouter un auteur</h2>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom *</label>
                            <input type="text" name="nom" required>
                        </div>
                        <div class="form-group">
                            <label>Prénom *</label>
                            <input type="text" name="prenom" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nationalité</label>
                        <input type="text" name="nationalite">
                    </div>
                    <button type="submit" name="ajouter_auteur" class="btn btn-success">Ajouter</button>
                </form>
            </div>
            
            <div class="section">
                <h2>📋 Liste des auteurs</h2>
                <?php if (count($auteurs) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Nationalité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($auteurs as $auteur): ?>
                        <tr>
                            <td><?= $auteur['id'] ?></td>
                            <td><?= htmlspecialchars($auteur['nom']) ?></td>
                            <td><?= htmlspecialchars($auteur['prenom']) ?></td>
                            <td><?= htmlspecialchars($auteur['nationalite'] ?: '-') ?></td>
                            <td>
                                <div class="actions">
                                    <a href="?action=modifier_auteur&id=<?= $auteur['id'] ?>" class="edit">Modifier</a>
                                    <a href="?action=auteurs&supprimer_auteur=<?= $auteur['id'] ?>" class="delete" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p style="color: #666;">Aucun auteur enregistré.</p>
                <?php endif; ?>
            </div>
            <?php
        }
        
        if ($action == 'categories') {
            $categories = $categorieModel->findAll();
            ?>
            <div class="section">
                <h2>➕ Ajouter une catégorie</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Libellé *</label>
                        <input type="text" name="libelle" required>
                    </div>
                    <button type="submit" name="ajouter_categorie" class="btn btn-success">Ajouter</button>
                </form>
            </div>
            
            <div class="section">
                <h2>📋 Liste des catégories</h2>
                <?php if (count($categories) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libellé</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $categorie): ?>
                        <tr>
                            <td><?= $categorie['id'] ?></td>
                            <td><?= htmlspecialchars($categorie['libelle']) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="?action=modifier_categorie&id=<?= $categorie['id'] ?>" class="edit">Modifier</a>
                                    <a href="?action=categories&supprimer_categorie=<?= $categorie['id'] ?>" class="delete" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p style="color: #666;">Aucune catégorie enregistrée.</p>
                <?php endif; ?>
            </div>
            <?php
        }
        
        if ($action == 'livres') {
            $livres = $livreModel->findAllWithRelations();
            $auteurs = $auteurModel->findAll();
            $categories = $categorieModel->findAll();
            ?>
            <div class="section">
                <h2>➕ Ajouter un livre</h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Titre *</label>
                        <input type="text" name="titre" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>ISBN</label>
                            <input type="text" name="isbn">
                        </div>
                        <div class="form-group">
                            <label>Année</label>
                            <input type="number" name="annee">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Quantité *</label>
                        <input type="number" name="quantite" required min="0">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Auteur *</label>
                            <select name="auteur_id" required>
                                <option value="">Sélectionner un auteur</option>
                                <?php foreach ($auteurs as $auteur): ?>
                                <option value="<?= $auteur['id'] ?>">
                                    <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="categorie_id" required>
                                <option value="">Sélectionner une catégorie</option>
                                <?php foreach ($categories as $categorie): ?>
                                <option value="<?= $categorie['id'] ?>">
                                    <?= htmlspecialchars($categorie['libelle']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="ajouter_livre" class="btn btn-success">Ajouter</button>
                </form>
            </div>
            
            <div class="section">
                <h2>📋 Liste des livres</h2>
                <?php if (count($livres) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Catégorie</th>
                            <th>Année</th>
                            <th>Quantité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td><?= $livre['id'] ?></td>
                            <td><?= htmlspecialchars($livre['titre']) ?></td>
                            <td><?= htmlspecialchars($livre['auteur_prenom'] . ' ' . $livre['auteur_nom']) ?></td>
                            <td><?= htmlspecialchars($livre['categorie_libelle']) ?></td>
                            <td><?= $livre['annee'] ?: '-' ?></td>
                            <td><span class="stat"><?= $livre['quantite'] ?></span></td>
                            <td>
                                <div class="actions">
                                    <a href="?action=modifier_livre&id=<?= $livre['id'] ?>" class="edit">Modifier</a>
                                    <a href="?action=livres&supprimer_livre=<?= $livre['id'] ?>" class="delete" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p style="color: #666;">Aucun livre enregistré.</p>
                <?php endif; ?>
            </div>
            <?php
        }
        
        if ($action == 'modifier_auteur' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $auteur = $auteurModel->findById($id);
            if ($auteur):
            ?>
            <div class="section">
                <h2>✏️ Modifier l'auteur</h2>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom *</label>
                            <input type="text" name="nom" value="<?= htmlspecialchars($auteur['nom']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Prénom *</label>
                            <input type="text" name="prenom" value="<?= htmlspecialchars($auteur['prenom']) ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nationalité</label>
                        <input type="text" name="nationalite" value="<?= htmlspecialchars($auteur['nationalite']) ?>">
                    </div>
                    <button type="submit" name="modifier_auteur" class="btn btn-warning">Modifier</button>
                    <a href="?action=auteurs" class="btn" style="background: #666;">Annuler</a>
                </form>
            </div>
            <?php endif;
        }
        
        if ($action == 'modifier_categorie' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $categorie = $categorieModel->findById($id);
            if ($categorie):
            ?>
            <div class="section">
                <h2>✏️ Modifier la catégorie</h2>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="form-group">
                        <label>Libellé *</label>
                        <input type="text" name="libelle" value="<?= htmlspecialchars($categorie['libelle']) ?>" required>
                    </div>
                    <button type="submit" name="modifier_categorie" class="btn btn-warning">Modifier</button>
                    <a href="?action=categories" class="btn" style="background: #666;">Annuler</a>
                </form>
            </div>
            <?php endif;
        }
        
        if ($action == 'modifier_livre' && isset($_GET['id'])) {
            $id = $_GET['id'];
            $livre = $livreModel->findById($id);
            $auteurs = $auteurModel->findAll();
            $categories = $categorieModel->findAll();
            if ($livre):
            ?>
            <div class="section">
                <h2>✏️ Modifier le livre</h2>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="form-group">
                        <label>Titre *</label>
                        <input type="text" name="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>ISBN</label>
                            <input type="text" name="isbn" value="<?= htmlspecialchars($livre['isbn']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Année</label>
                            <input type="number" name="annee" value="<?= $livre['annee'] ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Quantité *</label>
                        <input type="number" name="quantite" value="<?= $livre['quantite'] ?>" required min="0">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Auteur *</label>
                            <select name="auteur_id" required>
                                <option value="">Sélectionner un auteur</option>
                                <?php foreach ($auteurs as $auteur): ?>
                                <option value="<?= $auteur['id'] ?>" <?= $auteur['id'] == $livre['auteur_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="categorie_id" required>
                                <option value="">Sélectionner une catégorie</option>
                                <?php foreach ($categories as $categorie): ?>
                                <option value="<?= $categorie['id'] ?>" <?= $categorie['id'] == $livre['categorie_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categorie['libelle']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="modifier_livre" class="btn btn-warning">Modifier</button>
                    <a href="?action=livres" class="btn" style="background: #666;">Annuler</a>
                </form>
            </div>
            <?php endif;
        }
        ?>
        
        <div style="text-align: center; padding: 20px; color: #666; margin-top: 30px; border-top: 1px solid #ddd