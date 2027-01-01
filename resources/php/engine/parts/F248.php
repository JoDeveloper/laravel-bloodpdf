<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F248 {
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
$l9 = 0;
$l2 = 0;
do {
$t0 = __loadI328U($l0);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t3;
$l6 = ($l5 & 0xFFFFFFFF);
$t4 = __loadI32($l1);
$l7 = ($l4) ? $l1 : $t4;
$t5 = __loadI64($l0 + 40);
$l3 = $t5;
$t6 = __loadI64($l0 + 16);
$l8 = $t6;
$l3 = (__ltu64($l3, $l8)) ? $l3 : $l8;
$l1 = ($l3 & 0xFFFFFFFF);
$l4 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t7 = __loadI32($l0 + 8);
$l1 = ((((__mul32($l1, 24)) + $t7) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l3 === 0);
if ($t8) { break 2; }
do {
do {
$t9 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l8 = $t9;
$t10 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$t11 = ((($l9) ? ((__shru64($l8, 56)) & 31) : $t10) !== $l5);
if ($t11) { break 1; }
$t12 = ($l5 === 0);
if ($t12) { break 2; }
$t13 = __loadI32($l1);
$t14 = F21::run(($l9) ? $l1 : $t13, $l7, $l6);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l3 = __add64($l3, -1);
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t16 = __loadI32($l0 + 32);
$l2 = ($t16 + (__mul32($l4, 56))) & 0xFFFFFFFF;
} while (false);
return $l2;
}
}
