<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2748 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0;
$l6 = 0;
$l7 = 0;
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l5 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
if ((namespace\__ltu64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t2), $l3))) { goto B6; }
$l6 = (namespace\__loadI64($l4 + 16));
$t5 = namespace\__loadI64($l4 + 8);
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t5;
if (((((int)(($l7 === 0))) === 0))) { goto B14; }
$l3 = 1;
goto B4;
B14:
$l3 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B5; }
$l3 = 0;
$l2 = 0;
goto B4;
B6:
F49::run(394670053);
namespace\__trap();
B5:
$t8 = namespace\__loadI32($l1);
$t9 = namespace\__loadI32($l4);
$l5 = (F2699::run((((($l5 < -6917529027641081856)) ? $l1 : $t8) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, (($l6 < -6917529027641081856)) ? $l4 : $t9, $l7));
$l1 = (int)((($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
$l2 = ($l1) ? ((\is_int($v64 = $l5 + $l2) ? $v64 : namespace\__add64($l5, $l2))) : 0;
$l3 = $l1;
B4:
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0, $l3);
}
}
