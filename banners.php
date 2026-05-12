<?php
include('config.php');
// Assuming you have already established a database connection named $conn

$sql = "SELECT * FROM banners"; // Use the correct table name "veiculos"
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row["id"]; // Fetch the ID from the database
        $imagem1 = $row["imagem1"];
        $imagem2 = $row["imagem2"];
        $imagem3 = $row["imagem3"];
        $imagem4 = $row["imagem4"];
        $imagem5 = $row["imagem5"];
        $imagem6 = $row["imagem6"];
        $imagem7 = $row["imagem7"];
        $imagem8 = $row["imagem8"];
        $imagem9 = $row["imagem9"];
        $imagem10 = $row["imagem10"];
        // Now you can use the fetched data to populate the HTML template
    }
}
?>
<div id="carousel-banners" class="carousel slide hm-secmainbnnr" data-bs-ride="carousel" data-bs-interval="7000">
<div class="carousel-indicators">
<button type="button" class="active" data-bs-target="#carousel-banners" data-bs-slide-to="0"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="1"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="2"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="3"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="4"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="5"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="6"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="7"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="8"></button>
<button type="button" class data-bs-target="#carousel-banners" data-bs-slide-to="9"></button>
</div>
<a class="leftarrow carousel-control-prev" role="button" data-bs-target="#carousel-banners" data-bs-slide="prev">
<span class="carousel-control-prev-icon" aria-hidden="true"></span>
<span class="visually-hidden">Anterior</span>
</a>

<div class="carousel-inner" role="listbox">
<div class="carousel-item active">
<a href="index.php" target="_blank">
<img src="<?php echo $imagem1; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem1; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="https://www.reclameaqui.com.br/premio/votacao/empresa/vip-leiloes/" target="_blank">
<img src="<?php echo $imagem2; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem2; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="https://www.hastavip.com.br/pesquisa?&amp;categoria=1419" target="_blank">
<img src="<?php echo $imagem3; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem3; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="Veiculos/ListarVeiculos9beb.html?Procedencia=ad61e90a-579f-45e8-a8b0-806b6a3b349f" target="_blank">
<img src="<?php echo $imagem4; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem4; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="Veiculos/ListarVeiculos3fb2.html?Procedencia=ad61e90a-579f-45e8-a8b0-806b6a3b349f&amp;Enderecos=PA" target="_blank">
<img src="<?php echo $imagem5; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem5; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="LeilaoInfos/QuerVender.html" target="_blank">
<img src="<?php echo $imagem6; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem6; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="https://wa.me/551137778088" target="_blank">
<img src="<?php echo $imagem7; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem7; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="LeilaoInfos/FaleConosco.html" target="_blank">
<img src="<?php echo $imagem8; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem8; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="https://leilaoseguro.org.br/" target="_blank">
<img src="<?php echo $imagem9; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem9; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
<div class="carousel-item ">
<a href="veiculos/home.html" target="_blank">
<img src="<?php echo $imagem10; ?>" class="d-none d-lg-block" alt="slide" />
<img src="<?php echo $imagem10; ?>" class="d-lg-none" alt="slide" />
</a>
</div>
</div>
<a class="rightarrow carousel-control-next" role="button" data-bs-target="#carousel-banners" data-bs-slide="next">
<span class="carousel-control-next-icon" aria-hidden="true"></span>
<span class="visually-hidden">Próximo</span>
</a>
</div>