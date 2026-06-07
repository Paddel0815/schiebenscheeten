<?php
$xml = '<form><field name="test_media" type="media" directory="schiebenscheeten/portraits" /></form>';
$testForm = new \Joomla\CMS\Form\Form('test');
$testForm->load($xml);
echo $testForm->getInput('test_media', null, '');
?>