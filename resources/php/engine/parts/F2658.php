<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2658 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = (namespace\__loadI64($l0 + 280));
$l8 = $l1;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B10; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 272)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 === 4294967295))) { goto B17; }
$t5 = namespace\__loadI64($l0 + 584);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B16; }
B17:
$l10 = (F2649::run($l0, $l2, $l3, 0, $l4, $l5));
goto B6;
B16:
$l10 = (namespace\f69(($l0 + 272) & 0xFFFFFFFF, 28, 2683657749));
namespace\__storeI328($l10 + 27, 0);
namespace\__storeI328($l10 + 26, $l2);
namespace\__storeI3216($l10 + 24, $l3);
namespace\__storeI32($l10 + 20, 0);
namespace\__storeI32($l10 + 16, $l5);
namespace\__storeI32($l10 + 12, $l4);
namespace\__storeI32($l10 + 8, $l1);
namespace\__storeI32($l10 + 4, 4294967295);
namespace\__storeI32($l10, $l9);
namespace\__storeI32((namespace\f69(($l0 + 296) & 0xFFFFFFFF, 4, 2683657749)), 4294967295);
$t10 = namespace\__loadI64($l0 + 328);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B9; }
$t12 = namespace\__loadI32($l0 + 320);
$l10 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l1 = (namespace\__loadI32((($t12 + $l10) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f69(($l0 + 320) & 0xFFFFFFFF, 4, 2683657749)), $l1);
$t15 = namespace\__loadI64($l0 + 328);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B8; }
$t18 = ((namespace\__loadI32($l0 + 320)) + $l10) & 0xFFFFFFFF;
$l10 = ($l7 & 0xFFFFFFFF);
namespace\__storeI32($t18, $l10);
$l8 = (namespace\__loadI64($l0 + 280));
$l5 = (namespace\__loadI32($l0 + 272));
if ((($l1 === 4294967295))) { goto B65; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B64; }
if ((((namespace\__loadI64($l0 + 288)) !== 0))) { goto B70; }
namespace\__store24($l6 + 8, 0, $l8, $l5);
F752::run(($l6 + 8) & 0xFFFFFFFF, $l8, $l8, 2683657749);
$l5 = (namespace\__loadI32($l6 + 8));
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l6 + 24)), $l8, $l5);
B70:
namespace\__storeI32((($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8, $l10);
goto B6;
B65:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B7; }
if ((((namespace\__loadI64($l0 + 288)) !== 0))) { goto B94; }
namespace\__store24($l6 + 8, 0, $l8, $l5);
F752::run(($l6 + 8) & 0xFFFFFFFF, $l8, $l8, 2683657749);
$l5 = (namespace\__loadI32($l6 + 8));
$l8 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l6 + 24)), $l8, $l5);
B94:
namespace\__storeI32((($l5 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4, $l10);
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
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l10;
}
}
