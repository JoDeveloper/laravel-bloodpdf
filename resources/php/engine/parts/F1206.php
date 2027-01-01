<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1206 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = namespace\__loadI64($l1 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$l12 = 0.0;
$l13 = 0;
if (($l9 & 1)) { goto B19; }
$l9 = ((namespace\__loadI32($l1 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f569(($l11 + 8) & 0xFFFFFFFF, ($l9 + 1448) & 0xFFFFFFFF, $l7);
if ((((namespace\__loadI64($l11 + 8)) !== 0))) { goto B19; }
F143::run(($l11 + 192) & 0xFFFFFFFF, $l9, $l7);
F144::run(($l11 + 160) & 0xFFFFFFFF, $l9);
F568::run(($l11 + 128) & 0xFFFFFFFF, $l9, $l7);
$l12 = 0.0;
$t6 = namespace\__loadF64($l11 + 152);
$t7 = namespace\__loadF64($l11 + 136);
$l14 = (namespace\__loadF64($l11 + 216));
$l15 = (namespace\__loadF64($l11 + 200));
$l16 = (namespace\__loadF64($l11 + 184));
$l17 = (namespace\__loadF64($l11 + 168));
$l18 = (($l14 + $l15) + $l16) + $l17;
$l19 = (($l7 - $t6) - $t7) - $l18;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B32; }
$l12 = $l19;
if ((($l19 != (0.0)))) { goto B32; }
$l12 = 0.0;
B32:
$t14 = F571::run($l9, $l12, $l7, $l15, $l14, $l17, $l16);
$l12 = $l18 + $t14;
$l13 = 1;
B19:
$t15 = namespace\__loadI64($l1 + 1624);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B12; }
$t18 = namespace\__loadI32((((((namespace\__loadI32($l1 + 1616)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1121::run(($l11 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $t18, $l5, $l7, $l8, $l6, $l13, $l12, 0, 0.0);
if (($l10 & 1)) { goto B62; }
namespace\__storeI328($l11 + 126, 2);
B62:
namespace\__copy($__bloodpdfEngineM, $l0, ($l11 + 24) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l11 + 224) & 0xFFFFFFFF;
return;
B13:
namespace\f48(908251414, 1);
namespace\__trap();
B12:
namespace\f48(908251414, 64);
namespace\__trap();
}
}
