<?php
session_start();
?>
<?php
include('header.php');
include('config.php');
?>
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

<a href="#" class="hm-catitem">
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


<?php
include('banners.php');
?>

<div class="hm-seccategoria d-none d-lg-flex">
<div class="container">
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

<a href="#" class="hm-catitem">
<div class="hm-caticon">
<img src="Content/assets/images/home/icon-truck-ok-vl.svg" />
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
</div>
</div>







<section class="filtroPesquisa hm-secpesquisa">
<div id="carros" class="container">
<div class="hm-sptt">
<h2>Vamos Comprar?</h2>
<h3>Confira nossos destaques. <br class="d-lg-none" /> Temos <strong style="font-size:1.1em;">1359</strong> Ofertas Ativas!</h3>
</div>
<form method="post" action="/www.vipleiloes.com.br/index.php">
<div class="row align-items-end justify-content-center">
<div class="hm-spit" id="defaultCol">
<div class="form-group">
<select id="Enderecos" name="Enderecos" type="text" class="form-select" data-filtro="estado">
<option selected value>Escolha</option>
</select>
</div>
</div>
<div class="hm-spit" id="defaultCol">
<div class="form-group">
<select id="Cidades" name="Cidades" type="text" class="form-select" data-filtro="cidade">
<option selected value>Cidade</option>
</select>
</div>
</div>
<div class="hm-spit large" id="defaultCol">
<div class="form-group">
<input id="PalavraChave" name="PalavraChave" type="text" class="form-control" placeholder="O que você procura?" />
</div>
</div>
<div class="hm-spit hm-financiable" id="defaultCol">
<div class="form-group">
<div class="checkbox">
<input id="Financiavel" name="Financiavel" type="checkbox" value="true">
<label for="Financiavel">Quero Financiar</label>
</div>
</div>
</div>
<div class="hm-spit short" id="defaultCol">
<div class="form-group">
<button class="btn btn-sm btnBuscar">Filtrar</button>
</div>
</div>
</div>
</form>
</div>
</section>
<section class="listagemVeiculo center-div" style="margin-top: 1%; margin-bottom: 4%; display: none;">
</section>




<?php
include('carros.php');
?>





<script type="f14d7db1f6f73b6c946f8604-text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        new Splide('#crsl-feat').mount();
    });
</script>

</div>
</div>
</div>


<script type="f14d7db1f6f73b6c946f8604-text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        new Splide('#crsl-list').mount();
    });
</script>

</div>
</div>
</div>

<div class="hm-secbenefit">
<div class="container">

<div class="row justify-content-center">
<div class="col-12 col-lg-9">
<h2 class="title"> Por que escolhem a <span>Vip Leilões?</span></h2>

<div class=" hm-sblist d-none d-lg-flex">
<div class="hm-sbcol">
<div class="hm-sbitm">
<span class="hm-sbnumber">1</span>
<h4>A melhor oportunidade em veículos</h4>
<p>Aqui você encontra diversas categorias de veículos, leiloados de maneira transparente, segura e garantida!</p>
</div>
<div class="hm-sbitm">
<span class="hm-sbnumber">2</span>
<h4>Confiança</h4>
<p>Transparência e tranquilidade na negociação com o maior grupo de leilões do país.</p>
</div>
</div>
<div class="hm-sbcol">
<div class="hm-sbitm">
<span class="hm-sbnumber">3</span>
<h4>Com você todo o tempo</h4>
<p>Atendimento e suporte antes durante e depois do leilão. Temos orgulho em conquistar a nota máxima na avaliação dos nossos clientes no Reclame Aqui.</p>
<p><b>Aqui você pode confiar.</b></p>
<img src="Content/assets/images/home/bnf-reclameaqui.png" />
</div>
</div>
<div class="hm-sbcol">
<div class="hm-sbitm">
<span class="hm-sbnumber">4</span>
<h4>Multiplataforma</h4>
<p>A Vip Leilões está contigo em qualquer lugar. Você poderá fazer ótimos negócios de onde estiver e em qualquer dispositivo, com o máximo de segurança. basta ter acesso a internet.</p>
</div>
<div class="hm-sbitm">
<span class="hm-sbnumber">5</span>
<h4>Financiamento</h4>
<p>Realize seu sonho! Na Vip Leilões você conta com financiamento de veículos em leilão. Solicite a sua simulação, fácil e on-line.</p>
</div>
</div>
</div>

<div id="crsl-bnfc" class="splide d-lg-none" data-splide="{&quot;type&quot;:&quot;slide&quot;,&quot;perPage&quot;:1,&quot;pagination&quot;:false,&quot;fixedheight&quot;:&quot;426px&quot;,&quot;arrows&quot;:false}">
<div class="splide__slider">
<div class="splide__track">
<ul class="splide__list hm-sblist">
<li class="splide__slide">
<div class="hm-sbcol h-100">
<div class="hm-sbitm">
<span class="hm-sbnumber">1</span>
<h4>A melhor oportunidade em veículos</h4>
<p>Aqui você encontra diversas categorias de veículos, leiloados de maneira transparente, segura e garantida!</p>
</div>
<div class="hm-sbitm">
<span class="hm-sbnumber">2</span>
<h4>Confiança</h4>
<p>Transparência e tranquilidade na negociação com o maior grupo de leilões do país.</p>
</div>
</div>
</li>
<li class="splide__slide">
<div class="hm-sbcol h-100">
<div class="hm-sbitm">
<span class="hm-sbnumber">3</span>
<h4>Com você todo o tempo</h4>
<p>Atendimento e suporte antes durante e depois do leilão. Temos orgulho em conquista a nota máxima na avaliação dos nossos clientes no Reclame Aqui.</p>
<p><b>Aqui você pode confiar.</b></p>
<img src="Content/assets/images/home/bnf-reclameaqui.png" />
</div>
</div>
</li>
<li class="splide__slide">
<div class="hm-sbcol h-100">
<div class="hm-sbitm">
<span class="hm-sbnumber">4</span>
<h4>Multiplataforma</h4>
<p>A Vip Leilões está contigo em qualquer lugar. Você poderá fazer ótimos negócios de onde estiver e em qualquer dispositivo, com o máximo de segurança. basta ter acesso a internet.</p>
</div>
<div class="hm-sbitm">
<span class="hm-sbnumber">5</span>
<h4>Financiamento</h4>
<p>Realize seu sonho! Na Vip Leilões você conta com financiamento de veículos em leilão. Solicite a sua simulação, fácil e on-line.</p>
</div>
</div>
</li>
</ul>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="hm-secdep">
<div class="container">
<div class="hm-icdivider">
<i class="fa fa-flip-horizontal fa-gavel"></i>
</div>
<div class="hm-sptt">
<h2>Quem comprou ou vendeu aprova!</h2>
<h3>Nossos Depoimentos.</h3>
</div>

<div id="carouselDepoimentosDesktop" class="carousel slide d-none d-sm-none d-md-none d-lg-block" data-bs-ride="carousel">
<div class="carousel-inner">
<div class="carousel-item active">
<div class="row">
<div class="col-3 hme-depitem">
<h4>Gilvan Silva</h4>
<h6>RN</h6>
<p>Comprei 12 veículos em um ano na Vip Leilões. A empresa é muito boa, com funcionários sempre disponíveis para esclarecimentos.</p>
</div>
<div class="col-3 hme-depitem">
<h4>Orlando Martins</h4>
<h6>PR</h6>
<p>Sou cliente da Vip Leilões há 7 anos, já fiz bons negócios e sempre tive ótimos resultados. Sempre indico para vários amigos!</p>
</div>
<div class="col-3 hme-depitem">
<h4>Cleiton Olivera</h4>
<h6>SP</h6>
<p>Compro veículos na Vip Leilões há um bom tempo, pode confiar!</p>
</div>
<div class="col-3 hme-depitem">
<h4>Silvio do Amaral</h4>
<h6>GO</h6>
<p>Eu já arrematei vários veículos na Vip Leilões e nunca tive problemas. A empresa é muito honesta.</p>
</div>
</div>
</div>
</div>
</div>

<div id="carouselDepoimentosMobile" class="carousel slide d-lg-none d-xl-none d-xxl-none" data-bs-ride="carousel">
<div class="carousel-inner">
<div class="carousel-item active">
<div class="row">
<div class="col-12 hme-depitem">
<h4>Gilvan Silva</h4>
<h6>RN</h6>
<p>Comprei 12 veículos em um ano na Vip Leilões. A empresa é muito boa, com funcionários sempre disponíveis para esclarecimentos.</p>
</div>
</div>
</div>
<div class="carousel-item">
<div class="row">
<div class="col-12 hme-depitem">
<h4>Orlando Martins</h4>
<h6>PR</h6>
<p>Sou cliente da Vip Leilões há 7 anos, já fiz bons negócios e sempre tive ótimos resultados. Sempre indico para vários amigos!</p>
</div>
</div>
</div>
<div class="carousel-item">
<div class="row">
<div class="col-12 hme-depitem">
<h4>Cleiton Olivera</h4>
<h6>SP</h6>
<p>Compro veículos na Vip Leilões há um bom tempo, pode confiar!</p>
</div>
</div>
</div>
<div class="carousel-item">
<div class="row">
<div class="col-12 hme-depitem">
<h4>Silvio do Amaral</h4>
<h6>GO</h6>
<p>Eu já arrematei vários veículos na Vip Leilões e nunca tive problemas. A empresa é muito honesta.</p>
</div>
</div>
</div>
</div>
<button class="carousel-control-prev" type="button" data-bs-target="#carouselDepoimentosMobile" data-bs-slide="prev">
<img src="Content/assets/images/home/leftarrow.png" />
<span class="visually-hidden">Anterior</span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#carouselDepoimentosMobile" data-bs-slide="next">
<img src="Content/assets/images/home/rightarrow.png" />
<span class="visually-hidden">Próximo</span>
</button>
</div>
</div>
</div>

<div class="hm-preftr">
<div class="container">
<div class="hm-innerpage">
<img class="hm-group" src="Content/assets/images/home/logo-grupovip.png" />
<p>Conheça as operações de leilão do Grupo Vip, lider no segmento há mais de 25 anos. Aqui você encontra sempre a melhor oportunidade. Experimente!</p>
<div class="hm-empgroup">
<div class="hm-egitm">
<div class="hm-lgimg">
<img src="Content/assets/images/home/logo-vipleiloes.png" />
</div>
<p>Leilão de veículos, origem bancos, seguradores e órgãos públicos.</p>
</div>
<a class="hm-egitm" href="#">
<div class="hm-lgimg">
<img src="Content/assets/images/home/logo-leilaovip.png" />
</div>
<p>Todas as oportunidades em leilões de imóveis.</p>
</a>
<a class="hm-egitm" href="#">
<div class="hm-lgimg">
<img src="Content/assets/images/home/lg-hastavip.png" />
</div>
<p>Um portal exclusivo para leilões judiciais.</p>
</a>
</div>
</div>
</div>
</div>

<div class="modal fade" id="modalReclameAqui" tabindex="-1" aria-labelledby="modalReclameAqui" aria-hidden="true">
<div class="modal-dialog modal-xl modal-dialog-centered">
<div class="modal-content">
<div class="modal-body">
<div class="close-popup-home" data-bs-dismiss="modal">
<span>&times;</span>
</div>
<a href="https://www.reclameaqui.com.br/premio/votacao/empresa/vip-leiloes" target="_blank">
<img class="w-100" src="Content/Images/popupReclameAqui.webp" />
</a>
</div>
</div>
</div>
</div>
<?php 
include('footer.php'); 
?>