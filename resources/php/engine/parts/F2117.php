<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2117 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
$t0 = __ltu64($l3, $l4);
if ($t0) { break 1; }
$t1 = __ltu64($l1, $l4);
if ($t1) { break 1; }
do {
$t2 = __ltu64($l4, 32);
if ($t2) { break 1; }
$l3 = 0;
do {
$t3 = __ltu64($l4, 64);
if ($t3) { break 1; }
$l1 = __add64($l4, -64);
$l3 = 0;
$l5 = $l2;
$l6 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = __ltu64($l1, $l3);
if ($t4) { break 2; }
$t5 = __loadI64($l5 + 24);
__storeI64($l6 + 24, $t5);
$t6 = __loadI64($l5 + 16);
__storeI64($l6 + 16, $t6);
$t7 = __loadI64($l5 + 8);
__storeI64($l6 + 8, $t7);
$t8 = __loadI64($l5);
__storeI64($l6, $t8);
$t9 = __loadI64((($l5 + 56) & 0xFFFFFFFF));
__storeI64((($l6 + 56) & 0xFFFFFFFF), $t9);
$t10 = __loadI64((($l5 + 48) & 0xFFFFFFFF));
__storeI64((($l6 + 48) & 0xFFFFFFFF), $t10);
$t11 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
__storeI64((($l6 + 40) & 0xFFFFFFFF), $t11);
$t12 = __loadI64((($l5 + 32) & 0xFFFFFFFF));
__storeI64((($l6 + 32) & 0xFFFFFFFF), $t12);
$l5 = ($l5 + 64) & 0xFFFFFFFF;
$l6 = ($l6 + 64) & 0xFFFFFFFF;
$l3 = __add64($l3, 64);
continue 1;
}
} while (false);
do {
do {
$l1 = $l3 | 32;
$t13 = !__ltu64($l4, $l1);
if ($t13) { break 1; }
$l1 = $l3;
break 2;
} while (false);
$l6 = ($l3 & 0xFFFFFFFF);
$l5 = ($l0 + $l6) & 0xFFFFFFFF;
$l6 = ($l2 + $l6) & 0xFFFFFFFF;
$t14 = __loadI64($l6 + 24);
__storeI64($l5 + 24, $t14);
$t15 = __loadI64($l6 + 16);
__storeI64($l5 + 16, $t15);
$t16 = __loadI64($l6 + 8);
__storeI64($l5 + 8, $t16);
$t17 = __loadI64($l6);
__storeI64($l5, $t17);
} while (false);
$t18 = !__ltu64($l1, $l4);
if ($t18) { break 2; }
$l6 = ((($l4 & 0xFFFFFFFF)) + 4294967264) & 0xFFFFFFFF;
$l5 = ($l0 + $l6) & 0xFFFFFFFF;
$l6 = ($l2 + $l6) & 0xFFFFFFFF;
$t19 = __loadI64($l6 + 24);
__storeI64($l5 + 24, $t19);
$t20 = __loadI64($l6 + 16);
__storeI64($l5 + 16, $t20);
$t21 = __loadI64($l6 + 8);
__storeI64($l5 + 8, $t21);
$t22 = __loadI64($l6);
__storeI64($l5, $t22);
return;
} while (false);
do {
$t23 = __ltu64($l4, 16);
if ($t23) { break 1; }
$t24 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t24);
$t25 = __loadI64($l2);
__storeI64($l0, $t25);
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967280) & 0xFFFFFFFF;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$l5 = ($l2 + $l5) & 0xFFFFFFFF;
$t26 = __loadI64($l5);
__storeI64($l6, $t26);
$t27 = __loadI64($l5 + 8);
__storeI64($l6 + 8, $t27);
return;
} while (false);
do {
$t28 = __ltu64($l4, 8);
if ($t28) { break 1; }
$t29 = __loadI64($l2);
__storeI64($l0, $t29);
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t30 = __loadI64((($l2 + $l5) & 0xFFFFFFFF));
__storeI64((($l0 + $l5) & 0xFFFFFFFF), $t30);
return;
} while (false);
do {
$t31 = __ltu64($l4, 4);
if ($t31) { break 1; }
$t32 = __loadI32($l2);
__storeI32($l0, $t32);
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t33 = __loadI32((($l2 + $l5) & 0xFFFFFFFF));
__storeI32((($l0 + $l5) & 0xFFFFFFFF), $t33);
return;
} while (false);
do {
$t34 = __ltu64($l4, 2);
if ($t34) { break 1; }
$t35 = __loadI3216U($l2);
__storeI3216($l0, $t35);
$l5 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t36 = __loadI328U((($l2 + $l5) & 0xFFFFFFFF));
__storeI328((($l0 + $l5) & 0xFFFFFFFF), $t36);
return;
} while (false);
$t37 = ($l4 !== 1);
if ($t37) { break 1; }
$t38 = __loadI328U($l2);
__storeI328($l0, $t38);
} while (false);
}
}
