<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


$xml_file = '../../3EvalChallenge/public_html/XML Challenge.xml';
$xsl_file = 'lista_gimnasio.xsl'; 


if (!file_exists($xml_file)) {
    die("<p style='color: red;'>Error Crítico: No se encuentra el archivo XML en '$xml_file'.</p>");
}
if (!file_exists($xsl_file)) {
    die("<p style='color: red;'>Error Crítico: No se encuentra el archivo XSL en '$xsl_file'. Necesitas crearlo.</p>");
}


$xml = new DOMDocument;
$xml->load($xml_file);

$xsl = new DOMDocument;
$xsl->load($xsl_file);

$proc = new XSLTProcessor;
$proc->importStyleSheet($xsl);


echo $proc->transformToXML($xml);

?>