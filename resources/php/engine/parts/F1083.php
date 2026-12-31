<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1083 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 16);
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l1 : $t0;
do {
do {
do {
do {
do {
$t2 = __loadI64($l1 + 8);
$l4 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t2;
$t3 = ($l4 !== 10);
if ($t3) { break 1; }
$t4 = F20::run($l6, 271642, 10);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, 11);
$l5 = 0;
__storeI32($l3 + 60, 0);
__storeI32($l3 + 56, 301584);
do {
do {
$t6 = F165::run($l1, ($l3 + 56) & 0xFFFFFFFF);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$l4 = __add64($l4, -15);
$t8 = __ltu64(8, $l4);
if ($t8) { break 6; }
do {
do {
$t9 = ($l4 & 0xFFFFFFFF);
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 8; } elseif ($t9 === 2) { break 2; } elseif ($t9 === 3) { break 8; } elseif ($t9 === 4) { break 4; } elseif ($t9 === 5) { break 8; } elseif ($t9 === 6) { break 8; } elseif ($t9 === 7) { break 8; } elseif ($t9 === 8) { break 6; } else { break 1; }
} while (false);
do {
$t10 = __loadI328U((($l6 + 11) & 0xFFFFFFFF));
$l7 = $t10;
$t11 = ($l7 === 99);
if ($t11) { break 1; }
$t12 = ($l7 !== 115);
if ($t12) { break 8; }
$t13 = F20::run($l6, 269707, 15);
$t14 = $t13;
if ($t14) { break 8; }
break 7;
} while (false);
$t15 = F20::run($l6, 266946, 15);
$t16 = $t15;
if ($t16) { break 7; }
break 6;
} while (false);
do {
do {
$t17 = __loadI328U((($l6 + 11) & 0xFFFFFFFF));
$t18 = ($t17 + 4294967185) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 8; } elseif ($t18 === 2) { break 8; } elseif ($t18 === 3) { break 1; } else { break 8; }
} while (false);
$t19 = F20::run($l6, 265076, 17);
$t20 = $t19;
if ($t20) { break 7; }
break 6;
} while (false);
$t21 = F20::run($l6, 267418, 17);
$t22 = $t21;
if ($t22) { break 6; }
break 5;
} while (false);
$t23 = ($l4 !== 23);
if ($t23) { break 5; }
$t24 = F20::run($l6, 266938, 23);
$t25 = ($t24 === 0);
if ($t25) { break 3; }
break 5;
} while (false);
$t26 = F20::run($l6, 267228, 19);
$t27 = $t26;
if ($t27) { break 4; }
break 3;
} while (false);
$t28 = __loadI32($l0);
$t29 = __loadI64($l0 + 8);
$t30 = __loadI64($l0 + 16);
F69::run($t28, $t29, $t30);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$l5 = 0;
break 3;
} while (false);
$t31 = F20::run($l6, 266938, 23);
$t32 = $t31;
if ($t32) { break 2; }
} while (false);
$t33 = __loadI64($l1 + 16);
$l4 = $t33;
__storeI64($l3 + 48, $l4);
$t34 = __loadI64($l1 + 8);
__storeI64($l3 + 40, $t34);
$t35 = __loadI64($l1);
__storeI64($l3 + 32, $t35);
do {
do {
$t36 = ($l4 > 0);
if ($t36) { break 1; }
$t37 = ($l4 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F179::run(($l3 + 32) & 0xFFFFFFFF);
} while (false);
$t38 = __loadI64($l2 + 16);
$l4 = $t38;
__storeI64($l3 + 24, $l4);
$t39 = __loadI64($l2 + 8);
__storeI64($l3 + 16, $t39);
$t40 = __loadI64($l2);
__storeI64($l3 + 8, $t40);
do {
do {
$t41 = ($l4 > 0);
if ($t41) { break 1; }
$t42 = ($l4 !== -5764607523034234880);
if ($t42) { break 2; }
} while (false);
F179::run(($l3 + 8) & 0xFFFFFFFF);
$t43 = __loadI64($l3 + 24);
$l4 = $t43;
} while (false);
$t44 = __loadI32($l3 + 32);
$t45 = __loadI32($l3 + 36);
$t46 = __loadI64($l3 + 40);
$t47 = __loadI64($l3 + 48);
$t48 = __loadI32($l3 + 8);
$t49 = __loadI32($l3 + 12);
$t50 = __loadI64($l3 + 16);
F1076::run($l0, $t44, $t45, $t46, $t47, $t48, $t49, $t50, $l4);
$l5 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return $l5;
}
}
