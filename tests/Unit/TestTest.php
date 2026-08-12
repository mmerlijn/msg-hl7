<?php

use mmerlijn\msgHl7\Hl7;


it('test me', function () {
    $hl7="MSH|^~\&|ZorgDomein||OrderModule||20260730112635+0200||ORM^O01^ORM_O01|d087c29ae8de4728b47b|P|2.4|||||NLD|8859/1
PID|1||550121304^^^NLMINBIZA^NNNLD~ZD205962926^^^ZorgDomein^VN||U+0130mece&&U+0130mece^M^^^^^L||19660313|M|||Commandeursstraat 41&Commandeursstraat&41^^Zaandam^^1505CV^NL^M||0686483294^ORN^CP~^NET^Internet^mimece2021@gmail.com||||||||||||||||||Y|NNNLD
PV1|1|O|||||||||||||||||||||||||||||||||||||||||||||||||V
PV2|||BEEEDG021^Rust-ECG^99zda
IN1|1|^null|0101^^^VEKTIS^UZOVI|Univé Zorg||||||||||||||||||||||||||||||||8111757400
ORC|NW|ZD205962926||ZD205962926|||^^^^^R||20260730112527+0200|01029051^Ciftci^R^^^^^^VEKTIS||01105410^Odabas^A^^^^^^VEKTIS|^^^Huisartsenpraktijk ZaRaMe&01011216^^^^^Zaandam||||01011216^Huisartsenpraktijk ZaRaMe^VEKTIS||||Huisartsenpraktijk ZaRaMe^^01011216^^^VEKTIS
OBR|1|ZD205962926||ECGINSP^Inspannings-ECG ^99zdl|||||||O|||||01105410^Odabas^A^^^^^^VEKTIS
OBX|1|CE|VRAAGST^Indicatie^99zdl||VERCOR^verdenking coronair lijden^99zda||||||F
OBX|2|CE|^Medicatie||GEEN^Geen^99zda||||||F
OBX|3|ST|RELVOOR^Relevante voorgeschiedenis^99zdl||chronische hepatitis B||||||F
ORC|NW|ZD205962926||ZD205962926|||^^^^^R||20260730112527+0200|01029051^Ciftci^R^^^^^^VEKTIS||01105410^Odabas^A^^^^^^VEKTIS|^^^Huisartsenpraktijk ZaRaMe&01011216^^^^^Zaandam||||01011216^Huisartsenpraktijk ZaRaMe^VEKTIS||||Huisartsenpraktijk ZaRaMe^^01011216^^^VEKTIS
OBR|2|ZD205962926||ECG^Rust-ECG ^99zdl|||||||O|||||01105410^Odabas^A^^^^^^VEKTIS
OBX|1|ST|HBLOEDDR^Huidige bloeddruk^99zdl||120/80||||||F
OBX|2|ST|ANAM^Anamnese kort^99zdl||RCiftci: Is de laatste tijd vermoeid merkt dat hij na het werk snel wilt gaan liggen. Ook bij inspannign snel vermoeid. laatste met zwemmen een lichte beklemmend gevoel op de brost gehad. Bij rustig lopen geen POB klachten, bij snel lopen wel vermoeid maar ook geen POB. \.br\Familair belast, zus op 55 CABG gehad, veel familie leden met vaatproblemen (30-07-2026)||||||F
OBX|3|CE|^Redenen||PIJNSUSP^Pijn suspect voor coronairlijden^99zda||||||F
OBX|4|ST|RMEDI^Relevante medicatie/voorgeschiedenis^99zdl||chronische hepatitis B||||||F
ORC|NW|ZD205962926||ZD205962926|||^^^^^R||20260730112527+0200|01029051^Ciftci^R^^^^^^VEKTIS||01105410^Odabas^A^^^^^^VEKTIS|^^^Huisartsenpraktijk ZaRaMe&01011216^^^^^Zaandam||||01011216^Huisartsenpraktijk ZaRaMe^VEKTIS||||Huisartsenpraktijk ZaRaMe^^01011216^^^VEKTIS
OBR|3|ZD205962926||TIJD^TIJD^99zdl|||||||O|||||01105410^Odabas^A^^^^^^VEKTIS
";
    $hl7O = new \mmerlijn\msgHl7\Hl7($hl7);
    $msgRepo = $hl7O->getMsg();
    //dd($msgRepo->patient->name->own_lastname);
    $string = $msgRepo->patient->name->own_lastname; // Bevat U+0130
    // 1. Vervang eerst de tekstcode door het echte Unicode-karakter
    $unicode_tekst = preg_replace_callback('/U\+([0-9A-Fa-f]{4})/', function ($matches) {
        return mb_chr(hexdec($matches[1]), 'UTF-8');
    }, $string);

    // 2. Maak het karakter plat (İ wordt I)
    $normalized = normalizer_normalize($unicode_tekst, Normalizer::FORM_D);
    $leesbaar = preg_replace('/[\x{0300}-\x{036f}]/u', '', $normalized);

    dd( $leesbaar); //


});
