<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1775 {
public static function run($l0, $l1) {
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
$l2 = ($__bloodpdfEngineG0 - 6240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 72) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l2 + 88);
$l3 = $t0;
__storeI64($l2 + 232, $l3);
$t1 = __loadI64($l2 + 80);
__storeI64($l2 + 224, $t1);
$t2 = __loadI64($l2 + 72);
__storeI64($l2 + 216, $t2);
F60::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 64);
$l4 = $t3;
$t4 = __loadI64($l2 + 56);
$l5 = $t4;
$t5 = __loadI32($l2 + 52);
$l6 = $t5;
$t6 = __loadI32($l2 + 48);
$l0 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F61::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 6232, $l4);
__storeI64($l2 + 6224, $l5);
__storeI32($l2 + 6220, $l6);
__storeI32($l2 + 6216, $l0);
F59::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t8 = __loadI64($l2 + 40);
$l7 = $t8;
__storeI64($l2 + 208, $l7);
$t9 = __loadI64($l2 + 32);
__storeI64($l2 + 200, $t9);
$t10 = __loadI64($l2 + 24);
__storeI64($l2 + 192, $t10);
F60::run($l2, ($l2 + 192) & 0xFFFFFFFF);
$t11 = __loadI64($l2 + 16);
$l3 = $t11;
$t12 = __loadI64($l2 + 8);
$l8 = $t12;
$t13 = __loadI32($l2 + 4);
$l9 = $t13;
$t14 = __loadI32($l2);
$l6 = $t14;
do {
$t15 = ($l7 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 6208, $l3);
__storeI64($l2 + 6200, $l8);
__storeI32($l2 + 6196, $l9);
__storeI32($l2 + 6192, $l6);
do {
do {
do {
do {
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t16 = ($l5 === 0);
if ($t16) { break 1; }
$l8 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l8;
$t17 = ($l8 !== 0);
if ($t17) { break 2; }
} while (false);
do {
$t18 = ($l3 < 1);
if ($t18) { break 1; }
F61::run(($l2 + 6192) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
$t19 = ($l4 < 1);
if ($t19) { break 3; }
$l0 = ($l2 + 6216) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l2 + 184, 0);
__storeI64($l2 + 176, 2);
__storeI32($l2 + 172, 0);
__storeI32($l2 + 168, 301596);
do {
$t20 = F165::run(($l2 + 6216) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
do {
$t22 = ($l3 < 1);
if ($t22) { break 1; }
F61::run(($l2 + 6192) & 0xFFFFFFFF);
} while (false);
$l1 = 1;
$t23 = ($l4 < 1);
if ($t23) { break 3; }
$l0 = ($l2 + 6216) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t24 = ($l5 !== 22);
if ($t24) { break 1; }
$t25 = F20::run((($l4 < -6917529027641081856)) ? (($l2 + 6216) & 0xFFFFFFFF) : $l0, 265711, 22);
$t26 = $t25;
if ($t26) { break 1; }
do {
$t27 = ($l4 < 1);
if ($t27) { break 1; }
F61::run(($l2 + 6216) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 160, 0);
__storeI64($l2 + 152, 72);
__storeI32($l2 + 148, 0);
__storeI32($l2 + 144, 282479);
$t28 = F1018::run(($l2 + 144) & 0xFFFFFFFF, ($l2 + 6192) & 0xFFFFFFFF);
$l1 = $t28;
$t29 = ($l3 < 1);
if ($t29) { break 3; }
$l0 = ($l2 + 6192) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t30 = F1771::run(($l2 + 6216) & 0xFFFFFFFF);
$t31 = (__s32($t30) > __s32(4294967295));
if ($t31) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, 463);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, 283981);
$t32 = F1018::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 6216) & 0xFFFFFFFF);
$t33 = $t32 & 1;
if ($t33) { break 1; }
__storeI64($l2 + 112, 0);
__storeI64($l2 + 104, 214);
__storeI32($l2 + 100, 0);
__storeI32($l2 + 96, 288711);
$t34 = F1018::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 6216) & 0xFFFFFFFF);
$t35 = $t34 & 1;
if ($t35) { break 1; }
do {
$t36 = ($l3 < 1);
if ($t36) { break 1; }
F61::run(($l2 + 6192) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
$t37 = ($l4 < 1);
if ($t37) { break 3; }
$l0 = ($l2 + 6216) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t38 = F1060::run($l1);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
$t40 = ($l3 >= 1);
if ($t40) { break 2; }
break 5;
} while (false);
$l0 = 0;
$l5 = __add64($l8, -5);
$t41 = __ltu64(2, $l5);
if ($t41) { break 3; }
$l6 = (($l3 < -6917529027641081856)) ? (($l2 + 6192) & 0xFFFFFFFF) : $l6;
do {
do {
$t42 = ($l5 & 0xFFFFFFFF);
if ($t42 === 0) { break 2; } elseif ($t42 === 1) { break 4; } elseif ($t42 === 2) { break 1; } else { break 2; }
} while (false);
do {
$t43 = F20::run($l6, 264307, 7);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = ($l3 >= 1);
if ($t45) { break 3; }
break 6;
} while (false);
$t46 = F20::run($l6, 268444, 7);
$t47 = $t46;
if ($t47) { break 4; }
$t48 = ($l3 >= 1);
if ($t48) { break 2; }
break 5;
} while (false);
$t49 = F20::run($l6, 264785, 5);
$t50 = $t49;
if ($t50) { break 3; }
$t51 = ($l3 < 1);
if ($t51) { break 4; }
} while (false);
F61::run(($l2 + 6192) & 0xFFFFFFFF);
break 3;
} while (false);
$t52 = F20::run($l6, 263679, 6);
$l0 = (int)(($t52 === 0));
} while (false);
do {
$t53 = ($l3 < 1);
if ($t53) { break 1; }
F61::run(($l2 + 6192) & 0xFFFFFFFF);
} while (false);
$t54 = ($l0 === 0);
if ($t54) { break 2; }
} while (false);
$l1 = 1;
$t55 = ($l4 < 1);
if ($t55) { break 3; }
$l0 = ($l2 + 6216) & 0xFFFFFFFF;
break 2;
} while (false);
F181::run(($l2 + 3256) & 0xFFFFFFFF);
F181::run(($l2 + 320) & 0xFFFFFFFF);
__storeI64($l2 + 296, 4624971637328130867);
__storeI64($l2 + 288, 4624971637328130867);
__storeI64($l2 + 280, 4618441417868443648);
__storeI64($l2 + 272, 4622945017495814144);
__storeI64($l2 + 264, 4650616558573448069);
__storeI64($l2 + 256, 4648447354073241354);
__storeI64($l2 + 248, 4622945017495814144);
__storeI64($l2 + 240, 4622945017495814144);
__storeI64($l2 + 304, 0);
__storeI64($l2 + 312, 0);
$t56 = F1061::run(($l2 + 3256) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF, ($l2 + 6216) & 0xFFFFFFFF, $l1, ($l2 + 240) & 0xFFFFFFFF);
$l1 = $t56;
F918::run(($l2 + 320) & 0xFFFFFFFF);
F918::run(($l2 + 3256) & 0xFFFFFFFF);
$t57 = __loadI64($l2 + 6232);
$t58 = ($t57 < 1);
if ($t58) { break 2; }
$l0 = ($l2 + 6216) & 0xFFFFFFFF;
} while (false);
F61::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 6240) & 0xFFFFFFFF;
return $l1;
}
}
