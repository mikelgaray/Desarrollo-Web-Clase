<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<pre>";
echo "DEBUG: Datos recibidos (POST):\n";
print_r($_POST);
echo "</pre>";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["dni"]) && !empty($_POST["dni"])) {
        $dni = $_POST["dni"];
        echo "<p>DEBUG: DNI a eliminar: '$dni'</p>";

        $dni_variable = escapeshellarg($dni);

        
        $xquery_script = "../XQuery/delete user.xq"; 
        $xml_input_file = '../../3EvalChallenge/public_html/XML Challenge.xml'; /
        $xml_output_file = '../../3EvalChallenge/public_html/XML Challenge.xml'; 
        

         
        if (!file_exists($xquery_script)) {
            die("<p style='color: red;'>Error Crítico: No se encuentra el script XQuery en '$xquery_script'.</p>");
        }
        if (!file_exists($xml_input_file)) {
            die("<p style='color: red;'>Error Crítico: No se encuentra el archivo XML en '$xml_input_file'.</p>");
        }
         if (!is_writable(dirname($xml_output_file)) || (file_exists($xml_output_file) && !is_writable($xml_output_file))) {
             die("<p style='color: red;'>Error Crítico: No hay permisos de escritura para el archivo XML o su directorio ('$xml_output_file'). Verifica los permisos.</p>");
         }

        
        $command = "basex -i " . escapeshellarg($xml_input_file) . " -o " . escapeshellarg($xml_output_file) . " -b dni=$dni_variable " . escapeshellarg($xquery_script);

        echo "<p>DEBUG: Comando a ejecutar:</p>";
        echo "<pre>" . htmlspecialchars($command) . "</pre>";

       
        $output = shell_exec($command . " 2>&1"); 

        echo "<p>DEBUG: Salida de shell_exec:</p>";
        echo "<pre>" . htmlspecialchars($output ?? 'Sin salida') . "</pre>";

        
         if ($output === null || preg_match("/(error|failed|exception)/i", $output)) {
             echo "<p style='color: red;'>¡Error Potencial! Revisa la salida de BaseX y verifica si el XML fue actualizado.</p>";
         } else {
            echo "<p style='color: green;'>Comando BaseX ejecutado. Verifica si el usuario con DNI <strong>$dni</strong> fue eliminado del archivo XML.</p>";
        
        }

    } else {
        echo "<p style='color: orange;'>DNI no recibido o vacío.</p>";
    }
} else {
    echo "<p style='color: red;'> Método inválido. Solo se acepta POST.</p>";
}
?>
<br><a href="../reto gimnasio/Eliminarcliente.html">Volver</a>