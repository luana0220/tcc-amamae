<?php

require '../config/conexao.php';

if (isset($_POST['input'])) {

    $input = $_POST['input'];

    $query = "SELECT * FROM perfis WHERE nome LIKE :input";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['input' => $input . '%']);

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) > 0) {
                foreach ($result as $row) {
                    echo '
                        <div class="profile-card" onclick="window.location.href=\'usuario.php?id=' . htmlspecialchars($row['id']) . '\'">
                        <img src="' . htmlspecialchars($row['foto_perfil']) . '" alt="Foto de perfil" class="profile-img">
                        <div class="profile-info">
                        <p class="profile-name">' . htmlspecialchars($row['nome']) . '</p>
                        <p class="profile-city">' . htmlspecialchars($row['cidade']) . '</p>
                    </div>
                </div>';    
                
                }
    } else {
        echo "<p class='text-danger text-center mt-3'>Nenhum resultado encontrado.</p>";
    }
}
?>