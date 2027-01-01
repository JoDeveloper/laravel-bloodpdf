<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2556 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = (namespace\__loadI64($l0 + 280));
$l9 = $l1;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B10; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 272)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l10 === 4294967295))) { goto B17; }
$t5 = namespace\__loadI64($l0 + 584);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B16; }
B17:
$l11 = (F2547::run($l0, $l2, $l3, $l4, $l5, $l6));
goto B6;
B16:
$l11 = (namespace\f74(($l0 + 272) & 0xFFFFFFFF, 28, 2683657749));
namespace\__storeI328($l11 + 27, $l4 & 1);
namespace\__storeI328($l11 + 26, $l2);
namespace\__storeI3216($l11 + 24, $l3);
namespace\__storeI32($l11 + 20, 0);
namespace\__storeI32($l11 + 16, $l6);
namespace\__storeI32($l11 + 12, $l5);
namespace\__storeI32($l11 + 8, $l1);
namespace\__storeI32($l11 + 4, 4294967295);
namespace\__storeI32($l11, $l10);
namespace\__storeI32((namespace\f74(($l0 + 296) & 0xFFFFFFFF, 4, 2683657749)), 4294967295);
$t10 = namespace\__loadI64($l0 + 328);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B9; }
$t12 = namespace\__loadI32($l0 + 320);
$l11 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l1 = (namespace\__loadI32((($t12 + $l11) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f74(($l0 + 320) & 0xFFFFFFFF, 4, 2683657749)), $l1);
$t15 = namespace\__loadI64($l0 + 328);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B8; }
$t18 = ((namespace\__loadI32($l0 + 320)) + $l11) & 0xFFFFFFFF;
$l11 = ($l8 & 0xFFFFFFFF);
namespace\__storeI32($t18, $l11);
$l9 = (namespace\__loadI64($l0 + 280));
$l4 = (namespace\__loadI32($l0 + 272));
if ((($l1 === 4294967295))) { goto B65; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B64; }
if ((((namespace\__loadI64($l0 + 288)) !== 0))) { goto B70; }
namespace\__store24($l7 + 8, 0, $l9, $l4);
F728::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l9, 2683657749);
$l4 = (namespace\__loadI32($l7 + 8));
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l7 + 24)), $l9, $l4);
B70:
namespace\__storeI32((((($l4 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l11);
goto B6;
B65:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B7; }
if ((((namespace\__loadI64($l0 + 288)) !== 0))) { goto B94; }
namespace\__store24($l7 + 8, 0, $l9, $l4);
F728::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l9, 2683657749);
$l4 = (namespace\__loadI32($l7 + 8));
$l9 = (namespace\__loadI64($l7 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l7 + 24)), $l9, $l4);
B94:
namespace\__storeI32((((($l4 + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l11);
goto B6;
B64:
namespace\f48(1341828874, 88);
namespace\__trap();
B10:
namespace\f48(1341828874, 1);
namespace\__trap();
B9:
namespace\f48(1341828874, 58);
namespace\__trap();
B8:
namespace\f48(1341828874, 67);
namespace\__trap();
B7:
namespace\f48(1341828874, 81);
namespace\__trap();
B6:
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l11;
}
}
