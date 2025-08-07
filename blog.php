<?php
require_once("config.php");

$apiKey = $_ENV['API_KEY'];
$baseUrl = $_ENV['API_URL'];
$url = "$baseUrl&apiKey=$apiKey";

// Log de la URL
error_log("URL de la petición: $url");

// Petición HTTP con cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

// 💥 Agregar User-Agent obligatorio
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  'User-Agent: ElBackendSecreto/1.0'
]);

$response = curl_exec($ch);

if ($response === false) {
    error_log("Error cURL: " . curl_error($ch));
    $response = false;
} else {
    error_log("Respuesta de la API: $response");
}
curl_close($ch);

$data = json_decode($response, true);

// Log de los datos decodificados
error_log("Datos decodificados: " . print_r($data, true));

if ($data && isset($data['articles'])) {
  echo '<div class="news-container">';
  foreach ($data['articles'] as $article) {
    echo '<div class="news-card">';
    echo '<h3>' . htmlspecialchars($article['title']) . '</h3>';
    if ($article['urlToImage']) {
      echo '<img loading="lazy" src="' . htmlspecialchars($article['urlToImage']) . '" alt="Imagen de noticia">';
    }
    echo '<p>' . htmlspecialchars($article['description']) . '</p>';
    echo '<a href="' . htmlspecialchars($article['url']) . '" target="_blank">Leer más</a>';
    echo '</div>';
  }
  echo '</div>';
} else {
  if (isset($data['message'])) {
    error_log("Mensaje de error de la API: " . $data['message']);
    echo "<p>Error de la API: " . htmlspecialchars($data['message']) . "</p>";
  } else {
    echo "<p>No se pudieron cargar las noticias. Intenta más tarde.</p>";
  }
}
?>


