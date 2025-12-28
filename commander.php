<?php
// --- VOTRE CLASSE API (Simplifiée pour l'exemple) ---
class Api {
    public $api_url = 'https://theboostconcept.com/api/v2';
    public $api_key = '9fcd5a161b82beee6fcdfcec13578bbb';

    public function order($data) {
        $post = array_merge(['key' => $this->api_key, 'action' => 'add'], $data);
        return json_decode((string)$this->connect($post));
    }

    public function services() {
        return json_decode($this->connect(['key' => $this->api_key, 'action' => 'services']));
    }

    private function connect($post) {
        $ch = curl_init($this->api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
}

$api = new Api();
$message = "";

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $_POST['service'];
    $link = $_POST['link'];
    $quantity = $_POST['quantity'];

    $order = $api->order(['service' => $service_id, 'link' => $link, 'quantity' => $quantity]);

    if (isset($order->order)) {
        $message = "<div style='color:green;'>✅ Commande réussie ! ID : " . $order->order . "</div>";
    } else {
        $message = "<div style='color:red;'>❌ Erreur : " . ($order->error ?? 'Impossible de passer la commande') . "</div>";
    }
}

$services = $api->services();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Passer une Commande</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="card">
        <h2>🚀 Passer une commande</h2>
        <?php echo $message; ?>
        <form method="POST">
            <label>Choisir un service :</label>
            <select name="service" required>
                <?php foreach($services as $s): ?>
                    <option value="<?php echo $s->service; ?>"><?php echo $s->name; ?> (<?php echo $s->rate; ?>$)</option>
                <?php endforeach; ?>
            </select>

            <label>Lien (URL) :</label>
            <input type="url" name="link" placeholder="https://www.instagram.com/..." required>

            <label>Quantité :</label>
            <input type="number" name="quantity" placeholder="Ex: 500" required>

            <button type="submit">Valider la commande</button>
        </form>
    </div>
</body>
</html>