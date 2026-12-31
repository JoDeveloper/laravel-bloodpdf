<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2068 {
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
$t1 = F2051::run($l0, $l1, $t0);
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
F2069::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l1, $l5);
$t10 = __loadI64($l4 + 40);
$t11 = ($t10 & 0xFFFFFFFF);
if ($t11 === 0) { break 12; } elseif ($t11 === 1) { break 13; } elseif ($t11 === 2) { break 11; } else { break 12; }
} while (false);
$t12 = (((($l8 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t12) { break 2; }
} while (false);
F2070::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l5);
$l6 = 13;
$t13 = __loadI32($l4 + 8);
$t14 = $t13;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 3; } elseif ($t14 === 2) { break 11; } else { break 2; }
} while (false);
$l6 = 13;
$t15 = ($l8 === 102);
if ($t15) { break 4; }
$t16 = ($l8 === 110);
if ($t16) { break 5; }
$t17 = ($l8 !== 116);
if ($t17) { break 10; }
$t18 = __ltu64((__sub64($l1, $l5)), 4);
if ($t18) { break 3; }
$t19 = __loadI32($l7);
$t20 = ($t19 !== 1702195828);
if ($t20) { break 10; }
$l5 = __add64($l5, 4);
$t21 = F2055::run($l0, $l1, $l5);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 10; }
__storeI64($l2, $l5);
$l6 = 8;
break 10;
} while (false);
$t23 = __loadI64($l4 + 16);
$l5 = $t23;
$t24 = F2055::run($l0, $l1, $l5);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 9; }
__storeI64($l2, $l5);
$l6 = 7;
break 9;
} while (false);
$l6 = ($l3 & 255) ? 11 : 13;
break 8;
} while (false);
$t26 = (($l3 & 255) === 0);
if ($t26) { break 7; }
$t27 = F2071::run($l0, $l1, $l5, 1702195828);
$l6 = ($t27 & 1) ? 11 : 13;
break 7;
} while (false);
$t28 = F2072::run($l0, $l1, $l5);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 2; }
$l9 = __add64($l5, 5);
$t30 = F2055::run($l0, $l1, $l9);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 2; }
__storeI64($l2, $l9);
$l6 = 9;
break 6;
} while (false);
do {
$t32 = __ltu64((__sub64($l1, $l5)), 4);
if ($t32) { break 1; }
$t33 = __loadI32($l7);
$t34 = ($t33 !== 1819047278);
if ($t34) { break 6; }
$l5 = __add64($l5, 4);
$t35 = F2055::run($l0, $l1, $l5);
$t36 = (($t35 & 1) === 0);
if ($t36) { break 6; }
__storeI64($l2, $l5);
$l6 = 10;
break 6;
} while (false);
$t37 = (($l3 & 255) === 0);
if ($t37) { break 5; }
$t38 = F2071::run($l0, $l1, $l5, 1819047278);
$l6 = ($t38 & 1) ? 11 : 13;
break 5;
} while (false);
$t39 = (($l3 & 255) === 0);
if ($t39) { break 4; }
$t40 = !__ltu64((__sub64($l1, $l5)), 5);
if ($t40) { break 4; }
$t41 = F2071::run($l0, $l1, __add64($l5, 1), 1702063201);
$l6 = ($t41 & 1) ? 11 : 13;
break 4;
} while (false);
do {
do {
$t42 = F2073::run($l0, $l1, __add64($l5, 1));
$l9 = $t42;
$t43 = !__ltu64($l9, $l1);
if ($t43) { break 1; }
$t44 = __loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = ($t44 !== 34);
if ($t45) { break 1; }
$l1 = __add64($l9, 1);
break 2;
} while (false);
F2074::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, $l9, 0, ($l4 + 63) & 0xFFFFFFFF);
$t46 = __loadI64($l4 + 32);
$t47 = __loadI64($l4 + 24);
$l1 = (($t47 === 0)) ? $t46 : $l5;
} while (false);
$l6 = 13;
$t48 = ($l1 === $l5);
if ($t48) { break 3; }
__storeI64($l2, $l1);
$l6 = 6;
break 3;
} while (false);
$l6 = 13;
break 2;
} while (false);
$t49 = __loadI64($l4 + 48);
__storeI64($l2, $t49);
$l6 = 6;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l6;
}
}
