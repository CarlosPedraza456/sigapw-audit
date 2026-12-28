<?php  
/*
require_once(dirname(__FILE__)  . '/lib/Doctrine.php');   
spl_autoload_register(array('Doctrine',  'autoload'));   
$conn  =  Doctrine_Manager::connection('mysql://root:password@localhost/ontuts_doctrine',  'doctrine');   
Doctrine_Core::generateModelsFromDb('models',  array('doctrine'), array('generateTableClasses' => true));  
*/
// Require Doctrine.php
require_once(realpath(dirname(__FILE__) . '/../..') . DIRECTORY_SEPARATOR . 'database/doctrine/Doctrine.php');

// Set the autoloader
spl_autoload_register(array('Doctrine', 'autoload'));

// Load the Doctrine connection
Doctrine_Manager::connection($db['default']['dsn'], $db['default']['database']);

Doctrine::generateModelsFromDb(realpath(dirname(__FILE__) . '/..') . DIRECTORY_SEPARATOR . 'temp_modelos', array('sivesst'), array('generateTableClasses' => true));
?>
