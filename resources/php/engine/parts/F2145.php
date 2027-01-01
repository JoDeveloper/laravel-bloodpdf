<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2145 {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t1;
F97::run(($l4 + 120) & 0xFFFFFFFF, __add64($l7, 16));
$t2 = __loadI32($l1);
$l8 = ($l6) ? $l1 : $t2;
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = !__ltu64($l10, $l7);
if ($t3) { break 1; }
do {
do {
$l11 = ($l10 & 0xFFFFFFFF);
$l6 = ($l8 + $l11) & 0xFFFFFFFF;
$t4 = __loadI328U($l6);
$l12 = $t4;
$t5 = ((((($l12 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t5) { break 1; }
$t6 = ($l12 !== 95);
if ($t6) { break 2; }
} while (false);
$l5 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = ($l7 !== $l5);
if ($t7) { break 1; }
$l5 = $l7;
break 5;
} while (false);
do {
$t8 = __loadI328U($l6);
$l12 = $t8;
$t9 = F1786::run($l12);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = ($l12 === 95);
if ($t11) { break 1; }
$t12 = ($l12 !== 45);
if ($t12) { break 5; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
F99::run(($l4 + 120) & 0xFFFFFFFF, $l12);
$l10 = __add64($l10, 1);
continue 3;
} while (false);
$t13 = __loadI32($l4 + 120);
$l11 = $t13;
$t14 = __loadI64($l4 + 128);
$l5 = $t14;
F641::run(($l4 + 48) & 0xFFFFFFFF, (($l5 === 0)) ? 1298368 : $l11, $l5);
$t15 = __loadI64($l4 + 64);
$l5 = $t15;
$t16 = __loadI64($l4 + 56);
$l7 = $t16;
$t17 = __loadI32($l4 + 52);
$l6 = $t17;
$t18 = __loadI32($l4 + 48);
$l12 = $t18;
do {
$t19 = __loadI64($l4 + 136);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
F85::run($l11);
} while (false);
__storeI32($l0, $l12);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l7);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
F67::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l10, $l5);
$t21 = __loadI64($l4 + 40);
$l13 = $t21;
__storeI64($l4 + 112, $l13);
$t22 = __loadI64($l4 + 32);
$l14 = $t22;
__storeI64($l4 + 104, $l14);
$t23 = __loadI32($l4 + 28);
__storeI32($l4 + 100, $t23);
$t24 = __loadI32($l4 + 24);
$l15 = $t24;
__storeI32($l4 + 96, $l15);
do {
do {
do {
do {
do {
$t25 = ($l10 === 0);
if ($t25) { break 1; }
$t26 = __loadI328U((($l9 + $l11) & 0xFFFFFFFF));
$l6 = $t26;
$l6 = ((int)((((($l6 + 4294967238) & 0xFFFFFFFF) & 255) < 246))) & ((int)(($l6 !== 46)));
$t27 = __ltu64($l5, $l7);
if ($t27) { break 2; }
$t28 = ($l6 === 0);
if ($t28) { break 3; }
break 4;
} while (false);
$l6 = 1;
$t29 = !__ltu64($l5, $l7);
if ($t29) { break 3; }
} while (false);
$t30 = ($l6 === 0);
if ($t30) { break 1; }
$t31 = __loadI328U((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t32 = (($t31 & 255) !== 40);
if ($t32) { break 2; }
} while (false);
$l16 = (__shru64($l13, 56)) & 31;
break 2;
} while (false);
$l6 = (int)(($l13 < -6917529027641081856));
$l17 = ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l15;
do {
do {
$l16 = (__shru64($l13, 56)) & 31;
$l18 = ($l6) ? $l16 : $l14;
$t33 = ($l18 !== 4);
if ($t33) { break 1; }
$t34 = __loadI32($l17);
$t35 = ($t34 !== 1701736302);
if ($t35) { break 1; }
F98::run(($l4 + 120) & 0xFFFFFFFF, 1088570, 1);
break 2;
} while (false);
$l19 = ($l18 & 0xFFFFFFFF);
$l12 = 0;
$l10 = 4;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l10 === 0);
if ($t36) { break 3; }
do {
do {
$t37 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l20 = $t37;
$t38 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l20 < -6917529027641081856));
$t39 = ($l18 !== (($l11) ? ((__shru64($l20, 56)) & 31) : $t38));
if ($t39) { break 1; }
$t40 = ($l18 === 0);
if ($t40) { break 2; }
$t41 = __loadI32($l6);
$t42 = F21::run($l17, ($l11) ? $l6 : $t41, $l19);
$t43 = ($t42 === 0);
if ($t43) { break 2; }
} while (false);
$l10 = __add64($l10, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t44 = __loadF64((($l3 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t44;
$t45 = ((\abs($l21)) < (1.0E-5));
if ($t45) { break 1; }
F2107::run($l4, $l21);
$t46 = __loadI64($l4 + 16);
$l10 = $t46;
__storeI64($l4 + 88, $l10);
$t47 = __loadI64($l4 + 8);
$l20 = $t47;
__storeI64($l4 + 80, $l20);
$t48 = __loadI32($l4 + 4);
__storeI32($l4 + 76, $t48);
$t49 = __loadI32($l4);
$l6 = $t49;
__storeI32($l4 + 72, $l6);
$l12 = (int)(($l10 < -6917529027641081856));
F98::run(($l4 + 120) & 0xFFFFFFFF, ($l12) ? (($l4 + 72) & 0xFFFFFFFF) : $l6, ($l12) ? ((__shru64($l10, 56)) & 31) : $l20);
$t50 = __loadI64($l4 + 88);
$t51 = ($t50 < 1);
if ($t51) { break 2; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
F98::run(($l4 + 120) & 0xFFFFFFFF, 1088570, 1);
} while (false);
$l10 = $l5;
$t52 = __loadI64($l4 + 112);
$t53 = ($t52 < 1);
if ($t53) { continue 2; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l5;
continue 2;
} while (false);
$l6 = (int)(($l13 < -6917529027641081856));
F98::run(($l4 + 120) & 0xFFFFFFFF, ($l6) ? (($l4 + 96) & 0xFFFFFFFF) : $l15, ($l6) ? $l16 : $l14);
$l10 = $l5;
$t54 = __loadI64($l4 + 112);
$t55 = ($t54 < 1);
if ($t55) { continue 1; }
F64::run(($l4 + 96) & 0xFFFFFFFF);
$l10 = $l5;
continue 1;
}
}
}
