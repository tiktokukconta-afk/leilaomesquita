<?php
session_start();
?>



<html lang="pt-br">
<head>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<title>VIP Leilões - Compra e venda direta de veículos através de leilão</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<link rel="icon" href="Content/Images/logovip_nova/logovip_nova.ico">
<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,500,700" rel="stylesheet" type="text/css">
<link href="https://fonts.googleapis.com/css?family=Montserrat:300,500,800" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
<link href="Content/bootstrap/dist/css/bootstrap58ed.css?v=t6Ew84cHYhx_HAQMvFqZILhhQ8vmeafBfscPNDwOJ981" rel="stylesheet" />
<link href="Content/assets/css/animate3eed.css?v=JIOfsRvU-3FikH-Rwoae48QfeEmKf6nCSrl7O2B_TP01" rel="stylesheet" />
<link href="Content/assets/css/jquery-ui4283.css?v=CuwszCx_Dg9OSmxT2TGzJRZsLpfFXP_lgexSRoOSEF01" rel="stylesheet" />
<link href="Content/assets/css/flexslider7aac.css?v=woey51AiuhU6R3_qMNoj2MAYerat_lUciOCT_vHNzHk1" rel="stylesheet" />
<link href="Content/assets/css/simple-line-icons32b5.css?v=hR1AyDePc4MM8F_zznvgpk4tJN09-_PJ1EnA6T_vVBo1" rel="stylesheet" />
<link href="Content/assets/css/icon-font7c4a.css?v=GHKiCkCH0nvwrDTb8UYvFwsJ-EAU1_l2p6Q2yvUD7dA1" rel="stylesheet" />
<link href="Content/assets/css/auction67e3.css?v=bwGbFuvrtwsU-oNUfofW4lvFvv1hZoxuFptmbgXUvdg1" rel="stylesheet" />
<link href="Content/assets/css/vip-direto5a07.css?v=qqS5CSRGw6bEHJ0kww9qk6BmsKVLTWrtmbSRRDsHw0U1" rel="stylesheet" />
<link href="Content/assets/css/amaran.min8e0f.css?v=eGIPqQRNXPzYLMAJiDUsicKO1CXbyuXim411BB9EnX41" rel="stylesheet" />
<link href="Content/assets/rs-plugin/css/settingsf4eb.css?v=7TAVZ-AlrEXlMykD_XXOLvPjFraltTK2I2dadbwb0Rw1" rel="stylesheet" />
<link href="Content/principalf15a.css?v=HFeKLmVwm1uAoB2jqsVITjM3bjzQK3GhBdPzBrHOo3E1" rel="stylesheet" />
<link href="Content/main.min65bb.css?v=k3vCinwGTYuhZQWM_fN1hs3S47044aI0DBc-zH8N9rk1" rel="stylesheet" />
<link href="Content/masterf6e5.css?v=QcqO_-QhNENsKW6be7h_r4_k9xSD0Jwf06HKHurxikE1" rel="stylesheet" />
<link href="Content/responsive0730.css?v=05-wxdFuuf36E5hVNAMRvsvBt5UUc4vS9mSDZ-n8iNQ1" rel="stylesheet" />
<link href="maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<link href="Content/font-awesome-animation.min.css" rel="stylesheet" />
<link rel="stylesheet" href="Content/Splide/css/splide.min.css">

<script type="f14d7db1f6f73b6c946f8604-text/javascript">
    !function (T, l, y) { var S = T.location, k = "script", D = "connectionString", C = "ingestionendpoint", I = "disableExceptionTracking", E = "ai.device.", b = "toLowerCase", w = "crossOrigin", N = "POST", e = "appInsightsSDK", t = y.name || "appInsights"; (y.name || T[e]) && (T[e] = t); var n = T[t] || function (d) { var g = !1, f = !1, m = { initialize: !0, queue: [], sv: "5", version: 2, config: d }; function v(e, t) { var n = {}, a = "Browser"; return n[E + "id"] = a[b](), n[E + "type"] = a, n["ai.operation.name"] = S && S.pathname || "_unknown_", n["ai.internal.sdkVersion"] = "javascript:snippet_" + (m.sv || m.version), { time: function () { var e = new Date; function t(e) { var t = "" + e; return 1 === t.length && (t = "0" + t), t } return e.getUTCFullYear() + "-" + t(1 + e.getUTCMonth()) + "-" + t(e.getUTCDate()) + "T" + t(e.getUTCHours()) + ":" + t(e.getUTCMinutes()) + ":" + t(e.getUTCSeconds()) + "." + ((e.getUTCMilliseconds() / 1e3).toFixed(3) + "").slice(2, 5) + "Z" }(), name: "Microsoft.ApplicationInsights." + e.replace(/-/g, "") + "." + t, sampleRate: 100, tags: n, data: { baseData: { ver: 2 } } } } var h = d.url || y.src; if (h) { function a(e) { var t, n, a, i, r, o, s, c, u, p, l; g = !0, m.queue = [], f || (f = !0, t = h, s = function () { var e = {}, t = d.connectionString; if (t) for (var n = t.split(";"), a = 0; a < n.length; a++) { var i = n[a].split("="); 2 === i.length && (e[i[0][b]()] = i[1]) } if (!e[C]) { var r = e.endpointsuffix, o = r ? e.location : null; e[C] = "https://" + (o ? o + "." : "") + "dc." + (r || "services.visualstudio.com") } return e }(), c = s[D] || d[D] || "", u = s[C], p = u ? u + "/v2/track" : d.endpointUrl, (l = []).push((n = "SDK LOAD Failure: Failed to load Application Insights SDK script (See stack for details)", a = t, i = p, (o = (r = v(c, "Exception")).data).baseType = "ExceptionData", o.baseData.exceptions = [{ typeName: "SDKLoadFailed", message: n.replace(/\./g, "-"), hasFullStack: !1, stack: n + "\nSnippet failed to load [" + a + "] -- Telemetry is disabled\nHelp Link: https://go.microsoft.com/fwlink/?linkid=2128109\nHost: " + (S && S.pathname || "_unknown_") + "\nEndpoint: " + i, parsedStack: [] }], r)), l.push(function (e, t, n, a) { var i = v(c, "Message"), r = i.data; r.baseType = "MessageData"; var o = r.baseData; return o.message = 'AI (Internal): 99 message:"' + ("SDK LOAD Failure: Failed to load Application Insights SDK script (See stack for details) (" + n + ")").replace(/\"/g, "") + '"', o.properties = { endpoint: a }, i }(0, 0, t, p)), function (e, t) { if (JSON) { var n = T.fetch; if (n && !y.useXhr) n(t, { method: N, body: JSON.stringify(e), mode: "cors" }); else if (XMLHttpRequest) { var a = new XMLHttpRequest; a.open(N, t), a.setRequestHeader("Content-type", "application/json"), a.send(JSON.stringify(e)) } } }(l, p)) } function i(e, t) { f || setTimeout(function () { !t && m.core || a() }, 500) } var e = function () { var n = l.createElement(k); n.src = h; var e = y[w]; return !e && "" !== e || "undefined" == n[w] || (n[w] = e), n.onload = i, n.onerror = a, n.onreadystatechange = function (e, t) { "loaded" !== n.readyState && "complete" !== n.readyState || i(0, t) }, n }(); y.ld < 0 ? l.getElementsByTagName("head")[0].appendChild(e) : setTimeout(function () { l.getElementsByTagName(k)[0].parentNode.appendChild(e) }, y.ld || 0) } try { m.cookie = l.cookie } catch (p) { } function t(e) { for (; e.length;)!function (t) { m[t] = function () { var e = arguments; g || m.queue.push(function () { m[t].apply(m, e) }) } }(e.pop()) } var n = "track", r = "TrackPage", o = "TrackEvent"; t([n + "Event", n + "PageView", n + "Exception", n + "Trace", n + "DependencyData", n + "Metric", n + "PageViewPerformance", "start" + r, "stop" + r, "start" + o, "stop" + o, "addTelemetryInitializer", "setAuthenticatedUserContext", "clearAuthenticatedUserContext", "flush"]), m.SeverityLevel = { Verbose: 0, Information: 1, Warning: 2, Error: 3, Critical: 4 }; var s = (d.extensionConfig || {}).ApplicationInsightsAnalytics || {}; if (!0 !== d[I] && !0 !== s[I]) { var c = "onerror"; t(["_" + c]); var u = T[c]; T[c] = function (e, t, n, a, i) { var r = u && u(e, t, n, a, i); return !0 !== r && m["_" + c]({ message: e, url: t, lineNumber: n, columnNumber: a, error: i }), r }, d.autoExceptionInstrumented = !0 } return m }(y.cfg); function a() { y.onInit && y.onInit(n) } (T[t] = n).queue && 0 === n.queue.length ? (n.queue.push(a), n.trackPageView({})) : a() }(window, document, {
        src: "../js.monitor.azure.com/scripts/b/ai.2.min.js", // The SDK URL Source
        // name: "appInsights", // Global SDK Instance name defaults to "appInsights" when not supplied
        // ld: 0, // Defines the load delay (in ms) before attempting to load the sdk. -1 = block page load and add to head. (default) = 0ms load after timeout,
        // useXhr: 1, // Use XHR instead of fetch to report failures (if available),
        crossOrigin: "anonymous", // When supplied this will add the provided value as the cross origin attribute on the script tag
        // onInit: null, // Once the application insights instance has loaded and initialized this callback function will be called with 1 argument -- the sdk instance (DO NOT ADD anything to the sdk.queue -- As they won't get called)
        cfg: { // Application Insights Configuration
            connectionString: "InstrumentationKey=1d250ab0-56b6-4f52-963a-e4a99e65f45f;IngestionEndpoint=https://westus2-1.in.applicationinsights.azure.com/;LiveEndpoint=https://westus2.livediagnostics.monitor.azure.com/"
            /* ...Other Configuration Options... */
        }
    });
</script>

<script type="f14d7db1f6f73b6c946f8604-text/javascript">
    (function (w, d, s, l, i) {
        w[l] = w[l] || []; w[l].push({
            'gtm.start':
                new Date().getTime(), event: 'gtm.js'
        }); var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                '../www.googletagmanager.com/gtm5445.html?id=' + i + dl; f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', 'GTM-TWZ736F');
</script>

<script type="f14d7db1f6f73b6c946f8604-text/javascript" src="../ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
</head>
<body ng-app="app">

<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TWZ736F"
            height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>

<div class="sidebar-menu-container" id="sidebar-menu-container">
<div class="sidebar-menu-overlay"></div>
<div class="sidebar-menu-inner">

<header class="hdr-main">
<nav class="navbar navbar-expand-lg navbar-light">
<div class="container">
<a class="navbar-brand" href="index.php">
<img src="Content/Images/logovip_nova/logovip_nova.png" />
</a>
<div class="collapse navbar-collapse" id="navbarNavDropdown">
<ul class="navbar-nav">
<li class="nav-item">
<a class="nav-link active" href="QuemSomos.php">Quem Somos</a>
</li>
<li class="nav-item">
<a class="nav-link" href="ComoComprar.php">Como Comprar</a>
</li>
<li class="nav-item">
<a class="nav-link" href="Servicos.php">Serviços</a>
</li>
<li class="nav-item">
<a class="nav-link" href="QuerVender.php">Quero Vender</a>
</li>
<li class="nav-item">
<a class="nav-link" href="#">Repasse Vip</a>
</li>
<?php if (isset($_SESSION['logins_id'])) { ?>
<li class="nav-item">
<a class="nav-link" href="logout.php">Sair</a>
</li>
<?php } ?>
<li class="nav-item last">
<a class="nav-link" href="FaleConosco.php">Fale Conosco</a>
</li>
</ul>
</div>
<div class="hdr-rightnav">
<?php if (!isset($_SESSION['logins_id'])) { ?>
    <a id="btnLogin" class="nav-link tag-cadastre-se-topo" href="login.php"><i class="fa fa-user-o"></i>Entrar | Cadastrar</a>
<?php } ?>

<div class="dropdown">
<a class="nav-link navbar-download dropdown-toggle" href="#" role="button" id="AppDownloadDrop" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-mobile"></i>Baixe o Aplicativo</a>
<ul class="dropdown-menu" aria-labelledby="AppDownloadDrop">
<li><a class="dropdown-item" href="https://play.google.com/store/apps/details?id=com.VipLeiloes" target="_blank">Google Play</a></li>
<li><a class="dropdown-item" href="https://apps.apple.com/br/app/vip-leilões/id1446727368" target="_blank">Apple Store</a></li>
</ul>
</div>
</div>
</div>
</nav>
</header>
<script type="e4c230102def31ffa430d173-text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        new Splide('#crsl-feat').mount();
    });
</script>