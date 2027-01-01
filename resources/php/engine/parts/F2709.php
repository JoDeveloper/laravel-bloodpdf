<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2709 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l2);
$t1 = F2602::run($l0, $l1, $t0);
$l5 = $t1;
__storeI64($l2, $l5);
$l6 = 11;
do {
$t2 = !__ltu64($l5, $l1);
if ($t2) { break 1; }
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
do {
do {
do {
do {
do {
$l7 = ($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI328U($l7);
$l8 = $t3;
$t4 = ($l8 + 4294967252) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 5; } else { break 1; }
} while (false);
do {
do {
do {
$t5 = ($l8 + 4294967205) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 6; } elseif ($t5 === 2) { break 3; } else { break 1; }
} while (false);
do {
do {
do {
$t6 = ($l8 + 4294967173) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 8; } elseif ($t6 === 2) { break 3; } else { break 1; }
} while (false);
$t7 = ($l8 === 34);
if ($t7) { break 6; }
$t8 = ($l8 !== 58);
if ($t8) { break 7; }
__storeI64($l2, __add64($l5, 1));
$l6 = 5;
break 19;
} while (false);
__storeI64($l2, __add64($l5, 1));
$l6 = 0;
break 18;
} while (false);
__storeI64($l2, __add64($l5, 1));
$l6 = 1;
break 17;
} while (false);
__storeI64($l2, __add64($l5, 1));
$l6 = 2;
break 16;
} while (false);
__storeI64($l2, __add64($l5, 1));
$l6 = 3;
break 15;
} while (false);
__storeI64($l2, __add64($l5, 1));
$l6 = 4;
break 14;
} while (false);
$t9 = (($l3 & 255) === 0);
if ($t9) { break 10; }
F2627::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l1, $l5);
$t10 = __loadI64($l4 + 40);
$l1 = $t10;
$t11 = __ltu64(1, $l1);
if ($t11) { break 11; }
$t12 = ($l1 & 0xFFFFFFFF);
if ($t12 === 0) { break 12; } elseif ($t12 === 1) { break 13; } else { break 12; }
} while (false);
$t13 = (((($l8 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t13) { break 2; }
} while (false);
F2662::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l5);
$l6 = 13;
$t14 = __loadI64($l4 + 8);
$l5 = $t14;
$t15 = __ltu64(1, $l5);
if ($t15) { break 11; }
$t16 = ($l5 & 0xFFFFFFFF);
if ($t16 === 0) { break 2; } elseif ($t16 === 1) { break 3; } else { break 2; }
} while (false);
$l6 = 13;
$t17 = ($l8 === 102);
if ($t17) { break 4; }
$t18 = ($l8 === 110);
if ($t18) { break 5; }
$t19 = ($l8 !== 116);
if ($t19) { break 10; }
$t20 = __ltu64((__sub64($l1, $l5)), 4);
if ($t20) { break 3; }
$t21 = __loadI32($l7);
$t22 = ($t21 !== 1702195828);
if ($t22) { break 10; }
$l5 = __add64($l5, 4);
$t23 = F2606::run($l0, $l1, $l5);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 10; }
__storeI64($l2, $l5);
$l6 = 8;
break 10;
} while (false);
$t25 = __loadI64($l4 + 16);
$l5 = $t25;
$t26 = F2606::run($l0, $l1, $l5);
$t27 = (($t26 & 1) === 0);
if ($t27) { break 9; }
__storeI64($l2, $l5);
$l6 = 7;
break 9;
} while (false);
$l6 = ($l3 & 255) ? 11 : 13;
break 8;
} while (false);
$t28 = (($l3 & 255) === 0);
if ($t28) { break 7; }
$t29 = F2710::run($l0, $l1, $l5, 1702195828);
$l6 = ($t29 & 1) ? 11 : 13;
break 7;
} while (false);
$t30 = F2711::run($l0, $l1, $l5);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 2; }
$l9 = __add64($l5, 5);
$t32 = F2606::run($l0, $l1, $l9);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 2; }
__storeI64($l2, $l9);
$l6 = 9;
break 6;
} while (false);
do {
$t34 = __ltu64((__sub64($l1, $l5)), 4);
if ($t34) { break 1; }
$t35 = __loadI32($l7);
$t36 = ($t35 !== 1819047278);
if ($t36) { break 6; }
$l5 = __add64($l5, 4);
$t37 = F2606::run($l0, $l1, $l5);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 6; }
__storeI64($l2, $l5);
$l6 = 10;
break 6;
} while (false);
$t39 = (($l3 & 255) === 0);
if ($t39) { break 5; }
$t40 = F2710::run($l0, $l1, $l5, 1819047278);
$l6 = ($t40 & 1) ? 11 : 13;
break 5;
} while (false);
$t41 = (($l3 & 255) === 0);
if ($t41) { break 4; }
$t42 = !__ltu64((__sub64($l1, $l5)), 5);
if ($t42) { break 4; }
$t43 = F2710::run($l0, $l1, __add64($l5, 1), 1702063201);
$l6 = ($t43 & 1) ? 11 : 13;
break 4;
} while (false);
do {
do {
$t44 = F2620::run($l0, $l1, __add64($l5, 1));
$l9 = $t44;
$t45 = !__ltu64($l9, $l1);
if ($t45) { break 1; }
$t46 = __loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t47 = ($t46 !== 34);
if ($t47) { break 1; }
$l1 = __add64($l9, 1);
break 2;
} while (false);
F2626::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, $l9, 0, ($l4 + 63) & 0xFFFFFFFF);
$t48 = __loadI64($l4 + 32);
$t49 = __loadI64($l4 + 24);
$l1 = (($t49 === 0)) ? $t48 : $l5;
} while (false);
$l6 = 13;
$t50 = ($l1 === $l5);
if ($t50) { break 3; }
__storeI64($l2, $l1);
$l6 = 6;
break 3;
} while (false);
$l6 = 13;
break 2;
} while (false);
$t51 = __loadI64($l4 + 48);
__storeI64($l2, $t51);
$l6 = 6;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l6;
}
}
