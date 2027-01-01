<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1734 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((($l4 & 1) === 0))) { goto B8; }
F880::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l3);
$l6 = (namespace\__loadI64($l5 + 48));
goto B7;
B8:
F881::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l3);
$l6 = (namespace\__loadI64($l5 + 64));
B7:
$l4 = 0;
if (((($l6 & 255) !== 1))) { goto B21; }
$l6 = (($l6 >> 32) & 4294967295);
$t4 = namespace\__loadI64($l1 + 736);
if (((($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B24; }
namespace\f48(1871516466, 16);
namespace\__trap();
B24:
$l7 = ((namespace\__loadI32($l1 + 728)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 3086)) !== 1))) { goto B21; }
if ((((namespace\__loadI328U($l7 + 3035)) === 20))) { goto B21; }
if (((((namespace\__loadI328U($l7 + 3036)) & 6) === 2))) { goto B21; }
$l4 = ($l0 + 8) & 0xFFFFFFFF;
$t13 = namespace\__loadI32($l7 + 2144);
$l6 = (namespace\__loadI64($l7 + 2152));
F879::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l7, (($l6 === 0)) ? 1299392 : $t13, $l6, $l3);
$l6 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 120, $l6);
namespace\__storeI64($l5 + 112, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l5 + 104, (namespace\__loadI64($l5 + 24)));
$t18 = namespace\__loadI328U($l7 + 3055);
F1492::run($l5, ($l5 + 104) & 0xFFFFFFFF, $t18);
$l8 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 96, $l8);
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5)));
if ((($l6 < 1))) { goto B64; }
namespace\f64(($l5 + 104) & 0xFFFFFFFF);
B64:
F1622::run($l4, $l2, $l7, ($l5 + 80) & 0xFFFFFFFF);
$l4 = 1;
if ((($l8 < 1))) { goto B21; }
namespace\f64(($l5 + 80) & 0xFFFFFFFF);
B21:
namespace\__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
}
}
