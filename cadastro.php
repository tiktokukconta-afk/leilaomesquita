<?php
    // Verifique se o formulário foi submetido
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include('config.php'); // Certifique-se de incluir o arquivo de configuração do banco de dados

        // Recupere os valores enviados pelo formulário
        $nome = $_POST["Nome"];
        $sobrenome = $_POST["Sobrenome"];
        $email = $_POST["Email"];
        $senha = $_POST["Senha"];
        $cpf = $_POST["CPF"];
        $dataNascimento = $_POST["DataNascimento"];
        $estado = $_POST["Estado"];
        $cidade = $_POST["Cidade"];
        $telefone = $_POST["Telefone"];

        // Verifique se os campos obrigatórios não estão em branco
        if (empty($nome) || empty($sobrenome) || empty($email) || empty($senha) || empty($cpf) || empty($dataNascimento) || empty($estado) || empty($cidade) || empty($telefone)) {
            echo "<p>Preencha todos os campos obrigatórios.</p>";
        } else {
            // Hash da senha (Você deve usar uma técnica de hash segura em produção)
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            // Insira os dados na tabela de clientes
            $sql = "INSERT INTO clientes (Nome, Sobrenome, Email, Senha, CPF, DataNascimento, Estado, Cidade, Telefone) VALUES ('$nome', '$sobrenome', '$email', '$senhaHash', '$cpf', '$dataNascimento', '$estado', '$cidade', '$telefone')";

            if ($conn->query($sql) === TRUE) {
                // Crie uma notificação em JavaScript
                echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href = 'index.php';</script>";
            } else {
                echo "<p>Erro ao cadastrar: " . $conn->error . "</p>";
            }

            $conn->close();
        }
    }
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

<a href="../Veiculos/ListarVeiculos1e46.html?EstadoGeral=1" class="hm-catitem">
<div class="hm-caticon">
<img class="first" src="../Content/assets/images/home/cticon-seminovos.png" />
</div>
<h4 class="hm-catlabel">SEMINOVOS</h4>
</a>

<a href="../Veiculos/ListarVeiculos25b6.html?EstadoGeral=2" class="hm-catitem">
<div class="hm-caticon">
<img src="../Content/assets/images/home/cticon-usados.png" />
</div>
<h4 class="hm-catlabel">USADOS</h4>
</a>

<a href="../Veiculos/ListarVeiculos2350.html?EstadoGeral=3" class="hm-catitem">
<div class="hm-caticon">
<img class="third" src="../Content/assets/images/home/cticon-motos.png" />
</div>
<h4 class="hm-catlabel">MOTOS</h4>
</a>

<a href="../Veiculos/ListarVeiculosf6a1.html?EstadoGeral=4" class="hm-catitem">
<div class="hm-caticon">
<img src="../Content/assets/images/home/cticon-sinistrados.png" />
</div>
<h4 class="hm-catlabel">SINISTRADOS</h4>
</a>

<a href="../Veiculos/ListarVeiculos3df7.html?EstadoGeral=6" class="hm-catitem">
<div class="hm-caticon">
<img class="fifth" src="../Content/assets/images/home/icon-truck-ok-vl.svg" />
</div>
<h4 class="hm-catlabel">PESADOS</h4>
</a>

<a href="../Veiculos/ListarVeiculos7e1e.html?TipoVeiculos=6" class="hm-catitem">
<div class="hm-caticon">
<img src="../Content/assets/images/home/diversos.png" />
</div>
<h4 class="hm-catlabel">DIVERSOS</h4>
</a>

<a href="https://www.leilaovip.com.br/" target="_blank" class="hm-catitem">
<div class="hm-caticon">
<img src="../Content/assets/images/home/cticon-imoveis.png" />
</div>
<h4 class="hm-catlabel">IMÓVEIS</h4>
</a>

<a href="https://www.hastavip.com.br/" target="_blank" class="hm-catitem">
<div class="hm-caticon">
<img src="../Content/assets/images/home/cticon-judiciais.png" />
</div>
<h4 class="hm-catlabel">JUDICIAIS</h4>
</a>
</div>
<div class="hm-background" data-menu="fechar"></div>
</div>
<div id="mobct-filtro" class="hm-mccontent" data-menu="conteudo">
<div class="innertgft">
<a class="hm-catitem" href="../LeilaoInfos/QuemSomos.html">Quem Somos</a>
<a class="hm-catitem" href="../leilao/agendaLeilao.html">Agenda</a>
<a class="hm-catitem" href="../LeilaoInfos/ComoComprar.html">Como Comprar</a>
<a class="hm-catitem" href="../Info/Servicos.html">Serviços</a>
<a class="hm-catitem" href="../LeilaoInfos/QuerVender.html">Quero Vender</a>
<a class="hm-catitem" href="https://repassevip.vipleiloes.com.br/" target="_blank">Repasse Vip</a>
<a class="hm-catitem" target="_blank" href="https://blog.vipleiloes.com.br/">Blog</a>
<a class="hm-catitem" href="../LeilaoInfos/FaleConosco.html">Fale Conosco</a>
</div>
<div class="hm-background" data-menu="fechar"></div>
</div>
</div>
 <div id="mensagemCadastro"></div>
<div class="espacoAoVivo"></div>
<div class="page-content fundo">
<div class="container">
<div class="lg-errormsg">
</div>
<div class="contact-form row lg-rowline row" id="mensagem">
<form action="cadastro.php" class="form-login mx-auto" id="login_form" method="post" role="form"> <input type="hidden" name="DeviceToken" value class="js-device-token" />
<div class="row fundoBox lg-colside p-5">
<center>
<span class="subtitulo_login">Criar Conta</span>
</center>

<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="text" class="email" name="Nome" id="Nome" placeholder="Nome" required>
</div>


<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="text" class="email" name="Sobrenome" id="Nome" placeholder="Sobrenome" required>
</div>


<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="text" class="email" name="Email" id="Email" placeholder="E-mail" required>

</div>
<?php
    // Verifique se o formulário foi submetido e se a variável "success" está definida na URL
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_GET["success"]) && $_GET["success"] == 1) {
        echo "<p>Cadastro realizado com sucesso!</p>";
    }

    // Resto do seu código HTML
    ?>

<div class="col-md-12 position-relative">
<input type="password" style="margin-bottom:5px;" class="icon-block pwd2" id="senhaLogin" name="Senha" placeholder="Senha" required>
<div class="hide-show eye2 eye icn-showpass">
<i class="fa fa-eye fa-lg" aria-hidden="true"></i>
</div>
</div>

<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="text" class="email" name="CPF" id="CPF" placeholder="CPF" required>
</div>


<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="date" class="email" name="DataNascimento" id="DataNascimento" required>
</div>


<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="text" class="email" name="Estado" id="Estado" placeholder="Estado" required>
</div>


<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="text" class="email" name="Cidade" id="Cidade" placeholder="Cidade" required>
</div>
 
 

<div class="col-md-12">
<span id="msgEmailLogin" class="msg-error"></span>
<input type="text" class="email" name="Telefone" id="Phone" placeholder="Número de Telefone" required>
</div>

 
<div class="col-md-12">
<div class="box-fgtpass">
<div class="checkbox checkbox-primary">

</label>
</div>
</div>
</div>
<div class="col-md-12 d-grid gap-2">
<button class="btn btn-block btnPerso" name="command" value="Entrar" type="submit">Cadastrar</button>
</div>
</div>
</form>
</div>
</div>
</div>
<section class="listing-grid fundo"></section>
<div class="modal fade mdl-financ mdl-correction mdl-tda" id="modalTermosDeAceite" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Termos de Aceite</h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body" id="modalTermosDeAceiteInterno">
<div class="row">
<div class="mdl-txt col-12">
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt" lang="pt">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>file_1664393163630</title>
<meta name="author" content="Carlos Roberto Machado Junior" />
</head>
<body>
<div class="termo">
<ol id="l1">
<li data-list-text="1.">
<p class="s1" style="padding-top: 1pt; padding-left: 37pt; text-indent: -18pt; text-align: left;">TERMO DE ACEITE</p>
</li>
<li data-list-text="2.">
<p style="padding-top: 1pt; padding-left: 37pt; text-indent: -18pt; text-align: left;">TERMO DE ADES&Atilde;O VIP LEIL&Otilde;ES &ndash; VENDEDOR /COMPRADOR</p>
</li>
<li data-list-text="3.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">A VIP Leil&otilde;es &eacute; uma empresa plataforma de leil&otilde;es que disponibiliza bens/produtos para aquisi&ccedil;&atilde;o atrav&eacute;s de arremata&ccedil;&atilde;o em ato p&uacute;blico realizado por leiloeiro oficial.</p>
</li>
<li data-list-text="4.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">&Eacute; obrigat&oacute;rio, para o cadastro do USU&Aacute;RIO no Sistema de Leil&atilde;o online e/ou </a><a class="a" href="http://www.vipleiloes.com.brou/" target="_blank">presencial disponibilizado no site: </a><a class="s2" href="http://www.vipleiloes.com.brou/" target="_blank">www.vipleiloes.com.br </a>ou aplicativo o aceite e a ades&atilde;o &agrave;s NORMAS GERAIS dispostas neste TERMO DE ADES&Atilde;O.</p>
</li>
<li data-list-text="5.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">O presente termo de ades&atilde;o descreve as condi&ccedil;&otilde;es gerais necess&aacute;rias para o cadastro do usu&aacute;rio no sistema de Leil&atilde;o online/eletr&ocirc;nico ou presencial </a><a class="a" href="../index.html" target="_blank">divulgado atrav&eacute;s do site </a>www.vipleiloes.com.br <span style="color: #000;">ou pelo aplicativo.</span></p>
<ol id="l2">
<li data-list-text="a.">
<p style="padding-left: 73pt; text-indent: -18pt; line-height: 106%; text-align: left;">Ao se cadastrar o usu&aacute;rio declara estar ciente e de acordo com todas as condi&ccedil;&otilde;es estabelecidas neste TERMO DE ADES&Atilde;O.</p>
</li>
</ol>
</li>
<li data-list-text="6.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">Para estar apto a dar ofertas para a aquisi&ccedil;&atilde;o dos bens expostos em preg&atilde;o no site </a>www.vipleiloes.com.br ou pelo aplicativo. O usu&aacute;rio dever&aacute; fornecer os seus dados pessoais e endere&ccedil;os de correspond&ecirc;ncias, sendo de sua inteira responsabilidade a sua inser&ccedil;&atilde;o correta para o cadastramento no site, devendo ser capacitado para contratar, nos termos da legisla&ccedil;&atilde;o em vigor, segundo a qual menores de 18 anos n&atilde;o poder&atilde;o ser ativados no sistema;</p>
</li>
<li data-list-text="7.">
<h1 style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Ressaltando o endere&ccedil;o informado deve estar correto pois ser&aacute; utilizado para preenchimento do documento e envio do mesmo em caso de compra/arremate.</h1>
</li>
<li data-list-text="8.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Em caso de arremata&ccedil;&atilde;o de im&oacute;veis, ap&oacute;s a primeira arremata&ccedil;&atilde;o no sistema, o usu&aacute;rio dever&aacute; ser acionado apresentar/juntar c&oacute;pia leg&iacute;vel dos comprovantes(s) de resid&ecirc;ncia(s) e identidade informado(s) no ato do cadastro, uma &uacute;nica vez, ficando a documenta&ccedil;&atilde;o armazenada no sistema;</p>
</li>
<li data-list-text="9.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">O cadastro do USU&Aacute;RIO no sistema de leil&otilde;es </a><a class="a" href="../index.html" target="_blank">da </a>www.vipleiloes.com.br <span style="color: #000;">ou aplicativo da Vip Leil&otilde;es &eacute; gratuito e a habilita&ccedil;&atilde;o concedida para lan&ccedil;ar em leil&atilde;o, poder&aacute; ser cancelada ou suspensa a qualquer tempo pelo operador do sistema de leil&otilde;es da Vip Leil&otilde;es ou por determina&ccedil;&atilde;o do(a) leiloeiro(a) oficial respons&aacute;vel por eventual irregularidade verificada, independente de avisos ou notifica&ccedil;&otilde;es pr&eacute;vias, sem que isso gere qualquer direito ou compensa&ccedil;&atilde;o ao USU&Aacute;RIO;</span></p>
</li>
<li data-list-text="10.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Ao se cadastrar, o usu&aacute;rio indicar&aacute; um login e uma senha pessoal e intransfer&iacute;vel, por cujo uso responder&aacute; pessoal e individualmente, bem como por todos os lances e ofertas por ela apresentados, independente de alega&ccedil;&otilde;es posteriores, constituindo-se este TERMO DE ADES&Atilde;O em instrumento obrigacional entre as partes;</p>
</li>
<li data-list-text="11.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">USU&Aacute;RIO ESTRANGEIRO - Somente ser&aacute; aceito mediante a procura&ccedil;&atilde;o em nome de um representante legal estabelecido no Brasil, que se encontra dispon&iacute;vel no Consulado do seu pa&iacute;s de origem.</p>
</li>
<li data-list-text="12.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">LANCES - O usu&aacute;rio poder&aacute; ofertar mais de um lance para um mesmo bem, prevalecendo sempre o maior lance ofertado por si. <span class="h1">N&atilde;o ser&atilde;o aceitas desist&ecirc;ncias ou substitui&ccedil;&otilde;es de lances j&aacute; ofertados.</span></p>
</li>
<li data-list-text="13.">
<p class="s4" style="padding-top: 1pt; padding-left: 37pt; text-indent: -18pt; line-height: 108%; text-align: left;"><a class="a" href="../index.html" target="_blank">Para estar apto a dar ofertas para a aquisi&ccedil;&atilde;o dos bens expostos em preg&atilde;o no site </a><span class="s1">www.vipleiloes.com.br ou pelo aplicativo. O usu&aacute;rio dever&aacute; fornecer os seus dados pessoais e endere&ccedil;os de correspond&ecirc;ncias, sendo de sua inteira responsabilidade a sua inser&ccedil;&atilde;o correta para o cadastramento no site, devendo ser capacitado para contratar, nos termos da legisla&ccedil;&atilde;o em vigor, segundo a qual menores de 18 anos n&atilde;o poder&atilde;o ser ativados no sistema.</span></p>
</li>
<li data-list-text="14.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; line-height: 108%; text-align: left;">Ressaltando o endere&ccedil;o deve estar correto pois ser&aacute; utilizado para preenchimento do documento e envio do mesmo em caso de compra/arremate.</p>
</li>
<li data-list-text="15.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Em caso de arremata&ccedil;&atilde;o de im&oacute;veis, ap&oacute;s a primeira arremata&ccedil;&atilde;o no sistema, o usu&aacute;rio dever&aacute; ser acionado apresentar/ juntar c&oacute;pia leg&iacute;vel dos comprovantes(s) de resid&ecirc;ncia(s) e identidade informado(s) no ato do cadastro, uma &uacute;nica vez, ficando a documenta&ccedil;&atilde;o armazenada no sistema;</p>
</li>
<li data-list-text="16.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">Somente os usu&aacute;rios ativos no sistema e habilitados para o leil&atilde;o poder&atilde;o </a><a class="a" href="http://www.vipleiloes.com.brou/" target="_blank">ofertar lances diretamente pela Internet no site </a><a class="s2" href="http://www.vipleiloes.com.brou/" target="_blank">www.vipleiloes.com.br </a>ou pelo aplicativo, os quais competir&atilde;o com todos os demais lances online, e eventualmente presenciais, recebidos pelo leiloeiro.</p>
</li>
<li data-list-text="17.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Os lances apresentados como Lance Inicial/Lance Atual representam respectivamente o lance sugerido para in&iacute;cio das ofertas e o &uacute;ltimo lance online recebido pelo leiloeiro e n&atilde;o obrigam a concretiza&ccedil;&atilde;o da venda por parte do comitente vendedor caso n&atilde;o seja igual ou superior ao m&iacute;nimo estipulado para venda. Neste caso o leiloeiro oficial receber&aacute; e identificar&aacute; o lance como LANCE CONDICIONAL e o submeter&aacute; ao comitente que poder&aacute; decidir de imediato ou em at&eacute; 3 a 5 dias (tr&ecirc;s) dias &uacute;teis aceitando, negando ou apresentando contra proposta, de acordo com seu livre crit&eacute;rio. Os Lances Condicionais s&atilde;o v&aacute;lidos por 5 (cinco) dias &uacute;teis e obrigam os arrematantes/ofertantes pelo mesmo per&iacute;odo, sem que possam desistir da oferta.</p>
</li>
<li data-list-text="18.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Os leil&otilde;es online ser&atilde;o sempre acompanhados e supervisionados por um leiloeiro oficial respons&aacute;vel, o qual poder&aacute;, a qualquer tempo e segundo seu crit&eacute;rio, reduzir ou aumentar o tempo restante, bem como alterar a</p>
<ol id="l3">
<li data-list-text="a.">
<p style="padding-left: 73pt; text-indent: -18pt; text-align: left;">ordem de venda dos lotes e os valores m&iacute;nimos de incremento por lote disputado, visando dar maior agilidade ao leil&atilde;o e para que todos os usu&aacute;rios interessados tenham a oportunidade de efetuar novos lances.</p>
</li>
</ol>
</li>
<li data-list-text="19.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">PREG&Atilde;O - Os preg&otilde;es ser&atilde;o efetuados por leiloeiro oficial legalmente habilitado para o exerc&iacute;cio das fun&ccedil;&otilde;es e ser&atilde;o realizados em data e hor&aacute;rio previamente determinados e divulgados em jornais de grande circula&ccedil;&atilde;o, nos termos do Decreto 21.981 de 19 de outubro de 1932 e demais normas atinentes &agrave; atividade;</p>
</li>
<li data-list-text="20.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Os <span style="color: #000;">bens/produtos </span>ser&atilde;o vendidos no estado em que se encontram, reservando-se ao comitente vendedor o direito de liber&aacute;-los, ou n&atilde;o, a quem maior lance oferecer, quando inferior ao pre&ccedil;o m&iacute;nimo de venda, bem como retirar, desdobrar ou reunir os bens em lotes, de acordo com o seu crit&eacute;rio ou necessidade por interm&eacute;dio do leiloeiro.</p>
</li>
<li data-list-text="21.">
<p style="padding-left: 37pt; text-indent: -18pt; line-height: 106%; text-align: left;">13- O arrematante dever&aacute; pagar para a Vip Leil&otilde;es o valor total da arremata&ccedil;&atilde;o mais 5% (cinco por cento), no caso de ve&iacute;culos, e 10% (dez por cento) para&nbsp;bens/produtos de outras categorias referentes ao valor do produto, sendo este sobre o pre&ccedil;o final do(s) item(s) arrematado(s) e comiss&atilde;o, que dever&atilde;o ser pagos atrav&eacute;s de boleto banc&aacute;rio/ deposito em conta, diretamente &agrave; VIP Leil&otilde;es. * os valores referentes a comiss&atilde;o do leiloeiro poder&atilde;o ser alterados a qualquer momento.</p>
</li>
<li data-list-text="22.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Ap&oacute;s a confirma&ccedil;&atilde;o do pagamento, ser&aacute; emitida a respectiva Nota de Venda em Leil&atilde;o, sempre em nome do(s) arrematante(s) identificado(s) no site (USU&Aacute;RIO CADASTRADO), a qual, no prazo m&aacute;ximo de 05 (cinco) dias &uacute;teis, estar&aacute; dispon&iacute;vel no site. Ap&oacute;s a quita&ccedil;&atilde;o do boleto, o COMPRADOR receber&aacute; mensagem (e-mail e/ou app) com os dados do VENDEDOR (contatos e endere&ccedil;o) para que proceda &agrave; VISITA&Ccedil;&Atilde;O/RETIRADA e &agrave; conclus&atilde;o do neg&oacute;cio, em at&eacute; 5 (cinco) dias &uacute;teis) ap&oacute;s a confirma&ccedil;&atilde;o do pagamento para a Vip Leil&otilde;es. Haver&aacute; repasse do valor de arremata&ccedil;&atilde;o ao VENDEDOR em at&eacute; 4 (quatro) dias &uacute;teis ap&oacute;s a informa&ccedil;&atilde;o de retirada do bem, prestada pelo COMPRADOR &agrave; VIP LEIL&Otilde;ES. O sil&ecirc;ncio do COMPRADOR, at&eacute; 5 (cinco) dias(&uacute;teis) ap&oacute;s a quita&ccedil;&atilde;o do boleto, implicar&aacute; em aceite da arremata&ccedil;&atilde;o e autorizar&aacute; o repasse do valor ao VENDEDOR.</p>
</li>
<li data-list-text="23.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Na hip&oacute;tese de desist&ecirc;ncia ou arrependimento do lance ou proposta por parte do arrematante comprador, este ficar&aacute; obrigado a pagar o valor da comiss&atilde;o devida ao leiloeiro (5%), al&eacute;m do valor correspondente a 20% sobre o lance ou proposta efetuada, a t&iacute;tulo de multa, sem preju&iacute;zo de poderem os interessados (leiloeiro e/ou comitente vendedor), alternativamente, optar pela execu&ccedil;&atilde;o prevista no artigo 39, do Dec. 21.981/32.</p>
</li>
<li data-list-text="24.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">RETIRADA DOS BENS - os <span style="color: #000;">bens/produtos </span>dever&atilde;o ser retirados pelo(s) arrematante(s)/procurador(es), nas condi&ccedil;&otilde;es, meios, locais, dias e hor&aacute;rios agendados diretamente junto ao Vendedor, ap&oacute;s o encerramento do leil&atilde;o.</p>
</li>
<li data-list-text="25.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Decorridos 30 (trinta) dias sem que o(s) <span style="color: #000;">bens/produtos </span>(s) arrematado(s) tenha(m) sido retirado(s), o(s) referido(s) bem(ns) poder&aacute;(&atilde;o) ser vendido(s) para terceiros, perdendo o arrematante, neste caso, a integralidade do valor pago.</p>
</li>
<li data-list-text="26.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a href="../index.html">O Sistema de Leil&atilde;o online e presencial aqui identificado</a>&nbsp;<a class="a" href="http://www.vipleiloes.com.xn--br-cja/" target="_blank">como </a><a class="s2" href="http://www.vipleiloes.com.xn--br-cja/" target="_blank">www.vipleiloes.com.br</a>&nbsp;&eacute; de responsabilidade exclusiva e opera&ccedil;&atilde;o da empresa VIP Leil&otilde;es, inscrita no CNPJ: 28.972.716/0001- 70 a qual responde direta e individualmente pela opera&ccedil;&atilde;o, manuten&ccedil;&atilde;o e atualiza&ccedil;&atilde;o do sistema, sendo o leiloeiro oficial respons&aacute;vel pelas regras e pela legalidade dos leil&otilde;es, nos termos do Decreto 21.981/32. A empresa VIP Leil&otilde;es, respons&aacute;vel pelo site e pela manuten&ccedil;&atilde;o do sistema de leil&otilde;es online, est&aacute; obrigada a fornecer ao leiloeiro oficial respons&aacute;vel pelo leil&atilde;o todos os dados dos USU&Aacute;RIOS cadastrados e as identifica&ccedil;&otilde;es digitais atrav&eacute;s do rastreamento do IP (Internet Protocolo), bem como a manter pol&iacute;tica de privacidade e sigilo dos dados dos cadastros em regime de seguran&ccedil;a e com procedimento de conting&ecirc;ncia e backup.</p>
</li>
<li data-list-text="27.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">- CAMPO DE ATUA&Ccedil;&Atilde;O - </a><a class="a" href="http://www.vipleiloes.com.bre/" target="_blank">O"site" </a><a class="s2" href="http://www.vipleiloes.com.bre/" target="_blank">www.vipleiloes.com.br </a>e seu aplicativo n&atilde;o se responsabilizam por preju&iacute;zos ou quaisquer tipos de danos advindos das transa&ccedil;&otilde;es efetuadas entre os usu&aacute;rios e o comitente vendedor, atuando&nbsp;sempre ent&atilde;o somente como provedora de espa&ccedil;o virtual para divulga&ccedil;&atilde;o online dos bens, limitando-se a veicular os dados dos bens (descri&ccedil;&atilde;o, informa&ccedil;&otilde;es, apresenta&ccedil;&atilde;o e publicidade) fornecidos pelo comitente vendedor, atrav&eacute;s de seu site espec&iacute;fico. Cabe ao comitente vendedor responder, perante os usu&aacute;rios, pela</p>
<ol id="l4">
<li data-list-text="a.">
<p style="padding-left: 73pt; text-indent: -18pt; text-align: left;">Veracidade das informa&ccedil;&otilde;es veiculadas, ela transa&ccedil;&atilde;o de venda e compra, assim como pela qualidade, origem e legitimidade dos bens ofertados.</p>
</li>
</ol>
</li>
<li data-list-text="28.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">- SAN&Ccedil;&Otilde;ES - O </a><a class="a" href="http://www.vipleiloes.com.bra/" target="_blank">"site" </a><a class="s2" href="http://www.vipleiloes.com.bra/" target="_blank">www.vipleiloes.com.br</a>&nbsp;a seu exclusivo crit&eacute;rio, poder&aacute; cancelar qualquer oferta de compra, excluir ou invalidar lances, sempre que n&atilde;o for poss&iacute;vel autenticar a identidade do usu&aacute;rio, ou caso este venha a descumprir as condi&ccedil;&otilde;es estabelecidas no presente instrumento.</p>
</li>
<li data-list-text="28.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;">-INTEGRIDADE DO SISTEMA - O usu&aacute;rio responder&aacute; civil e criminalmente pelo uso de equipamento, programa ou procedimento que possa interferir no funcionamento do site.</p>
</li>
<li data-list-text="29.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a href="../index.html">- SISTEMA - Os lances enviados via internet pelo sistema de leil&otilde;es do</a></p>
<p class="s1" style="padding-left: 37pt; text-indent: 0pt; text-align: left;"><a class="a" href="../index.html" target="_blank">site </a><a class="s2" href="../index.html" target="_blank">www.vipleiloes.com.br </a><a class="a" href="../index.html" target="_blank">n&atilde;o geram direitos ao USU&Aacute;RIO ofertante em caso de n&atilde;o recebimento do lance ou recusa pelo leiloeiro por motivo queda de conex&atilde;o, software, hardware ou qualquer outro fator t&eacute;cnico, posto que os mesmos s&atilde;o apenas facilitadores de ofertas e sujeitos aos riscos naturais &agrave; imprevis&otilde;es e intemp&eacute;ries a que est&aacute; sujeita esta modalidade de venda. Assim o site </a><span style="color: black; font-family: Calibri, sans-serif; font-style: normal; font-weight: normal; text-decoration: underline; font-size: 12pt;">www.vipleiloes.com.br</span> n&atilde;o garante o acesso cont&iacute;nuo de seus servi&ccedil;os, uma vez que a opera&ccedil;&atilde;o do site poder&aacute; sofrer interfer&ecirc;ncias acarretadas por diversos fatores fora do seu controle, inclusive durante os preg&otilde;es de aliena&ccedil;&atilde;o dos lotes.</p>
</li>
<li data-list-text="30.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a href="../index.html">- ALTERA&Ccedil;&Otilde;ES - A qualquer momento ea seu livrearb&iacute;trio o sistema</a>&nbsp;<a class="a" href="http://www.vipleiloes.com.xn--brpoder-nwa/" target="_blank">site </a><a class="s2" href="http://www.vipleiloes.com.xn--brpoder-nwa/" target="_blank">www.vipleiloes.com.br</a>&nbsp;poder&aacute; acrescentar, extinguir ou alterar alguns ou todos os servi&ccedil;os dispon&iacute;veis no site, bem como alterar as condi&ccedil;&otilde;es constantes deste contrato, ficando desde j&aacute; estabelecido que as altera&ccedil;&otilde;es passar&atilde;o avigorar 10 (dez) dias ap&oacute;s a sua divulga&ccedil;&atilde;o no site. Este termo ser&aacute; regido pela legisla&ccedil;&atilde;o brasileira em vigor, ficando desde j&aacute; eleito o Foro Central da cidade de Curitiba (Capital do estado do Paran&aacute;) como competente para toda e qualquer quest&atilde;o oriunda do seu cumprimento. Declaro estar ciente e de acordo com as condi&ccedil;&otilde;es estabelecidas neste Termo de Ades&atilde;o.</p>
</li>
<li data-list-text="31.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Declaro tamb&eacute;m que, conforme consta do Edital de leil&atilde;o, ao ofertar qualquer lance, em qualquer lote, assino expressamente o presente edital p&uacute;blico, bem como reconhe&ccedil;o que o leiloeiro oficial e a VIP LEIL&Otilde;ES agem como mandat&aacute;rios dos vendedores, respondendo t&atilde;o somente pelos atos relativos &agrave; prepara&ccedil;&atilde;o, organiza&ccedil;&atilde;o e realiza&ccedil;&atilde;o do leil&atilde;o, n&atilde;o havendo qualquer v&iacute;nculo com o estado f&iacute;sico do ve&iacute;culo. Declaro, por fim, que a rela&ccedil;&atilde;o de pagamento, transcri&ccedil;&atilde;o, entrega e garantias ou v&iacute;cios redibit&oacute;rios sobre os bens/produtos, s&atilde;o de responsabilidade do VENDEDOR e que autorizo a VIP LEIL&Otilde;ES a emiss&atilde;o de boleto em meu nome para pagamento &agrave; vista dos 5% (cinco por cento) relativos &agrave; comiss&atilde;o do leil&atilde;o.</p>
</li>
<li data-list-text="32.">
<h1 style="padding-top: 1pt; padding-left: 37pt; text-indent: -18pt; text-align: left;">TERMO DE ADES&Atilde;O VIPLEIL&Otilde;ES &ndash; Usu&aacute;rio/ Vendedor - <span class="s1">AUTORIZA&Ccedil;&Atilde;O PARA VENDA EM LEIL&Atilde;O ONLINE,</span></h1>
</li>
<li data-list-text="33.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">ELETRONICO OU PRESENCIAL, O comitente vendedor, a seguir identificado apenas como VENDEDOR e ao final qualificado, vem atrav&eacute;s deste, AUTORIZAR a VIPLEIL&Otilde;ES &ndash; Aliena&ccedil;&otilde;es e Servi&ccedil;os Ltda, com sede &agrave; Pra&ccedil;a dos Omagu&aacute;s, 98, SP-SP, inscrita no CNPJ sob n&ordm; 28.972.716/0001-70 a PROMOVER ALIENA&Ccedil;&Atilde;O EM LEIL&Atilde;O P&Uacute;BLICO</p>
</li>
<li data-list-text="34.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: justify;">do(s) ve&iacute;culo(s) de sua propriedade ao final identificado, tudo em conformidade com o Decreto - lei 21.981/32, e de acordo com as normas e condi&ccedil;&otilde;es a seguir descritas, estando o mesmo ciente de:</p>
</li>
<li data-list-text="35.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">QUE o leil&atilde;o ser&aacute; promovido pela VIP LEIL&Otilde;ES, e ser&aacute; conduzido por leiloeiro oficial, o qual est&aacute; autorizado, pelo comitente vendedor, a receber ofertas p&uacute;blicas de pre&ccedil;o no bem, cujo valor de venda m&iacute;nimo dever&aacute; ser igual ou superior ao VALOR M&Iacute;NIMO DE VENDA estipulado expressamente pelo COMITENTE VENDEDOR &agrave; VIP LEIL&Otilde;ES, podendo ou n&atilde;o ser divulgado para o arrematante.</p>
</li>
<li data-list-text="36.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a class="a" href="../index.html" target="_blank">QUE o leil&atilde;o ser&aacute; realizado na modalidade online e/ou presencial, atrav&eacute;s de </a><a class="a" href="../index.html" target="_blank">cadastramento pr&eacute;vio no site </a>www.vipleiloes.com.br<span>e no aplicativo VIP LEIL&Otilde;ES;</span></p>
</li>
<li data-list-text="37.">
<p style="padding-left: 37pt; text-indent: -18pt; line-height: 106%; text-align: left;">QUE fica autorizada a VIP LEIL&Otilde;ES a divulgar, realizar publicidade em portais e classificados online, com gest&atilde;o 100% da Vip Leil&otilde;es. Tamb&eacute;m a incluir</p>
<p style="padding-left: 37pt; text-indent: 0pt; text-align: left;">os <span style="color: #000;">bens/produtos </span>em quest&atilde;o em seu calend&aacute;rio de leil&otilde;es e em conformidade com sua an&aacute;lise comercial e t&eacute;cnica sobre o mesmo, o que dever&aacute; ser informado ao VENDEDOR via sistema ou notifica&ccedil;&atilde;o por mensagem eletr&ocirc;nica para poss&iacute;vel acompanhamento pelo mesmo.</p>
</li>
<li data-list-text="38.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: justify;">QUE os <span style="color: #000;">bens/produtos </span>vendido a quem oferecer o maior lance, desde que igual ou superior ao valor m&iacute;nimo estipulado para venda, diante do que se obriga o VENDEDOR a proceder com a venda realizada em preg&atilde;o.</p>
</li>
<li data-list-text="39.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">QUE caso os <span style="color: #000;">bens/produtos </span>n&atilde;o alcance valor igual ou superior ao valor m&iacute;nimo de venda, o leiloeiro oficial poder&aacute; classificar e identificar a melhor oferta como &ldquo;LANCE CONDICIONAL&rdquo;, a qual lhe ser&aacute; submetida para resposta (aceitando, negando ou apresentando contra-oferta) em at&eacute; 3 (tr&ecirc;s) dias &uacute;teis a partir do encerramento do leil&atilde;o. Este prazo tamb&eacute;m obrigar&aacute; o</p>
<p style="padding-left: 37pt; text-indent: 0pt; text-align: left;">arrematante/ofertante a aguardar tal resposta, sem possibilidade de desistir da compra.</p>
</li>
<li data-list-text="40.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">QUE em caso de venda dos <span style="color: #000;">bens/produtos</span>, o COMPRADOR/ARREMATANTE pagar&aacute; o percentual 5% (cinco por cento), no caso de ve&iacute;culos, e 10% (dez por cento) para <span style="color: #000;">bens/produtos </span>de outras categorias sobre o final valor da venda a t&iacute;tulo de comiss&atilde;o do leil&atilde;o, o qual dever&aacute; ser quitado &agrave; vista e via boleto banc&aacute;rio ou cart&atilde;o de cr&eacute;dito, ap&oacute;s o que, a VIP Leil&otilde;es informar&aacute; os dados do VENDEDOR para que procedam ao pagamento do produto.</p>
</li>
<li data-list-text="41.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">QUE os <span style="color: #000;">bens/produtos </span>dever&aacute; permanecerem posse do VENDEDOR ou em alguns casos, em posse da VIP LEIL&Otilde;ES (loja de exposi&ccedil;&atilde;o ou p&aacute;tio) at&eacute; que a VIPLEIL&Otilde;ES informe ao usu&aacute;rio comprador os dados do VENDEDOR (endere&ccedil;o, telefone e e-mail) para o mesmo proceda ao agendamento e juntos -</p>
<p style="padding-top: 1pt; padding-left: 37pt; text-indent: 0pt; text-align: left;">VENDEDOR E COMPRADOR, <span style="color: #000;">possam agendar </span>a entrega dos <span style="color: #000;">bens/produtos</span>. Ressaltando que neste caso, a libera&ccedil;&atilde;o dos contatos de Vendedor/Comprador a Vip Leil&otilde;es se isenta do processo de intermedia&ccedil;&atilde;o, sendo esse de responsabilidade de Comprador/Vendedor. Quando os</p>
<p class="s1" style="padding-left: 37pt; text-indent: 0pt; text-align: left;">bens/produtos <span style="color: #212121;">estiverem em posse da VIP LEIL&Otilde;ES, essa se encarregar&aacute; de realizar a intermedia&ccedil;&atilde;o das tratativas at&eacute; a efetiva entrega do bens/produto ao COMPRADOR;</span></p>
</li>
<li data-list-text="42.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">QUE, em n&atilde;o havendo a venda dos <span style="color: #000;">bens/produtos </span>por falta de lances ou por valor n&atilde;o aprovado pelo VENDEDOR, a inclus&atilde;o do produto em um pr&oacute;ximo leil&atilde;o ser&aacute; de livre e independente decis&atilde;o da VIP LEIL&Otilde;ES, do que ser&aacute; informado a VENDEDOR.</p>
</li>
<li data-list-text="43.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">POR FIM, EM COMPLEMENTO A ESTE TERMO, O VENDEDOR FAZ AS SEGUINTES DECLAR&Ccedil;&Otilde;ES:</p>
</li>
<li data-list-text="44.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">O VENDEDOR DECLARA: Declara publicamente e sob as penas da lei, estar ciente de que, na venda realizada em leil&atilde;o p&uacute;blico, o leiloeiro oficial afaz em seu nome, instaurando-se entre ambos uma rela&ccedil;&atilde;o contratual de mandato, nos termos dos artigos 653 e 6791 do C&oacute;digo Civil, e em observ&acirc;ncia aos artigos 22 e 402 do Decreto n.&ordm; 21.981/32, na qual o leiloeiro funciona como mero auxiliar do com&eacute;rcio, com fun&ccedil;&otilde;es legalmente estabelecidas, estranho &agrave; rela&ccedil;&atilde;o de compra e venda diretamente estabelecida entre o vendedor (comitente) e o comprador (arrematante), a respeito de que a plataforma da VIP Leil&otilde;es envolve-se t&atilde;o somente na busca da oferta do melhor lance;</p>
</li>
<li data-list-text="45.">
<p class="s1" style="padding-left: 37pt; text-indent: -18pt; text-align: left;"><a style="color: black; font-family: Calibri, sans-serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt;" href="http://www.vipleiloes.com/" target="_blank">O VENDEDOR DECLARA: </a><a class="a" href="http://www.vipleiloes.com/" target="_blank">Declara publicamente e sob as penas da lei, que o bem objeto dessa aliena&ccedil;&atilde;o (bem comosua documenta&ccedil;&atilde;o) est&aacute; livre e desembara&ccedil;ado para comercializa&ccedil;&atilde;o, sem nenhum bloqueio, restri&ccedil;&atilde;o judicial ou aliena&ccedil;&atilde;o fiduci&aacute;ria, e encontra-se nas condi&ccedil;&otilde;es/caracter&iacute;sticas / estado f&iacute;sico e condi&ccedil;&otilde;es de funcionamento, indicadas durante o cadastro do bem/produto </a><a class="a" href="../index.html" target="_blank">no site </a><span style="color: black; font-family: Calibri, sans-serif; font-style: normal; font-weight: normal; text-decoration: underline; font-size: 12pt;">www.vipleiloes.com.br</span> ou aplicativo VIP LEIL&Otilde;ES, ratificando desde j&aacute; o VENDEDOR ser o &uacute;nico respons&aacute;vel pela declara&ccedil;&atilde;o ampla sobre a veracidade das informa&ccedil;&otilde;es passadas, bem como por qualquer v&iacute;cio 1 Art.</p>
</li>
<li data-list-text="46.">
<h1 style="padding-left: 37pt; text-indent: -18pt; text-align: left;">653. <span class="s1">Opera-se o mandato quando algu&eacute;m recebe de outrem poderes para, em seu nome, praticar atos ou administrar interesses.</span></h1>
</li>
<li data-list-text="47.">
<h1 style="padding-left: 37pt; text-indent: -18pt; text-align: left;">Art.40.<span class="s1">O contrato que se estabelece entre o leiloeiro e a pessoa, ou autoridade judicial, que autorizar a sua interven&ccedil;&atilde;o ou efetuar a sua nomea&ccedil;&atilde;o para realizar leil&otilde;es, &eacute; de MANDATO ou comiss&atilde;o e d&aacute; ao leiloeiro o direito de cobrar judicialmente e sua comiss&atilde;o e as quantias que tiver desembolsado com an&uacute;ncios, guarda e conserva&ccedil;&atilde;o do que lhe for entregue para vender, instruindo a a&ccedil;&atilde;o com os documentos comprobat&oacute;rios dos pagamentos que houver efetuado, por conta dos comitentes e podendo reter em seu poder algum objeto, que</span></h1>
</li>
<li data-list-text="48.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">perten&ccedil;a ao devedor, at&eacute; o seu efetivo embolso. oculto ou problema que venha a ocorrer judicial ou extrajudicialmente em rela&ccedil;&atilde;o a este bem/produto at&eacute; a data da venda em leil&atilde;o online. e/ou presencial;</p>
</li>
<li data-list-text="49.">
<h1 style="padding-top: 1pt; padding-left: 37pt; text-indent: -18pt; text-align: left;">O VENDEDOR DECLARA: <span class="s1">Declara publicamente e sob as penas da lei, que responder&aacute;, a qualquer tempo, pela origem e proced&ecirc;ncia do referido bem/produto.</span></h1>
</li>
<li data-list-text="50.">
<h1 style="padding-left: 37pt; text-indent: -18pt; text-align: justify;">O VENDEDOR DECLARA<span class="s1">: Declara publicamente sob as penas da lei, que apresentar&aacute;, no site Vip Leil&otilde;es, os seguintes documentos necess&aacute;rios &agrave; aliena&ccedil;&atilde;o: c&oacute;pia do CRLV (ve&iacute;culos) (em exerc&iacute;cio), c&oacute;pias dos documentos de identifica&ccedil;&atilde;o do propriet&aacute;rio dos bens/produtos, RG e CPF, ou nota fiscal de compra, quando for ocaso.</span></h1>
</li>
<li data-list-text="51.">
<h1 style="padding-left: 37pt; text-indent: -18pt; text-align: left;">O VENDEDOR DECLARA: <span class="s1">Declara publicamente e sob as penas da lei, a veracidade das informa&ccedil;&otilde;es de proced&ecirc;ncia e do estado f&iacute;sico de conserva&ccedil;&atilde;o dos bens/produtos em leil&atilde;o.</span></h1>
</li>
<li data-list-text="52.">
<h1 style="padding-left: 37pt; text-indent: -18pt; text-align: left;">O VENDEDOR DECLARA: <span class="s1">Declara que inexiste fato, dano ou hist&oacute;rico relevante sobreo estado f&iacute;sico, documental e de funcionamento dos bens/produtos (ex.: inunda&ccedil;&atilde;o, sinistro e outros) de que tenha conhecimento e que n&atilde;o tenha informado quando da inclus&atilde;o dos bens/produtos no site ou no aplicativo.</span></h1>
</li>
<li data-list-text="53.">
<h1 style="padding-left: 37pt; text-indent: -18pt; text-align: left;">O VENDEDOR DECLARA: <span class="s1">Declara publicamente e sob as penas da lei, que se compromete a pagar/indenizar a VIP LEIL&Otilde;ES, caso haja a retirada do bens/produtos em at&eacute; 1 dia &uacute;til antes da data do preg&atilde;o ou cancelamento da arremata&ccedil;&atilde;o em decorr&ecirc;ncia do descumprimento/inobserv&acirc;ncia da declara&ccedil;&atilde;o constante nos itens acima, ao que pagar&aacute; o valor de 5% (cinco por cento) em caso de Ve&iacute;culos e 10 %(dez por cento) em caso de bens/produtos, sobre o valor da venda e relativo comiss&atilde;o do leil&atilde;o em caso de cancelamento da arremata&ccedil;&atilde;o por sua culpa ou dolo, autorizando a VIP Leil&otilde;es a emitir boleto respectivo para pagamento imediato.</span></h1>
</li>
<li data-list-text="54.">
<p style="padding-left: 37pt; text-indent: -18pt; text-align: left;">IMPORTANTE * <span style="text-decoration: underline;">Os valores referentes as taxas e comiss&atilde;o do leiloeiro, poder&atilde;o</span> <span style="text-decoration: underline;">ser alterado</span></p>
</li>
<li data-list-text="55.">
<p class="s5" style="padding-left: 37pt; text-indent: -18pt; text-align: left;">a qualquer momento, sem aviso pr&eacute;vio.</p>
</li>
</ol>
</div>
<style type="text/css">
        .termo * {
            margin: 0;
            padding: 0;
            text-indent: 0;
        }

        .termo .s1 {
            color: black;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 12pt;
        }

        .termo .p, .termo p {
            color: #212121;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 12pt;
            margin: 0pt;
        }

        .termo .a, .termo a {
            color: black;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
            font-size: 12pt;
        }

        .termo .s2 {
            color: #212121;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: underline;
            font-size: 12pt;
        }

        .termo .h1, .termo h1 {
            color: black;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            font-size: 12pt;
        }

        .termo .s4 {
            color: black;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
        }

        .termo .s5 {
            color: #212121;
            font-family: Calibri, sans-serif;
            font-style: normal;
            font-weight: normal;
            text-decoration: underline;
            font-size: 12pt;
        }

        .termo li {
            display: block;
        }

        .termo #l1 {
            padding-left: 0pt;
            counter-reset: c1 1;
        }

            .termo #l1 > li > *:first-child:before {
                counter-increment: c1;
                content: counter(c1, decimal)". ";
                color: black;
                font-style: normal;
                font-weight: normal;
                text-decoration: none;
            }

            .termo #l1 > li:first-child > *:first-child:before {
                counter-increment: c1 0;
            }

        .termo #l2 {
            padding-left: 0pt;
            counter-reset: c2 1;
        }

            .termo #l2 > li > *:first-child:before {
                counter-increment: c2;
                content: counter(c2, lower-latin)". ";
                color: #212121;
                font-family: Calibri, sans-serif;
                font-style: normal;
                font-weight: normal;
                text-decoration: none;
                font-size: 12pt;
            }

            .termo #l2 > li:first-child > *:first-child:before {
                counter-increment: c2 0;
            }

        .termo #l3 {
            padding-left: 0pt;
            counter-reset: c2 1;
        }

            .termo #l3 > li > *:first-child:before {
                counter-increment: c2;
                content: counter(c2, lower-latin)". ";
                color: #212121;
                font-family: Calibri, sans-serif;
                font-style: normal;
                font-weight: normal;
                text-decoration: none;
                font-size: 12pt;
            }

            .termo #l3 > li:first-child > *:first-child:before {
                counter-increment: c2 0;
            }

        .termo #l4 {
            padding-left: 0pt;
            counter-reset: c2 1;
        }

            .termo #l4 > li > *:first-child:before {
                counter-increment: c2;
                content: counter(c2, lower-latin)". ";
                color: #212121;
                font-family: Calibri, sans-serif;
                font-style: normal;
                font-weight: normal;
                text-decoration: none;
                font-size: 12pt;
            }

            .termo #l4 > li:first-child > *:first-child:before {
                counter-increment: c2 0;
            }
    </style>
<script src="../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="318daff796e6faecdf2490de-|49" defer></script><script>(function(){var js = "window['__CF$cv$params']={r:'80ae4373b9181a9c',t:'MTY5NTQyNDY2OS4wNTIwMDA='};_cpo=document.createElement('script');_cpo.nonce='',_cpo.src='../cdn-cgi/challenge-platform/h/g/scripts/jsd/dffb14d6/main.js',document.getElementsByTagName('head')[0].appendChild(_cpo);";var _0xh = document.createElement('iframe');_0xh.height = 1;_0xh.width = 1;_0xh.style.position = 'absolute';_0xh.style.top = 0;_0xh.style.left = 0;_0xh.style.border = 'none';_0xh.style.visibility = 'hidden';document.body.appendChild(_0xh);function handler() {var _0xi = _0xh.contentDocument || _0xh.contentWindow.document;if (_0xi) {var _0xj = _0xi.createElement('script');_0xj.innerHTML = js;_0xi.getElementsByTagName('head')[0].appendChild(_0xj);}}if (document.readyState !== 'loading') {handler();} else if (window.addEventListener) {document.addEventListener('DOMContentLoaded', handler);} else {var prev = document.onreadystatechange || function () {};document.onreadystatechange = function (e) {prev(e);if (document.readyState !== 'loading') {document.onreadystatechange = prev;handler();}};}})();</script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/v8b253dfea2ab4077af8c6f58422dfbfd1689876627854" integrity="sha512-bjgnUKX4azu3dLTVtie9u6TKqgx29RBwfj3QXYt5EKfWM/9hPSAI/4qcV5NACjwAo8UtTeWefx6Zq5PHcMm7Tg==" data-cf-beacon='{"rayId":"80ae4373b9181a9c","version":"2023.8.0","b":1,"token":"e56558b8534b45e3b0dfc0407555bd0e","si":100}' crossorigin="anonymous"></script>
</body>

<!-- Mirrored from www.vipleiloes.com.br/Login/Login by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 22 Sep 2023 23:22:20 GMT -->
</html>
<div class="d-flex justify-content-between">
<button type="button" class="btn btn-secondary" id="btnRecusaTermosAceite">Recusar</button>
<button type="button" class="btn btn-primary" id="btnAceitoTermosAceite">Aceitar</button>
</div>
</div>
</div>
</div>
<div class="modal-footer justify-content-start" style="background-color:#f5fafe !important">
<p class="text-left">
<span> Aceito os <u> <a href="https://armazviplprd.blob.core.windows.net/pdf/14276047-34c4-4938-a9bd-af67199d9eb5.pdf" target="_blank">termos e condições de uso. </a> </u> </span>
</p>
</div>
</div>
</div>
</div>
<div class="modal fade mdl-correction" id="esqueceu" role="dialog">
<div class="modal-dialog">

<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Esqueci a minha senha</h4>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="row">
<div class="col-md-12">
<div class="form-group">
<label>E-mail*</label>
<input type="text" class="form-control emailVal" id="emailVal" />
</div>
<div class="form-group" style="float:right">
<button type="button" onclick="if (!window.__cfRLUnblockHandlers) return false; esqueceu()" class="btn btnPerso" data-cf-modified-318daff796e6faecdf2490de->Enviar</button>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<?php
include('footer.php');
?>