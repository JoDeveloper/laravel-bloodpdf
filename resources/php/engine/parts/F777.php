<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F777 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = 0;
do {
do {
$t0 = __loadI64($l0 + 16);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI64($l1 + 16);
$l5 = $t2;
$t3 = __loadI64($l1 + 8);
$t4 = ($l4 !== ((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t3));
if ($t4) { break 1; }
$t5 = __loadI32($l1);
$l6 = $t5;
$t6 = __loadI32($l0);
$l7 = $t6;
do {
$t7 = __ltu64($l4, 8);
if ($t7) { break 1; }
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
do {
$t8 = !__ltu64(16, $l4);
if ($t8) { break 1; }
$t9 = F21::run($l0, (($l5 < -6917529027641081856)) ? $l1 : $l6, ($l4 & 0xFFFFFFFF));
$s0 = (int)(($t9 === 0));
return $s0;
} while (false);
$t10 = __loadI64($l0);
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
$t11 = __loadI64($l1);
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t12 = __loadI64((($l0 + $l2) & 0xFFFFFFFF));
$t13 = __loadI64((($l1 + $l2) & 0xFFFFFFFF));
$s0 = ((int)(($t10 === $t11))) & ((int)(($t12 === $t13)));
return $s0;
} while (false);
$t14 = __ltu64(3, $l4);
if ($t14) { break 2; }
do {
$t15 = (((int)(($l4 === 0))) === 0);
if ($t15) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
$t16 = __loadI328U($l0);
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
$t17 = __loadI328U($l1);
$t18 = ($t16 !== $t17);
if ($t18) { break 1; }
$l6 = ((__shru64($l4, 1)) & 0xFFFFFFFF);
$t19 = __loadI328U((($l0 + $l6) & 0xFFFFFFFF));
$t20 = __loadI328U((($l1 + $l6) & 0xFFFFFFFF));
$t21 = ($t19 !== $t20);
if ($t21) { break 1; }
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t22 = __loadI328U((($l0 + $l2) & 0xFFFFFFFF));
$t23 = __loadI328U((($l1 + $l2) & 0xFFFFFFFF));
$l2 = (int)(($t22 === $t23));
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
$t24 = __loadI32($l0);
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
$t25 = __loadI32($l1);
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t26 = __loadI32((($l0 + $l2) & 0xFFFFFFFF));
$t27 = __loadI32((($l1 + $l2) & 0xFFFFFFFF));
return ((int)(($t24 === $t25))) & ((int)(($t26 === $t27)));
}
}
