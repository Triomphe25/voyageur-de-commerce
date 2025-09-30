<?php

class VoyageurCommerceRDC {
    private $villes;
    private $couts;
    private $villeDepart;
    
    public function __construct($villeDepart = 'Kinshasa') {
        $this->villeDepart = $villeDepart;
        $this->initialiserVilles();
        $this->initialiserCouts();
    }
    
    /**
     * Initialise la liste des villes de RDC avec aéroports
     */
    private function initialiserVilles() {
        $this->villes = [
            'Kinshasa',
            'Lubumbashi', 
            'Mbuji-Mayi',
            'Kananga',
            'Kisangani',
            'Bukavu',
            'Goma',
            'Kolwezi',
            'Matadi',
            'Bandundu',
            'Kikwit',
            'Mbandaka',
            'Gemena',
            'Kindu',
            'Isiro',
            'Butembo',
            'Bunia',
            'Tshikapa'
        ];
        sort($this->villes); // Trier par ordre alphabétique
    }
    
    /**
     * Initialise la matrice des coûts de transport entre les villes
     */
    private function initialiserCouts() {
        // Coûts réalistes estimés entre les villes (en dollars)
        $this->couts = [
            'Kinshasa' => ['Kinshasa' => 0, 'Lubumbashi' => 450, 'Mbuji-Mayi' => 350, 'Kananga' => 300, 'Kisangani' => 400, 'Bukavu' => 420, 'Goma' => 430, 'Kolwezi' => 440, 'Matadi' => 150, 'Bandundu' => 120, 'Kikwit' => 180, 'Mbandaka' => 220, 'Gemena' => 380, 'Kindu' => 350, 'Isiro' => 420, 'Butembo' => 440, 'Bunia' => 460, 'Tshikapa' => 320],
            'Lubumbashi' => ['Kinshasa' => 450, 'Lubumbashi' => 0, 'Mbuji-Mayi' => 200, 'Kananga' => 180, 'Kisangani' => 350, 'Bukavu' => 280, 'Goma' => 290, 'Kolwezi' => 80, 'Matadi' => 480, 'Bandundu' => 470, 'Kikwit' => 380, 'Mbandaka' => 420, 'Gemena' => 500, 'Kindu' => 320, 'Isiro' => 380, 'Butembo' => 300, 'Bunia' => 320, 'Tshikapa' => 150],
            'Mbuji-Mayi' => ['Kinshasa' => 350, 'Lubumbashi' => 200, 'Mbuji-Mayi' => 0, 'Kananga' => 120, 'Kisangani' => 250, 'Bukavu' => 220, 'Goma' => 230, 'Kolwezi' => 180, 'Matadi' => 380, 'Bandundu' => 350, 'Kikwit' => 280, 'Mbandaka' => 320, 'Gemena' => 400, 'Kindu' => 240, 'Isiro' => 300, 'Butembo' => 260, 'Bunia' => 280, 'Tshikapa' => 130],
            'Kananga' => ['Kinshasa' => 300, 'Lubumbashi' => 180, 'Mbuji-Mayi' => 120, 'Kananga' => 0, 'Kisangani' => 220, 'Bukavu' => 240, 'Goma' => 250, 'Kolwezi' => 160, 'Matadi' => 320, 'Bandundu' => 280, 'Kikwit' => 200, 'Mbandaka' => 260, 'Gemena' => 340, 'Kindu' => 180, 'Isiro' => 240, 'Butembo' => 220, 'Bunia' => 240, 'Tshikapa' => 150],
            'Kisangani' => ['Kinshasa' => 400, 'Lubumbashi' => 350, 'Mbuji-Mayi' => 250, 'Kananga' => 220, 'Kisangani' => 0, 'Bukavu' => 180, 'Goma' => 190, 'Kolwezi' => 320, 'Matadi' => 420, 'Bandundu' => 380, 'Kikwit' => 320, 'Mbandaka' => 160, 'Gemena' => 220, 'Kindu' => 120, 'Isiro' => 150, 'Butembo' => 170, 'Bunia' => 190, 'Tshikapa' => 280],
            'Bukavu' => ['Kinshasa' => 420, 'Lubumbashi' => 280, 'Mbuji-Mayi' => 220, 'Kananga' => 240, 'Kisangani' => 180, 'Bukavu' => 0, 'Goma' => 50, 'Kolwezi' => 260, 'Matadi' => 440, 'Bandundu' => 400, 'Kikwit' => 340, 'Mbandaka' => 300, 'Gemena' => 380, 'Kindu' => 160, 'Isiro' => 220, 'Butembo' => 80, 'Bunia' => 100, 'Tshikapa' => 200],
            'Goma' => ['Kinshasa' => 430, 'Lubumbashi' => 290, 'Mbuji-Mayi' => 230, 'Kananga' => 250, 'Kisangani' => 190, 'Bukavu' => 50, 'Goma' => 0, 'Kolwezi' => 270, 'Matadi' => 450, 'Bandundu' => 410, 'Kikwit' => 350, 'Mbandaka' => 310, 'Gemena' => 390, 'Kindu' => 170, 'Isiro' => 230, 'Butembo' => 90, 'Bunia' => 110, 'Tshikapa' => 210],
            'Kolwezi' => ['Kinshasa' => 440, 'Lubumbashi' => 80, 'Mbuji-Mayi' => 180, 'Kananga' => 160, 'Kisangani' => 320, 'Bukavu' => 260, 'Goma' => 270, 'Kolwezi' => 0, 'Matadi' => 470, 'Bandundu' => 460, 'Kikwit' => 390, 'Mbandaka' => 430, 'Gemena' => 510, 'Kindu' => 340, 'Isiro' => 400, 'Butembo' => 280, 'Bunia' => 300, 'Tshikapa' => 170],
            'Matadi' => ['Kinshasa' => 150, 'Lubumbashi' => 480, 'Mbuji-Mayi' => 380, 'Kananga' => 320, 'Kisangani' => 420, 'Bukavu' => 440, 'Goma' => 450, 'Kolwezi' => 470, 'Matadi' => 0, 'Bandundu' => 90, 'Kikwit' => 120, 'Mbandaka' => 180, 'Gemena' => 340, 'Kindu' => 370, 'Isiro' => 430, 'Butembo' => 450, 'Bunia' => 470, 'Tshikapa' => 350],
            'Bandundu' => ['Kinshasa' => 120, 'Lubumbashi' => 470, 'Mbuji-Mayi' => 350, 'Kananga' => 280, 'Kisangani' => 380, 'Bukavu' => 400, 'Goma' => 410, 'Kolwezi' => 460, 'Matadi' => 90, 'Bandundu' => 0, 'Kikwit' => 80, 'Mbandaka' => 140, 'Gemena' => 300, 'Kindu' => 330, 'Isiro' => 390, 'Butembo' => 410, 'Bunia' => 430, 'Tshikapa' => 310],
            'Kikwit' => ['Kinshasa' => 180, 'Lubumbashi' => 380, 'Mbuji-Mayi' => 280, 'Kananga' => 200, 'Kisangani' => 320, 'Bukavu' => 340, 'Goma' => 350, 'Kolwezi' => 390, 'Matadi' => 120, 'Bandundu' => 80, 'Kikwit' => 0, 'Mbandaka' => 160, 'Gemena' => 320, 'Kindu' => 280, 'Isiro' => 340, 'Butembo' => 360, 'Bunia' => 380, 'Tshikapa' => 230],
            'Mbandaka' => ['Kinshasa' => 220, 'Lubumbashi' => 420, 'Mbuji-Mayi' => 320, 'Kananga' => 260, 'Kisangani' => 160, 'Bukavu' => 300, 'Goma' => 310, 'Kolwezi' => 430, 'Matadi' => 180, 'Bandundu' => 140, 'Kikwit' => 160, 'Mbandaka' => 0, 'Gemena' => 180, 'Kindu' => 140, 'Isiro' => 200, 'Butembo' => 280, 'Bunia' => 300, 'Tshikapa' => 290],
            'Gemena' => ['Kinshasa' => 380, 'Lubumbashi' => 500, 'Mbuji-Mayi' => 400, 'Kananga' => 340, 'Kisangani' => 220, 'Bukavu' => 380, 'Goma' => 390, 'Kolwezi' => 510, 'Matadi' => 340, 'Bandundu' => 300, 'Kikwit' => 320, 'Mbandaka' => 180, 'Gemena' => 0, 'Kindu' => 200, 'Isiro' => 160, 'Butembo' => 340, 'Bunia' => 360, 'Tshikapa' => 420],
            'Kindu' => ['Kinshasa' => 350, 'Lubumbashi' => 320, 'Mbuji-Mayi' => 240, 'Kananga' => 180, 'Kisangani' => 120, 'Bukavu' => 160, 'Goma' => 170, 'Kolwezi' => 340, 'Matadi' => 370, 'Bandundu' => 330, 'Kikwit' => 280, 'Mbandaka' => 140, 'Gemena' => 200, 'Kindu' => 0, 'Isiro' => 100, 'Butembo' => 140, 'Bunia' => 160, 'Tshikapa' => 220],
            'Isiro' => ['Kinshasa' => 420, 'Lubumbashi' => 380, 'Mbuji-Mayi' => 300, 'Kananga' => 240, 'Kisangani' => 150, 'Bukavu' => 220, 'Goma' => 230, 'Kolwezi' => 400, 'Matadi' => 430, 'Bandundu' => 390, 'Kikwit' => 340, 'Mbandaka' => 200, 'Gemena' => 160, 'Kindu' => 100, 'Isiro' => 0, 'Butembo' => 180, 'Bunia' => 200, 'Tshikapa' => 290],
            'Butembo' => ['Kinshasa' => 440, 'Lubumbashi' => 300, 'Mbuji-Mayi' => 260, 'Kananga' => 220, 'Kisangani' => 170, 'Bukavu' => 80, 'Goma' => 90, 'Kolwezi' => 280, 'Matadi' => 450, 'Bandundu' => 410, 'Kikwit' => 360, 'Mbandaka' => 280, 'Gemena' => 340, 'Kindu' => 140, 'Isiro' => 180, 'Butembo' => 0, 'Bunia' => 60, 'Tshikapa' => 220],
            'Bunia' => ['Kinshasa' => 460, 'Lubumbashi' => 320, 'Mbuji-Mayi' => 280, 'Kananga' => 240, 'Kisangani' => 190, 'Bukavu' => 100, 'Goma' => 110, 'Kolwezi' => 300, 'Matadi' => 470, 'Bandundu' => 430, 'Kikwit' => 380, 'Mbandaka' => 300, 'Gemena' => 360, 'Kindu' => 160, 'Isiro' => 200, 'Butembo' => 60, 'Bunia' => 0, 'Tshikapa' => 240],
            'Tshikapa' => ['Kinshasa' => 320, 'Lubumbashi' => 150, 'Mbuji-Mayi' => 130, 'Kananga' => 150, 'Kisangani' => 280, 'Bukavu' => 200, 'Goma' => 210, 'Kolwezi' => 170, 'Matadi' => 350, 'Bandundu' => 310, 'Kikwit' => 230, 'Mbandaka' => 290, 'Gemena' => 420, 'Kindu' => 220, 'Isiro' => 290, 'Butembo' => 220, 'Bunia' => 240, 'Tshikapa' => 0]
        ];
    }
    
    /**
     * Retourne la liste des villes
     */
    public function getVilles() {
        return $this->villes;
    }
    
    /**
     * Définit la ville de départ
     */
    public function setVilleDepart($ville) {
        if (in_array($ville, $this->villes)) {
            $this->villeDepart = $ville;
            return true;
        }
        return false;
    }
    
    /**
     * Algorithme du plus proche voisin pour résoudre le TSP
     */
    public function resoudreTSP() {
        $villesNonVisitees = $this->villes;
        $villeCourante = $this->villeDepart;
        $chemin = [$villeCourante];
        $coutTotal = 0;
        $detailsEtapes = [];
        
        // Retirer la ville de départ de la liste des non visitées
        $key = array_search($villeCourante, $villesNonVisitees);
        if ($key !== false) {
            unset($villesNonVisitees[$key]);
        }
        
        while (!empty($villesNonVisitees)) {
            $villePlusProche = null;
            $coutMin = PHP_FLOAT_MAX;
            
            // Trouver la ville la plus proche non visitée
            foreach ($villesNonVisitees as $ville) {
                $cout = $this->couts[$villeCourante][$ville];
                if ($cout < $coutMin) {
                    $coutMin = $cout;
                    $villePlusProche = $ville;
                }
            }
            
            if ($villePlusProche !== null) {
                $detailsEtapes[] = [
                    'depart' => $villeCourante,
                    'arrivee' => $villePlusProche,
                    'cout' => $coutMin
                ];
                
                $chemin[] = $villePlusProche;
                $coutTotal += $coutMin;
                $villeCourante = $villePlusProche;
                
                // Retirer la ville visitée
                $key = array_search($villePlusProche, $villesNonVisitees);
                if ($key !== false) {
                    unset($villesNonVisitees[$key]);
                }
            }
        }
        
        // Retour à la ville de départ
        $coutRetour = $this->couts[$villeCourante][$this->villeDepart];
        $coutTotal += $coutRetour;
        $chemin[] = $this->villeDepart;
        
        $detailsEtapes[] = [
            'depart' => $villeCourante,
            'arrivee' => $this->villeDepart,
            'cout' => $coutRetour
        ];
        
        return [
            'chemin' => $chemin,
            'cout_total' => $coutTotal,
            'nombre_villes' => count($chemin) - 1,
            'details_etapes' => $detailsEtapes,
            'ville_depart' => $this->villeDepart
        ];
    }
}

// =============================================================================
// INTERFACE WEB
// =============================================================================

// Démarrer la session pour garder les résultats
session_start();

// Traitement du formulaire
$resultat = null;
$erreur = '';

// Initialiser l'objet pour avoir la liste des villes
$voyageur = new VoyageurCommerceRDC();
$villes = $voyageur->getVilles();

// Vérifier si une ville a été sélectionnée
$villeSelectionnee = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $villeDepart = $_POST['ville_depart'] ?? '';
    
    if (empty($villeDepart)) {
        $erreur = "Veuillez sélectionner une ville de départ";
    } else {
        $villeSelectionnee = true;
        $voyageur = new VoyageurCommerceRDC($villeDepart);
        $resultat = $voyageur->resoudreTSP();
        $_SESSION['dernier_resultat'] = $resultat;
    }
}

// Récupérer le dernier résultat seulement si une ville a été sélectionnée
if (isset($_SESSION['dernier_resultat']) && $villeSelectionnee) {
    $resultat = $_SESSION['dernier_resultat'];
} else {
    // S'assurer que le résultat est null si aucune ville n'est sélectionnée
    $resultat = null;
    unset($_SESSION['dernier_resultat']);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voyageur de Commerce - RDC</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            padding: 20px;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .resultat {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin-top: 20px;
            border-radius: 0 8px 8px 0;
        }
        
        .itineraire {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .etape {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .etape:last-child {
            border-bottom: none;
        }
        
        .cout-total {
            background: #28a745;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .erreur {
            background: #dc3545;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .ville-depart {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .message-vide {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }
        
        .icon-title {
            margin-right: 10px;
            color: #667eea;
        }
        
        .etape-icon {
            color: #667eea;
            margin-right: 8px;
        }
        
        .success-icon {
            color: #28a745;
        }
        
        .info-icon {
            color: #17a2b8;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header h1 {
                font-size: 2em;
            }
            
            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-globe-africa"></i> Voyageur de Commerce - RDC</h1>
            <p><i class="fas fa-route"></i> Trouvez l'itinéraire optimal pour visiter toutes les villes de la RDC</p>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-map-marker-alt icon-title"></i>Choisissez votre ville de départ</h2>
            
            <?php if ($erreur): ?>
                <div class="erreur">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($erreur); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="ville_depart"><i class="fas fa-city"></i> Ville de départ :</label>
                    <select name="ville_depart" id="ville_depart" required>
                        <option value="">-- Sélectionnez une ville --</option>
                        <?php foreach ($villes as $ville): ?>
                            <option value="<?php echo htmlspecialchars($ville); ?>" 
                                <?php echo (isset($_POST['ville_depart']) && $_POST['ville_depart'] === $ville) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ville); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-rocket"></i>
                    Calculer l'itinéraire optimal
                </button>
            </form>
        </div>
        
        <?php if ($resultat && $villeSelectionnee): ?>
            <div class="card">
                <div class="ville-depart">
                    <i class="fas fa-flag-checkered"></i>
                    Départ : <?php echo htmlspecialchars($resultat['ville_depart']); ?>
                </div>
                
                <h2><i class="fas fa-map-marked-alt icon-title"></i>Itinéraire Optimal</h2>
                
                <div class="resultat">
                    <p><i class="fas fa-city info-icon"></i> <strong>Nombre de villes visitées :</strong> <?php echo $resultat['nombre_villes']; ?></p>
                    <p><i class="fas fa-shoe-prints info-icon"></i> <strong>Nombre d'étapes :</strong> <?php echo count($resultat['details_etapes']); ?></p>
                </div>
                
                <div class="itineraire">
                    <h3><i class="fas fa-list-alt icon-title"></i>Détail du parcours :</h3>
                    
                    <?php foreach ($resultat['details_etapes'] as $index => $etape): ?>
                        <div class="etape">
                            <div>
                                <i class="fas fa-route etape-icon"></i>
                                <strong>Étape <?php echo $index + 1; ?> :</strong>
                                <?php echo htmlspecialchars($etape['depart']); ?> 
                                <i class="fas fa-arrow-right" style="margin: 0 10px; color: #666;"></i>
                                <?php echo htmlspecialchars($etape['arrivee']); ?>
                            </div>
                            <div style="color: #28a745; font-weight: bold;">
                                <i class="fas fa-dollar-sign"></i>
                                <?php echo number_format($etape['cout'], 2); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="cout-total">
                        <i class="fas fa-money-bill-wave"></i>
                        Coût total du voyage : <?php echo number_format($resultat['cout_total'], 2); ?> $
                    </div>
                </div>
                
                <div style="margin-top: 20px; text-align: center; display: flex; gap: 10px; justify-content: center;">
                    <button onclick="window.print()" class="btn" style="background: #28a745;">
                        <i class="fas fa-print"></i>
                        Imprimer l'itinéraire
                    </button>
                    <button onclick="window.location.href=window.location.href" class="btn" style="background: #dc3545;">
                        <i class="fas fa-redo"></i>
                        Nouveau calcul
                    </button>
                </div>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && !$villeSelectionnee): ?>
            <div class="card">
                <div class="message-vide">
                    <h3><i class="fas fa-map"></i> Aucun itinéraire calculé</h3>
                    <p>Veuillez sélectionner une ville de départ pour afficher les détails du parcours.</p>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2><i class="fas fa-info-circle icon-title"></i>Informations</h2>
            <p><i class="fas fa-algorithm info-icon"></i> Cet outil utilise l'algorithme du <strong>plus proche voisin</strong> pour résoudre le problème du voyageur de commerce.</p>
            <p><i class="fas fa-list-ul info-icon"></i> <strong>Fonctionnalités :</strong></p>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li><i class="fas fa-check success-icon"></i> Calcul de l'itinéraire optimal pour visiter toutes les villes</li>
                <li><i class="fas fa-check success-icon"></i> Estimation des coûts de transport aérien</li>
                <li><i class="fas fa-check success-icon"></i> Retour automatique à la ville de départ</li>
                <li><i class="fas fa-check success-icon"></i> Interface intuitive et responsive</li>
            </ul>
        </div>
    </div>
    
    <script>
        // Animation simple pour le bouton
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.querySelector('.btn');
            if (btn) {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            }
        });
    </script>
</body>
</html>