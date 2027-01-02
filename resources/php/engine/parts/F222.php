<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F222 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
namespace\f175(($l1 + 392) & 0xFFFFFFFF, $l0, 1248560);
$l0 = (namespace\__loadI328U($l1 + 392));
if ((($l0 !== 5))) { goto B13; }
namespace\f175(($l1 + 336) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1247192);
$t2 = namespace\__loadI328U($l1 + 344);
$l0 = (namespace\__loadI328U($l1 + 336));
$l2 = (($l0 === 1)) ? $t2 : 2;
$l2 = ((int)((($l2 & 255) === 2))) | $l2;
if ((($l0 < 2))) { goto B24; }
namespace\f171(($l1 + 336) & 0xFFFFFFFF);
B24:
if (((($l2 & 1) === 0))) { goto B12; }
namespace\f175(($l1 + 280) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1246424);
namespace\f175(($l1 + 224) & 0xFFFFFFFF, ($l1 + 280) & 0xFFFFFFFF, 1246784);
if ((((namespace\__loadI328U($l1 + 280)) < 2))) { goto B33; }
namespace\f171(($l1 + 280) & 0xFFFFFFFF);
B33:
$l3 = (namespace\f188(($l1 + 224) & 0xFFFFFFFF, 18.0));
if ((((namespace\__loadI328U($l1 + 224)) < 2))) { goto B41; }
namespace\f171(($l1 + 224) & 0xFFFFFFFF);
B41:
namespace\f175(($l1 + 168) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1217592);
namespace\f182(($l1 + 8) & 0xFFFFFFFF, ($l1 + 168) & 0xFFFFFFFF, 1098293, 0, 0, 0);
$l4 = (namespace\__loadI64($l1 + 24));
namespace\__storeI64($l1 + 160, $l4);
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 152, $l5);
namespace\__storeI64($l1 + 144, (namespace\__loadI64($l1 + 8)));
if ((((namespace\__loadI328U($l1 + 168)) < 2))) { goto B57; }
namespace\f171(($l1 + 168) & 0xFFFFFFFF);
B57:
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((($l4 < 1))) { goto B64; }
namespace\f64(($l1 + 144) & 0xFFFFFFFF);
B64:
$l3 = $l3 + (12.0);
if ((($l5 === 0))) { goto B11; }
namespace\f175(($l1 + 88) & 0xFFFFFFFF, ($l1 + 392) & 0xFFFFFFFF, 1217856);
namespace\f171(($l1 + 392) & 0xFFFFFFFF);
namespace\f175(($l1 + 32) & 0xFFFFFFFF, ($l1 + 88) & 0xFFFFFFFF, 1246784);
if ((((namespace\__loadI328U($l1 + 88)) < 2))) { goto B75; }
namespace\f171(($l1 + 88) & 0xFFFFFFFF);
B75:
$l6 = (namespace\f188(($l1 + 32) & 0xFFFFFFFF, 12.0));
if ((((namespace\__loadI328U($l1 + 32)) < 2))) { goto B83; }
namespace\f171(($l1 + 32) & 0xFFFFFFFF);
B83:
$l3 = $l3 + ($l6 + (6.0));
goto B10;
B13:
$l3 = 0.0;
if ((($l0 < 2))) { goto B10; }
B12:
namespace\f171(($l1 + 392) & 0xFFFFFFFF);
$l3 = 0.0;
goto B10;
B11:
namespace\f171(($l1 + 392) & 0xFFFFFFFF);
B10:
$__bloodpdfEngineG0 = ($l1 + 448) & 0xFFFFFFFF;
return $l3;
}
}
