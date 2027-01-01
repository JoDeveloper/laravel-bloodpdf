<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F129 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI64($l0 + 216);
$l4 = $l1;
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B12; }
$l5 = (namespace\__loadI64($l2 + 16));
$t3 = namespace\__loadI64($l2 + 8);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3) === 0))) { goto B12; }
$l5 = (namespace\__loadI64($l0 + 104));
if ((($l5 === 0))) { goto B22; }
$t7 = namespace\__loadI32($l0 + 96);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = ($t7 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l6)) !== $l1))) { goto B22; }
$t10 = namespace\__loadI64($l0 + 80);
$l7 = (namespace\__loadI6432U($l6 + 4));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B33; }
namespace\__storeI64($l0 + 80, $l7);
B33:
namespace\__storeI64($l0 + 104, $l5);
B22:
F127::run($l0, $l1, $l2);
$l5 = (($l4 >> 9) & 36028797018963967);
$t13 = namespace\__loadI64($l0 + 8);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B11; }
$l4 = $l4 & 511;
$t15 = namespace\__loadI32($l0);
$l2 = ($l5 & 0xFFFFFFFF);
$l1 = ($t15 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = namespace\__loadI64($l1 + 8);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B10; }
$t18 = namespace\__loadI32($l1);
$l6 = ($l4 & 0xFFFFFFFF);
$t19 = namespace\__loadI3216U((((($t18 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF));
F141::run(($l3 + 4) & 0xFFFFFFFF, $l0, $t19);
$t20 = namespace\__loadF32($l3 + 4);
$t21 = namespace\__loadI3216U($l3 + 12);
$t22 = namespace\__loadI3216U($l3 + 14);
$t23 = namespace\__loadI3216U($l3 + 16);
$t24 = namespace\__loadF32($l3 + 8);
$l8 = (F103::run($l0, $t20, ($l3 + 18) & 0xFFFFFFFF, $t21, $t22, $t23 | 2, $t24, 0));
$l7 = (namespace\__loadI64($l0 + 8));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B9; }
$l1 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B72; }
namespace\__store24($l3 + 24, 0, $l7, $l1);
F106::run(($l3 + 24) & 0xFFFFFFFF, $l7, $l7, 3970129521);
$l1 = (namespace\__loadI32($l3 + 24));
$l5 = (namespace\__loadI64($l3 + 32));
namespace\__store24($l0, (namespace\__loadI64($l3 + 40)), $l5, $l1);
B72:
$l0 = ($l1 + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B8; }
$l1 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B98; }
namespace\__store24($l3 + 24, 0, $l5, $l1);
F107::run(($l3 + 24) & 0xFFFFFFFF, $l5, $l5, 3970129521);
$l1 = (namespace\__loadI32($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 32));
namespace\__store24($l0, (namespace\__loadI64($l3 + 40)), $l4, $l1);
B98:
namespace\__storeI3216((((($l1 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF), $l8);
B12:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return;
B11:
namespace\f48(1985064760, 58);
namespace\__trap();
B10:
namespace\f48(1985064760, 58);
namespace\__trap();
B9:
namespace\f48(1985064760, 90);
namespace\__trap();
B8:
namespace\f48(1985064760, 90);
namespace\__trap();
}
}
