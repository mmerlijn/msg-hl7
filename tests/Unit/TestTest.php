<?php

use mmerlijn\msgHl7\Hl7;


it('test me', function () {
    $hl7="
";
    $hl7O = new \mmerlijn\msgHl7\Hl7($hl7);
    $msgRepo = $hl7O->getMsg();
    //dd($msgRepo->patient->name->own_lastname);
    $string = $msgRepo->patient->name->own_lastname; // Bevat U+0130


    dd( $hl7O->setMsg($msgRepo)->write()); //


})->skip();
