<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F909 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 3216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l3 & 1) === 0))) { goto B8; }
F916::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l4 + 32));
goto B7;
B8:
F917::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l4 + 48));
B7:
if (((($l5 & 255) === 1))) { goto B21; }
$l6 = 0;
$l3 = 0;
$l7 = 1098293;
$l5 = 0;
goto B20;
B21:
$l5 = (($l5 >> 32) & 4294967295);
$t4 = namespace\__loadI64($l1 + 736);
if (((($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B30; }
namespace\f48(43606644, 16);
namespace\__trap();
B30:
$t6 = namespace\__loadI32($l1 + 728);
namespace\__copy($__bloodpdfEngineM, ($l4 + 64) & 0xFFFFFFFF, ($t6 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF, 3152);
F130::run(($l4 + 64) & 0xFFFFFFFF);
$l6 = 0;
$l3 = 0;
$l7 = 1098293;
if ((((namespace\__loadI328U($l4 + 3174)) === 1))) { goto B45; }
$l5 = 0;
goto B44;
B45:
$l5 = 0;
if (((((namespace\__loadI328U($l4 + 3123)) & 255) === 20))) { goto B44; }
$t11 = namespace\__loadI32($l4 + 2232);
$l5 = (namespace\__loadI64($l4 + 2240));
F913::run(($l4 + 8) & 0xFFFFFFFF, $l1, ($l4 + 64) & 0xFFFFFFFF, (($l5 === 0)) ? 1299584 : $t11, $l5, $l2);
$l5 = (namespace\__loadI64($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 16));
$l3 = (namespace\__loadI32($l4 + 12));
$l7 = (namespace\__loadI32($l4 + 8));
B44:
namespace\f888(($l4 + 64) & 0xFFFFFFFF);
B20:
namespace\__storeI32($l0, $l7);
namespace\__storeI32($l0 + 4, $l3);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 3216) & 0xFFFFFFFF;
}
}
