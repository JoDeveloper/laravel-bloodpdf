<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1038 {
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
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 24, 0);
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3 = !__ltu64($l3, $l5);
if ($t3) { break 1; }
do {
$l7 = ($l3 & 0xFFFFFFFF);
$l4 = ($l6 + $l7) & 0xFFFFFFFF;
$t4 = __loadI328U($l4);
$l8 = $t4;
$t5 = ($l8 > 32);
if ($t5) { break 1; }
$t6 = (((((__shru64(4294981120, $l8)) & 0xFFFFFFFF)) & 1) === 0);
if ($t6) { break 1; }
$l3 = __add64($l3, 1);
continue 7;
} while (false);
$t7 = ($l8 !== 46);
if ($t7) { break 2; }
$l4 = ($l6 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = ($l5 !== $l3);
if ($t8) { break 1; }
$l3 = $l5;
break 7;
} while (false);
$t9 = __loadI328U($l4);
$t10 = ($t9 !== 46);
if ($t10) { break 6; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
do {
$t11 = __loadI64($l2 + 32);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
$t13 = __loadI32($l2 + 24);
$t14 = __loadI64($l2 + 40);
F347::run($t13, 0, $t14);
__storeI328($l0, 0);
break 3;
} while (false);
__storeI328($l0, 1);
$t15 = __loadI64($l2 + 24);
__storeI64($l0 + 8, $t15);
$t16 = __loadI64($l2 + 32);
__storeI64($l0 + 16, $t16);
$t17 = __loadI64($l2 + 40);
__storeI64($l0 + 24, $t17);
break 2;
} while (false);
$t18 = F2060::run($l8);
$l7 = $t18;
do {
do {
$t19 = (__s32((__s8_32($l8 & 255))) < __s32(0));
if ($t19) { break 1; }
$t20 = (($l7 & 1) === 0);
if ($t20) { break 2; }
} while (false);
$l9 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = ($l5 !== $l9);
if ($t21) { break 1; }
$l9 = $l5;
break 5;
} while (false);
do {
$t22 = __loadI328S($l4);
$l8 = $t22;
$t23 = F2060::run($l8);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = (__s32($l8) > __s32(4294967295));
if ($t25) { break 5; }
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t26 = __loadI32($l2 + 24);
$t27 = __loadI64($l2 + 32);
$t28 = __loadI64($l2 + 40);
F347::run($t26, $t27, $t28);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F67::run($l2, $l1, $l3, $l9);
$t29 = __loadI64($l2);
$l3 = $t29;
$t30 = __loadI64($l2 + 8);
$l10 = $t30;
$t31 = __loadI64($l2 + 16);
$l11 = $t31;
$t32 = F74::run(($l2 + 24) & 0xFFFFFFFF, 24, 2169310339);
$l4 = $t32;
__storeI64($l4 + 16, $l11);
__storeI64($l4 + 8, $l10);
__storeI64($l4, $l3);
$l3 = $l9;
continue 2;
} while (false);
$t33 = F283::run(($l2 + 24) & 0xFFFFFFFF, 24, 2169310339);
$l4 = $t33;
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 1);
__storeI32($l4 + 4, 0);
__storeI32($l4, 1088644);
$t34 = __loadI64($l2 + 32);
__storeI64($l2 + 32, __add64($t34, 1));
continue 1;
}
}
}
