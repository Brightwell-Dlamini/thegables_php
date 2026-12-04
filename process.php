<?php
/** FORM ELEMENT CONFIGURATION **/


$recaptcha = new Quform_Element('g-recaptcha-response', 'reCAPTCHA');
$recaptcha->addValidator('required');
$recaptcha->addValidator('recaptcha', array('secretKey' => '6LesBUIqAAAAACJaSh-ceqPKTF-9PYl9XebWNluw'));
$recaptcha->setIsHidden(true);
$form->addElement($recaptcha);

/** END FORM ELEMENT CONFIGURATION **/



?>