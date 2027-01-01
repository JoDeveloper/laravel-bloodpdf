<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1762 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = __loadI328U($l1 + 12);
$l4 = $t0;
$t1 = ($l4 === 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l2 + 12);
$l5 = $t2;
$t3 = ($l5 !== 1);
if ($t3) { break 2; }
} while (false);
__storeI64($l0, 0);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 7, 0);
return;
} while (false);
$l6 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = __loadF64($l1);
$l7 = $t4;
$t5 = ($l7 <= (0.0));
if ($t5) { break 1; }
$l6 = 0.0;
$t6 = __loadF64($l2);
$l8 = $t6;
$t7 = ($l8 <= (0.0));
if ($t7) { break 2; }
$t8 = $l4;
if ($t8) { break 6; }
$t9 = ($l5 === 0);
if ($t9) { break 3; }
break 5;
} while (false);
$l1 = 0;
$t10 = __loadF64($l2);
$l8 = $t10;
$t11 = (((int)(($l8 <= (0.0)))) === 0);
if ($t11) { break 3; }
break 8;
} while (false);
$t12 = $l4;
if ($t12) { break 5; }
} while (false);
$l1 = 0;
break 6;
} while (false);
$l3 = 0;
$l9 = 0;
$l10 = 0;
$t13 = ($l5 === 0);
if ($t13) { break 6; }
} while (false);
$t14 = __loadI328U($l2 + 15);
$l4 = $t14;
$t15 = __loadI328U($l2 + 14);
$l1 = $t15;
$t16 = __loadI328U($l2 + 13);
$l3 = $t16;
$t17 = __loadI32($l2 + 8);
$l10 = $t17;
$l9 = $l5;
$l6 = $l8;
break 5;
} while (false);
$t18 = $l5;
if ($t18) { break 2; }
} while (false);
__storeI328($l0 + 16, 1);
$t19 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t19);
$t20 = __loadI64($l1);
__storeI64($l0, $t20);
return;
} while (false);
do {
$t21 = F1769::run($l1, $l2);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
$t23 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t23);
$t24 = __loadI64($l1);
__storeI64($l0, $t24);
__storeI328($l0 + 16, ($l3 ^ 4294967295) & 1);
return;
} while (false);
$t25 = F1770::run($l7, $l4);
$l4 = $t25;
$t26 = F1770::run($l8, $l5);
$l5 = $t26;
do {
$t27 = (($l3 & 1) === 0);
if ($t27) { break 1; }
do {
$t28 = (__s32($l4) <= __s32($l5));
if ($t28) { break 1; }
__storeI328($l0 + 16, 1);
$t29 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t29);
$t30 = __loadI64($l1);
__storeI64($l0, $t30);
return;
} while (false);
__storeI328($l0 + 16, 0);
$t31 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t31);
$t32 = __loadI64($l2);
__storeI64($l0, $t32);
return;
} while (false);
do {
$t33 = (__s32($l4) < __s32($l5));
if ($t33) { break 1; }
__storeI328($l0 + 16, 1);
$t34 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t34);
$t35 = __loadI64($l1);
__storeI64($l0, $t35);
return;
} while (false);
__storeI328($l0 + 16, 0);
$t36 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t36);
$t37 = __loadI64($l2);
__storeI64($l0, $t37);
return;
} while (false);
$l3 = 0;
$l9 = 0;
$l10 = 0;
} while (false);
__storeI328($l0 + 16, 0);
__storeI328($l0 + 15, $l4);
__storeI328($l0 + 14, $l1);
__storeI328($l0 + 13, $l3);
__storeI328($l0 + 12, $l9);
__storeI32($l0 + 8, $l10);
__storeF64($l0, $l6);
}
}
