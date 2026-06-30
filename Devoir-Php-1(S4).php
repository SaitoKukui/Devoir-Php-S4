<?php

class Client {
    protected $id;
    protected $nom;
    protected $email;
    
    public function __construct($id, $nom, $email) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
    }
    
    public function afficherInfos() {
        echo "ID : " . $this->id . "<br>";
        echo "Nom : " . $this->nom . "<br>";
        echo "Email : " . $this->email . "<br>";
    }
}

class ClientSimple extends Client {

    private $tauxReduction = 0.05;
    
    public function calculerReduction($montant) {
        return $montant * $this->tauxReduction;
    }
}

class ClientPremium extends Client {
    private $cartePremium;
    private $tauxReduction = 0.15; // 15%
    
    public function __construct($id, $nom, $email, $cartePremium) {
        parent::__construct($id, $nom, $email);
        $this->cartePremium = $cartePremium;
    }
    
    public function calculerReduction($montant) {
        return $montant * $this->tauxReduction;
    }
    
    public function afficherInfos() {
        parent::afficherInfos();
        echo "Numéro de carte premium : " . $this->cartePremium . "<br>";
    }
}


$clientSimple = new ClientSimple(1, "Moussa Diop", "moussa.diop@email.com");
$clientPremium = new ClientPremium(2, "Amina Ndiaye", "amina.ndiaye@email.com", "PR-2025-001");

echo "<h1>GESTION DE CLIENTS</h1>";

echo "<h2>Informations du client simple</h2>";
$clientSimple->afficherInfos();

echo "<h2>Informations du client premium</h2>";
$clientPremium->afficherInfos();

$montantAchat = 100000;

echo "<h2>Calcul des réductions</h2>";
echo "<p><strong>Montant de l'achat :</strong> " . number_format($montantAchat, 0, ',', ' ') . " FCFA</p>";

$reductionSimple = $clientSimple->calculerReduction($montantAchat);
echo "<h3>Client Simple</h3>";
echo "Taux de réduction : 5%<br>";
echo "Réduction : " . number_format($reductionSimple, 0, ',', ' ') . " FCFA<br>";
echo "Montant à payer : " . number_format($montantAchat - $reductionSimple, 0, ',', ' ') . " FCFA<br><br>";

$reductionPremium = $clientPremium->calculerReduction($montantAchat);
echo "<h3>Client Premium</h3>";
echo "Taux de réduction : 15%<br>";
echo "Réduction : " . number_format($reductionPremium, 0, ',', ' ') . " FCFA<br>";
echo "Montant à payer : " . number_format($montantAchat - $reductionPremium, 0, ',', ' ') . " FCFA<br>";

echo "<hr>";
echo "<h2>Résumé des clients</h2>";

echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f2f2f2;'>";
echo "<th>Type</th>";
echo "<th>ID</th>";
echo "<th>Nom</th>";
echo "<th>Email</th>";
echo "<th>Carte Premium</th>";
echo "<th>Réduction</th>";
echo "</tr>";

echo "<tr>";
echo "<td>Simple</td>";
echo "<td>" . $clientSimple->id . "</td>";
echo "<td>" . $clientSimple->nom . "</td>";
echo "<td>" . $clientSimple->email . "</td>";
echo "<td>-</td>";
echo "<td>5%</td>";
echo "</tr>";

echo "<tr>";
echo "<td>Premium</td>";
echo "<td>" . $clientPremium->id . "</td>";
echo "<td>" . $clientPremium->nom . "</td>";
echo "<td>" . $clientPremium->email . "</td>";
echo "<td>PR-2025-001</td>";
echo "<td>15%</td>";
echo "</tr>";

echo "</table>";
?>