<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2593 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = __ltu64($l3, $l4);
if ($t0) { break 1; }
$t1 = __ltu64($l1, $l4);
if ($t1) { break 1; }
do {
$t2 = __ltu64($l4, 32);
if ($t2) { break 1; }
$l5 = 0;
do {
$t3 = __ltu64($l4, 64);
if ($t3) { break 1; }
$l6 = (__ltu64($l3, $l1)) ? $l3 : $l1;
$l1 = __add64($l4, -64);
$l5 = 0;
$l7 = $l2;
$l8 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = __ltu64($l1, $l5);
if ($t4) { break 2; }
$l3 = __add64($l5, 64);
$t5 = __ltu64($l6, $l3);
if ($t5) { break 2; }
$t6 = __loadI64($l7 + 24);
__storeI64($l8 + 24, $t6);
$t7 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t7);
$t8 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t8);
$t9 = __loadI64($l7);
__storeI64($l8, $t9);
$t10 = __loadI64((($l7 + 56) & 0xFFFFFFFF));
__storeI64((($l8 + 56) & 0xFFFFFFFF), $t10);
$t11 = __loadI64((($l7 + 48) & 0xFFFFFFFF));
__storeI64((($l8 + 48) & 0xFFFFFFFF), $t11);
$t12 = __loadI64((($l7 + 40) & 0xFFFFFFFF));
__storeI64((($l8 + 40) & 0xFFFFFFFF), $t12);
$t13 = __loadI64((($l7 + 32) & 0xFFFFFFFF));
__storeI64((($l8 + 32) & 0xFFFFFFFF), $t13);
$l7 = ($l7 + 64) & 0xFFFFFFFF;
$l8 = ($l8 + 64) & 0xFFFFFFFF;
$l5 = $l3;
continue 1;
}
} while (false);
do {
do {
$l3 = $l5 | 32;
$t14 = !__ltu64($l4, $l3);
if ($t14) { break 1; }
$l3 = $l5;
break 2;
} while (false);
$l8 = ($l5 & 0xFFFFFFFF);
$l7 = ($l0 + $l8) & 0xFFFFFFFF;
$l8 = ($l2 + $l8) & 0xFFFFFFFF;
$t15 = __loadI64($l8 + 24);
__storeI64($l7 + 24, $t15);
$t16 = __loadI64($l8 + 16);
__storeI64($l7 + 16, $t16);
$t17 = __loadI64($l8 + 8);
__storeI64($l7 + 8, $t17);
$t18 = __loadI64($l8);
__storeI64($l7, $t18);
} while (false);
$t19 = !__ltu64($l3, $l4);
if ($t19) { break 2; }
$l8 = ((($l4 & 0xFFFFFFFF)) + 4294967264) & 0xFFFFFFFF;
$l7 = ($l0 + $l8) & 0xFFFFFFFF;
$l8 = ($l2 + $l8) & 0xFFFFFFFF;
$t20 = __loadI64($l8 + 24);
__storeI64($l7 + 24, $t20);
$t21 = __loadI64($l8 + 16);
__storeI64($l7 + 16, $t21);
$t22 = __loadI64($l8 + 8);
__storeI64($l7 + 8, $t22);
$t23 = __loadI64($l8);
__storeI64($l7, $t23);
return;
} while (false);
do {
$t24 = __ltu64($l4, 16);
if ($t24) { break 1; }
$t25 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t25);
$t26 = __loadI64($l2);
__storeI64($l0, $t26);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967280) & 0xFFFFFFFF;
$l8 = ($l0 + $l7) & 0xFFFFFFFF;
$l7 = ($l2 + $l7) & 0xFFFFFFFF;
$t27 = __loadI64($l7);
__storeI64($l8, $t27);
$t28 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t28);
return;
} while (false);
do {
$t29 = __ltu64($l4, 8);
if ($t29) { break 1; }
$t30 = __loadI64($l2);
__storeI64($l0, $t30);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t31 = __loadI64((($l2 + $l7) & 0xFFFFFFFF));
__storeI64((($l0 + $l7) & 0xFFFFFFFF), $t31);
return;
} while (false);
do {
$t32 = __ltu64($l4, 4);
if ($t32) { break 1; }
$t33 = __loadI32($l2);
__storeI32($l0, $t33);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t34 = __loadI32((($l2 + $l7) & 0xFFFFFFFF));
__storeI32((($l0 + $l7) & 0xFFFFFFFF), $t34);
return;
} while (false);
do {
$t35 = __ltu64($l4, 2);
if ($t35) { break 1; }
$t36 = __loadI3216U($l2);
__storeI3216($l0, $t36);
$l7 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t37 = __loadI328U((($l2 + $l7) & 0xFFFFFFFF));
__storeI328((($l0 + $l7) & 0xFFFFFFFF), $t37);
return;
} while (false);
$t38 = ($l4 !== 1);
if ($t38) { break 1; }
$t39 = __loadI328U($l2);
__storeI328($l0, $t39);
} while (false);
}
}
