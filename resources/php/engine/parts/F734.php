<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F734 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = (namespace\__loadI64($l1 + 16));
$l5 = (namespace\__loadI32($l1));
$l6 = (namespace\__loadI64($l1 + 8));
if ((($l6 !== 0))) { goto B12; }
$l1 = 0;
$l7 = 1098293;
if ((($l4 === 0))) { goto B11; }
namespace\f80($l5);
$l3 = 0;
goto B11;
B12:
F2713::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l6);
if (((((int)(((namespace\__loadI64($l2 + 32)) === 0))) === 0))) { goto B27; }
$l7 = $l5;
$l3 = $l6;
goto B26;
B27:
$t7 = namespace\__loadI64($l2 + 40);
F2742::run(($l2 + 8) & 0xFFFFFFFF, $l5, $l6, $t7);
$l1 = (int)(($l4 === 0));
$l4 = (namespace\__loadI64($l2 + 24));
$l3 = (namespace\__loadI64($l2 + 16));
$l7 = (namespace\__loadI32($l2 + 8));
if (($l1)) { goto B26; }
namespace\f80($l5);
B26:
$l1 = 0;
goto B10;
B11:
$l4 = 0;
B10:
namespace\__storeI32($l0, $l7);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
