<?php
include('header.php');
?>

<div class="container">
    <div class="row">
        <?php
        include('config.php'); // Substitua 'config.php' pelo arquivo de configuração do seu banco de dados

        // Assumindo que você já tenha estabelecido uma conexão com o banco de dados chamada $conn

        $sql = "SELECT * FROM veiculos"; // Use o nome correto da sua tabela
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="col-md-3 col-sm-12 mb-4">';
                echo '<div class="card">';
                echo '<img class="card-img-top" src="' . $row["foto"] . '" alt="Vehicle Photo">';
                echo '<div class="card-body">';
                echo '<h3>' . $row["marca"] . '</h3>';
                echo '<h2>' . $row["modelo"] . '</h2>';
                echo '<p><i class="fa fa-database"></i> Valor Atual</p>';
                echo '<p><i class="fa fa-map-marker"></i> <b>Local:</b> ' . $row["local"] . '</p>';
                echo '<h4 class="crd-value text-truncate"><span class="crd-sml">R$</span> ' . number_format($row["valor"], 2, ',', '.') . '</h4>';
                echo '<p>' . $row["quilometragem"] . ' Km</p>';
                echo '<p><i class="fa fa-calendar"></i> ' . date('d/m/Y', strtotime($row["data_leilao"])) . '</p>';
                echo '<p><i class="fa fa-clock-o"></i> ' . date('H:i', strtotime($row["hora_leilao"])) . '</p>';
                echo '<p><i class="fa fa-calendar"></i> Ano: ' . $row["ano"] . '</p>';
                echo '<p><i class="fa fa-calendar"></i> Placa: Final ' . $row["placa"] . '</p>';
                echo '</div>';
                echo '<div class="card-footer">';
                echo '<a class="btn btn-primary" tabindex="0" role="button" data-bs-toggle="popover" data-bs-placement="top" data-bs-custom-class="cardpopover" data-bs-offset="57,10" data-bs-trigger="focus" data-bs-html="true" data-bs-content="';
                echo '<div class=\'crd-info\'>';
                echo '<div class=\'crd-infcol\'>';
                echo '<h3>Informações:</h3>';
                echo '<div class=\'itm-moreinfo\'>';
                echo '<p><span>Ano:</span> ' . $row["ano"] . '</p>';
                echo '<p><span>Placa:</span> Final: ' . $row["placa"] . '</p>';
                echo '<p><span>Item ID:</span> ' . $row["id"] . '</p>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '"><i class="fa fa-question-circle-o"></i> Informações</a>';
                echo '<a href="veiculo.php?id=' . $row["id"] . '" class="btn btn-primary"><i class="fa fa-file-text-o"></i> Financie Já</a>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "Nenhum veículo encontrado.";
        }

        // Feche a conexão com o banco de dados
        $conn->close();
        ?>
    </div>
</div>
</body>
</html>
