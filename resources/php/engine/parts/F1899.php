<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1899 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = __loadI64((($l0 + 3556) & 0xFFFFFFFF));
$t1 = __loadI32((($l0 + 3564) & 0xFFFFFFFF));
$t2 = F1900::run($t0, $t1, $l1);
$l2 = $t2;
$t3 = (($l2 & 255) !== 1);
if ($t3) { break 1; }
$s0 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
return $s0;
} while (false);
$t4 = __loadI64($l1 + 16);
$l2 = $t4;
$t5 = __loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t5;
$l5 = ($l4 & 0xFFFFFFFF);
$t6 = __loadI32($l1);
$l6 = ($l3) ? $l1 : $t6;
$t7 = __loadI64($l0 + 3280);
$l2 = $t7;
$l1 = ((((($l2 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l2 === 0))) === 0);
if ($t8) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
$t9 = __loadI32($l0 + 3272);
$l3 = ($t9 + $l1) & 0xFFFFFFFF;
$t10 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l7 = $t10;
$t11 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l7 < -6917529027641081856));
$t12 = ((($l8) ? ((__shru64($l7, 56)) & 31) : $t11) !== $l4);
if ($t12) { break 1; }
$t13 = ($l4 === 0);
if ($t13) { break 2; }
$t14 = __loadI32($l3);
$t15 = F21::run(($l8) ? $l3 : $t14, $l6, $l5);
$t16 = ($t15 === 0);
if ($t16) { break 2; }
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 4294967264) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t17 = __loadI32((($l3 + 24) & 0xFFFFFFFF));
return $t17;
}
}
