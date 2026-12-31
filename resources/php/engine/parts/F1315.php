<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1315 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F492::run($l2, $l3);
$l5 = $t0;
$t1 = (($l5 & 255) !== 1);
if ($t1) { break 1; }
$l6 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$l6 = 0;
$t2 = __loadI64($l0 + 8);
$l7 = $t2;
$t3 = __ltu64(65534, $l7);
if ($t3) { break 1; }
$t4 = __loadI64($l3 + 16);
$l8 = $t4;
__storeI64($l4 + 72, $l8);
$t5 = __loadI64($l3 + 8);
__storeI64($l4 + 64, $t5);
$t6 = __loadI64($l3);
__storeI64($l4 + 56, $t6);
do {
do {
$t7 = ($l8 > 0);
if ($t7) { break 1; }
$t8 = ($l8 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F179::run(($l4 + 56) & 0xFFFFFFFF);
$t9 = __loadI64($l4 + 72);
$l8 = $t9;
} while (false);
$t10 = __loadI32($l4 + 56);
$l9 = $t10;
$l10 = 0;
do {
$t11 = __loadI64($l4 + 64);
$l11 = $t11;
$l3 = (int)(($l8 < -6917529027641081856));
$l5 = ($l3) ? ((__shru64($l8, 56)) & 31) : $l11;
$t12 = ($l5 === 0);
if ($t12) { break 1; }
$l12 = ($l3) ? (($l4 + 56) & 0xFFFFFFFF) : $l9;
$t13 = __loadI648U($l12);
$t14 = __loadI648U((($l12 + (((__shru64($l5, 1)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t15 = __loadI648U((((($l12 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l13 = __add64((__add64((__add64((__mul64($l5, 67)), $t13)), (__mul64($t14, 31)))), (__mul64($t15, 7)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l13 & 255;
$l3 = ($l13 & 0xFFFFFFFF);
$t16 = __loadI3216U((((($l3 << (1 & 31)) & 0xFFFFFFFF) + 380628) & 0xFFFFFFFF));
$l6 = $t16;
$t17 = ($l6 === 0);
if ($t17) { break 2; }
do {
$t18 = __loadI648U((($l3 + 381140) & 0xFFFFFFFF));
$t19 = ($l5 !== $t18);
if ($t19) { break 1; }
do {
$t20 = !__ltu64((__add64($l5, $l6)), 403);
if ($t20) { break 1; }
$t21 = F920::run(($l6 + 285376) & 0xFFFFFFFF, $l5, $l12, $l5);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 2; }
$t23 = __loadI32((((($l3 << (2 & 31)) & 0xFFFFFFFF) + 379604) & 0xFFFFFFFF));
$l10 = $t23;
break 4;
} while (false);
F41::run(1121493290, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t24 = __loadI32($l1);
$l3 = $t24;
do {
$t25 = __loadI64($l1 + 8);
$l5 = $t25;
$t26 = __loadI64($l1 + 16);
$l13 = $t26;
$t27 = __ltu64($l5, $l13);
if ($t27) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l3, $l5, $l13, 4, 2425056533);
$t28 = __loadI32($l4 + 16);
$l3 = $t28;
$t29 = __loadI64($l4 + 24);
$l13 = $t29;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l13);
__storeI32($l1, $l3);
} while (false);
__storeI64($l1 + 8, __add64($l5, 1));
__storeI32((($l3 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$t30 = __loadI64($l4 + 56);
__storeI64($l4 + 32, $t30);
$t31 = __loadI64($l4 + 64);
__storeI64($l4 + 40, $t31);
$t32 = __loadI64($l4 + 72);
$l5 = $t32;
__storeI64($l4 + 48, $l5);
do {
do {
$t33 = ($l5 > 0);
if ($t33) { break 1; }
$t34 = ($l5 !== -5764607523034234880);
if ($t34) { break 2; }
} while (false);
F179::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
$l6 = ($l7 & 0xFFFFFFFF);
$t35 = __loadI32($l0);
$l3 = $t35;
do {
$t36 = __loadI64($l0 + 16);
$l5 = $t36;
$t37 = __ltu64($l7, $l5);
if ($t37) { break 1; }
F68::run($l4, $l3, $l7, $l5, 24, 2425056533);
$t38 = __loadI32($l4);
$l3 = $t38;
$t39 = __loadI64($l4 + 8);
$l5 = $t39;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0, $l3);
} while (false);
__storeI64($l0 + 8, __add64($l7, 1));
$l3 = ($l3 + (__mul32($l6, 24))) & 0xFFFFFFFF;
$t40 = __loadI64($l4 + 48);
__storeI64($l3 + 16, $t40);
$t41 = __loadI64($l4 + 40);
__storeI64($l3 + 8, $t41);
$t42 = __loadI64($l4 + 32);
__storeI64($l3, $t42);
$t43 = __loadI32($l4 + 60);
F403::run($l2, $l9, $t43, $l11, $l8, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l6;
}
}
