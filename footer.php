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

                // Resto do código do carro
                ?>

<footer class="ftr-main">
<div class="container">

<div class="row">
<div class="col-12 col-lg-4 order-lg-2">
<h3><i class="fa fa-bars"></i>Navegue Pelo Site:</h3>
<nav class="nav flex-column">
<a class="nav-link" href="QuemSomos.php">Quem Somos</a>
<a class="nav-link" href="ComoComprar.php">Como Comprar</a>
<a class="nav-link" href="Servicos.php">Serviços</a>
<a class="nav-link" href="QuerVender.php">Quero Vender</a>
<a class="nav-link" href="#">Blog</a>
<a class="nav-link" href="FaleConosco.php">Precisa de Ajuda?</a>
<a class="nav-link" href="Info/Politica.html">Política de Privacidade</a>
<a class="nav-link" href="Info/Politica.html">DPO - Encarregado de Dados Pessoais (LGPD)</a>
</nav>
</div>
<div class="col-12 col-lg-4 order-lg-3">
<div class="ftr-vpl">
<h3><i class="fa fa-envelope-open"></i>Nossa Newsletter</h3>
<p class="substxt">
Receba atualizações, novidades e ofertas exclusivas.
</p>
<div class="row">
<div class="col-10">
<input type="text" placeholder="Seu e-mail" class="form-control" />
</div>
<div class="col-2 pl-0">
<button><i class="fa fa-angle-right fa-lg" aria-hidden="true"></i></button>
</div>
</div>
<img class="ftr-lggroup" src="Content/assets/images/layout/ftr-logogrupovip.png" />
</div>
</div>
<div class="col-12 col-lg-4 order-lg-1">
<img class="ftr-logo" src="Content/assets/images/layout/ftr-logovip.png" alt />
<p>Copyright &#169; 2020 VIP Leilões</p>
<p>CNPJ n.° 08.187.134/0001-75 / Avenida Engenheiro</p>
<p>Emiliano Macieira, n° 01, Maracanã, São Luís/MA -</p>
<p>CEP 65095-602 - Empresa do grupo VIP.</p>
<div class="ftr-social">
<a href="https://www.facebook.com/vipleiloes/" target="_blank"><i class="fa fa-facebook-square"></i></a>
<a href="https://www.instagram.com/vipleiloes/" target="_blank"><i class="fa fa-instagram"></i></a>
<a href="https://twitter.com/vip_leiloes" target="_blank"><i class="fa fa-twitter"></i></a>
<a href="https://www.youtube.com/channel/UC35rRZHjwStUYq91uTRJgHg" target="_blank"><i class="fa fa-youtube-play"></i></a>
<a href="https://www.linkedin.com/company/vip-leilões" target="_blank"><i class="fa fa-linkedin"></i></a>
<a href="#" id="tiktokLink" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" height="23" width="100%" viewBox="0 0 448 512"><path fill="#d4e5ff" d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z" /></svg></a>
</div>
</div>
</div>

<div class="row ftr-linetwo">

<div class="col-md-4 col-xs-12 ftr-logos">
<img class="logos-rodape" src="Content/Images/selo_premio_empresa_campea_site_verde.png" />
</div>

<div class="col-md-4 col-xs-12 ftr-logos">
<a href="https://www.leilaoseguro.org.br/leiloeiros-certificados/1/vip-leilões" target="_blank">
<img class="logos-rodape" src="Content/Images/svg/leilao-seguro.svg">
</a>
</div>

<div class="col-md-4 col-xs-12 ftr-logos">
<a href="https://www.aleibras.org.br/" target="_blank">
<img class="logos-rodape" src="Content/Images/svg/aleibras.svg">
</a>
</div>
<p class="rodape mb-0">
O parceiro que anuncia nesta página é o único responsável pelas transações comerciais que realizar com usuários do web site VIP Leilões.
A comercialização do produto anunciado, bem como a garantia de sua legítima procedência, é de inteira responsabilidade do anunciante.
As informações veiculadas nos anúncios deste site são de inteira responsabilidade do anunciante, não podendo o usuário responsabilizar a VIP Leilões pela veracidade e/ou autenticidade das mesmas.
A VIP Leilões não é responsável por quaisquer danos diretos e/ou indiretos causados a terceiros, advindos da exibição dos anúncios em desacordo com o Código de Defesa do
Consumidor e outras legislações aplicáveis ao comércio e/ou prestação de serviços por parte do anunciante. As vendas e entregas aos usuários e/ou terceiros de produtos anunciados no
site são de inteira responsabilidade do anunciante. O usuário reconhece como sendo de sua exclusiva responsabilidade os riscos assumidos nas negociações que vier a efetuar com outros usuários do site.
Para oferecer uma melhor experiência de navegação, a VIP Leilões utiliza cookies. Ao navegar pelo site você concorda com o uso dos mesmos.
</p>
</div>
</div>
</footer>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasLabel">
<div class="offcanvas-header">
<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body">
<nav class="responsive-menu">
<ul class="linkFooter">
<li><a href="index.php">Home</a></li>
<li><a href="QuemSomos.php">Quem Somos</a></li>
<li><a href="ComoComprar.php">Como Comprar</a></li>
<li><a href="Servicos.php">Serviços</a></li>
<li><a href="QuerVender.php">Quero Vender</a></li>
<li><a href="FaleConosco.php">Fale Conosco</a></li>
<li><a class="tag-cadastre-se-footer" href="login.php">Entrar | Cadastre - se</a></li>
</ul>
</nav>
</div>
</div>

</div>

<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" style="position:fixed;width:60px;height:60px;bottom:40px;right:40px;background-color:#25d366;color:#FFF;border-radius:50px;text-align:center;font-size:30px;box-shadow: 1px 1px 2px #888;
  z-index:1000;" target="_blank">
<i style="margin-top:16px" class="fa fa-whatsapp"></i>
</a>

<div class="modal" id="PortoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-body" style="padding:30px">
<div class="row">
<div class="col-md-3 text-center"> <img src="Content/Images/svg/SeloAutomotivoPortoSeguro.svg" width="138" height="213" /></div>
<div class="col-md-9">
<p>
<font color="#8f8f8f" style="font-size:14px;">
Selo Automotivo é uma vistoria prévia, que é feita no veículo, para certificar as condições de documentação, identificação da numeração do chassis e do motor e também todas as características e estado de conservação do veículo. Esse selo garante a cobertura nos seguros Porto Seguro Auto ou Itaú Seguro Auto*.<br/>
*Veículo tecnicamente aprovado nas condições atuais. A contratação do seguro se dará mediante a apresentação de proposta assinada que estará sujeita à análise com base nas informações das condições de utilização do veículo, classe de localização, segurado e condutor habitual, bem como o tipo de cobertura a ser contratada. Este certificado garante apenas a dispensa da realização de vistoria prévia caso seja protocolada a proposta de seguro no prazo de 5 (cinco) dias corridos, a contar da data da compra do veículo, na contratação do Porto Seguro Auto e Itaú Seguro Auto.
</font>
</p>
</div>
<div class="col-md-12">
<br/>
<p>
</p>
</div>
<div class="col-md-12 text-right">
<a href="#" data-dismiss="modal">Fechar</a>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="modal fade" id="esqueceu" role="dialog">
<div class="modal-dialog">

<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal">&times;</button>
<h4 class="modal-title">Esqueci a minha senha</h4>
</div>
<div class="modal-body">
<div class="row">
<div class="col-md-6 col-md-offset-3">
<div class="form-group">
<label>E-mail*</label>
<input type="text" class="form-control emailVal" id="emailVal" />
</div>
</div>
<div class="col-md-6 col-md-offset-3">
<div class="form-group text-right">
<button type="button" onclick="if (!window.__cfRLUnblockHandlers) return false; esqueceu()" class="btn btnPersoModal" data-cf-modified-f14d7db1f6f73b6c946f8604->Enviar</button>
</div>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btnPersoModal" data-dismiss="modal">Fechar</button>
</div>
</div>
</div>
</div>
<style>
        .modal.fade.in {
            top: 0% !important;
        }
    </style>
<div id="logadoModal" class="modal fade modscreen" tabindex="-1" data-backdrop="static" data-keyboard="false" style="display: none;">
<div class="modbox">
<div class="modtitle">Atenção</div>
<div class="modtext">Você precisa estar<br>logado para favoritar!</div>
<button type="button" data-dismiss="modal" class="modbutton bg-gradient" onclick="if (!window.__cfRLUnblockHandlers) return false; goBack()" data-cf-modified-f14d7db1f6f73b6c946f8604->Confirmar</button>
</div>
</div>
<script type="f14d7db1f6f73b6c946f8604-text/javascript" src="Content/assets/js/base177b.js?3.39.0.0"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript" src="Content/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript" src="Content/assets/js/jquery.amaran.min.js"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript" src="Content/assets/js/apiNotification.js"></script>

<script src="Content/assets/rs-plugin/js/jquery.themepunch.tools.min.js" type="f14d7db1f6f73b6c946f8604-text/javascript"></script>
<script src="Content/assets/rs-plugin/js/jquery.themepunch.revolution.min.js" type="f14d7db1f6f73b6c946f8604-text/javascript"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript" src="Content/assets/js/plugins.js"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript" src="Content/assets/js/custom.js"></script>
<script src="armazviplprd.blob.core.windows.net/controle2/docs/fixo/cookies.js" type="f14d7db1f6f73b6c946f8604-text/javascript"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">
        cookies({
            messageBanner:
                "Coletamos dados estatísticos de visitas para melhorar sua experiência de navegação e personalizar conteúdo e anúncios. Ao continuar navegando você concorda com a nossa <a href='/Info/Politica' target='_blank'>política de privacidade</a>",
        });
    </script>
<script src="Scripts/Site/site.js" type="f14d7db1f6f73b6c946f8604-text/javascript"></script>
<script src="Content/Splide/js/splide.min.js" type="f14d7db1f6f73b6c946f8604-text/javascript"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">

    $(document).ready(function () {





    });

    $(document).ready(function () {
        $.ajax({
            url: `${window.hostApi}/api/endereco/all/getEstadosDisponiveisByTipoVeiculoByDapper?tipoveiculo=0`,
            dataType: 'json'
        }).done(function (data) {
            let items = '<option selected value="">Estado</option>';
            $.each(data, function (i, item) {
                items += `<option value="${item}">${item}</option>`;
            });
            $('select[data-filtro=estado]').html(items);
        });
    });

    $(document).on('change', 'select[data-filtro=estado]', function () {
        const estado = $(this).val();
        if (estado) {
            $.ajax({
                url: `${window.hostApi}/api/endereco/all/getCidadesDisponiveisByEstadoTipoVeiculo?tipoveiculo=0&estado=${estado}`,
                dataType: 'json'
            }).done(function (data) {
                let items = `<option selected value="">Cidade</option>`;
                $.each(data, function (i, item) {
                    items += `<option value="${item}">${item}</option>`;
                });
                $('select[data-filtro=cidade]').html(items);
            });
        }
        else {
            $('select[data-filtro=cidade]').html('<option selected value="">Cidade</option>');
        }
    });

    $(document).on('click', '.dtl-background, [data-menu=fechar]', function (evt) {
        evt.preventDefault();
        $('[data-menu=conteudo]').removeClass('opened');
        $('#dtl-togfilt').removeClass('opened');
        $('#dtl-toghead').removeClass('opened');
    });
</script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">
        $(document).ready(function () {

            paginacaoDestaque();
            paginacaoLeilao();

            function paginacaoDestaque() {
                let alturaCard = $('[data-page-destaques] .card:first-child').height();
                destaquesOcultaExibirMais();

                $('[data-mais-destaques]').on('click', function (evt) {
                    evt.preventDefault();
                    var $destaques = $('[data-page-destaques]');
                    $destaques.height($destaques.height() + alturaCard);
                    destaquesOcultaExibirMais();
                });

                function destaquesOcultaExibirMais() {
                    var alturaInterna = $('[data-page-destaques] :first-child').height();
                    var $destaques = $('[data-page-destaques]');
                    if ($destaques.height() > alturaInterna) {
                        $destaques.height('100%');
                        $destaques.addClass('clear-after');
                        $('[data-mais-destaques]').attr('style', 'display:none !important');
                    }
                }
            }

            function paginacaoLeilao() {
                let alturaCard = $('[data-page-leiloes] .card:first-child').height();
                destaquesOcultaExibirMais();

                $('[data-mais-leiloes]').on('click', function (evt) {
                    evt.preventDefault();
                    var $destaques = $('[data-page-leiloes]');
                    $destaques.height($destaques.height() + alturaCard);
                    destaquesOcultaExibirMais();
                });

                function destaquesOcultaExibirMais() {
                    var alturaInterna = $('[data-page-leiloes] :first-child').height();
                    var $destaques = $('[data-page-leiloes]');
                    if ($destaques.height() > alturaInterna) {
                        $destaques.height('100%');
                        $destaques.addClass('clear-after');
                        $('[data-mais-leiloes]').attr('style', 'display:none !important');
                    }
                }
            }

                        
                        let reclameAqui = getCookie('reclameAqui');
                        if (reclameAqui !== 'true') {
                            var modalRA = new bootstrap.Modal(document.getElementById('modalReclameAqui'));
                            modalRA.show();
                            setCookie('reclameAqui', true, 1);
                        }
                        


            $('#modalVideo').on('hidden.bs.modal', function () {
                $("#modalVideo iframe").each(function () {
                    var src = $(this).attr('src');
                    $(this).attr('src', src);
                });
            });
        });
</script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">
        document.addEventListener('DOMContentLoaded', function () {
            new Splide('#crsl-bnfc').mount();
        });
    </script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">
        window.hostSite = 'index.html';
        window.hostApi = 'https://api.vipleiloes.com.br/';

        $(document).ready(function () {
            $(".onlyNumber").keydown(function (e) { -1 !== $.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) || 65 == e.keyCode && (!0 === e.ctrlKey || !0 === e.metaKey) || 67 == e.keyCode && (!0 === e.ctrlKey || !0 === e.metaKey) || 88 == e.keyCode && (!0 === e.ctrlKey || !0 === e.metaKey) || e.keyCode >= 35 && e.keyCode <= 39 || (e.shiftKey || e.keyCode < 48 || e.keyCode > 57) && (e.keyCode < 96 || e.keyCode > 105) && e.preventDefault() });
            clock = function () {
                var d = new Date();
                var date = "";
                if (d.getDate() < 10) {
                    date = "0" + d.getDate() + "/";
                } else {
                    date = d.getDate() + "/";
                }
                date += ((d.getMonth() + 1) < 10 ? '0' : '') + (d.getMonth() + 1) + "/";
                date += d.getFullYear();
                //$(".date").html(date + "<br>");
                $(".date").html("<fonteDataCabecalho>" + date + "</fonteDataCabecalho><br><fonteHoraCabecalho>" + d.getHours() + ":" + (d.getMinutes() < 10 ? '0' : '') + d.getMinutes() + "</fonteHoraCabecalho>");
            }
            clock();
            window.setInterval(clock, 30000);
            $(".butAtualizacoes button").click(function () {
                var valor = $(".inputAtualizacoes input").val();
                if (validEmail(valor)) {
                    $.ajax({
                        url: window.hostApi + '/api/novidade/all/create',
                        type: "POST",
                        data: { Email: valor },
                        statusCode: {
                            200: function (data) {
                                showMessage("Enviando com sucesso!", "")
                            },
                            400: function (data) {
                                showMessage(data, "error")
                            }
                        },
                        success: function (data) {
                        }
                    });
                } else {
                    showMessage("Por favor, informe o e-mail correto!", "error");
                }
            });


        });

        function setCookieAba(aba) {
            setCookie('abas', aba, 10);
        }
    </script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">
        function usingIE() {
            try {
                user_agent = navigator.userAgent;
                var is_it_ie = user_agent.indexOf("MSIE ") > -1 || user_agent.indexOf("Trident/index.html") > -1;
                return is_it_ie;
            } catch (ex) {
                console.log(ex);
                return false;
            }
        }
        $(document).ready(function () {
            $("#tiktokLink").click(function () {
                window.location.href = "https://www.tiktok.com/@vipleiloes";
            });
            if (usingIE()) {
                $('#modelIE').modal('show');
            }

        });
    </script>
<div id="modelIE" class="modal fade mdl-correction" tabindex="-1" role="dialog">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
<h4 class="modal-title">Atenção</h4>
</div>
<div class="modal-body">
<h5>Este site não é compativel com o navegador Internet Explorer.</h5>
<h5>Para melhor experiência, atualize seu navegador.</h5>
</div>
</div>
</div>
</div>
<div id="fb-root"></div>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">
        (function (d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = 'connect.facebook.net/pt_BR/sdk.js#xfbml=1&version=v2.11';
            fjs.parentNode.insertBefore(js, fjs);

        }(document, 'script', 'facebook-jssdk'));
    </script>
<script src="Scripts/Push/pushNotification.js" asp-append-version="true" type="f14d7db1f6f73b6c946f8604-module"></script>
<script type="f14d7db1f6f73b6c946f8604-text/javascript">
        $(document).ready(function () {
            // POPOVER
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl, { fallbackPlacements: ['top'] })
            })
            // DROPDOWN
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl)
            })
        });

        function reportarGoogleAnalytics() {
            dataLayer.push({
                event: "clique_quer_vender",
            });
        }
    </script>
<script src="cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="f14d7db1f6f73b6c946f8604-|49" defer></script><script>(function(){var js = "window['__CF$cv$params']={r:'80ae432acfe21d32',t:'MTY5NTQyNDY1Ny45ODYwMDA='};_cpo=document.createElement('script');_cpo.nonce='',_cpo.src='cdn-cgi/challenge-platform/h/g/scripts/jsd/dffb14d6/main.js',document.getElementsByTagName('head')[0].appendChild(_cpo);";var _0xh = document.createElement('iframe');_0xh.height = 1;_0xh.width = 1;_0xh.style.position = 'absolute';_0xh.style.top = 0;_0xh.style.left = 0;_0xh.style.border = 'none';_0xh.style.visibility = 'hidden';document.body.appendChild(_0xh);function handler() {var _0xi = _0xh.contentDocument || _0xh.contentWindow.document;if (_0xi) {var _0xj = _0xi.createElement('script');_0xj.innerHTML = js;_0xi.getElementsByTagName('head')[0].appendChild(_0xj);}}if (document.readyState !== 'loading') {handler();} else if (window.addEventListener) {document.addEventListener('DOMContentLoaded', handler);} else {var prev = document.onreadystatechange || function () {};document.onreadystatechange = function (e) {prev(e);if (document.readyState !== 'loading') {document.onreadystatechange = prev;handler();}};}})();</script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/v8b253dfea2ab4077af8c6f58422dfbfd1689876627854" integrity="sha512-bjgnUKX4azu3dLTVtie9u6TKqgx29RBwfj3QXYt5EKfWM/9hPSAI/4qcV5NACjwAo8UtTeWefx6Zq5PHcMm7Tg==" data-cf-beacon='{"rayId":"80ae432acfe21d32","version":"2023.8.0","b":1,"token":"e56558b8534b45e3b0dfc0407555bd0e","si":100}' crossorigin="anonymous"></script>
</body>


<!-- Mirrored from www.vipleiloes.com.br/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 22 Sep 2023 23:19:57 GMT -->
</html>