<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1095 {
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
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = __ltu64($l3, 4);
if ($t0) { break 1; }
$t1 = __loadI328U($l2);
$t2 = ($t1 !== 255);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 !== 216);
if ($t4) { break 1; }
$l5 = ($l0 + 56) & 0xFFFFFFFF;
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l7 = 2;
$l8 = 0;
break 2;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 23);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 266462);
break 2;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !__ltu64($l7, $l3);
if ($t5) { break 2; }
do {
$l9 = ($l7 & 0xFFFFFFFF);
$t6 = __loadI328U((($l2 + $l9) & 0xFFFFFFFF));
$t7 = ($t6 === 255);
if ($t7) { break 1; }
$l7 = __add64($l7, 1);
continue 2;
} while (false);
$l9 = ($l6 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l7;
$t8 = ($l3 === $l10);
if ($t8) { break 3; }
$l7 = __add64($l10, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t9 = __loadI328U($l9);
$l11 = $t9;
$t10 = ($l11 === 255);
if ($t10) { continue 1; }
break;
}
$t11 = ($l11 < 2);
if ($t11) { continue 1; }
do {
$t12 = (((($l11 + 48) & 0xFFFFFFFF) & 255) > 9);
if ($t12) { break 1; }
$t13 = ($l11 !== 217);
if ($t13) { continue 2; }
break 3;
} while (false);
do {
$l12 = __add64($l10, 3);
$t14 = !__ltu64($l3, $l12);
if ($t14) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 264169);
break 4;
} while (false);
do {
do {
$t15 = F1096::run($l2, $l3, $l7);
$l13 = $t15;
$l14 = $l13 & 65535;
$t16 = ($l14 < 2);
if ($t16) { break 1; }
$l7 = __add64($l7, ($l13 & 65535));
$t17 = !__ltu64($l3, $l7);
if ($t17) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 34);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 268805);
break 4;
} while (false);
do {
$t18 = ($l11 !== 238);
if ($t18) { break 1; }
$t19 = ($l14 < 14);
if ($t19) { break 1; }
$t20 = __loadI328U((($l2 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t21 = ($t20 !== 65);
if ($t21) { break 1; }
$t22 = __loadI328U((($l9 + 4) & 0xFFFFFFFF));
$t23 = ($t22 !== 100);
if ($t23) { break 1; }
$t24 = __loadI328U((($l9 + 5) & 0xFFFFFFFF));
$t25 = ($t24 !== 111);
if ($t25) { break 1; }
$t26 = __loadI328U((($l9 + 6) & 0xFFFFFFFF));
$t27 = ($t26 !== 98);
if ($t27) { break 1; }
$t28 = __loadI328U((($l9 + 7) & 0xFFFFFFFF));
$l8 = ((int)(($t28 === 101))) | $l8;
} while (false);
do {
do {
$t29 = (($l11 & 252) === 192);
if ($t29) { break 1; }
$t30 = (((($l11 + 59) & 0xFFFFFFFF) & 255) < 3);
if ($t30) { break 1; }
$t31 = ((((($l11 & 251) + 55) & 0xFFFFFFFF) & 255) > 2);
if ($t31) { break 2; }
} while (false);
do {
$t32 = (($l13 & 65535) > 7);
if ($t32) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 25);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 266486);
break 5;
} while (false);
$t33 = __loadI328U((($l2 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l13 = $t33;
$t34 = F1096::run($l2, $l3, __add64($l10, 4));
$l6 = $t34;
do {
$t35 = F1096::run($l2, $l3, __add64($l10, 6));
$l14 = $t35;
$t36 = (((((16384 - $l14) & 0xFFFFFFFF) | ((16384 - $l6) & 0xFFFFFFFF)) & 65535) < 16384);
if ($t36) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 23);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 265549);
break 5;
} while (false);
$l11 = 0;
$l15 = 0;
do {
do {
do {
do {
$t37 = __loadI328U((($l9 + 8) & 0xFFFFFFFF));
$l9 = $t37;
$t38 = ($l9 + 4294967295) & 0xFFFFFFFF;
if ($t38 === 0) { break 4; } elseif ($t38 === 1) { break 2; } elseif ($t38 === 2) { break 3; } elseif ($t38 === 3) { break 1; } else { break 2; }
} while (false);
$l15 = 2;
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 32);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 263861);
break 6;
} while (false);
$l15 = 1;
} while (false);
F520::run($l4, $l3);
F90::run($l4, $l2, $l3);
__storeI328($l0 + 97, $l13);
__storeI3216($l0 + 98, 0);
__storeI3216($l0 + 95, 0);
__storeI328($l0 + 94, ((int)(($l9 === 4))) & $l8);
__storeI328($l0 + 93, $l15);
__storeI328($l0 + 92, 0);
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5 + 16, 0);
__storeI32($l0 + 88, $l6 & 65535);
__storeI32($l0 + 84, $l14 & 65535);
__storeI32($l0 + 80, $l1);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
$t39 = __loadI64($l4 + 16);
__storeI64($l0 + 24, $t39);
$t40 = __loadI32($l4);
$l9 = $t40;
__storeI32($l0 + 8, $l9);
$t41 = __loadI64($l4 + 24);
$l10 = $t41;
$t42 = __loadI64($l4 + 8);
$l7 = $t42;
__storeI64($l0 + 16, ($l9) ? ((__ltu64($l10, $l7)) ? $l10 : $l7) : $l7);
break 5;
} while (false);
$t43 = ($l11 !== 218);
if ($t43) { continue 1; }
break;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 266601);
} while (false);
$l11 = 1;
} while (false);
__storeI328($l0, $l11);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
