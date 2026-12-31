<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1045 {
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
$l17 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t1;
F520::run(($l4 + 192) & 0xFFFFFFFF, __add64($l7, 16));
$t2 = __loadI32($l1);
$l8 = ($l6) ? $l1 : $t2;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t3 = !__ltu64($l9, $l7);
if ($t3) { break 1; }
do {
do {
$l10 = ($l8 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328U($l10);
$l6 = $t4;
$t5 = (((($l6 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t5) { break 1; }
$t6 = (((($l6 + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t6) { break 1; }
$t7 = (($l6 & 255) !== 95);
if ($t7) { break 2; }
} while (false);
$l6 = $l10;
$l5 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = ($l7 !== $l5);
if ($t8) { break 1; }
$l5 = $l7;
break 5;
} while (false);
do {
$t9 = __loadI328U($l6);
$l11 = $t9;
$t10 = F1579::run($l11);
$t11 = $t10 & 1;
if ($t11) { break 1; }
$t12 = ($l11 === 95);
if ($t12) { break 1; }
$t13 = ($l11 !== 45);
if ($t13) { break 5; }
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
F88::run(($l4 + 192) & 0xFFFFFFFF, $l6);
$l9 = __add64($l9, 1);
continue 3;
} while (false);
F120::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
$t14 = __loadI32($l4 + 80);
$t15 = __loadI64($l4 + 88);
F598::run(($l4 + 56) & 0xFFFFFFFF, $t14, $t15);
$t16 = __loadI64($l4 + 56);
$l5 = $t16;
$t17 = __loadI64($l4 + 64);
$l7 = $t17;
$t18 = __loadI64($l4 + 72);
$l9 = $t18;
F118::run(($l4 + 192) & 0xFFFFFFFF);
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return;
} while (false);
F78::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l9, $l5);
$t19 = __loadI64($l4 + 48);
$l12 = $t19;
__storeI64($l4 + 184, $l12);
$t20 = __loadI64($l4 + 40);
$l13 = $t20;
__storeI64($l4 + 176, $l13);
$t21 = __loadI32($l4 + 36);
__storeI32($l4 + 172, $t21);
$t22 = __loadI32($l4 + 32);
$l6 = $t22;
__storeI32($l4 + 168, $l6);
do {
do {
do {
do {
do {
do {
do {
$t23 = ($l9 === 0);
if ($t23) { break 1; }
$t24 = __loadI328U((($l10 + 4294967295) & 0xFFFFFFFF));
$l11 = $t24;
$t25 = (((($l11 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t25) { break 2; }
$t26 = (($l11 & 255) === 46);
if ($t26) { break 2; }
} while (false);
$t27 = !__ltu64($l5, $l7);
if ($t27) { break 3; }
$l11 = 1;
break 2;
} while (false);
$t28 = !__ltu64($l5, $l7);
if ($t28) { break 3; }
$l11 = 0;
} while (false);
$t29 = ($l11 === 0);
if ($t29) { break 2; }
$t30 = __loadI328U((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = (($t30 & 255) === 40);
if ($t31) { break 2; }
} while (false);
$l11 = (int)(($l12 < -6917529027641081856));
$l14 = ($l11) ? (($l4 + 168) & 0xFFFFFFFF) : $l6;
do {
$l15 = ($l11) ? ((__shru64($l12, 56)) & 31) : $l13;
$t32 = ($l15 !== 4);
if ($t32) { break 1; }
$t33 = __loadI32($l14);
$t34 = ($t33 !== 1701736302);
if ($t34) { break 1; }
__storeI64($l4 + 160, 0);
__storeI64($l4 + 152, 1);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, 301448);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
break 4;
} while (false);
$l16 = ($l15 & 0xFFFFFFFF);
$l11 = 0;
$l9 = 4;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l9 === 0);
if ($t35) { break 2; }
do {
do {
$t36 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l13 = $t36;
$t37 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l13 < -6917529027641081856));
$t38 = ($l15 !== (($l10) ? ((__shru64($l13, 56)) & 31) : $t37));
if ($t38) { break 1; }
$t39 = ($l15 === 0);
if ($t39) { break 2; }
$t40 = __loadI32($l6);
$t41 = F20::run($l14, ($l10) ? $l6 : $t40, $l16);
$t42 = ($t41 === 0);
if ($t42) { break 2; }
} while (false);
$l9 = __add64($l9, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t43 = __loadF64((($l3 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t43;
$t44 = (((int)(((\abs($l17)) < (1.0E-5)))) === 0);
if ($t44) { break 2; }
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, 1);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, 301448);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF);
break 3;
} while (false);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$l9 = $l5;
$t45 = ($l12 < 1);
if ($t45) { continue 3; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
$l9 = $l5;
continue 3;
} while (false);
F1627::run(($l4 + 8) & 0xFFFFFFFF, $l17);
$t46 = __loadI64($l4 + 24);
$l9 = $t46;
__storeI64($l4 + 112, $l9);
$t47 = __loadI64($l4 + 16);
__storeI64($l4 + 104, $t47);
$t48 = __loadI64($l4 + 8);
__storeI64($l4 + 96, $t48);
F89::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$t49 = ($l9 < 1);
if ($t49) { break 1; }
F61::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$l9 = $l5;
$t50 = ($l12 < 1);
if ($t50) { continue 1; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
$l9 = $l5;
continue 1;
}
}
}
