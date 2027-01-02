<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2429 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI328U($l1 + 106));
if ((($l5 === 14))) { goto B7; }
if ((($l5 !== 3))) { goto B6; }
B7:
namespace\__zero24($l4 + 8);
namespace\__storeI64($l4, 0);
goto B5;
B6:
$t3 = namespace\__loadI32((($l1 + 88) & 0xFFFFFFFF));
F537::run($l4, $t3, ($l3 + 2192) & 0xFFFFFFFF);
B5:
$l6 = (namespace\__loadF64($l1 + 24));
if (((((int)(($l6 <= (0.0001)))) === 0))) { goto B25; }
if ((((namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF))) !== 0))) { goto B25; }
if (((namespace\__loadI3216U($l1 + 104)))) { goto B25; }
$t10 = namespace\__loadF64($l4);
F2430::run($l0, $t10);
goto B24;
B25:
namespace\__storeI64($l0 + 168, 0);
namespace\__storeI64($l0 + 176, 0);
namespace\__storeF64($l0 + 160, $l2 + $l6);
B24:
$t11 = namespace\__loadF64($l4 + 16);
F2430::run($l0, $t11);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
