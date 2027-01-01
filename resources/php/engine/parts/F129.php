<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F129 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($l2 & 1)) { goto B14; }
if ((($l3 == (0.0)))) { goto B13; }
B14:
$t2 = namespace\__loadI64($l0 + 216);
$l5 = $l1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B13; }
$l6 = (($l5 >> 9) & 36028797018963967);
$t4 = namespace\__loadI64($l0 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B12; }
$l5 = $l5 & 511;
$t6 = namespace\__loadI32($l0);
$l7 = ($l6 & 0xFFFFFFFF);
$l1 = ($t6 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = namespace\__loadI64($l1 + 8);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B11; }
$t9 = namespace\__loadI32($l1);
$l8 = ($l5 & 0xFFFFFFFF);
$t10 = namespace\__loadI3216U((((($t9 + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF));
F142::run(($l4 + 4) & 0xFFFFFFFF, $l0, $t10);
$t11 = namespace\__loadF32($l4 + 4);
$t12 = namespace\__loadI3216U($l4 + 12);
$t13 = namespace\__loadI3216U($l4 + 14);
$l1 = (namespace\__loadI3216U($l4 + 16));
$t15 = namespace\__loadI328U($l4 + 22);
$l1 = (F104::run($l0, $t11, ($l4 + 18) & 0xFFFFFFFF, $t12, $t13, ($l2 & 1) ? ($l1 | 16) : $l1, namespace\__f32($l3), $t15));
$l9 = (namespace\__loadI64($l0 + 8));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B10; }
$l2 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B53; }
namespace\__store24($l4 + 24, 0, $l9, $l2);
F107::run(($l4 + 24) & 0xFFFFFFFF, $l9, $l9, 1288446089);
$l2 = (namespace\__loadI32($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 32));
namespace\__store24($l0, (namespace\__loadI64($l4 + 40)), $l6, $l2);
B53:
$l0 = ($l2 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l0 + 8));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B9; }
$l2 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B79; }
namespace\__store24($l4 + 24, 0, $l6, $l2);
F108::run(($l4 + 24) & 0xFFFFFFFF, $l6, $l6, 1288446089);
$l2 = (namespace\__loadI32($l4 + 24));
$l5 = (namespace\__loadI64($l4 + 32));
namespace\__store24($l0, (namespace\__loadI64($l4 + 40)), $l5, $l2);
B79:
namespace\__storeI3216((((($l2 + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF), $l1);
B13:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
B12:
namespace\f48(644223044, 24);
namespace\__trap();
B11:
namespace\f48(644223044, 24);
namespace\__trap();
B10:
namespace\f48(644223044, 64);
namespace\__trap();
B9:
namespace\f48(644223044, 64);
namespace\__trap();
}
}
