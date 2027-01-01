<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F672 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$t0 = namespace\__loadI64($l0 + 152);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l1 = ((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 26) & 0xFFFFFFFF))) !== 1))) { goto B11; }
$l3 = (namespace\__loadI32((($l1 + 16) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B11; }
$l4 = (namespace\__loadI64($l2 + 16));
$t8 = namespace\__loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t8;
$l7 = ($l6 & 0xFFFFFFFF);
$t9 = namespace\__loadI32($l2);
$l8 = ($l5) ? $l2 : $t9;
$l2 = (namespace\__loadI32((($l1 + 12) & 0xFFFFFFFF)));
$l1 = (($l2 * 12) & 0xFFFFFFFF);
$l9 = $l2;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B11; }
$t12 = namespace\__loadI64($l0 + 176);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B11; }
$t14 = namespace\__loadI64($l0 + 224);
$l2 = (namespace\__loadI32((((namespace\__loadI32($l0 + 168)) + $l1) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B44; }
$l2 = ((namespace\__loadI32($l0 + 216)) + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l2 + 16));
$t20 = namespace\__loadI64($l2 + 8);
$l5 = (int)(($l10 < -6917529027641081856));
if ((((($l5) ? (((($l10 >> 56) & 255)) & 31) : $t20) !== $l6))) { goto B44; }
$l3 = 1;
if ((($l6 === 0))) { goto B10; }
$t23 = namespace\__loadI32($l2);
if ((((namespace\f21(($l5) ? $l2 : $t23, $l8, $l7)) === 0))) { goto B10; }
B44:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B11:
$l3 = 0;
B10:
return $l3;
}
}
