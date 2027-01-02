<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2811 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__add64(((\is_int($v64 = $l1 * 631305) ? $v64 : namespace\__mul64($l1, 631305))), -261663)) >> (21 & 63);
$l4 = (((586 - (((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF;
$l5 = namespace\__add64((namespace\__loadI64((($l4 + 1267528) & 0xFFFFFFFF))), (((int)(namespace\__ltu64(((\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1))), -56)))));
$l1 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l3 * 31812785) ? $v64 : namespace\__mul64($l3, 31812785))), 19)), $l1);
$l6 = 9007199254740993 << ($l1 & 63);
namespace\f20(($l2 + 80) & 0xFFFFFFFF, $l5, 0, $l6, 0);
$l7 = (namespace\__loadI64((($l4 + 1267520) & 0xFFFFFFFF)));
namespace\f20(($l2 + 112) & 0xFFFFFFFF, $l7, 0, $l6, 0);
$l6 = 18014398509481983 << ($l1 & 63);
namespace\f20(($l2 + 64) & 0xFFFFFFFF, $l5, 0, $l6, 0);
namespace\f20(($l2 + 96) & 0xFFFFFFFF, $l7, 0, $l6, 0);
$l8 = 1;
$t2 = namespace\__loadI64($l2 + 112);
$t3 = namespace\__loadI64($l2 + 88);
$t4 = namespace\__loadI64($l2 + 120);
$l6 = namespace\__add64((((int)(namespace\__ltu64(($t2 ^ -1), $t3)))), $t4);
$l9 = namespace\__divu64($l6, 10);
$l10 = (namespace\__loadI64($l2 + 72));
$t6 = namespace\__loadI64($l2 + 96);
$l11 = (\is_int($v64 = $l10 + $t6) ? $v64 : namespace\__add64($l10, $t6));
$t7 = namespace\__loadI64($l2 + 104);
$l10 = namespace\__add64((((int)((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))))), $t7);
$l10 = namespace\__add64(((($l10 >> 1) & 9223372036854775807)), (((int)(((($l10 & 1) | $l11) !== 0)))));
if ((namespace\__ltu64(((\is_int($v64 = $l9 * 10) ? $v64 : namespace\__mul64($l9, 10))), $l10))) { goto B24; }
F2813::run(($l2 + 48) & 0xFFFFFFFF, $l9, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l3 = (namespace\__loadI64($l2 + 56));
$l1 = (namespace\__loadI64($l2 + 48));
goto B23;
B24:
$l1 = 9007199254740992 << (($l1 & 63) & 63);
namespace\f20(($l2 + 32) & 0xFFFFFFFF, $l5, 0, $l1, 0);
namespace\f20(($l2 + 16) & 0xFFFFFFFF, $l7, 0, $l1, 0);
$l5 = (namespace\__loadI64($l2 + 40));
$t12 = namespace\__loadI64($l2 + 16);
$l1 = (\is_int($v64 = $l5 + $t12) ? $v64 : namespace\__add64($l5, $t12));
$t13 = namespace\__loadI64($l2 + 24);
$l5 = namespace\__add64((((int)((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))))), $t13);
if ((namespace\__ltu64((PHP_INT_MIN), $l1))) { goto B55; }
$l8 = (((int)(($l1 === (PHP_INT_MIN)))) & (($l5 & 0xFFFFFFFF)));
B55:
$l1 = (\is_int($v64 = $l8 + $l5) ? $v64 : namespace\__add64($l8, $l5));
$l1 = ((($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l10;
F2813::run($l2, ((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l1 : $l6, $l3);
$l3 = (namespace\__loadI64($l2 + 8));
$l1 = (namespace\__loadI64($l2));
B23:
namespace\__storeI64($l0, $l1);
namespace\__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
