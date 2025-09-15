<!doctype hmtl>

<html>

<head>
	<title>
		LMS: Clients 
	</title>
	<link rel="stylesheet" type="text/css" href="gimnasio.css">
	<style>
	

		
	</style>
</head>

<body id=body1 style="background-color:0d0b0b">
	
		<header>
			<div class="menuElemento"><a href="gimnasio.html"><img src="HOME.png" height="20px"></a></div>				
		</header>
		
		<div class="contenedorCabecera">
			<img src="cabecera2.jpg" div class="imagenCabecera">
			<div class="contenidoCabecera">LOS MAS SANOS</br>(LMS)</div>  			
		</div>
		
		<h1 id="mostrar">Datos De Los Clientes</h1>
		
		<form action="../php/transformacion.php" id="formularioInscripcion">
			<fieldset>
					<legend>DATOS PERSONALES</legend><br/>
					 <div class="contenedorDatos">
        
						<div class="contenedorCampos">
							<?php include('transformacion.php'); ?>
						</div>
						<div class="contenedorGif">
							<img src="oferta.gif" height="400">
						</div>
					</div>
				</fieldset> <br/><br/>
			
				



		</form><br/><br/>
		
		<footer>
		<div class="elementoFooter"><a href="Ejercicio CSS 03.html">Contacto</a></div>
		<div class="elementoFooter"><a href="Ejercicio CSS 03.html">Avisos legales</a></div>
		<div class="elementoFooter"><a href="Ejercicio CSS 03.html">FAQ</a></div>
		<div class="elementoFooter">
		<a href="https://www.instagram.com/" target="_blank"><img src="instagram.png" height="20px"></a>
		<a href="https://es-es.facebook.com/" target="_blank"><img src="facebook.png"height="20px"></a>
		<a href="https://x.com/i/flow/login" target="_blank"><img src="twitter.png"height="20px"></a>
		</div>
		</footer>
		
</body>



</html>