<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1334 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = __loadI64($l0 + 152);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 144);
$l1 = ($t2 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U((($l1 + 26) & 0xFFFFFFFF));
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI32((($l1 + 16) & 0xFFFFFFFF));
$l3 = $t5;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$t7 = __loadI64($l2 + 16);
$l4 = $t7;
$t8 = __loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t8;
$l7 = ($l6 & 0xFFFFFFFF);
$t9 = __loadI32($l2);
$l8 = ($l5) ? $l2 : $t9;
$t10 = __loadI32((($l1 + 12) & 0xFFFFFFFF));
$l2 = $t10;
$l1 = __mul32($l2, 12);
$l9 = $l2;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l4 === 0);
if ($t11) { break 2; }
$t12 = __loadI64($l0 + 176);
$t13 = !__ltu64($l9, $t12);
if ($t13) { break 2; }
do {
$t14 = __loadI64($l0 + 224);
$t15 = __loadI32($l0 + 168);
$t16 = __loadI32((($t15 + $l1) & 0xFFFFFFFF));
$l2 = $t16;
$t17 = !__ltu64($l2, $t14);
if ($t17) { break 1; }
$t18 = __loadI32($l0 + 216);
$l2 = ($t18 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t19 = __loadI64($l2 + 16);
$l10 = $t19;
$t20 = __loadI64($l2 + 8);
$l5 = (int)(($l10 < -6917529027641081856));
$t21 = ((($l5) ? ((__shru64($l10, 56)) & 31) : $t20) !== $l6);
if ($t21) { break 1; }
$l3 = 1;
$t22 = ($l6 === 0);
if ($t22) { break 4; }
$t23 = __loadI32($l2);
$t24 = F21::run(($l5) ? $l2 : $t23, $l8, $l7);
$t25 = ($t24 === 0);
if ($t25) { break 4; }
} while (false);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 12) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l3 = 0;
} while (false);
return $l3;
}
}
