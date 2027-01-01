<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1215 {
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
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$l2 = 0;
$t2 = __loadI32($l1);
$l5 = ($l3) ? $l1 : $t2;
$l1 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l4 !== $l2);
if ($t3) { break 1; }
$l2 = $l4;
break 3;
} while (false);
$t4 = __loadI328U($l1);
$t5 = ($t4 > 32);
if ($t5) { break 2; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 1;
}
} while (false);
$l6 = (__ltu64($l4, $l2)) ? $l4 : $l2;
$l1 = ((((($l4 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = !__ltu64($l2, $l4);
if ($t6) { break 2; }
$l4 = __add64($l4, -1);
$t7 = __loadI328U($l1);
$l3 = $t7;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t8 = ($l3 < 33);
if ($t8) { continue 1; }
break;
}
$l6 = __add64($l4, 1);
} while (false);
do {
$l4 = __sub64($l6, $l2);
$t9 = __ltu64($l6, $l4);
if ($t9) { break 1; }
do {
$t10 = __ltu64($l4, 2);
if ($t10) { break 1; }
$l4 = __add64($l6, -1);
$t11 = __loadI328U((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t11;
do {
do {
$l3 = ($l5 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = __loadI328U($l3);
$l7 = $t12;
$t13 = ($l7 !== 34);
if ($t13) { break 1; }
$t14 = (($l1 & 255) === 34);
if ($t14) { break 2; }
break 3;
} while (false);
$t15 = ($l7 !== 39);
if ($t15) { break 2; }
$t16 = (($l1 & 255) !== 39);
if ($t16) { break 2; }
} while (false);
$l8 = __add64($l2, 1);
$l8 = (__ltu64($l8, $l4)) ? $l4 : $l8;
$l1 = ($l3 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = __add64($l2, 1);
$t17 = __ltu64($l2, $l4);
if ($t17) { break 1; }
$l2 = $l8;
break 3;
} while (false);
$t18 = __loadI328U($l1);
$l3 = $t18;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t19 = ($l3 < 33);
if ($t19) { continue 1; }
break;
}
} while (false);
$l4 = (__ltu64($l2, $l4)) ? $l2 : $l4;
$l1 = ((((($l6 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, -1);
$t20 = __ltu64($l2, $l6);
if ($t20) { break 1; }
$l6 = $l4;
break 3;
} while (false);
$t21 = __loadI328U($l1);
$l3 = $t21;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t22 = ($l3 < 33);
if ($t22) { continue 1; }
break;
}
} while (false);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l2);
return;
} while (false);
F45::run(361094063, 50);
throw new \RuntimeException('wasm trap: unreachable');
}
}
