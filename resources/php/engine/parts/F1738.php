<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1738 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 3248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1472) & 0xFFFFFFFF;
F482::run(($l4 + 56) & 0xFFFFFFFF, $l5, $l3);
$l6 = (namespace\__loadI64($l4 + 56));
if (((($l6 & 255) !== 1))) { goto B12; }
$l7 = 0;
$t2 = namespace\__loadI64($l1 + 1424);
$l6 = (($l6 >> 32) & 4294967295);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B18; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B18:
$t6 = namespace\__loadI64($l1 + 264);
if (((($l7 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B11; }
namespace\f48(1931978698, 7);
namespace\__trap();
B12:
if ((((namespace\__loadI64($l1 + 264)) === 0))) { goto B10; }
$l1 = (namespace\__loadI32($l1 + 256));
goto B9;
B11:
$l1 = ((namespace\__loadI32($l1 + 256)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
goto B9;
B10:
namespace\f48(1931978698, 17);
namespace\__trap();
B9:
namespace\__copy($__bloodpdfEngineM, ($l4 + 120) & 0xFFFFFFFF, $l1, 3128);
F135::run(($l4 + 120) & 0xFFFFFFFF);
F471::run(($l4 + 32) & 0xFFFFFFFF, $l5, $l3);
$l6 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 112, $l6);
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l4 + 32)));
$t15 = namespace\__loadI328U($l4 + 3175);
F1488::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, $t15);
$l8 = (namespace\__loadI64($l4 + 24));
namespace\__storeI64($l4 + 88, $l8);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 8)));
if ((($l6 < 1))) { goto B66; }
namespace\f64(($l4 + 96) & 0xFFFFFFFF);
B66:
F1541::run($l0, $l2, ($l4 + 72) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B72; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
B72:
namespace\f865(($l4 + 120) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l4 + 3248) & 0xFFFFFFFF;
}
}
