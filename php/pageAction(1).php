<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'nuevoId.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

    
    $name = $_POST['nombre'] ?? 'No proporcionado';
    $uname = $_POST['username'] ?? 'No proporcionado';
    $dni = $_POST['dni'] ?? 'No proporcionado';
    $fee = $_POST['Fee'] ?? 'No proporcionado'; 
    $gmail = $_POST['email'] ?? 'No proporcionado';
    $date = $_POST['date'] ?? 'No proporcionado';

    
    $genero_radio = $_POST['genero'] ?? '';
    $sexType = 'Other'; 
    if ($genero_radio === 'Men') { 
        $sexType = 'Men';
    } elseif ($genero_radio === 'Women') { 
        $sexType = 'Women';
    }

    
    $activity = '';
    if (isset($_POST['pilates']) && $_POST['pilates'] == 'on') $activity = 'Pilates';
    if (isset($_POST['zumba']) && $_POST['zumba'] == 'on') $activity = 'Zumba';
    if (isset($_POST['spinning']) && $_POST['spinning'] == 'on') $activity = 'Gap'; 

    $id = generarCodigo();

    $doc = new DOMDocument();
    $doc->formatOutput = true; 
    $doc->preserveWhiteSpace = false; 

    
    $xml_file = '../../3EvalChallenge/public_html/XML Challenge.xml';
    

    if (!file_exists($xml_file)) {
         die("<p style='color: red;'>Error Crítico: No se encuentra el archivo XML en '$xml_file'.</p>");
    }
     if (!is_writable($xml_file)) {
        die("<p style='color: red;'>Error Crítico: No hay permisos de escritura para el archivo XML '$xml_file'.</p>");
    }

    $doc->load($xml_file);


    $user = $doc->createElement('user');
    $user->setAttribute('id', $id);

    
    $nameNode = $doc->createElement('name', $name); 
    $user->appendChild($nameNode);

    $usernameNode = $doc->createElement('username', $uname); 
    $user->appendChild($usernameNode);

    $client = $doc->createElement('client');
    $feeNode = $doc->createElement('fee', $fee);
    $activityNode = $doc->createElement('Activity', $activity);
    $client->appendChild($feeNode);
    $client->appendChild($activityNode);
    $user->appendChild($client);

    $date_of_birth = $doc->createElement('date_of_birth', $date);
    $user->appendChild($date_of_birth);

    $sexNode = $doc->createElement('sex', $sexType); 
    $user->appendChild($sexNode);

    $emailNode = $doc->createElement('gmail', $gmail); 
    $user->appendChild($emailNode);

    $dniNode = $doc->createElement('dni', $dni);
    $user->appendChild($dniNode);

    
    $users = $doc->getElementsByTagName('users')->item(0);
    if ($users) {
        $users->appendChild($user);

        
        if ($doc->save($xml_file)) {
            echo "<p style='color: green;'>Usuario registrado correctamente con ID: $id</p>";
            
             echo '<script>alert("Usuario registrado con éxito!"); window.location.href = "../reto gimnasio/RETO HTML FORMULARIO.html";</script>';
             exit;
        } else {
            echo "<p style='color: red;'>Error: No se pudo guardar el archivo XML.</p>";
        }
    } else {
         echo "<p style='color: red;'>Error: No se encontró el nodo <users> en el XML.</p>";
    }


} else {
     echo "<p style='color: red;'>Método no permitido. Usa POST.</p>";
}
?>
<br><a href="../reto gimnasio/RETO HTML FORMULARIO.html">Volver al formulario</a>