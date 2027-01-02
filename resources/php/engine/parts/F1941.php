<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1941 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1917::run(($l3 + 240) & 0xFFFFFFFF, $l1, $l2, 1231032);
if ((((namespace\__loadI328U($l3 + 240)) === 0))) { goto B13; }
$l4 = (namespace\__loadI64($l3 + 264));
namespace\__storeI64($l3 + 232, $l4);
namespace\__storeI64($l3 + 224, (namespace\__loadI64($l3 + 256)));
namespace\__storeI64($l3 + 216, (namespace\__loadI64($l3 + 248)));
namespace\__storeI64($l3 + 79, $l4);
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 225)));
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 217)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 209)));
goto B12;
B13:
F1917::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1230000);
$l2 = (namespace\__loadI328U($l3 + 208));
namespace\__storeI64($l3 + 79, (namespace\__loadI64($l3 + 232)));
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 225)));
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l3 + 217)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 209)));
if ((($l2 === 0))) { goto B11; }
B12:
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 79)));
namespace\__storeI64($l3 + 192, (namespace\__loadI64($l3 + 71)));
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 63)));
namespace\f65(($l3 + 32) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 48));
$l5 = (namespace\__loadI64($l3 + 40));
$l1 = (namespace\__loadI32($l3 + 36));
$l2 = (namespace\__loadI32($l3 + 32));
if ((((namespace\__loadI64($l3 + 200)) >= 1))) { goto B10; }
goto B9;
B11:
namespace\__storeI328($l0, 0);
goto B8;
B10:
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B9:
namespace\__storeI64($l3 + 176, $l4);
namespace\__storeI64($l3 + 168, $l5);
namespace\__storeI32($l3 + 164, $l1);
namespace\__storeI32($l3 + 160, $l2);
if (((((namespace\f66(($l3 + 160) & 0xFFFFFFFF, 1241304)) & 1) === 0))) { goto B79; }
$l6 = (($l4 >> 56) & 255);
$l1 = (int)(($l4 < -6917529027641081856));
if ((!namespace\__ltu64(1, (($l1) ? ($l6 & 30) : $l5)))) { goto B78; }
namespace\__storeI32($l3 + 116, 0);
namespace\__storeI64($l3 + 128, (($l4 === 0)) ? 0 : -5764607523034234880);
$l4 = ($l1) ? ($l6 & 31) : $l5;
namespace\__storeI64($l3 + 120, $l4);
namespace\__storeI32($l3 + 112, ($l1) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
namespace\f574(($l3 + 8) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 1, $l4, 0, 97456899);
$l5 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 136, $l5);
$l4 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 152, $l4);
$l6 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 144, $l6);
namespace\__storeI64($l3 + 104, $l4);
namespace\__storeI64($l3 + 88, $l5);
namespace\__storeI64($l3 + 96, $l6);
if ((($l4 > 0))) { goto B106; }
if ((($l4 !== -5764607523034234880))) { goto B105; }
B106:
namespace\f115(($l3 + 88) & 0xFFFFFFFF);
B105:
if ((($l4 < 1))) { goto B114; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
B114:
if ((((namespace\__loadI64($l3 + 176)) < 1))) { goto B119; }
namespace\f64(($l3 + 160) & 0xFFFFFFFF);
B119:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 88)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 96)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 104)));
goto B8;
B79:
if ((($l4 < 1))) { goto B76; }
goto B77;
B78:
if ((($l4 < 1))) { goto B76; }
B77:
namespace\f64(($l3 + 160) & 0xFFFFFFFF);
B76:
namespace\__storeI328($l0, 0);
B8:
$__bloodpdfEngineG0 = ($l3 + 272) & 0xFFFFFFFF;
}
}
