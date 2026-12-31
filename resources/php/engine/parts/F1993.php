<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1993 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
do {
$t0 = __loadI64($l0 + 16);
$l4 = $t0;
$t1 = __loadI64($l0 + 8);
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = __ltu64($l5, $l1);
if ($t2) { break 1; }
$t3 = __loadI64($l2 + 16);
$l6 = $t3;
$t4 = __loadI64($l2 + 8);
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t4;
$t5 = __ltu64((__sub64($l5, $l1)), $l7);
if ($t5) { break 1; }
do {
$t6 = (((int)(($l7 === 0))) === 0);
if ($t6) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t7 = __loadI32($l2);
$l2 = (($l6 < -6917529027641081856)) ? $l2 : $t7;
$t8 = __loadI32($l0);
$l0 = (((($l4 < -6917529027641081856)) ? $l0 : $t8) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t9 = __ltu64(3, $l7);
if ($t9) { break 1; }
$t10 = __loadI328U($l0);
$t11 = __loadI328U($l2);
$l3 = ((__shru64($l7, 1)) & 0xFFFFFFFF);
$t12 = __loadI328U((($l0 + $l3) & 0xFFFFFFFF));
$t13 = __loadI328U((($l2 + $l3) & 0xFFFFFFFF));
$l3 = ((($l7 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t14 = __loadI328U((($l0 + $l3) & 0xFFFFFFFF));
$t15 = __loadI328U((($l2 + $l3) & 0xFFFFFFFF));
$s0 = (((int)(($t10 === $t11))) & ((int)(($t12 === $t13)))) & ((int)(($t14 === $t15)));
return $s0;
} while (false);
do {
$t16 = __ltu64(7, $l7);
if ($t16) { break 1; }
$t17 = __loadI32($l0);
$t18 = __loadI32($l2);
$l3 = ((($l7 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t19 = __loadI32((($l0 + $l3) & 0xFFFFFFFF));
$t20 = __loadI32((($l2 + $l3) & 0xFFFFFFFF));
$s0 = ((int)(($t17 === $t18))) & ((int)(($t19 === $t20)));
return $s0;
} while (false);
do {
$t21 = __ltu64(16, $l7);
if ($t21) { break 1; }
$t22 = __loadI64($l0);
$t23 = __loadI64($l2);
$l3 = ((($l7 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t24 = __loadI64((($l0 + $l3) & 0xFFFFFFFF));
$t25 = __loadI64((($l2 + $l3) & 0xFFFFFFFF));
$s0 = ((int)(($t22 === $t23))) & ((int)(($t24 === $t25)));
return $s0;
} while (false);
$t26 = F2011::run($l0, $l7, $l2, $l7);
$l3 = $t26;
} while (false);
return $l3;
}
}
