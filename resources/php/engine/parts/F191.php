<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F191 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f175(($l4 + 344) & 0xFFFFFFFF, $l1, 1239368);
namespace\f175(($l4 + 288) & 0xFFFFFFFF, $l1, 1239824);
namespace\f175(($l4 + 232) & 0xFFFFFFFF, $l1, 1245728);
$l5 = (namespace\__loadI328U($l4 + 232));
$t1 = namespace\__loadI328U($l4 + 240);
$l6 = ((int)(($l5 === 1))) & $t1;
if ((($l5 < 2))) { goto B16; }
namespace\f171(($l4 + 232) & 0xFFFFFFFF);
B16:
if ((($l6 === 0))) { goto B21; }
$l2 = (F190::run($l2, 0.0));
$l3 = (F189::run($l3, 0.0));
B21:
namespace\f175(($l4 + 176) & 0xFFFFFFFF, $l1, 1218128);
$l7 = (namespace\f188(($l4 + 176) & 0xFFFFFFFF, $l2));
if ((((namespace\__loadI328U($l4 + 176)) < 2))) { goto B32; }
namespace\f171(($l4 + 176) & 0xFFFFFFFF);
B32:
$l2 = (F190::run($l2, $l7));
namespace\f175(($l4 + 120) & 0xFFFFFFFF, $l1, 1218152);
$l7 = (namespace\f188(($l4 + 120) & 0xFFFFFFFF, $l3));
if ((((namespace\__loadI328U($l4 + 120)) < 2))) { goto B43; }
namespace\f171(($l4 + 120) & 0xFFFFFFFF);
B43:
$l7 = (F189::run($l3, $l7));
$l3 = (namespace\f188(($l4 + 344) & 0xFFFFFFFF, $l2));
$l2 = (namespace\f188(($l4 + 288) & 0xFFFFFFFF, $l7));
if (((((int)(($l2 <= $l3))) === 0))) { goto B53; }
$l7 = (F189::run(1.0, (\abs($l3)) * (0.05)));
$l5 = (namespace\__loadI328U($l4 + 288));
if ((((namespace\__loadI328U($l4 + 344)) === 0))) { goto B64; }
if (((($l5 & 255) === 0))) { goto B63; }
goto B62;
B64:
if (((($l5 & 255) === 0))) { goto B62; }
$l3 = $l2 - $l7;
goto B53;
B63:
$l2 = $l3 + $l7;
goto B53;
B62:
$l3 = (($l3 != (0.0))) ? ($l3 - $l7) : $l3;
$l2 = $l2 + $l7;
B53:
namespace\f175(($l4 + 64) & 0xFFFFFFFF, $l1, 1218176);
$l7 = (namespace\f188(($l4 + 64) & 0xFFFFFFFF, 5.0));
if ((((namespace\__loadI328U($l4 + 64)) < 2))) { goto B86; }
namespace\f171(($l4 + 64) & 0xFFFFFFFF);
B86:
namespace\f175(($l4 + 8) & 0xFFFFFFFF, $l1, 1245944);
$l8 = $l2 - $l3;
$l9 = (F529::run($l8, (($l7 < (1.0))) ? (1.0) : ((($l7 > (511.0))) ? (511.0) : $l7)));
$l7 = (namespace\f188(($l4 + 8) & 0xFFFFFFFF, $l9));
if ((((namespace\__loadI328U($l4 + 8)) < 2))) { goto B98; }
namespace\f171(($l4 + 8) & 0xFFFFFFFF);
B98:
$l7 = (($l7 <= (0.0))) ? $l9 : ((((namespace\__fdiv($l8, $l7)) > (511.0))) ? $l9 : $l7);
$l1 = (namespace\__loadI328U($l4 + 344));
if ((($l1 < 2))) { goto B106; }
namespace\f171(($l4 + 344) & 0xFFFFFFFF);
goto B105;
B106:
if (($l1)) { goto B105; }
$l3 = $l7 * (\floor((namespace\__fdiv($l3, $l7))));
B105:
$l1 = (namespace\__loadI328U($l4 + 288));
if ((($l1 < 2))) { goto B119; }
namespace\f171(($l4 + 288) & 0xFFFFFFFF);
goto B118;
B119:
if (($l1)) { goto B118; }
$l2 = $l7 * (\ceil((namespace\__fdiv($l2, $l7))));
B118:
namespace\__storeF64($l0 + 16, $l7);
namespace\__storeF64($l0 + 8, $l2);
namespace\__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
