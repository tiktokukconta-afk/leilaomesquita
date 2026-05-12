<div class="container">
    <div class="row">
        <?php
        include('config.php');

        // Assuming you have already established a database connection named $conn

        $sql = "SELECT * FROM veiculos"; // Use the correct table name "veiculos"
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $id = $row["id"];
                $marca = $row["marca"];
                $modelo = $row["modelo"];
                $valor = $row["valor"];
                $quilometragem = $row["quilometragem"]; // Use the correct column name for kilometers
                $ano = $row["ano"];
                $placa = $row["placa"];
                $final_placa = $row["final_placa"];
                $local = $row["local"]; // Use the correct column name for location
                $data_leilao = $row["data_leilao"]; // Use the correct column name for date
                $hora_leilao = $row["hora_leilao"]; // Use the correct column name for time
                $foto = $row["foto"];
                $imagem11 = $row["imagem11"];

                // Resto do código do carro
                ?>
                <div class="col-md-3 col-12 mb-4">
                     <div class="card crd-main d-flex">
                         
                    <div class="crd-status st-leilao-abertoparalances">
                        <i class="fa fa-comment" aria-hidden="true"></i>
                        <p class="itm-statusname">Aberto para lances</p>
                    </div>
                    <div class="crd-share">
                        <a class="crd-fav" onclick="if (!window.__cfRLUnblockHandlers) return false; return favoritarLote(this, '<?php echo $id; ?>')" href="#" data-cf-modified-f14d7db1f6f73b6c946f8604-><i class="fa fa-star-o"></i></a>
                        <div class="dropdown">
                            <a class="btn btn-secondary dropdown-toggle crd-sharing" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-share-alt"></i>
                            </a>
                            <ul class="dropdown-menu crd-shrlist" aria-labelledby="dropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="veiculo.php?id=<?php echo $id; ?>" onclick="if (!window.__cfRLUnblockHandlers) return false; return abreRedeSocial(this.href, 'facebook')" data-cf-modified-f14d7db1f6f73b6c946f8604->
                                        <i class="fa fa-facebook-square"></i>
                                    </a>
                                </li>
                                <li>
                                    <a class "dropdown-item" href="veiculo.php?id=<?php echo $id; ?>" onclick="if (!window.__cfRLUnblockHandlers) return false; return abreRedeSocial(this.href, 'twitter')" data-cf-modified-f14d7db1f6f73b6c946f8604->
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="veiculo.php?id=<?php echo $id; ?>" onclick="if (!window.__cfRLUnblockHandlers) return false; return abreRedeSocial(this.href, 'whatsapp')" data-cf-modified-f14d7db1f6f73b6c946f8604->
                                        <i class="fa fa-whatsapp"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <a href="veiculo.php?id=<?php echo $id; ?>">
                        <img src="<?php echo $foto; ?>" loading="lazy" class="card-img-top" alt="Vehicle Photo" />
                        <div class="card-body">
                            <div class="crd-lineone">
                                <h3><?php echo $marca; ?></h3>
                            </div>
                            <div class="crd-linetwo">
                                <h2><?php echo $modelo; ?></h2>
                            </div>
                            <div class="crd-linethree">
                                <p>
                                    <i class="fa fa-database"></i>
                                    Valor Atual
                                </p>
                                <p>
                                    <i class="fa fa-map-marker"></i>
                                    <b>Local:</b> <?php echo $local; ?>
                                </p>
                            </div>
                            <div class="crd-linefour">
                                <h4 class="crd-value text-truncate"><span class="crd-sml">R$</span> <?php echo number_format($valor, 2, ',', '.'); ?></h4>
                                <p><?php echo $quilometragem; ?> Km</p>
                            </div>
                            <div class="crd-linefive">
                                <p>
                                    <i class="fa fa-calendar"></i>
                                    <?php echo $data_leilao; ?>
                                </p>
                                <p>
                                    <i class="fa fa-clock-o"></i>
                                    <?php echo date('H:i', strtotime($hora_leilao)); ?>
                                </p>
                            </div>
                        </div>
                    </a>
                    <div class="card-footer">
                        <a class="btn btn-primary" tabindex="0" role="button" data-bs-toggle="popover" data-bs-placement="top" data-bs-custom-class="cardpopover" data-bs-offset="57,10" data-bs-trigger="focus" data-bs-html="true" data-bs-content="
                            <div class='crd-info'>
                                <div class='crd-infcol'>
                                    <h3>Informações:</h3>
                                    <div class='itm-moreinfo'>
                                        <p><span>Ano:</span> <?php echo $ano; ?></p>
                                        <p><span>Placa:</span> Final: <?php echo $final_placa; ?></p>
                                        <p><span>Item ID:</span> <?php echo $id; ?></p>
                                    </div>
                                </div>
                            </div>">
                            <i class="fa fa-question-circle-o"></i> Informações
                        </a>
                        <a href="veiculo.php?id=<?php echo $id; ?>" class="btn btn-primary"><i class="fa fa-file-text-o"></i> Financie Já</a>
                    </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "No results found";
        }

        // Feche a conexão com o banco de dados
        $conn->close();
        ?>
    </div>
</div>
