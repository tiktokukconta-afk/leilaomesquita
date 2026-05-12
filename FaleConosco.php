<?php
include('header.php');
?>

<?php
        include('config.php');

        // Assuming you have already established a database connection named $conn

        $sql = "SELECT * FROM admin"; // Use the correct table name "veiculos"
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $id = $row["id"];
                $whatsapp = $row["whatsapp"];
            }
        }

            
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

<a href="#"  class="hm-catitem">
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

<script src="Scripts/jquery-1.10.2.min.html" type="810645bbf0dbfc54840fb687-text/javascript"></script>

<div class="fc-secbanner">
<img class="fc-ban" src="Content/Images/fale-conosco/fc01.png" />
</div>

<section class="sec-faleconosco">
<div class="container">

<div class="fc-row01">
<h3>ENTRE EM CONTATO</h3>
<div class="bluedivider"></div>
<p>Horário de atendimento</p>
<p><span>De segunda a sexta: 9:00 às 17:00.</span></p>
</div>

<div class="fc-list">
<a class="fc-itemlist" href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>&text=Quero+fazer+um+Financiamento!!">
<img class="fc-itemimg" src="Content/Images/fale-conosco/fc02.png" />
</a>
<a class="fc-itemlist" href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>&text=Quero+fazer+um+Financiamento!!">
<img class="fc-itemimg" src="Content/Images/fale-conosco/fc03.png" />
</a>
<a class="fc-itemlist" href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>&text=Quero+fazer+um+Financiamento!!">
<img class="fc-itemimg" src="Content/Images/fale-conosco/fc04.png" />
</a>
<a class="fc-itemlist">
<img class="fc-itemimg" src="Content/Images/fale-conosco/fc05.png" />
</a>
<a class="fc-itemlist" href="Servicos.php">
<img class="fc-itemimg" src="Content/Images/fale-conosco/fc06.png" />
</a>
<a class="fc-itemlist" data-bs-toggle="modal" data-bs-target="#modalWhatsApp">
<img class="fc-itemimg" src="Content/Images/fale-conosco/fc07.png" />
</a>
</div>
</div>
</section>

<div class="modal fade fc-wpmodal mdl-correction" id="modalWhatsApp" tabindex="-1" role="dialog" aria-labelledby="ModalEdital" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Atendimento</h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="row" style="padding: 15px;">
<div class="col-sm-7 mb-3 item-list" style="text-align:center;">
<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>&text=Quero+fazer+um+Financiamento!!" target="_blank">
<p><i class="fa fa-whatsapp fa-4x"></i></p>
<p><b>Atendimento</b></p>
<p>Agendamentos, Boletos, Cadastros, <br/> Financiamento e Visitações</p>
<p><?php echo $whatsapp; ?></p>
</a>
</div>
<div class="col-sm-5 item-list" style="text-align:center;">
<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>&text=Quero+fazer+um+Financiamento!!" target="_blank">
<p><i class="fa fa-whatsapp fa-4x"></i></p>
<p><b>Atendimento SAC</b></p>
<p><?php echo $whatsapp; ?></p>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
include('footer.php');
?>