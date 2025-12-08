<?php
/*#######################################################################
#............INFORMACAO.SOBRE.O.DESENVOLVIMENTO.E.A.CRIACAO.............#
#########################################################################
#.............................. Analista:....Juliano Muniz..............#
#.................................E-mail:....juliano@muniz.ca...........#
#.......................................................................#
#.."BEM-AVENTURADO aquele que teme ao Senhor e anda nos seus caminhos...#
#..Pois comeras do trabalho das tuas maos; feliz seras, e te ira bem."..#
#...........................................* Salmo 128:1-2.............#
#######################################################################*/

if (file_exists("include/config.php")){
	include("include/config.php");
	$sql = "SELECT atualizacao FROM produtos_bka ORDER BY atualizacao DESC LIMIT 0,1";
	$res = mysql_query($sql);
	$val = mysql_fetch_array($res);
	$lastUpdateBKA = "BKA (".dthifen2dtbarra($val['atualizacao'])." - ".substr($val['atualizacao'],11,5).")";
	$sql = "SELECT atualizacao FROM produtos_bdk ORDER BY atualizacao DESC LIMIT 0,1";
	$res = mysql_query($sql);
	$val = mysql_fetch_array($res);
	$lastUpdateBDK = "BDK (".dthifen2dtbarra($val['atualizacao'])." - ".substr($val['atualizacao'],11,5).")";
	$sql = "SELECT atualizacao FROM produtos_lkb ORDER BY atualizacao DESC LIMIT 0,1";
	$res = mysql_query($sql);
	$val = mysql_fetch_array($res);
	$lastUpdateLKB = "LKB (".dthifen2dtbarra($val['atualizacao'])." - ".substr($val['atualizacao'],11,5).")";
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Buskasher</title>
	<link rel="stylesheet" href="public/css/themes/default/jquery.mobile-1.4.3.min.css">
	<link rel="stylesheet" href="public/css/themes/default/theme-classic.css">
	<link rel="shortcut icon" href="public/images/favicon.ico">
	<script src="public/js/jquery.js"></script>
	<script src="public/js/jquery.mobile-1.4.3.min.js"></script>
	<script>
		$( document ).on( "pagecreate", function() {
			var themeClass = "c";
			$( "#page" ).removeClass( "ui-page-theme-a ui-page-theme-b ui-page-theme-c ui-page-theme-d ui-page-theme-e" ).addClass( "ui-page-theme-" + themeClass );
			$( "#ui-body-test" ).removeClass( "ui-body-a ui-body-b ui-body-c ui-body-d ui-body-e" ).addClass( "ui-body-" + themeClass );
			$( "#ui-bar-test, #ui-bar-form" ).removeClass( "ui-bar-a ui-bar-b ui-bar-c ui-bar-d ui-bar-e" ).addClass( "ui-bar-" + themeClass );
			$( ".ui-collapsible-content" ).removeClass( "ui-body-a ui-body-b ui-body-c ui-body-d ui-body-e" ).addClass( "ui-body-" + themeClass );
			$( ".theme" ).text( themeClass );
			$.mobile.loader.prototype.options.theme = "b";
			$.mobile.loader.prototype.options.text = "loading...";
			$.mobile.loader.prototype.options.textVisible = true;
		});
	</script>
	<style>
		.noshadow * {
			-webkit-box-shadow: none !important;
			-moz-box-shadow: none !important;
			box-shadow: none !important;
		}
	</style>
	<style id="custom-icon">
        .ui-icon-bdk:after {
			background-image: url("public/images/bdk.png");
			background-position: 3px 3px;
			background-size: 70%;
			background-color: #007A00 !important;
		}
        .ui-icon-lkb:after {
			background-image: url("public/images/lkb.png");
			background-position: 3px 3px;
			background-size: 70%;
			background-color: #FCD800 !important;
		}
        .ui-icon-bka:after {
			background-image: url("public/images/bka.png");
			background-position: 3px 3px;
			background-size: 70%;
			background-color: black !important;
		}
		.ui-li-desc {
			white-space: normal !important;
		}
    </style>
	<script>
  		(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  		(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  		m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  		})(window,document,'script','//www.google-analytics.com/analytics.js','ga');
  		ga('create', 'UA-2446224-4', 'auto');
  		ga('send', 'pageview');
	</script>
</head>
<body>
<div data-role="page" id="page">
	<div data-role="popup" id="popupLength" data-arrow="true"><p>Preencher com 3 letras no mínimo.</p></div>
	<div data-role="popup" id="popupError" data-arrow="true"><p>Ocorreu um erro, por favor tente novamente.</p></div>

	<div data-role="header" data-position="fixed" data-theme="b" style="overflow:hidden;" data-tap-toggle="false">
		<!--h1>Buskasher</h1//-->
		<center><img src="public/images/buskasher.png" border="0" /></center>
		<a href="mailto:info@koshermap.com.br" target="_blank" class="ui-btn-right ui-nodisc-icon ui-btn ui-shadow ui-corner-all ui-icon-mail ui-btn-icon-notext ui-btn-b ui-btn-inline">E-mail</a>
		<div class="ui-bar ui-bar-b" id="divOptions">
			<form action="#" id="frmFind" name="frmFind">
			
				<!--fieldset data-role="controlgroup" data-type="horizontal" data-mini="true" data-theme="c">
					<input type="radio" name="kosherlist" id="radio-all" value="all" checked="checked">
					<label for="radio-all">todas</label>
					<input type="radio" name="kosherlist" id="radio-bka" value="bka">
					<label for="radio-bka">BKA</label>
					<input type="radio" name="kosherlist" id="radio-bdk" value="bdk">
					<label for="radio-bdk" data-icon="arrow-r">BDK (verde)</label>
					<input type="radio" name="kosherlist" id="radio-lkb" value="lkb">
					<label for="radio-lkb">LKB (amarela)</label>
				</fieldset/-->
				
				<fieldset data-role="controlgroup" data-type="horizontal" data-theme="c">
					<input type="checkbox" name="check-bka" id="check-bka" checked>
					<label for="check-bka">BKA</label>
					<input type="checkbox" name="check-bdk" id="check-bdk" checked>
					<label for="check-bdk">BDK</label>
					<input type="checkbox" name="check-lkb" id="check-lkb" checked>
					<label for="check-lkb">LKB</label>
					<input type="checkbox" name="check-mekor" id="check-mekor" disabled>
					<label for="check-mekor">Mekor</label>
					<input type="checkbox" name="check-vaad" id="check-vaad" disabled>
					<label for="check-vaad">Vaad</label>
				</fieldset>
	
				<table style='width:100%'><tr>
					<td>
						<input type="search" name="product" id="product" value="" placeholder="Produto, marca, categoria..." data-clear-btn="true" data-theme="d" maxlength="75">
					</td>
					<td style='font-size:80%; width:4em;'>
						<a href="#" class="ui-btn ui-mini ui-btn-c" id="btnOK">OK</a>
					</td>
				</tr></table>
				
			</form>
		</div>
	</div><!-- /header -->

	<!--p align="center"><b>Atenção:</b> o sistema do BDK e LKB estão sendo atualizados e estarão novamente disponíveis em breve.</p//-->
	
	<div class="ui-content" role="main">
		<fieldset data-role="controlgroup" data-theme="c" id="dataCategories"></fieldset>
		<ul data-role="listview" data-inset="true" id="dataProducts" data-divider-theme="d" data-count-theme="c">
		</ul>
	</div><!-- /content -->

	<div data-role="footer" data-position="fixed" data-theme="a" data-tap-toggle="false" id="divRodape">
		<div class=" ui-bar-d" align="center">
			<font size=1>Last updated: <?echo $lastUpdateBKA;?> - <?echo $lastUpdateBDK;?> - <?echo $lastUpdateLKB;?>
			- לעילוי נשמת – כ' טבת - ר' פנחס אליהו בן ר' יעקב הלוי ז"ל</font>
		</div>
		<div align="center">
			<font size=1><a href="http://www.muniz.ca" target="_blank">Juliano Muniz</a> | 
			© 2007-2015, <a href="http://koshermap.com.br/" target="_blank">Koshermap Brasil</a>. All rights reserved.</font>
		</div>
	</div>

</div><!-- /page -->
<script src="public/js/pesquisa.js"></script>
</body>
</html>
