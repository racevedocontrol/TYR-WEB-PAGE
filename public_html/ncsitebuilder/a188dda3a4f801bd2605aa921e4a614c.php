<!DOCTYPE html>
<html lang="es">
<head>
	<script type="text/javascript">
			</script>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title><?php echo htmlspecialchars((isset($seoTitle) && $seoTitle !== "") ? $seoTitle : "Nosotros | TYR Automation - Integradores de Sistemas de Control"); ?></title>
	<base href="{{base_url}}" />
	<?php echo isset($sitemapUrls) ? (generateCanonicalUrl($sitemapUrls)."\n") : ""; ?>	
	
			<meta name="viewport" content="width=device-width, initial-scale=1" />
			<meta name="description" content="<?php echo htmlspecialchars((isset($seoDescription) && $seoDescription !== "") ? $seoDescription : "TYR Automation es un integrador y consultor de sistemas de control y automatización industrial en México. Conozca nuestro equipo de técnicos, ingenieros y servicio en campo."); ?>" />
		<meta name="keywords" content="<?php echo htmlspecialchars((isset($seoKeywords) && $seoKeywords !== "") ? $seoKeywords : "TYR Automation equipo, integradores sistemas control, técnicos tableros PLC, ingenieros automatización, servicio campo México"); ?>" />
		
	<!-- Facebook Open Graph -->
		<meta property="og:title" content="<?php echo htmlspecialchars((isset($seoTitle) && $seoTitle !== "") ? $seoTitle : "Nosotros | TYR Automation - Integradores de Sistemas de Control"); ?>" />
			<meta property="og:description" content="<?php echo htmlspecialchars((isset($seoDescription) && $seoDescription !== "") ? $seoDescription : "TYR Automation es un integrador y consultor de sistemas de control y automatización industrial en México. Conozca nuestro equipo de técnicos, ingenieros y servicio en campo."); ?>" />
			<meta property="og:image" content="<?php echo htmlspecialchars((isset($seoImage) && $seoImage !== "") ? "{{base_url}}".$seoImage : ""); ?>" />
			<meta property="og:type" content="website" />
			<meta property="og:url" content="__wb_curr_url__" />
			<meta property="og:site_name" content="TYR Automation" />
			<meta property="og:locale" content="es_MX" />
		<!-- Facebook Open Graph end -->

	<!-- Twitter Cards -->
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?php echo htmlspecialchars((isset($seoTitle) && $seoTitle !== "") ? $seoTitle : "Nosotros | TYR Automation - Integradores de Sistemas de Control"); ?>" />
	<meta name="twitter:description" content="<?php echo htmlspecialchars((isset($seoDescription) && $seoDescription !== "") ? $seoDescription : "TYR Automation es un integrador y consultor de sistemas de control y automatización industrial en México."); ?>" />
	<meta name="twitter:image" content="<?php echo htmlspecialchars((isset($seoImage) && $seoImage !== "") ? "{{base_url}}".$seoImage : ""); ?>" />
	<!-- Twitter Cards end -->

	<!-- Schema.org JSON-LD -->
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "AboutPage",
		"name": "Nosotros | TYR Automation",
		"description": "TYR Automation es un integrador y consultor de sistemas de control y automatización industrial en México.",
		"url": "https://tyrautomation.com/About-us/",
		"mainEntity": {
			"@type": "IndustrialBusiness",
			"name": "TYR Automation",
			"url": "https://tyrautomation.com",
			"email": "racevedocontrol@gmail.com",
			"address": {
				"@type": "PostalAddress",
				"addressLocality": "Cuautitlán Izcalli",
				"addressRegion": "Estado de México",
				"addressCountry": "MX"
			}
		}
	}
	</script>
	<!-- Schema.org end -->

		<meta name="generator" content="Website Builder" />
			<script src="js/common-bundle.js?ts=20260425012818" type="text/javascript"></script>
	<script src="js/a188dda3a4f801bd2605aa921e4a614c-bundle.js?ts=20260425012818" type="text/javascript"></script>
	<link href="css/common-bundle.css?ts=20260425012818" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/css?family=Inter:400,700&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin,latin-ext,vietnamese" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/css?family=Amaranth:400&amp;subset=latin" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin,latin-ext,vietnamese" rel="stylesheet" type="text/css" />
	<link href="css/a188dda3a4f801bd2605aa921e4a614c-bundle.css?ts=20260425012818" rel="stylesheet" type="text/css" id="wb-page-stylesheet" />
	<ga-code/><link rel="apple-touch-icon" type="image/png" sizes="120x120" href="gallery/favicons/favicon-120x120.png"><link rel="icon" type="image/png" sizes="120x120" href="gallery/favicons/favicon-120x120.png"><link rel="apple-touch-icon" type="image/png" sizes="152x152" href="gallery/favicons/favicon-152x152.png"><link rel="icon" type="image/png" sizes="152x152" href="gallery/favicons/favicon-152x152.png"><link rel="apple-touch-icon" type="image/png" sizes="180x180" href="gallery/favicons/favicon-180x180.png"><link rel="icon" type="image/png" sizes="180x180" href="gallery/favicons/favicon-180x180.png"><link rel="icon" type="image/png" sizes="192x192" href="gallery/favicons/favicon-192x192.png"><link rel="apple-touch-icon" type="image/png" sizes="60x60" href="gallery/favicons/favicon-60x60.png"><link rel="icon" type="image/png" sizes="60x60" href="gallery/favicons/favicon-60x60.png"><link rel="apple-touch-icon" type="image/png" sizes="76x76" href="gallery/favicons/favicon-76x76.png"><link rel="icon" type="image/png" sizes="76x76" href="gallery/favicons/favicon-76x76.png"><link rel="icon" type="image/png" href="gallery/favicons/favicon.png">
	<script type="text/javascript">
	window.useTrailingSlashes = true;
	window.disableRightClick = false;
	window.currLang = 'en';
</script>
		
	<!--[if lt IE 9]>
	<script src="js/html5shiv.min.js"></script>
	<![endif]-->

		<script type="text/javascript">
		$(function () {
<?php $wb_form_send_success = popSessionOrGlobalVar("wb_form_send_success"); ?>
<?php if (($wb_form_send_state = popSessionOrGlobalVar("wb_form_send_state"))) { ?>
	<?php if (($wb_form_popup_mode = popSessionOrGlobalVar("wb_form_popup_mode")) && (isset($wbPopupMode) && $wbPopupMode)) { ?>
		if (window !== window.parent && window.parent.postMessage) {
			var data = {
				event: "wb_contact_form_sent",
				data: {
					state: "<?php echo str_replace('"', '\\"', $wb_form_send_state); ?>",
					type: "<?php echo $wb_form_send_success ? "success" : "danger"; ?>"
				}
			};
			window.parent.postMessage(data, "<?php echo str_replace('"', '\\"', popSessionOrGlobalVar("wb_target_origin")); ?>");
		}
	<?php $wb_form_send_success = false; $wb_form_send_state = null; $wb_form_popup_mode = false; ?>
	<?php } else { ?>
		wb_show_alert("<?php echo str_replace(array('"', "\r", "\n"), array('\\"', "", "<br/>"), $wb_form_send_state); ?>", "<?php echo $wb_form_send_success ? "success" : "danger"; ?>");
	<?php } ?>
<?php } ?>
});    </script>
</head>


<body class="site site-lang-en<?php if (isset($wbPopupMode) && $wbPopupMode) echo ' popup-mode'; ?> " <?php ?>><div id="wb_root" class="root wb-layout-vertical"><div class="wb_sbg"></div><div id="wb_header_a188dda3a4f801bd2605aa921e4a614c" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b1720940e08738ac71e226" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a18b5c40272a00c93264523b272a815b" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b173e091c2fa92c5c79a17" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h4 class="wb-stl-pagetitle"><a href="">TYR Automation</a></h4></div></div></div><div id="a18b5c437eb2001d67788b53c7ffc40d" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b174c7423a7eaa494f6d98" class="wb_element wb-menu wb-prevent-layout-click wb-menu-mobile" data-plugin="Menu"><span class="btn btn-default btn-collapser"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></span><?php MenuElement::render((object) array(
	'type' => 'hmenu',
	'dir' => 'ltr',
	'items' => array(
		(object) array(
			'id' => 1,
			'href' => '{{base_url}}',
			'name' => 'Inicio',
			'class' => '',
			'children' => array()
		),
		(object) array(
			'id' => 2,
			'href' => 'About-us/',
			'name' => 'Nosotros',
			'class' => 'wb_this_page_menu_item active',
			'children' => array()
		),
		(object) array(
			'id' => 3,
			'href' => 'Services/',
			'name' => 'Servicios',
			'class' => '',
			'children' => array()
		),
		(object) array(
			'id' => 4,
			'href' => 'Contacts/',
			'name' => 'Contacto',
			'class' => '',
			'children' => array()
		)
	)
)); ?><div class="clearfix"></div></div></div></div></div></div></div></div><div id="wb_main_a188dda3a4f801bd2605aa921e4a614c" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b129212ad9e52d0463866f" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b12a39c08a6a8b7a5780bc" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-vertical"><div id="a188dda381b12b25e8c0cdbf0a45889c" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h1 class="wb-stl-heading1" style="text-align: center;"><span style="background-color:#000000;"><span style="color:rgba(255,255,255,1);"><strong>Nosotros</strong></span></span></h1>
</div></div></div></div></div><div id="a188dda381b12ca68e8d2179ff9373bc" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-vertical"><div id="a19c97daeb9300d8368f1c20a0f981e5" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"></div></div><div id="a188dda381b12e739fc27168754dd5e2" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2">Quiénes somos</h2></div><div id="a188dda381b12f453563f97a824096ab" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal" style="text-align: center;"><span class="wb-stl-highlight"><span style="color:rgba(54,54,54,1);">TYR Automation es un integrador y Consultor de sistemas de control y automatización. Ayudamos a OEM y fabricantes a modernizar máquinas y líneas de producción con tableros robustos, cableado limpio y software PLC/HMI confiable.</span></span></p>
</div></div></div><div id="a188dda381b130276dbdb94b9fe76400" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b1319c8fcbdc1869f41d03" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-horizontal"><div id="a19c97daeb9400e101dbd0de2d12417e" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"></div></div><div id="a188dda381b133cd4cef779d369c1025" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b1343e1e6f7dc61d0e0465" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2" style="text-align: center;"><span style="color:rgba(235,235,235,1);">¿Qué hacemos?</span></h2></div><div id="a188dda381b135949ee366441e3a3df7" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal" style="text-align: center;"><span class="wb-stl-special"><span style="color:rgba(219,219,219,1);">Del concepto y los diagramas a la programación y el arranque, nuestro equipo entrega soluciones de control seguras, documentadas y mantenibles. Construimos relaciones a largo plazo mediante calidad y soporte.</span></span></p></div></div></div></div></div></div></div><div id="a188dda381b1365ffa2561c3290c80cc" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-vertical"><div id="a188dda381b13705dc3a7bb75589258b" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2" style="text-align: center;"><strong>Equipo profesional</strong></h2></div><div id="a188dda381b138a02861a6efcb33cc46" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b139d22969496665d37ffa" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b13a6e83be8edd5c2f02ac" class="wb_element wb_element_shape" data-plugin="Shape"><div class="wb_shp"></div></div><div id="a188dda381b13bc33d32b6e4b4b0eb5b" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h3 class="wb-stl-heading3" style="text-align: center;"><strong>Técnicos de tableros</strong></h3></div><div id="a188dda381b13ca883127860f4322cc2" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal" style="text-align: center;">Fabricación precisa de tableros, etiquetado y pruebas según UL 508A.</p></div></div></div><div id="a188dda381b13de6281da3ec41cb3b21" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b13e17626e9b5b2ab7a53b" class="wb_element wb_element_shape" data-plugin="Shape"><div class="wb_shp"></div></div><div id="a188dda381b13fa326c23eba55694859" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h3 class="wb-stl-heading3" style="text-align: center;">Ingenieros de control</h3></div><div id="a188dda381b1409df8fce106b455a457" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal" style="text-align: center;">Desarrollo de PLC, HMI y SCADA en Rockwell, Siemens y más.</p></div></div></div><div id="a188dda381b1419bd3aefb2dd37094a8" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b14223f34544e8a4bb040f" class="wb_element wb_element_shape" data-plugin="Shape"><div class="wb_shp"></div></div><div id="a188dda381b143c344c5f148132f82ea" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h3 class="wb-stl-heading3" style="text-align: center;"><strong>Servicio en campo</strong></h3></div><div id="a188dda381b14455fa6048680950da13" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal" style="text-align: center;">Puesta en marcha en sitio, solución de problemas y capacitación.</p></div></div></div></div></div></div></div></div></div><div id="wb_footer_a188dda3a4f801bd2605aa921e4a614c" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b188c7c8b21d1416f3d2ae" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b1895cb519d15e5ccc64b2" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b18b9cb8c6b8782d50de6f" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b18ced4fff28700c7474be" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-footer" style="text-align: center;"><strong>Dirección:</strong></p><p class="wb-stl-normal">

</p><p class="wb-stl-footer" style="text-align: center;">Cuautitlan Izcalli</p><p class="wb-stl-normal">

</p><p class="wb-stl-footer" style="text-align: center;">EDOMEX</p><p class="wb-stl-normal">

</p><p class="wb-stl-footer" style="text-align: center;">México</p></div><div id="a188dda381b193d7a52b79a7a695de92" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b194e69b94f2f54aa419ce" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-footer"><strong>Contáctanos</strong></p></div><div id="a188dda381b19504b23d0c36ed4cf119" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-footer" style="text-align: center;">Correo electrónico:<br>
racevedocontrol@gmail.com</p>
</div></div></div></div></div><div id="a188dda381b1963bfbd7024b2abbf208" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-footer">© 2026 <a href="http://tyrautomation.com">tyrautomation.com</a></p></div><div id="a19c97d844170198b539df018449815a" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"></div></div></div></div></div></div><div id="wb_footer_c" class="wb_element" data-plugin="WB_Footer" style="text-align: center; width: 100%;"><div class="wb_footer"></div><script type="text/javascript">
			$(function() {
				var footer = $(".wb_footer");
				var html = (footer.html() + "").replace(/^\s+|\s+$/g, "");
				if (!html) {
					footer.parent().remove();
					footer = $("#footer, #footer .wb_cont_inner");
					footer.css({height: ""});
				}
			});
			</script></div></div></div></div>{{hr_out}}</body>
</html>
