<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F936 {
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
$l7 = (namespace\__loadI328U($l2 + 3)) & 255;
$l1 = (namespace\__loadI328U($l1 + 3)) & 255;
$l8 = $l3 & 1;
$l2 = ($l8) ? $l5 : (($l1) ? $l5 : (($l7) ? $l6 : $l5));
namespace\__storeI32($l4 + 28, $l2);
$l5 = ($l8) ? $l6 : (($l7) ? $l6 : (($l1) ? $l5 : $l6));
namespace\__storeI32($l4 + 24, $l5);
namespace\f94($l4, 1061830, 38);
$l6 = $l3 | ((int)((($l2 & 16777215) === ($l5 & 16777215))));
if ((($l3 ^ 4294967295) & 1)) { goto B27; }
F939::run($l4, $l2 >> (24 & 31));
goto B26;
B27:
if (($l6 & 1)) { goto B33; }
F940::run($l4, ($l4 + 28) & 0xFFFFFFFF);
goto B26;
B33:
F941::run($l4, ($l4 + 28) & 0xFFFFFFFF);
B26:
namespace\f94($l4, 1061822, 7);
if (((($l3 & 1) === 0))) { goto B43; }
F939::run($l4, $l5 >> (24 & 31));
goto B42;
B43:
if (($l6 & 1)) { goto B49; }
F940::run($l4, ($l4 + 24) & 0xFFFFFFFF);
goto B42;
B49:
F941::run($l4, ($l4 + 24) & 0xFFFFFFFF);
B42:
namespace\f94($l4, 1068852, 9);
$l3 = (F938::run($l0, $l4));
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l3;
}
}
