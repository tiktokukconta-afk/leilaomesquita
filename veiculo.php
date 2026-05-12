<?php
// Include the database configuration
include('config.php');

// Registre informações de acesso
$data_hora = date("Y-m-d H:i:s");
$pagina = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : "Página desconhecida";

$origem = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "Referência desconhecida";
$endereco_ip = $_SERVER['REMOTE_ADDR'];

$sql = "INSERT INTO estatisticas (data_hora, pagina, origem, endereco_ip) VALUES ('$data_hora', '$pagina', '$origem', '$endereco_ip')";
$conn->query($sql);
?>
<?php
include('header.php'); // Include your header file
include('config.php'); // Include your database connection file

// Check if the 'id' parameter is provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query to retrieve data from the 'veiculos' table
    $sql = "SELECT * FROM veiculos WHERE id = $id";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there is a result
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $marca = $row["marca"];
        $modelo = $row["modelo"];
        $quilometragem = $row["quilometragem"];
        $ano = $row["ano"];
        $placa = $row["placa"];
        $final_placa = $row["final_placa"];
        $local = $row["local"];
        $localizacao = $row["localizacao"];
        $data_leilao = $row["data_leilao"];
        $hora_leilao = $row["hora_leilao"];
        $foto = $row["foto"];
        $cor = $row["cor"];
        $lote = $row["lote"];
        $cod = $row["cod"];
        $lance_inicial = $row["lance_inicial"];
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
        $imagem11 = $row["imagem11"];
        $combustivel = $row["combustivel"];
        $comitente = $row["comitente"];
        $valor_fipe = $row["valor_fipe"];
        
    } else {
        // Handle the case where the specified ID was not found
        echo "Veiculo not found.";
        exit();
    }
} else {
    // Handle the case where 'id' is not provided in the URL
    echo "Invalid request. Please specify the 'id' parameter.";
    exit();
}
?>

<!-- Now, replace the placeholders in your HTML/PHP code with the retrieved data -->
<div class="hm-mobctg d-xl-none">
<div class="hm-ctgmenu">
<div class="hm-ctgmnitm" data-toggle="submenu" data-target="#mobct-categorias" data-target-close="#mobct-filtro">
<i class="fa fa-chevron-down" aria-hidden="true"></i>
<p class="hm-cmitxt">O que voc&#234; procura?</p>
</div>
<div class="hm-ctgmnitm" data-toggle="submenu" data-target="#mobct-filtro" data-target-close="#mobct-categorias">
<i class="fa fa-bars" aria-hidden="true"></i>
<p class="hm-cmitxt">Menu</p>
</div>
</div>
<div id="mobct-categorias" class="hm-mccontent" data-menu="conteudo">
<div class="innercateg">

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img class="first" src="Content/assets/images/home/cticon-seminovos.png" />
</div>
<h4 class="hm-catlabel">SEMINOVOS</h4>
</a>

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img src="Content/assets/images/home/cticon-usados.png" />
</div>
<h4 class="hm-catlabel">USADOS</h4>
</a>

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img class="third" src="Content/assets/images/home/cticon-motos.png" />
</div>
<h4 class="hm-catlabel">MOTOS</h4>
</a>

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img src="Content/assets/images/home/cticon-sinistrados.png" />
</div>
<h4 class="hm-catlabel">SINISTRADOS</h4>
</a>

<a href="@" class="hm-catitem">
<div class="hm-caticon">
<img class="fifth" src="Content/assets/images/home/icon-truck-ok-vl.svg" />
</div>
<h4 class="hm-catlabel">PESADOS</h4>
</a>

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img src="Content/assets/images/home/diversos.png" />
</div>
<h4 class="hm-catlabel">DIVERSOS</h4>
</a>

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img src="Content/assets/images/home/cticon-imoveis.png" />
</div>
<h4 class="hm-catlabel">IMÓVEIS</h4>
</a>

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img src="Content/assets/images/home/cticon-judiciais.png" />
</div>
<h4 class="hm-catlabel">JUDICIAIS</h4>
</a>
</div>
<div class="hm-background" data-menu="fechar"></div>
</div>
<div id="mobct-filtro" class="hm-mccontent" data-menu="conteudo">
<div class="innertgft">
<a class="hm-catitem" href="QuemSomos.php">Quem Somos</a>
<a class="hm-catitem" href="ComoComprar.php">Como Comprar</a>
<a class="hm-catitem" href="Servicos.php">Serviços</a>
<a class="hm-catitem" href="QuerVender.php">Quero Vender</a>
<a class="hm-catitem" href="#">Repasse Vip</a>
<a class="hm-catitem" href="#">Blog</a>
<a class="hm-catitem" href="FaleConosco.php">Fale Conosco</a>
</div>
<div class="hm-background" data-menu="fechar"></div>
</div>
</div>
<input class="contact_form" id="LanceAtual" name="LanceAtual" type="hidden" value="8900.00" />
<input class="contact_form" data-val="true" data-val-number="The field Incremento must be a number." data-val-required="The Incremento field is required." id="Incremento" name="Incremento" type="hidden" value="500,00" />

<input type="hidden" ng-model="token" value />
<div class="dtp-header">
<div class="container">
<div class="dtp-inner">
<div class="dtp-maininfo">
<div class="navegacao">
<a href="index.php" class="dtp-lelback">
<span class="dtp-icons">
<i class="fa fa-chevron-left" aria-hidden="true"></i>
<i class="fa fa-chevron-left" aria-hidden="true"></i>
</span>
Voltar
</a>
<form>
<a class="itm-nbr" href="#"><i class="fa fa-chevron-left" aria-hidden="true"></i></a>
<select class="form-select ddl-lotes" id="LeilaoVeiculoId" name="LeilaoVeiculoId" onchange="if (!window.__cfRLUnblockHandlers) return false; carregaLoteVeiculo(this.value)" data-cf-modified-8718ccabf5f983b4f549bd4d->
<option value="54917b81-b94a-452a-90c5-640dbb6e264a">1</option>
<option value="adea9c0c-3a81-4678-9eb7-9019614280cc">2</option>
<option value="f9a5d1f7-5d8e-4fa4-bb40-d058dba0aaed">3</option>
<option value="8da5b9ec-ec9d-4cff-bd04-bf45141c9fd7">4</option>
<option value="36755ccf-ab4a-49bc-b174-e544addf01a8">5</option>
<option value="a5178b10-fb6d-4667-a3f4-d2d208df7dbd">6</option>
<option value="2398ca71-1d4c-4017-964d-5771edea2526">7</option>
<option value="e31844ee-0399-499f-8a1d-f53957685204">8</option>
<option value="949f54f5-918b-471e-a359-20d7cc2596b8">20</option>
<option value="98dc1fa3-fa23-40da-9182-b6387c82430c">21</option>
<option value="c2e85794-6b69-4e7e-af26-2e75515c1de0">22</option>
<option value="4acab651-2d13-4ae3-9d9c-0cd39f7c4c43">23</option>
<option value="f06e73ae-03d7-4e55-8d7d-97017e153f89">24</option>
<option value="c76c5573-96cc-45e7-8cf1-c3bac0ae1b31">25</option>
<option value="7274faea-f4b4-4207-8373-b0e807926307">26</option>
<option value="9f198e80-1001-4702-bb94-edc55d98e13a">27</option>
<option value="14b22ef1-2f98-4ddc-a87c-18acd0554332">28</option>
<option value="7860a0dd-689e-4eb3-a922-bfccb1737b32">29</option>
<option value="d1006552-af9f-4e31-a032-0785bf62168e">30</option>
<option value="133c9a62-37db-4cbb-8255-18c6ef932fed">31</option>
<option value="42ed69ef-75a2-4721-9651-eec2f8cad284">32</option>
<option value="d27157b9-95d1-4443-9a41-d05985eda43c">33</option>
<option value="e57acb3d-4e1b-4359-93f4-9a5f1550fd6d">34</option>
<option selected="selected" value="d3602e31-7de4-49c5-a13b-d956380d2ad6"><?php echo $lote; ?></option>
<option value="0b9531e4-6348-49d9-9fb6-1ce5dfb8d0ad">36</option>
<option value="195c60ae-5676-491f-84b2-9a5c89af508f">37</option>
<option value="f9038c2c-c6d4-45d7-a1cb-2f9f1c39fcdb">38</option>
<option value="9c45dc52-eedb-4013-8b15-d4699bd0236c">39</option>
<option value="69a140a8-b9d3-474b-a4e2-a02ce1b8bf84">40</option>
<option value="1b5872f3-724b-4770-8cd8-df25f2a9c15b">41</option>
<option value="c5abfd07-c98b-459a-b0a6-a12b2b05d322">42</option>
<option value="f869f2cc-f35a-4bdd-9d6d-e0f6ff96efc1">43</option>
<option value="8cc82fb7-6c22-44f2-bfec-3b535b016483">44</option>
<option value="68571544-1ade-4456-acc6-45e8cfce0eed">45</option>
<option value="c369d40f-4c66-4b64-9843-4969c1f35740">46</option>
<option value="3b734dd0-1d8b-4372-9fef-19366e41cfb3">47</option>
<option value="7d542152-15c8-4b0c-bbfe-a3c0c6d56367">48</option>
<option value="2a828780-9b15-4946-bcdb-d6ffbceacb1e">49</option>
<option value="bf21a334-b2e1-4f92-9277-511d0478116c">50</option>
<option value="b5f8d122-03d9-46d1-95f3-5113739f1d1e">51</option>
<option value="8ebe76d7-54c7-4b54-ae48-f6f77a8ab77c">52</option>
<option value="c04988e4-08fc-416f-b8ac-070a69ae5e17">53</option>
<option value="bb7bc40b-0b7f-46ed-a850-10d2200fdd06">54</option>
<option value="945eefe6-2cce-42e8-afbc-32110b924b58">55</option>
<option value="6276e22c-9dd6-496e-a382-994c47d30c2b">56</option>
<option value="d02f9437-6472-4f6c-970b-2a9ed6f8b8fe">57</option>
<option value="d55bd791-dcc4-4f54-b02e-dfe6f5a0d86e">58</option>
<option value="215c28ef-ebf0-4da6-afec-253154fce302">59</option>
<option value="751809a5-17a6-4e9a-9b7c-35d156b919f5">60</option>
<option value="5cd1afe6-724c-4fad-bbc6-7326837f56e3">61</option>
<option value="de28a35b-d28a-49f4-869e-60abfbc92d1e">62</option>
<option value="eefe1f79-534c-41c9-95a1-b9788d45b18f">63</option>
<option value="781ed585-32ee-48df-a4fe-3844ba1f98e0">64</option>
<option value="cf615cf8-12a9-47ba-909b-190acd1faebd">65</option>
<option value="b27cb049-8bf2-4168-b742-bc4a781e7ba5">66</option>
<option value="a6fa3c55-ea87-4801-beda-86a499e4b8d3">67</option>
<option value="060e97b0-840d-465c-8b7c-6a24675699bb">68</option>
<option value="1f128929-fcd0-4c2b-b33f-774da236fb53">69</option>
<option value="e73ceba8-f670-47b8-92f8-8e57a7c8a4cb">70</option>
<option value="29da3877-5c95-4809-86bd-2076b920a1fd">71</option>
<option value="53fb9321-3487-4a49-87c8-7e845f55c132">72</option>
<option value="12ba1259-5a0c-4b0b-8770-e95f19615a62">73</option>
<option value="f662e133-df0b-474c-862a-dca148f27bd0">74</option>
<option value="ca600e72-bc3b-4d87-9718-8d748ef9f12b">75</option>
<option value="43aed369-13c5-4c13-a31e-648af414fb98">76</option>
<option value="9eadd517-3b36-4ac5-abcc-2b4e0ac60d45">77</option>
<option value="cd84a9de-d1dc-41da-a373-6be7bb44ebd1">78</option>
<option value="6fbd5353-ddb5-4d3d-bddc-e7dcead53fc5">79</option>
<option value="301acc86-f16c-473d-8b92-9df41553c9b2">80</option>
<option value="d8b7f5c7-c0e6-45b2-89e1-3c709d7efdf2">81</option>
</select>
<a class="itm-nbr" href="#"><i class="fa fa-chevron-right" aria-hidden="true"></i></a>
</form>
</div>
<div class="dtp-firstrow">
<div class="dtp-lftcol">
<div class="mob-lftcol">
<h1 class="dtp-name">
<span class="dtp-fullnm">
<span class="dtp-marca"><?php echo $marca; ?></span>
<?php echo $modelo; ?>
</span>
<a class="dtp-favorite" onclick="if (!window.__cfRLUnblockHandlers) return false; favoritar('d3602e31-7de4-49c5-a13b-d956380d2ad6', '#favoritar');" href="#" data-cf-modified-8718ccabf5f983b4f549bd4d-><i id="favoritar" class="fa fa-star-o" aria-hidden="true"></i></a>
</h1>
<p class="dtp-lotecount">Lote <?php echo $lote; ?> | Cod <?php echo $cod; ?></p>
</div>
<div class="mob-dtp-actionsdb">
<p class="dtp-mbrlanc"><span data-lance-quantidadelances="true"></span> - Valor Atual</p>
<h3 class="dtp-vlratl" data-lance-ultimovalor="true"></h3>
<p class="dtp-lancatr">Por: <span data-lance-usuario="true"></span></p>
</div>
<p class="dtp-startlanc">Lance Inicial: <span>R$ <?php echo number_format($lance_inicial, 2, ',', '.'); ?></span></p>
</div>
<div class="dtp-rgtcol">
<a class="dtp-live tag-acesso-leilao-aovivo" onclick="if (!window.__cfRLUnblockHandlers) return false; reportarGoogleAnalyticsEntrarLeilao()" data-leilao-isaovivourl="true" data-leilao-isaovivoshow="true" style="display: none;" data-cf-modified-8718ccabf5f983b4f549bd4d->
<i class="fa fa-video-camera dtp-liveimg" aria-hidden="true"></i>
<div class="dtp-liveinner">
<h4 class="dtp-toplive"><small>Entrar no</small><br/>Leilão Ao Vivo</h4>
</div>
</a>
<a class="dtp-btdefault mob" data-bs-toggle="modal" data-bs-target="#modalEdital">
<i class="fa fa-file-text-o" aria-hidden="true"></i>
Ver Editais
</a>
</div>
</div>
<div class="dtp-imgrow">
    <div id="imagens" class="carousel slide dtp-carousel" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-inner">
            <div class="carousel-item dtp-imgactive active">
                <img class="dtp-imgactive" src="<?php echo $imagem1; ?>" alt="Imagem 1" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem2; ?>" alt="Imagem 2" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem3; ?>" alt="Imagem 3" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem4; ?>" alt="Imagem 4" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem5; ?>" alt="Imagem 5" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem6; ?>" alt="Imagem 6" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem7; ?>" alt="Imagem 7" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem8; ?>" alt="Imagem 8" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem9; ?>" alt="Imagem 9" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem10; ?>" alt="Imagem 10" />
            </div>
            <div class="carousel-item dtp-imgactive">
                <img class="dtp-imgactive" src="<?php echo $imagem11; ?>" alt="Imagem 11" />
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#imagens" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#imagens" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <div class="dtp-imggallery">
        <img src="<?php echo $imagem1; ?>" data-bs-target="#imagens" data-bs-slide-to="0" alt="Thumbnail 1" />
        <img src="<?php echo $imagem2; ?>" data-bs-target="#imagens" data-bs-slide-to="1" alt="Thumbnail 2" />
        <img src="<?php echo $imagem3; ?>" data-bs-target="#imagens" data-bs-slide-to="2" alt="Thumbnail 3" />
        <img src="<?php echo $imagem4; ?>" data-bs-target="#imagens" data-bs-slide-to="3" alt="Thumbnail 4" />
        <img src="<?php echo $imagem5; ?>" data-bs-target="#imagens" data-bs-slide-to="4" alt="Thumbnail 5" />
        <img src="<?php echo $imagem6; ?>" data-bs-target="#imagens" data-bs-slide-to="5" alt="Thumbnail 6" />
        <img src="<?php echo $imagem7; ?>" data-bs-target="#imagens" data-bs-slide-to="6" alt="Thumbnail 7" />
        <img src="<?php echo $imagem8; ?>" data-bs-target="#imagens" data-bs-slide-to="7" alt="Thumbnail 8" />
        <img src="<?php echo $imagem9; ?>" data-bs-target="#imagens" data-bs-slide-to="8" alt="Thumbnail 9" />
        <img src="<?php echo $imagem10; ?>" data-bs-target="#imagens" data-bs-slide-to="9" alt="Thumbnail 10" />
        <img src="<?php echo $imagem11; ?>" data-bs-target="#imagens" data-bs-slide-to="10" alt="Thumbnail 11" />
    </div>
</div>
<div class="dtp-lastrow">
<a data-bs-toggle="modal" data-bs-target="#modalEdital" class="dtp-btdefault">
<i class="fa fa-file-text-o" aria-hidden="true"></i>
Ver Editais
</a>
<div class="dtp-sharebtt">
<p class="dtp-bttshr">Compartilhe</p>
<div class="dtp-shrbtts">
<a class="dtp-socialmed" onclick="if (!window.__cfRLUnblockHandlers) return false; showPopup('facebook')" data-url="#" href="#" data-cf-modified-8718ccabf5f983b4f549bd4d-><i class="fa fa-facebook"></i></a>
<a class="dtp-socialmed" onclick="if (!window.__cfRLUnblockHandlers) return false; showPopup('twitter')" data-url="#" href="#" data-cf-modified-8718ccabf5f983b4f549bd4d-><i class="fa fa-twitter"></i></a>
</div>
</div>
</div>
</div>
<div class="dtp-actionsdb">
<p class="mob-dtp-startlanc">Lance Inicial: <span>6.900,00</span></p>
<p class="dtp-mbrlanc"><span data-lance-quantidadelances="true"></span> - Valor Atual</p>
<h3 class="dtp-vlratl" data-lance-ultimovalor="true"></h3>
<p class="dtp-lancatr">Por: <span data-lance-usuario="true"></span></p>
<div class="dtp-lancdetail">
<p class="dtp-lancincr">
<i class="fa fa-plus-square-o" aria-hidden="true"></i>
Incremento de
<span data-valor-incremento="true">R$500,00</span>
</p>
<p class="dtp-lanclc">
Local do Lote:
<span>MA</span>
</p>
</div>
<span class="dtp-lanctgact" data-botoes-lances-texto="true"><strong>Necessário estar logado</strong></span>
<a class="dtp-lnkhist" data-historico-click="true" data-bs-toggle="modal" data-bs-target="#historico" href="#">
<i class="fa fa-undo" aria-hidden="true"></i>
Histórico de Lances
</a>

<a #botaoFinanciamento id="btnFinanciarModal" onclick="if (!window.__cfRLUnblockHandlers) return false; reportarGoogleAnalyticsBtnFinanciar()" class="dtp-bttcadla bdg tag-etapa01-proposta-financiamento" data-bs-toggle="modal" data-bs-target="#modalFinanciamento" data-cf-modified-8718ccabf5f983b4f549bd4d->
<span class="fa-stack">
<i class="fa fa-dollar fa-stack-1x"></i>
<i class="fa fa-circle-thin fa-stack-2x"></i>
</span>
<span class="dtp-bttfinbd">
<b>Financie Já</b><br/>
<small>Fale com a Gente</small>
</span>
</a>
</div>
</div>
</div>
</div>

<div class="dtp-content">
<div class="container">
<div class="dtp-inner">
<div class="row dtp-infobox">
<div class="col-md-12 dtp-details">
<div class="tabs">
<ul class="tab-links">
<li class="active"><a href="#tab1">Informações</a></li>
<li><a href="#tab2">Opcionais</a></li>
<li class><a href="#tab3">Observações</a></li>
<li><a href="#tab8">Condições</a></li>
</ul>
<div class="tab-content">
<div class="tab-content">

<div id="tab1" class="tab active spanBold">
<div class="col-md-12">
<div class="row dv-itmrow">
<div class="col-md-4">
<p>
<strong>Veículo: </strong>
<?php echo $marca; ?>
<?php echo $modelo; ?> </p>
</div>
<div class="col-md-4">
<p>
<strong>Cor:</strong> <?php echo $cor; ?>
</p>
</div>
<div class="col-md-4">
<p>
<strong>Valor Fipe:</strong> N&#227;o Informado
</p>
</div>
</div>
<div class="row dv-itmrow">
<div class="col-md-4">
<p>
<strong>Ano:</strong> <?php echo $ano; ?>/<?php echo $ano; ?>
</p>
</div>
<div class="col-md-4">
<p>
<strong>Combustível:</strong> <?php echo $combustivel; ?>
</p>
</div>
<div class="col-md-4">
<p>
<strong>KM:</strong> <?php echo $quilometragem; ?> km
</p>
</div>
</div>
<div class="row dv-itmrow">
<div class="col-md-8">
<p>
<strong>Localização do lote:</strong> <?php echo $localizacao; ?>
</p>
</div>
<div class="col-md-4">
<p>
<strong>Situação de Entrada:</strong> Funcionando
</p>
</div>
</div>
<div class="row dv-itmrow">
<div class="col-md-4">
<p>
RECUPERADO FINANCIAMENTO (CONSERVADO)
</p>
</div>
<div class="col-md-4">
<p>
<strong>Final Placa:</strong> <?php echo $final_placa; ?>
</p>
</div>
<div class="col-md-4">
<p>
<strong>Comitente:</strong> <?php echo $comitente; ?>
</p>
</div>
</div>
</div>
</div>

<div id="tab2" class="tab">
<div class="col-md-12">
<div class="row dv-itmrow">
<div class="col-md-12">
<p>Chaves (Sim) </p>
</div>
</div>
</div>
</div>

<div id="tab3" class="tab">
<div class="row">
<div class="col-md-12">
<p>FIPE R$ <?php echo $valor_fipe; ?></p>
</div>
</div>
</div>

<div id="tab8" class="tab">
<div class="col-md-12">
<p>
<strong>Condições:</strong> Fique atento as informa&#231;&#245;es dos lotes. N&#227;o aceitamos ap&#243;s a arremata&#231;&#227;o o CANCELAMENTO da compra.
Obs.: O CANCELAMENTO DA ARREMATA&#199;&#195;O gera multa mais bloqueio do cadastro do cliente.
</p>
<hr/>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="modal fade mdl-correction" id="historico" tabindex="-1">
<div class="modal-dialog">

<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Histórico de lances</h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="table-responsive">
<table class="table table-bordered">
<thead>
<tr class="tr-responsive">
<th>Comprador</th>
<th>Lances</th>
<th>Data do Lance</th>
</tr>
</thead>
<tbody id="historicoLances"></tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<div class="modal fade mdl-correction" id="modalLanceAutomatico" role="dialog">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Cadastrar Lance Automático</h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<form action="https://www.vipleiloes.com.br/Leilao/AddLanceAutomatico" autocomplete="off" method="post"> <div class="row">
<div class="col-md-6 offset-md-3">
<div class="form-group">
<label>Valor Máximo: </label>
<input type="text" autocomplete="off" id="valorautomatico" class="form-control" name="valorautomatico" value />
</div>
<div class="form-group">
<label>Senha: </label>
<input type="password" autocomplete="new-password" id="senhaautomatico" class="form-control" name="senhaautomatico" value />
</div>
</div>
<div class="col-md-6 offset-md-3">
<div class="form-group text-center">
<button onclick="if (!window.__cfRLUnblockHandlers) return false; addLanceAutomatico()" class="btn btn-outline-secondary" type="button" data-cf-modified-8718ccabf5f983b4f549bd4d->Salvar</button>
</div>
</div>
</div>
</form> </div>
</div>
</div>
</div>
<div class="modal fade mdl-financ mdl-correction" id="modalFinanciamento" role="dialog">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Solicitação de Financiamento </h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
</div>
<div class="modal-body">
<form action="processar_financiamento.php" id="frmFinanciamento" method="post"> <div class="row">
<div class="col">
<input type="text" placeholder="Nome" name="Nome" class="inputEnvio form-control" maxlength="54" />
</div>
</div>
<div class="row">
<div class="col">
<input type="text" placeholder="CPF" name="CPF" class="inputEnvio form-control" maxlength="14" />
</div>
</div>
<div class="row">
<div class="col">
<input type="text" placeholder="E-mail" name="email" class="inputEnvio form-control" maxlength="54" />
</div>
</div>
<div class="row">
<div class="col-lg-2"><input type="text" placeholder="DDD" name="DDD" class="inputEnvio form-control" maxlength="2" /></div>
<div class="col-lg-10"><input type="text" placeholder="Telefone" name="Telefone" class="inputEnvio form-control" maxlength="12" /></div>
</div>
<div class="row">
<div class="col-lg-6"><input type="text" placeholder="Valor Entrada" name="Valor_Entrada" class="inputEnvio form-control" /></div>
</div>
<div class="row">
<div class="mdl-txt col-12">
<b>Veículo:</b> <?php echo $modelo; ?> </div>
</div>
<div class="row">
<div class="mdl-txt col-12">
<b>Combustível:</b> <?php echo $combustivel; ?>
</div>
</div>
<div class="row">
<div class="mdl-txt col-12">
<b>Cor:</b> <?php echo $cor; ?>
</div>
</div>
<div class="row">
<div class="col-12">
<textarea placeholder="Mensagem" name="Mensagem" class="inputEnvio form-control textareaEnvio" rows="5">Olá, gostaria de uma proposta de financiamento sobre o veículo <?php echo $modelo; ?> do lote <?php echo $lote; ?>. Aguardo seu contato, obrigado!</textarea>
</div>
</div>
<div class="row">
<div class="col-md-12">
<div class="d-grid gap-2">
<button type="button" class="btn btn-block botoesLance btnPerso tag-etapa02-proposta-financiamento" id="btnFinanciamento" style="font-weight: initial; text-transform: initial;" onclick="enviarFormulario()">Enviar</button>

</div>
</div>
</div>
</form></div>
</div>
</div>
</div>
<script>
    function enviarFormulario() {
    // Realize aqui qualquer validação de formulário necessária
    
    // Envie o formulário via AJAX (você pode usar jQuery para simplificar)
    $.ajax({
        url: 'processar_financiamento.php', // O URL para o script de processamento do formulário
        type: 'POST', // Método de envio
        data: $('#frmFinanciamento').serialize(), // Serializa o formulário para envio
        success: function (data) {
            // Manipule a resposta do servidor (por exemplo, exiba a notificação de sucesso)
            alert(data); // Exemplo simples de notificação
            
            // Feche o modal (substitua 'modalFinanciamento' pelo ID real do seu modal)
            $('#modalFinanciamento').modal('hide');
        },
        error: function (xhr, status, error) {
            // Manipule os erros, se necessário
            console.error(xhr.responseText);
        }
    });
}

</script>
<div class="modal fade mdl-transp mdl-correction" id="modalTransporte" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Orçamento de Transporte</h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
</div>
<div class="modal-body">
<form action="processar_financiamento.php" id="frmTransporte" method="post"> <div class="row">
<div class="col-md-12">
<input type="text" placeholder="Nome" id="NomeT" class="inputEnvio form-control" maxlength="54" />
</div>
</div>
<div class="row">
<div class="col-md-12">
<input type="text" placeholder="E-mail" id="emailT" class="inputEnvio form-control" maxlength="54" />
</div>
</div>
<div class="row">
<div class="col-md-2"><input type="text" placeholder="DDD" id="DDDT" class="inputEnvio form-control" /></div>
<div class="col-md-10"><input type="text" placeholder="Telefone" id="TelefoneT" class="inputEnvio form-control" /></div>
</div>
<div class="row">
<div class="col-md-12">
<input type="text" placeholder="Destino" id="DestinoT" class="inputEnvio form-control" maxlength="54" />
</div>
</div>
<div class="row">
<div class="col-md-12">
<textarea placeholder="MensagemTransporte" id="MensagemTransporte" class="inputEnvio form-control textareaEnvio" rows="5">Olá, gostaria de ter mais informações sobre o transporte do lote 35 do leilão 250923BSMA2.</textarea>
</div>
</div>
<div class="row">
<div class="col-md-12">
<div class="d-grid gap-2">
<button onclick="if (!window.__cfRLUnblockHandlers) return false; orcarTransporte()" type="button" class="btn btn-block botoesLance btnPerso tag-etapa02-orcamento-transporte" id="btnOrcarTransporte" style=" font-weight: initial; text-transform: initial;" data-cf-modified-8718ccabf5f983b4f549bd4d-> Enviar</button>
</div>
</div>
</div>
</form> </div>
</div>
</div>
</div>
<div class="modal mdl-correction fade" id="modalEdital" role="dialog">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Selecione um edital</h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div><p>Nenhum arquivo cadastrado.</p></div>
</div>
</div>
</div>
</div>
<!-- Adicione este código JavaScript à sua página seu_formulario.php -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Verifique se a variável de sessão de sucesso está definida
    <?php
    session_start();
    if (isset($_SESSION['success_message'])) {
        // Exiba a notificação de sucesso
        echo 'alert("' . $_SESSION['success_message'] . '");';
        // Limpe a variável de sessão
        unset($_SESSION['success_message']);
    }
    ?>

    // Feche o modal (substitua 'modalFinanciamento' pelo ID real do seu modal)
    $('#modalFinanciamento').modal('hide');
});
</script>

<script type="8718ccabf5f983b4f549bd4d-text/javascript" src="ajax.googleapis.com/ajax/libs/angularjs/1.6.6/angular.min.js"></script>
<script type="8718ccabf5f983b4f549bd4d-text/javascript" src="cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>
<script type="8718ccabf5f983b4f549bd4d-text/javascript" src="Scripts/number.extensions.js"></script>
<script src="Content/assets/js/jquery.animateNumber.min.js" type="8718ccabf5f983b4f549bd4d-text/javascript"></script>
<script src="app/services/dashboardSvc.js" type="8718ccabf5f983b4f549bd4d-text/javascript"></script>
<script src="app/controllers/dashboardCtrl.js" type="8718ccabf5f983b4f549bd4d-text/javascript"></script>
<script src="Scripts/lightgallery.js" type="8718ccabf5f983b4f549bd4d-text/javascript"></script>
<script src="Scripts/lightslider.js" type="8718ccabf5f983b4f549bd4d-text/javascript"></script>
<script src="Content/assets/js/jquery.keyframes.js" type="8718ccabf5f983b4f549bd4d-text/javascript"></script>
<script type="8718ccabf5f983b4f549bd4d-text/javascript">
        $(document).ready(function () {
            document.getElementById("btnFinanciarModal").click()
        })
    </script>
<script type="8718ccabf5f983b4f549bd4d-text/javascript">
    let hasTermo;
    let isLoteAoVivo = false;

    var formatoMoeda = {
        style: "currency",
        currency: "BRL"
    }

    $(document).ready(function () {


        atualizaTela();

        // POPOVER
        $(document).ready(function () {
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl, { fallbackPlacements: ['top'] })
            })
        });
    });

    async function atualizaTela() {
        try {

            hasTermo = "False";

            $("#valorautomatico").mask("#.##0,00", { reverse: true });

            $("[data-historico-click=true]").click(function () {
                let id = "d3602e31-7de4-49c5-a13b-d956380d2ad6";
                $.ajax({
                        url: window.hostApi + '/api/leilao/client/getLances?id='+id,
                        headers: {
                            "Authorization": "Bearer " + ""
                        },
                        type: "GET",
                        dataType: 'json',
                        success: function (data) {
                            //Fill div with results
                            var table = "";
                            $.each(data, function (i, item) {
                                var valor = parseFloat(item.valor.replace(",", "."));
                                table += "<tr><td>" + item.comprador + "</td><td> R$ " + valor.formatMoney(2, ',', '.') + "</td><td>" + item.createdAt + "</td></tr>"
                            })
                            $("#historicoLances").html(table);
                        },
                        error: function (e) { console.error(e) }
                });
            });

            $(document).on("click", ".open-redesocial", function () {
                var url = $(this).attr('data-url');
                var title = $(this).attr('data-title');
                var img = $(this).attr('data-src');

                $(".titleModal").html(title);
                $(".urlModal").val(url);
                $(".urlLink").val(img);
            });

            verificaInicioLeilao();
        } catch (e) {
            setTimeout(atualizaTela, 3000);
        }
    }

    async function verificaInicioLeilao() {
        try {
            let data = await buscaAtualizacaoLoteAtivo();
            atualizaInformacoesLote(data);
            configuraLeilaoAoVivo(data);
        }
        catch (e) {
            console.error(e);
        }
        finally {
            setTimeout(verificaInicioLeilao, 10000);
        }
    }

    function realizarChamadaAjax(configuracoes) {
        return $.ajax(configuracoes);
    }

    function buscaAtualizacaoLoteAtivo() {
        let id = "d3602e31-7de4-49c5-a13b-d956380d2ad6";

        return realizarChamadaAjax({
            url: window.hostApi + `/api/leilao/v2/buscaatualizacaolote/${id}`,
            headers: {
                "Authorization": "Bearer " + ""
            },
            type: "GET",
            dataType: 'json',
            timeout: 3000
        });
    }

    function atualizaInformacoesLote(data) {
        $("[data-valor-incremento=true]").html("R$ " + data.incremento.formatMoney(2, ",", "."));
        $("[data-lance-quantidadelances=true]").html(`(${data.quantidadeLances}) Lances` );
        $("[data-lance-ultimovalor=true]").text('R$ ' + data.ultimoLance.formatMoney(2, ",", "."));
        $("[data-lance-usuario=true]").html(data.nomeUsuarioLance);

        /* botoes */
        const incremento = data.incremento;

        let lance = data.ultimoLance;
        if (data.quantidadeLances > 0) {
            lance += incremento;
        }

        let button = "";
        for (var i = 0; i < 3; i++) {
            button += montaHtmlBotao(i, data.id, lance);
            lance += incremento;
        }
        $("[data-botoes-lances]").html(button);
        /* end botoes */
    }

    function montaHtmlBotao(i, leilaoVeiculoId, valorLance) {
        return `<button type="button" id="botoes${i}" onclick="addLance(${valorLance.toFixed(2)}, '${leilaoVeiculoId}')" class="dtp-bttlanc tag-lance-efetuado" data-botaolance="true">
                ${getChevron(i)}
                R$ ${valorLance.formatMoney(2, ",", ".")}
            </button>`;

        function getChevron(i) {
            switch (i) {
                case 0:
                    return '<i class="fa fa-chevron-up" aria-hidden="true"></i>';
                case 1:
                    return `<div class="dtp-doublechrev">
                            <i class="fa fa-chevron-up chevone" aria-hidden="true"></i>
                            <i class="fa fa-chevron-up chevtwo" aria-hidden="true"></i>
                        </div>`;
                default:
                    return `<div class="dtp-triplechrev">
                            <i class="fa fa-chevron-up chevone" aria-hidden="true"></i>
                            <i class="fa fa-chevron-up chevtwo" aria-hidden="true"></i>
                            <i class="fa fa-chevron-up chevthree" aria-hidden="true"></i>
                        </div>`;
            }
        }
    }

    function configuraLeilaoAoVivo(data) {
        if (data.isAoVivo) {
            $("[data-leilao-isaovivoshow=true]").show();
            $("[data-leilao-isaovivourl=true]").attr('href', '/Veiculos/DetalhePresencial/c068ccaa-27b5-452f-ad2e-86db0bfbce95');
            $("[data-lanceautomatico=true]").hide();
            if (data.isLoteAtivo) {
                $("[data-botoes-lances-texto=true]").hide();
                $("[data-botoes-lances=true]").hide();
            } else {
                $("[data-botoes-lances-texto=true]").show();
                $("[data-botoes-lances=true]").show();

                isLoteAoVivo = data.isLoteAtivo;
            }
        }
        else {

            $("[data-leilao-isaovivoshow=true]").hide();
            $("[data-leilao-isaovivourl=true]").attr('href', '');
            $("[data-lanceautomatico=true]").show();
            $("[data-botoes-lances-texto=true]").show();
            $("[data-botoes-lances=true]").show();
        }
    }

    function showPopup(rsocial) {
        let realurl = "";
        let url = `${window.hostSite}/veiculos/detalharveiculo/d3602e31-7de4-49c5-a13b-d956380d2ad6`;
        let encode = encodeURI(url);

        if (rsocial == "facebook") {
            realurl = "https://www.facebook.com/sharer/sharer.php?u=" + encode + "%2F&amp;src=sdkpreparse";
        } else if (rsocial == "twitter") {
            realurl = "https://twitter.com/share?url=" + encode;
        }

        window.open(realurl, "_blank", "height=600,width=800");
    }

    function share(rsocial) {

        switch (rsocial) {
            case 'facebook':
                url = $('#linkFacebook').attr('data-url');;
                realurl = "https://www.facebook.com/sharer/sharer.php?u=" + url + "%2F&amp;src=sdkpreparse";
                break;
            case 'twitter':
                url = $('#linkTwitter').attr('data-url');;
                realurl = "https://twitter.com/share?url=" + url;
                break;
            default:
                realurl = '';
        }
        window.open(realurl, "_blank", "height=600,width=800");
    }

    function carregaLoteVeiculo(idLoteVeiculo) {
        window.location.href = `DetalharVeiculo/${idLoteVeiculo}`;
    }

    function addLanceAutomatico() {
        var isLogado = "";
        var loteId = "d3602e31-7de4-49c5-a13b-d956380d2ad6";
        var valor = $("#valorautomatico").val();
        var senha = $("#senhaautomatico").val();
        var ufLeilaoHomologado = "";
        if (isLogado == "") {
            showMessage("É necessário estar logado", "error");
        }
        else if (hasTermo == "True") {
            $(".btnPerso").attr("disabled", "disabled");
            try {
                $.ajax({
                    url: '/Leilao/AddLanceAutomatico',
                    dataType: "json",
                    type: "POST",
                    data: { "valorautomatico": valor, "loteId": loteId, "senha": senha, "ufLeilaoHomologado": ufLeilaoHomologado },
                    success: function (data) {
                            if (data.StatusCode == 401) {
                                return window.location = "Login.php";
                            } else if (data.StatusCode == 400) {
                                showMessage(data.Mensagem, "error");
                            } else if (data.StatusCode == 200) {
                                showMessage("Lance efetuado com sucesso!", "");
                                window.location.reload();
                            } else if (data.StatusCode == 501) {
                                showMessage("Ouve uma falha na comunicacao tente novamente em 3 segundos!", "info");
                            }
                        }
                    });
                $(".btnPerso").removeAttr("disabled");
            }
            catch (err) {
                console.error(err.message);
            }
        } else {
            showMessage("Você precisa aceitar os termos de participação do leilão.", "error")
        }
    }

    function deleteLanceAutomatico() {
        var lanceAutomaticoId = "";
        var isLogado = "";
        if (isLogado == "") {
            showMessage("É necessário estar logado", "error");
        }
        else if (hasTermo == "True") {
            var ok = confirm("O cancelamento do Lance Automático NÃO cancela os lances já efetuados!");
            if (ok == true) {
                $(".btnPerso").attr("disabled", "disabled");
                try {
                    $.ajax({
                        url: '/Leilao/DeleteLanceAutomatico',
                        dataType: "json",
                        type: "POST",
                        data: { "lanceAutomaticoId": lanceAutomaticoId },
                        success: function (data) {
                            if (data.StatusCode == 401) {
                                return window.location = "../../Login/Login.html";
                            } else if (data.StatusCode == 400) {
                                showMessage(data.Mensagem, "error");
                            } else if (data.StatusCode == 200) {
                                showMessage("Lance cancelado com sucesso!", "");
                                window.location.reload();
                            } else if (data.StatusCode == 501) {
                                showMessage("Ouve uma falha na comunicacao tente novamente em 3 segundos!", "info");
                            }
                        }
                    });
                    $(".btnPerso").removeAttr("disabled");
                }
                catch (err) {
                    console.error(err.message);
                }
            }
        }
        else{
            showMessage("Você precisa aceitar os termos de participação do leilão.", "error")
        }
    }

    async function addLance(valorLance, leilaoVeiculoId) {
        let isLogado = "";
        var ufLeilaoHomologado = "";
        if (isLogado == "") {
            showMessage("É necessário estar logado", "error");
            return;
        }

        $("[data-botaolance=true]").attr("disabled", "disabled");
        lanceAwait = true;
        try {
            let data = await realizarChamadaAjax({
                url: `/Leilao/AddLance?loteId=${leilaoVeiculoId}&valor=${valorLance}&leilaoAoVivo=false&ufLeilaoHomologado=${ufLeilaoHomologado}`,
                dataType: "json",
                type: "GET"
            });
            if (data.StatusCode == 401) {
                return window.location = "../../Login/Login.html";
            } else if (data.StatusCode == 400) {
                showMessage(data.Mensagem, "error");
            } else if (data.StatusCode == 403) {
                showMessage(data.Mensagem, "error");
            } else if (data.StatusCode == 200) {
                showMessage("Lance efetuado com sucesso!", "");
                reportarGoogleAnalyticsDarLance(valorLance)
                window.location.reload();
            }
        }
        finally {
            $("data-botaolance=true").removeAttr("disabled");
                lanceAwait = false;
            }
        }

    function favoritar(id, botao) {
        let isLogado = "";
        if (isLogado == "") {
            showMessage("É necessário estar logado", "error");
            return false;
        }

        $.ajax({
            url: '/Veiculos/favoritarLoteJS',
            dataType: "json",
            type: "POST",
            data: { LeilaoVeiculoId: id },
            success: function (data) {
                if (data.StatusCode == 400) {
                    showMessage(data.Mensagem, "error");
                } else if (data.StatusCode == 401) {
                    window.location = "../../Login/Login.html";
                } else if (data.StatusCode == 200) {
                    if (data.Mensagem == '"Favoritado"') {
                        showMessage("Favoritado com sucesso!", "");
                        $(botao).removeClass("fa-star-o").addClass("fa-star");
                    } else if (data.Mensagem == '"Excluido"') {
                        showMessage("Removido", "");
                        $(botao).removeClass("fa-star").addClass("fa-star-o");
                    }
                }
            },
            error: function (data) {
                $("#logadoModal").modal('show');
            }
        });

        return false;
    }

    function confirmarTermos() {
        if ($("#checkbox2").prop("checked")){
            $.ajax({
                url: '/Info/ConfirmarTermos',
                dataType: "json",
                type: "GET",
                data: { LeilaoId: "c068ccaa-27b5-452f-ad2e-86db0bfbce95" },
                success: function (data) {
                    if (data.StatusCode == 200) {
                        $("#termosBox").hide();
                        hasTermo = "True";
                        False = true;
                        showMessage("Termos foi aceito com sucesso!","");
                    } else {
                        showMessage("Houve algum erro!", "error");
                    }
                }
            });
        } else {
            showMessage("Você precisa aceitar os termos de participação do leilão.","error")
        }
    }


    var clikPropostaCounter = 0
    var clikOrcamentoCounter = 0

    financiarVeiculo = function () {
        var loteId = "d3602e31-7de4-49c5-a13b-d956380d2ad6";
        var nome = $("#Nome").val();
        var cpf = $("#CPF").val();
        var email = $("#email").val();
        var DDD = $("#DDD").val();
        var telefone = $("#Telefone").val();
        var valor_Entrada = $("#Valor_Entrada").val();
        var mensagem = $("#Mensagem").val();

        if (!nome.trim()) {
            showMessage("Nome é obrigatório", "error");
            return false;
        }

        if (!cpf.trim()) {
            showMessage("CPF é obrigatório", "error");
            return false;
        }

        if (!email.trim()) {
            showMessage("E-mail é obrigatório", "error");
            return false;
        }

        if (!DDD.trim()) {
            showMessage("DDD é obrigatório", "error");
            return false;
        }

        if (!telefone.trim()) {
            showMessage("Telefone é obrigatório", "error");
            return false;
        }


        if (!valor_Entrada.trim()) {
            showMessage("Valor da entrada é obrigatório", "error");
            return false;
        }

        clikPropostaCounter++;
        if (clikPropostaCounter > 1) {
            alert("Você já enviou sua proposta, caso queira enviar outra proposta recarregue a página.");
            return false;
        }

        $("#btnFinanciamento").attr("disabled", "disabled");
        try {
            $.ajax({
                url: '/Veiculos/FinanciarVeiculo',
            dataType: "json",
            type: "POST",
                data: {
                    "loteId": loteId, "nome": nome, "cpf": cpf, "email": email, "DDD": DDD, "telefone": telefone, "valor_Entrada": valor_Entrada,
                    "mensagem": mensagem},
                success: function (data) {
                if (data.StatusCode == 200) {
                    showMessage(data.Mensagem, "")
                    if (data.Mensagem == '"Solicitação enviada com sucesso"') {
                        $("#frmFinanciamento").trigger("reset");
                        $('#modalFinanciamento').modal('hide');

                        reportarGoogleAnalyticsFinancieForm();
                    }
                } else {
                    showMessage(data.Mensagem, "error");
                }
            }
            });
            $("#btnFinanciamento").removeAttr("disabled");
        }
        catch (err) {
            alert(err.message);
        }
    }

    orcarTransporte = function () {
        var loteId = "d3602e31-7de4-49c5-a13b-d956380d2ad6";
        var nome = $("#NomeT").val();
        var email = $("#emailT").val();
        var DDD = $("#DDDT").val();
        var telefone = $("#TelefoneT").val();
        var destino = $("#DestinoT").val();
        var mensagem = $("#MensagemTransporte").val();

        if (!email.trim()) {
            showMessage("E-mail é obrigatório", "error");
            return false;
        }

        clikOrcamentoCounter++;
        if (clikOrcamentoCounter > 1) {
            alert("Você já enviou seu orçamento, caso queira enviar outro orçamento recarregue a página.");
            return false;
        }

        $("#btnOrcarTransporte").attr("disabled", "disabled");
        try {
            $.ajax({
                url: '/Veiculos/OrcarTransporte',
            dataType: "json",
            type: "POST",
                data: {
                    "loteId": loteId, "nome": nome, "email": email, "DDD": DDD, "telefone": telefone, "destino": destino, "mensagem": mensagem},
            success: function (data) {
                if (data.StatusCode == 200) {
                    showMessage(data.Mensagem, "")
                    if (data.Mensagem == '"Solicitação enviada com sucesso"') {
                        $("#frmTransporte").trigger("reset");
                        $('#modalTransporte').modal('hide');
                    }
                } else {
                    showMessage(data.Mensagem, "error");
                }
            }
            });
            $("#btnOrcarTransporte").removeAttr("disabled");
        }
        catch (err) {
            alert(err.message);
        }
    }

    dataLayer.push({
        event: "visualizar_produto",
        item_name: "CG 160 START 2022/2022",
        item_brand: "HONDA",
        item_category: "Moto",
        item_variant: "CINZA",
        lote: "35",
        codigo: "250923BSMA2",
        leilao_ao_vivo: "Nao",
        lance_lote_ativo: isLoteAoVivo ? "Sim" : "Nao",
        data_inicio: "25/09/2023 14:00:00 -03:00",
        data_encerramento: "25/09/2023 20:00:00 -03:00"
    });

    function reportarGoogleAnalyticsBtnFinanciar() {
        dataLayer.push({
            event: "clique_financie_ja",
            item_name: "CG 160 START 2022/2022",
            item_brand: "HONDA",
            item_category: "Moto",
            item_variant: "CINZA",
            lote: "35",
            codigo: "250923BSMA2"
        });
    }

    function reportarGoogleAnalyticsEntrarLeilao() {
        dataLayer.push({
            event: "clique_leilao_ao_vivo",
            leilao_ao_vivo: "Nao",
            lote: "35",
            codigo: "250923BSMA2",
            data_inicio: "25/09/2023 14:00:00 -03:00",
            data_encerramento: "25/09/2023 20:00:00 -03:00"
        });
    }

    function reportarGoogleAnalyticsDarLance(valorLance) {
        dataLayer.push({
            event: "dar_lance",
            item_name: "CG 160 START 2022/2022",
            item_brand: "HONDA",
            item_category: "Moto",
            item_variant: "CINZA",
            price: valorLance,
            currency: "R$",
            lote: "35",
            codigo: "250923BSMA2",
            leilao_ao_vivo: "Nao",
            lance_lote_ativo: isLoteAoVivo ? "Sim" : "Nao",
            data_inicio: "25/09/2023 14:00:00 -03:00",
            data_encerramento: "25/09/2023 20:00:00 -03:00"
        });
    }

    function reportarGoogleAnalyticsFinancieForm() {
        dataLayer.push({
            event: "form_financie_ja",
            item_name: "CG 160 START 2022/2022",
            item_brand: "HONDA",
            item_category: "Moto",
            item_variant: "CINZA",
            lote: "35",
            codigo: "250923BSMA2"
        });
    }
</script>

<?php
include('footer.php');
?>
