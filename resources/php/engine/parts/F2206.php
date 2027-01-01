<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2206 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 8);
$l3 = $t1;
$l4 = (int)(($l3 === 0));
$l5 = ($l4) ? 1298368 : $t0;
do {
do {
do {
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l7 = (__ltu64($l3, 4)) ? $l3 : 4;
$l4 = ((((($l3 & 0xFFFFFFFF)) + $l5) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = ($l7 === $l6);
if ($t3) { break 1; }
$t4 = __loadI328S($l4);
$t5 = (__s32($t4) <= __s32(4294967231));
if ($t5) { break 2; }
$l7 = $l6;
} while (false);
$t6 = !__ltu64($l7, $l3);
if ($t6) { break 4; }
$l6 = __add64($l3, ($l7 ^ -1));
$t7 = __loadI328S((($l5 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = $t7;
$t8 = (__s32($l4) > __s32(4294967295));
if ($t8) { break 4; }
$l8 = __add64($l7, 1);
$l7 = 2;
do {
$t9 = (($l4 & 4294967264) === 4294967232);
if ($t9) { break 1; }
$l7 = ((($l4 & 4294967280) === 4294967264)) ? 3 : (((($l4 & 4294967288) === 4294967280)) ? 4 : 1);
} while (false);
$t10 = !__ltu64($l8, $l7);
if ($t10) { break 4; }
break 3;
} while (false);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
$t11 = !__ltu64($l6, $l3);
if ($t11) { break 1; }
$l9 = ($l0 + 680) & 0xFFFFFFFF;
$l4 = ($l5 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l6 === $l3);
if ($t12) { break 2; }
$t13 = __loadI328U($l4);
$l5 = $t13;
$t14 = F74::run($l9, 1, 4218998185);
__storeI328($t14, $l5);
$l3 = __add64($l3, -1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l1 + 8, $l6);
} while (false);
F267::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$t15 = __loadI64($l2 + 24);
$l6 = $t15;
$t16 = __loadI64($l2 + 16);
$l3 = $t16;
$t17 = __loadI32($l2 + 8);
$l4 = $t17;
do {
$t18 = __loadI64($l0 + 672);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l0 + 656) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 752, 0);
__storeI32($l0 + 660, 0);
__storeI32($l0 + 656, $l4);
__storeI64($l0 + 664, $l3);
__storeI64($l0 + 672, $l6);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
