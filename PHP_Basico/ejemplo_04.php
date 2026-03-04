<?php
$variable = "contenido";

// Las comillas dobles permiten traducir variables y caracteres especiales
echo nl2br("El valor de la variable es $variable. \n El salto de línea se aplica al usar nl2br () - (n)");
echo nl2br("El <strong>código HTML</strong> se aplica\n");
echo nl2br("Podemos escribir caracteres como ' y \ \n");

// Las comillas simples no permiten la traducción, salvo en casos muy concretos
echo nl2br('El valor de la variable es $variable. \n El salto de línea no se aplica. \n');
echo nl2br('El <strong>código HTML</strong> sí que se aplica\n');
echo "<br/>";
echo nl2br('Podemos escribir una comilla simple (\') o una barra invertida (\\)');
echo nl2br('escapando con el carácter |');
echo "<br/>";
echo "<br/>";

$variable = "contenido";

// Con heredoc
$texto = <<<EOD
<strong>Heredoc</strong>: el identificador va sin comillas o entre comillas dobles<br/>
El contenido de la variable "variable" es $variable <br/>
Se usa para textos largos que deben analizarse y sustituirse <br/>
EOD;

echo $texto;
echo "<br/>";

// Con nowdoc
$texto = <<< 'EOD'
<strong>Nowdoc</strong>: el identificador va entre comillas simples <br/>
El contenido de la variable "variable" es $variable <br/>
Se usa para textos largos literales, sin análisis ni sustituciones <br/>
EOD;
echo $texto;
?>