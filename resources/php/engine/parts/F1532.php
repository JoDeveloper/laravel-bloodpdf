<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1532 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((namespace\__loadI328U($l1)))) { goto B11; }
$l5 = 0;
$l6 = 0;
goto B10;
B11:
F1504::run(($l4 + 40) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l7 = (namespace\__loadI328U($l4 + 88));
$l8 = (namespace\__loadF64($l4 + 80));
$l9 = (namespace\__loadF64($l4 + 72));
$l1 = (namespace\__loadI328U($l4 + 64));
$t6 = namespace\__loadI328U($l4 + 40);
$t7 = namespace\__loadF64($l4 + 48);
$t8 = namespace\__loadF64($l4 + 56);
F1506::run(($l4 + 24) & 0xFFFFFFFF, $t6, $t7, $t8, $l2, $l3);
$l5 = 0;
$l6 = 0;
if ((((namespace\__loadI64($l4 + 24)) !== 1))) { goto B10; }
$l10 = (namespace\__loadI64($l4 + 32));
F1506::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l9, $l8, $l2, $l3);
$l5 = 0;
$l6 = 0;
if ((((namespace\__loadI64($l4 + 8)) !== 1))) { goto B10; }
$t14 = namespace\__loadI64($l4 + 16);
$l1 = $l7 | ((int)(((\unpack('e', \pack('q', $t14))[1]) > (\unpack('e', \pack('q', $l10))[1]))));
$l6 = ($l1 & 1) ? 0 : $l10;
$l5 = (($l1 ^ 4294967295)) & 1;
B10:
namespace\__storeI64($l0, $l5);
namespace\__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
