<!DOCTYPE html>
<html lang="es">
<head>
	<script type="text/javascript">
			</script>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title><?php echo htmlspecialchars((isset($seoTitle) && $seoTitle !== "") ? $seoTitle : "TYR Automation | Sistemas de Control y Automatización Industrial"); ?></title>
	<base href="{{base_url}}" />
	<?php echo isset($sitemapUrls) ? (generateCanonicalUrl($sitemapUrls)."\n") : ""; ?>	
	
			<meta name="viewport" content="width=device-width, initial-scale=1" />
			<meta name="description" content="<?php echo htmlspecialchars((isset($seoDescription) && $seoDescription !== "") ? $seoDescription : "Integramos sistemas de control y automatización industrial. Diseñamos, fabricamos y certificamos tableros PLC UL 508A, programación HMI/SCADA y soluciones llave en mano para OEM y fabricantes en México."); ?>" />
		<meta name="keywords" content="<?php echo htmlspecialchars((isset($seoKeywords) && $seoKeywords !== "") ? $seoKeywords : "automatización industrial, tableros PLC, programación PLC, HMI SCADA, tableros de control, UL 508A, sistemas de control, automatización México, TYR Automation"); ?>" />
		
	<!-- Facebook Open Graph -->
		<meta property="og:title" content="<?php echo htmlspecialchars((isset($seoTitle) && $seoTitle !== "") ? $seoTitle : "TYR Automation | Sistemas de Control y Automatización Industrial"); ?>" />
			<meta property="og:description" content="<?php echo htmlspecialchars((isset($seoDescription) && $seoDescription !== "") ? $seoDescription : "Integramos sistemas de control y automatización industrial. Diseñamos, fabricamos y certificamos tableros PLC UL 508A, programación HMI/SCADA y soluciones llave en mano para OEM y fabricantes en México."); ?>" />
			<meta property="og:image" content="<?php echo htmlspecialchars((isset($seoImage) && $seoImage !== "") ? "{{base_url}}".$seoImage : ""); ?>" />
			<meta property="og:type" content="website" />
			<meta property="og:url" content="__wb_curr_url__" />
			<meta property="og:site_name" content="TYR Automation" />
			<meta property="og:locale" content="es_MX" />
		<!-- Facebook Open Graph end -->

	<!-- Twitter Cards -->
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="<?php echo htmlspecialchars((isset($seoTitle) && $seoTitle !== "") ? $seoTitle : "TYR Automation | Sistemas de Control y Automatización Industrial"); ?>" />
	<meta name="twitter:description" content="<?php echo htmlspecialchars((isset($seoDescription) && $seoDescription !== "") ? $seoDescription : "Integramos sistemas de control y automatización industrial. Diseñamos, fabricamos y certificamos tableros PLC UL 508A, programación HMI/SCADA y soluciones llave en mano para OEM y fabricantes en México."); ?>" />
	<meta name="twitter:image" content="<?php echo htmlspecialchars((isset($seoImage) && $seoImage !== "") ? "{{base_url}}".$seoImage : ""); ?>" />
	<!-- Twitter Cards end -->

	<!-- Schema.org JSON-LD -->
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@type": "IndustrialBusiness",
		"name": "TYR Automation",
		"alternateName": "TYR Automation México",
		"url": "https://tyrautomation.com",
		"logo": "https://tyrautomation.com/gallery/favicons/favicon-192x192.png",
		"description": "Integración de sistemas de control y automatización industrial. Diseño y fabricación de tableros PLC certificados UL 508A, programación PLC/HMI, desarrollo SCADA y soluciones llave en mano para OEM y fabricantes en México.",
		"foundingLocation": {
			"@type": "Place",
			"address": {
				"@type": "PostalAddress",
				"addressLocality": "Cuautitlán Izcalli",
				"addressRegion": "Estado de México",
				"addressCountry": "MX"
			}
		},
		"address": {
			"@type": "PostalAddress",
			"addressLocality": "Cuautitlán Izcalli",
			"addressRegion": "Estado de México",
			"addressCountry": "MX"
		},
		"email": "racevedocontrol@gmail.com",
		"sameAs": [
			"https://tyrautomation.com"
		],
		"serviceArea": {
			"@type": "Country",
			"name": "México"
		},
		"knowsAbout": [
			"Automatización industrial",
			"Tableros de control PLC",
			"Programación PLC Allen-Bradley",
			"Programación PLC Siemens",
			"Desarrollo HMI/SCADA",
			"Tableros certificados UL 508A",
			"Control y automatización de procesos",
			"Modernización de controles industriales",
			"Puesta en marcha de sistemas de control",
			"Ciclo integral del agua"
		]
	}
	</script>
	<!-- Schema.org end -->

		<meta name="generator" content="Website Builder" />
			<script src="js/common-bundle.js?ts=20260425012818" type="text/javascript"></script>
	<script src="js/a188dda3a4f800b4294d8d1697194ede-bundle.js?ts=20260425012818" type="text/javascript"></script>
	<link href="css/common-bundle.css?ts=20260425012818" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/css?family=Inter:400,700&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin,latin-ext,vietnamese" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/css?family=Amaranth:400&amp;subset=latin" rel="stylesheet" type="text/css" />
	<link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin,latin-ext,vietnamese" rel="stylesheet" type="text/css" />
	<link href="css/a188dda3a4f800b4294d8d1697194ede-bundle.css?ts=20260425012818" rel="stylesheet" type="text/css" id="wb-page-stylesheet" />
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


<body class="site site-lang-en<?php if (isset($wbPopupMode) && $wbPopupMode) echo ' popup-mode'; ?> " <?php ?>><div id="wb_root" class="root wb-layout-vertical"><div class="wb_sbg"></div><div id="wb_header_a188dda3a4f800b4294d8d1697194ede" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b1720940e08738ac71e226" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a18b5c40272a00c93264523b272a815b" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b173e091c2fa92c5c79a17" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h4 class="wb-stl-pagetitle"><a href="">TYR Automation</a></h4></div></div></div><div id="a18b5c437eb2001d67788b53c7ffc40d" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b174c7423a7eaa494f6d98" class="wb_element wb-menu wb-prevent-layout-click wb-menu-mobile" data-plugin="Menu"><span class="btn btn-default btn-collapser"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></span><?php MenuElement::render((object) array(
	'type' => 'hmenu',
	'dir' => 'ltr',
	'items' => array(
		(object) array(
			'id' => 1,
			'href' => '{{base_url}}',
			'name' => 'Inicio',
			'class' => 'wb_this_page_menu_item active',
			'children' => array()
		),
		(object) array(
			'id' => 2,
			'href' => 'About-us/',
			'name' => 'Nosotros',
			'class' => '',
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
)); ?><div class="clearfix"></div></div></div></div></div></div></div></div><div id="wb_main_a188dda3a4f800b4294d8d1697194ede" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b10248e9c4a3ce669e02f5" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a19d8dc41fbd000f3e64ca03efaffee6" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a19d8dc41fb200aeff5f86cf53db3919" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h4 class="wb-stl-custom4"><span style="color:#ffffff;"><span style="background-color:transparent;">Integramos Sistemas de Control </span></span></h4>

<h4 class="wb-stl-custom4"><span style="color:#ffffff;"><span style="background-color:transparent;"> y Automatización industrial</span></span></h4>
</div></div></div><div id="a188dda381b1039f2b58e5d626eb78d6" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b105565d1e5bac4d00ae19" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"></div></div></div></div></div><div id="a188dda381b106f1bd91b79bdf3345d4" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-vertical"><div id="a188dda381b107363100a272c7ce3a78" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2" style="text-align: center;"><span style="background-color:#000000;"><span style="color:rgba(255,255,255,1);"><strong>Soluciones de Automatización para el Ciclo Integral del Agua</strong></span></span></h2>
</div><div id="a188dda381b10808bea0d34adae0d8bd" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h3 class="wb-stl-heading3" style="text-align: center;"><span class="wb-stl-highlight"><span style="color:#000000;">Diseñamos, fabricamos y certificamos tableros de control industrial, ofrecemos programación PLC/HMI y entregamos soluciones de automatización llave en mano para OEM y fabricantes.</span></span></h3></div><div id="a188dda381b109722964c0b6a62fa62e" class="wb_element" data-plugin="Button"><a class="wb_button" href="Contacts/"><span>Solicitar cotización</span></a></div></div></div><div id="a188dda381b10a18ae14acecfccab803" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b10b527d4facf5128f9766" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-vertical"><div id="a188dda381b10c3256d1519707d38fd5" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2" style="text-align: center;"><span style="color:#ffffff;">Galería de trabajos</span></h2></div><div id="a19c957d264800b5eac8fb90ff29ec3f" class="wb_element wb-prevent-layout-click wb_gallery" data-plugin="Gallery"><script type="text/javascript">
			$(function() {
				(function(GalleryLib) {
					var el = document.getElementById("a19c957d264800b5eac8fb90ff29ec3f");
					var lib = new GalleryLib({"id":"a19c957d264800b5eac8fb90ff29ec3f","height":598,"type":"thumbs","trackResize":true,"interval":10,"speed":400,"images":[{"thumb":"gallery_gen\/0bf1d8db975663ba75c80faec53389f3_647.5x518_fill.jpg","src":"gallery_gen\/4a91859bd0e7b995b23eb2fa0a851335_fit.jpg?ts=1777069699","width":1280,"height":1024,"title":"CAJAS A PRUEBA DE EXPLOSION","link":null,"description":"Cajas a prueba de explosión para entornos industriales peligrosos","address":{}},{"thumb":"gallery_gen\/8312c2cfd6e507fd47826c779e3bc298_669.33333333333x502_fill.jpg","src":"gallery_gen\/08348cb49eda406229ad6042852c7ad0_fit.jpg?ts=1777069699","width":1024,"height":768,"title":"CONTROL DOSIFICACION HIPOCLORITO","link":null,"description":"Sistema de control para dosificación de hipoclorito en tratamiento de agua","address":{}},{"thumb":"gallery_gen\/8a0170eb02e5b95ecd289590fa5c73c3_711x474_fill.png","src":"gallery_gen\/57ae4be8bcae50ef0d918d7a2ded6503_fit.png?ts=1777069700","width":1536,"height":1024,"title":"DOSIFICACION DE QUIMICOS","link":null,"description":"Panel de dosificación automatizada de químicos industriales","address":{}},{"thumb":"gallery_gen\/8cadee8449600045ed0e0e0dd40a873b_711.27784290739x474_fill.jpg","src":"gallery_gen\/0bc4325f49d7efd9cadf314f3c3f8e29_fit.jpg?ts=1777069700","width":1280,"height":853,"title":"CONTROL DE BOMBEO","link":null,"description":"Sistema de control de bombeo para redes hidráulicas industriales","address":{}},{"thumb":"gallery_gen\/efba82441063e8cfc74d281a5208dc6f_669.33333333333x502_fill.jpg","src":"gallery_gen\/81f4300f81496418d76085e1dcd4b8fd_fit.jpg?ts=1777069700","width":960,"height":720,"title":"TRATAMIENTO DE AGUAS RESIDUALES","link":null,"description":"Tablero de control para planta de tratamiento de aguas residuales","address":{}},{"thumb":"gallery_gen\/2ed895384b25372d6741551bdba6936b_fill.jpg","src":"gallery_gen\/9f5a15f503c044be1edd26ca87780233_fit.jpg?ts=1777069700","width":640,"height":480,"title":"CONTROL DE SEGURIDAD TALLER CAF","link":null,"description":"Sistema de control de seguridad para taller industrial CAF","address":{}}],"border":{"border":"5px none #FFFFFF"},"padding":0,"thumbWidth":290,"thumbHeight":290,"thumbAlign":"center","thumbPadding":6,"thumbAnim":"","thumbShadow":"","imageCover":true,"disablePopup":false,"controlsArrow":"chevron","controlsArrowSize":14,"controlsArrowStyle":{"normal":{"color":"#FFFFFF","shadow":{"angle":135,"distance":0,"size":0,"blur":1,"color":"#000000","forText":true,"css":{"text-shadow":"0px 0px 1px #000000"}}},"hover":{"color":"#DDDDDD","shadow":{"angle":135,"distance":0,"size":0,"blur":1,"color":"#222222","forText":true,"css":{"text-shadow":"0px 0px 1px #222222"}}},"active":{"color":"#FFFFFF","shadow":{"angle":135,"distance":0,"size":0,"blur":1,"color":"#000000","forText":true,"css":{"text-shadow":"0px 0px 1px #000000"}}}},"slideOpacity":100,"showPictureCaption":"always","captionIncludeDescription":true,"captionPosition":"center bottom","mapTypeId":"","markerIconTypeId":"","zoom":16,"mapCenter":"","key":"AIzaSy...6SEw","theme":"default","color":"#eeeeee","showSatellite":true,"showZoom":true,"showStreetView":true,"showFullscreen":true,"allowDragging":true,"showRoads":true,"showLandmarks":true,"showLabels":true,"locale":"en_US","pauseOnHover":false});
					lib.appendTo(el);
				})(window.wbmodGalleryLib);
			});
		</script></div></div></div></div></div><div id="a188dda381b10e784efd9904d777dd33" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-vertical"><div id="a188dda381b10fd520a17998511b282e" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2" style="text-align: center;"><span style="color:rgba(20,20,20,1);">Ofrecemos</span></h2></div><div id="a188dda381b11048e5909e9e8275b0f3" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b11189bec1b75a00bd58a1" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b1121e8a798aaf531946c8" class="wb_element wb_element_shape" data-plugin="Shape"><div class="wb_shp"></div></div><div id="a188dda381b11308e198448f08a8a953" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h3 class="wb-stl-heading3"><strong>Diseño y fabricación de tableros PLC</strong></h3></div><div id="a188dda381b1147ec25a806914dd0cc7" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal"><span style="color:rgba(54,54,54,1);">Tableros de control diseñados a la medida y certificados UL 508A. Cableado limpio, documentación clara y desempeño confiable.</span></p></div></div></div><div id="a188dda381b1157d78ec0bd7f01c50fe" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b116e9a315b7f6e946951e" class="wb_element wb_element_shape" data-plugin="Shape"><div class="wb_shp"></div></div><div id="a188dda381b117bfec21c0b80f5a2b29" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h3 class="wb-stl-heading3"><strong>Integración HMI/SCADA</strong></h3></div><div id="a188dda381b118f02e85e56b4fef42d6" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal"><span style="color:rgba(54,54,54,1);">Interfaces intuitivas, recolección de datos y alarmas integradas con sus PLC y la red de planta.</span></p></div></div></div><div id="a188dda381b119fcdaf3ceb69bc88cc7" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b11a753c889d40a2c02e53" class="wb_element wb_element_shape" data-plugin="Shape"><div class="wb_shp"></div></div><div id="a188dda381b11ba6759cd525b0491e7b" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h3 class="wb-stl-heading3"><strong>Servicio en campo y puesta en marcha</strong></h3></div><div id="a188dda381b11c964ac61eb2dc1b4ad6" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal"><span style="color:rgba(54,54,54,1);">Soporte de instalación en sitio, verificación de E/S, arranque y capacitación para poner su línea a operar de forma rápida y segura.</span></p></div></div></div></div></div></div></div><div id="a188dda381b11d56d724b23047cced13" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b11e3c24c0586fc602dba5" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b11fd2ffdafa0a272c3218" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b1201e584145d262b68a95" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2" style="text-align: center;"><span style="color:rgba(235,235,235,1);">Acerca de TYR Automation</span></h2></div><div id="a188dda381b121233382c311b7074f36" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-normal" style="text-align: center;"><span class="wb-stl-special"><span style="color:rgba(219,219,219,1);">Somos un socio en control y automatización que entrega soluciones seguras, confiables y mantenibles: desde el concepto y los planos hasta tableros certificados, programación y arranque.</span></span></p></div></div></div><div id="a19c97dad1720011cc4ff6c855cd81b5" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"></div></div></div></div></div></div><div id="a188dda381b123fc53578b1a89adcb9a" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-vertical"><div id="a188dda381b124b5c35f9fedce1dbfd1" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><h2 class="wb-stl-heading2" style="text-align: center;">Por qué elegirnos</h2></div><div id="a188dda381b125de3731c61f0a82facc" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p style="text-align: center;" class="wb-stl-normal"><span class="wb-stl-highlight"><span style="color:rgba(54,54,54,1);">Taller certificado. Equipo con experiencia en PLC/HMI. Comunicación clara. Entregas a tiempo. Tableros diseñados para mantenimiento y expansión futura.</span></span></p></div></div></div></div></div><div id="wb_footer_a188dda3a4f800b4294d8d1697194ede" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b188c7c8b21d1416f3d2ae" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b1895cb519d15e5ccc64b2" class="wb_element wb-layout-element" data-plugin="LayoutElement"><div class="wb_content wb-layout-vertical"><div id="a188dda381b18b9cb8c6b8782d50de6f" class="wb_element wb-anim-entry wb-anim wb-anim-fade-in-none wb-layout-element" data-plugin="LayoutElement" data-wb-anim-entry-time="0.6" data-wb-anim-entry-delay="0"><div class="wb_content wb-layout-horizontal"><div id="a188dda381b18ced4fff28700c7474be" class="wb_element wb_text_element" data-plugin="TextArea" style=" line-height: normal;"><p class="wb-stl-footer" style="text-align: center;"><strong>Dirección:</strong></p><p class="wb-stl-normal">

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
			</script></div></div></div>
<div class="wb_pswp" tabindex="-1" role="dialog" aria-hidden="true">
</div>
</div>{{hr_out}}</body>
</html>
