<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F901 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__storeI64($l4, 0);
namespace\__storeI64($l4 + 8, 0);
namespace\__storeI64($l4 + 16, 0);
$l5 = (namespace\__loadI32($l1));
$l6 = (namespace\__loadI32($l2));
$l2 = (namespace\__loadI328U($l2 + 3));
$l7 = (namespace\__loadI328U($l1 + 3));
$l8 = $l3 & 1;
$l1 = ($l8) ? $l5 : (($l7) ? $l5 : (($l2) ? $l6 : $l5));
namespace\__storeI32($l4 + 28, $l1);
$l5 = ($l8) ? $l6 : (($l2) ? $l6 : (($l7) ? $l5 : $l6));
namespace\__storeI32($l4 + 24, $l5);
namespace\f98($l4, 1061628, 38);
$l6 = $l3 | ((int)((($l1 & 16777215) === ($l5 & 16777215))));
if ((($l3 ^ 4294967295) & 1)) { goto B27; }
F904::run($l4, $l1 >> (24 & 31));
goto B26;
B27:
if (($l6 & 1)) { goto B33; }
F905::run($l4, ($l4 + 28) & 0xFFFFFFFF);
goto B26;
B33:
F906::run($l4, ($l4 + 28) & 0xFFFFFFFF);
B26:
namespace\f98($l4, 1061620, 7);
if (((($l3 & 1) === 0))) { goto B43; }
F904::run($l4, $l5 >> (24 & 31));
goto B42;
B43:
if (($l6 & 1)) { goto B49; }
F905::run($l4, ($l4 + 24) & 0xFFFFFFFF);
goto B42;
B49:
F906::run($l4, ($l4 + 24) & 0xFFFFFFFF);
B42:
namespace\f98($l4, 1068622, 9);
$l3 = (F903::run($l0, $l4));
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l3;
}
}
