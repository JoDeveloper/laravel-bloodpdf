<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1537 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$t0 = namespace\__loadI32($l2);
$l6 = (namespace\__loadI64($l2 + 16));
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? $l2 : $t0;
$l9 = ($l3 & 0xFFFFFFFF);
$l10 = ($l8 + $l9) & 0xFFFFFFFF;
$l11 = -3750763034362895579;
$t2 = namespace\__loadI64($l2 + 8);
$l6 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t2;
$l12 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l3;
$l6 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l5))) { goto B30; }
if ((($l3 === $l6))) { goto B29; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$t5 = namespace\__loadI648U($l10);
$l11 = namespace\__mul64(($l11 ^ $t5), 1099511628211);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B30:
$l13 = ((($l11 ^ \PHP_INT_MIN) < (4294967296 ^ \PHP_INT_MIN))) ? 1 : ((((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l14 = $l11 & 16383;
$l15 = (namespace\__loadI64((($l1 + 1480) & 0xFFFFFFFF)));
if ((($l15 === 0))) { goto B23; }
$l16 = (\is_int($v64 = $l4 - $l3) ? $v64 : namespace\__sub64($l4, $l3));
if (((($l4 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B28; }
$l17 = (\is_int($v64 = $l12 - $l3) ? $v64 : namespace\__sub64($l12, $l3));
$l18 = ($l8 + $l9) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l1 + 1472));
$l19 = ($l16 & 0xFFFFFFFF);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 8))) { goto B60; }
$l12 = ((\is_int($v64 = $l4 + $l11) ? $v64 : namespace\__add64($l4, $l11))) & 16383;
$l5 = (\is_int($v64 = $l12 * 3) ? $v64 : namespace\__mul64($l12, 3));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B27; }
$l10 = (namespace\__loadI32((($l9 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($l10)) { goto B69; }
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l0 + 16, $l12);
goto B22;
B69:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B26; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l10 !== $l13))) { continue 1; }
$l10 = (namespace\__loadI32((($l9 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((($l10 & 255) !== $l19))) { continue 1; }
$l10 = $l10 >> (8 & 31);
$l3 = $l10;
$l5 = $l16;
$l2 = $l18;
$l6 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B94; }
if ((($l6 === 0))) { goto B25; }
$t20 = namespace\__loadI64($l1 + 1552);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B24; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = ((namespace\__loadI32($l1 + 1544)) + $l10) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l2));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t24 = namespace\__loadI328U($l7);
if ((($l8 !== $t24))) { continue 2; }
continue 1;
}
B94:
break;
}
namespace\__storeI64($l0 + 16, $l12);
namespace\__storeI64($l0 + 8, $l12);
namespace\__storeI64($l0, 1);
goto B22;
B60:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l0 + 16, $l14);
goto B22;
B29:
namespace\f48(1370914234, 12);
namespace\__trap();
B28:
namespace\f45(1986617029, 34);
namespace\__trap();
B27:
namespace\f48(1986617029, 52);
namespace\__trap();
B26:
namespace\f48(1986617029, 68);
namespace\__trap();
B25:
namespace\f48(1986617029, 104);
namespace\__trap();
B24:
namespace\f48(1986617029, 98);
namespace\__trap();
B23:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, 0);
namespace\__storeI64($l0 + 16, $l14);
B22:
namespace\__storeI32($l0 + 24, $l13);
}
}
