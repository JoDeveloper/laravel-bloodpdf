<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2085 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 3200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
$t0 = __loadI32($l0 + 3612);
$t1 = ($t0 < 560);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 1624);
$l4 = $t2;
$l5 = $l1;
$t3 = !__ltu64($l5, $l4);
if ($t3) { break 4; }
$t4 = __loadI32($l0 + 1616);
$l6 = $t4;
$l7 = ($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t5 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
F814::run($l3, ($l0 + 1472) & 0xFFFFFFFF, $l1);
$t7 = __loadI64($l3 + 16);
$l8 = $t7;
__storeI64($l3 + 3168, $l8);
$t8 = __loadI64($l3 + 8);
$l9 = $t8;
__storeI64($l3 + 3160, $l9);
$t9 = __loadI32($l3 + 4);
__storeI32($l3 + 3156, $t9);
$t10 = __loadI32($l3);
$l10 = $t10;
__storeI32($l3 + 3152, $l10);
do {
$t11 = __loadI328U((($l7 + 27) & 0xFFFFFFFF));
$t12 = F1119::run(($l3 + 3152) & 0xFFFFFFFF, $t11);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = ($l8 < 1);
if ($t14) { break 2; }
F64::run(($l3 + 3152) & 0xFFFFFFFF);
break 2;
} while (false);
$l11 = 0;
do {
$l12 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l12) ? ((__shru64($l8, 56)) & 31) : $l9), -2);
$t15 = __ltu64(1, $l9);
if ($t15) { break 1; }
$l10 = ($l12) ? (($l3 + 3152) & 0xFFFFFFFF) : $l10;
do {
do {
$t16 = ($l9 & 0xFFFFFFFF);
if ($t16 === 0) { break 1; } elseif ($t16 === 1) { break 2; } else { break 1; }
} while (false);
$t17 = __loadI3216U($l10);
$t18 = ($t17 !== 29282);
if ($t18) { break 2; }
$t19 = ($l8 < 1);
if ($t19) { break 3; }
F64::run(($l3 + 3152) & 0xFFFFFFFF);
break 3;
} while (false);
$t20 = F21::run($l10, 1053963, 3);
$l11 = (int)(($t20 === 0));
} while (false);
do {
$t21 = ($l8 < 1);
if ($t21) { break 1; }
F64::run(($l3 + 3152) & 0xFFFFFFFF);
} while (false);
$t22 = $l11;
if ($t22) { break 1; }
$l10 = 0;
do {
$t23 = __loadI64($l0 + 1424);
$t24 = !__ltu64($l5, $t23);
if ($t24) { break 1; }
$t25 = __loadI32($l0 + 1416);
$t26 = __loadI32((($t25 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t26;
} while (false);
F500::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l10);
do {
$t27 = __loadI328U($l3 + 3059);
$l11 = $t27;
$t28 = ($l11 < 19);
if ($t28) { break 1; }
F805::run(($l3 + 24) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t29 = (($l2 & 1) === 0);
if ($t29) { break 1; }
do {
$t30 = __loadI64($l3 + 2616);
$l8 = $t30;
$t31 = __loadI64($l3 + 2608);
$t32 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t31) === 0);
if ($t32) { break 1; }
$t33 = __loadI328U($l0 + 3669);
$t34 = $t33 & 1;
if ($t34) { break 1; }
F805::run(($l3 + 24) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI328($l3 + 3111, 0);
__storeI328($l3 + 3060, 0);
} while (false);
$l2 = ($l7 + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = __loadI32($l2);
$l2 = $t35;
$t36 = ($l2 === 4294967295);
if ($t36) { break 2; }
$t37 = !__ltu64($l2, $l4);
if ($t37) { break 4; }
$l7 = ($l6 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t38 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t39 = ($t38 === 1);
if ($t39) { break 2; }
$l2 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t40 = ($l11 === 18);
if ($t40) { break 1; }
do {
$t41 = ($l2 !== 4294967295);
if ($t41) { break 1; }
$t42 = ($l11 === 2);
if ($t42) { break 3; }
} while (false);
__storeI328($l3 + 3059, 0);
} while (false);
$t43 = ($l2 === 4294967295);
if ($t43) { break 1; }
$t44 = __loadI32($l3 + 1352);
$t45 = __loadI64($l3 + 1360);
$t46 = __loadI64($l3 + 1368);
F876::run($t44, $t45, $t46);
__storeI64($l3 + 1368, 0);
__storeI64($l3 + 1360, 0);
__storeI64($l3 + 1352, 0);
do {
$t47 = __loadI328U($l3 + 360);
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
F864::run(($l3 + 360) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 1496, 0);
__storeI328($l3 + 360, 0);
__storeI64($l3 + 1504, 0);
__storeI328($l3 + 1512, 0);
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1600, 0);
__storeI328($l3 + 3071, 0);
__storeI328($l3 + 3064, 0);
__storeI3216($l3 + 3062, 0);
__storeI64($l3 + 2952, 0);
__storeI328($l3 + 1608, 4);
do {
$t49 = __loadI328U($l3 + 24);
$t50 = (((($t49 + 4294967291) & 0xFFFFFFFF) & 255) > 1);
if ($t50) { break 1; }
F1049::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 3032, 0);
__storeI328($l3 + 24, 0);
} while (false);
$t51 = F74::run(($l0 + 3320) & 0xFFFFFFFF, 8, 3707274973);
$l2 = $t51;
__storeI32($l2 + 4, $l10);
__storeI32($l2, $l1);
$t52 = __loadI328U($l0 + 3665);
$t53 = __loadI328U($l0 + 3669);
__storeI328($l0 + 3665, ($t52 | $t53) & 1);
$t54 = F139::run($l0, ($l3 + 24) & 0xFFFFFFFF);
$l6 = $t54;
$t55 = __loadI64($l0 + 1424);
$l4 = $t55;
$t56 = !__ltu64($l5, $l4);
if ($t56) { break 3; }
$t57 = __loadI32($l0 + 1416);
$l2 = $t57;
do {
$t58 = __loadI64($l0 + 1432);
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
__storeI64($l3 + 3192, 0);
__storeI64($l3 + 3184, $l4);
__storeI32($l3 + 3180, 0);
__storeI32($l3 + 3176, $l2);
F528::run(($l3 + 3176) & 0xFFFFFFFF, $l4, $l4, 3707274973);
$t60 = __loadI32($l3 + 3176);
$l2 = $t60;
$t61 = __loadI64($l3 + 3184);
$l4 = $t61;
$t62 = __loadI64($l3 + 3192);
__storeI64($l0 + 1432, $t62);
__storeI64($l0 + 1424, $l4);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l2);
} while (false);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 3200) & 0xFFFFFFFF;
return;
} while (false);
F48::run(488982825, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1853637486, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1853637486, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
