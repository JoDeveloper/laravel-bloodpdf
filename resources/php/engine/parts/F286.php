<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F286 {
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
$l4 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 208, 0);
__storeI64($l4 + 200, 0);
__storeI64($l4 + 192, 0);
$l5 = ((($l4 + 56) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l6 = ((($l4 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l7 = ((($l4 + 216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
$l8 = ($l2 + 80) & 0xFFFFFFFF;
$t1 = __loadI64($l8);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI64((($l2 + 88) & 0xFFFFFFFF));
__storeI64($l4 + 136, $t3);
$t4 = __loadI64($l8);
__storeI64($l4 + 128, $t4);
$t5 = __loadI64((($l2 + 72) & 0xFFFFFFFF));
__storeI64($l4 + 120, $t5);
F287::run(($l4 + 120) & 0xFFFFFFFF);
break 3;
} while (false);
$t6 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
$l9 = $t6;
$t7 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
$t8 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t7) === 0);
if ($t8) { break 3; }
F288::run(($l4 + 216) & 0xFFFFFFFF, 0, ($l2 + 24) & 0xFFFFFFFF, 0);
do {
do {
$t9 = __loadI328U($l4 + 216);
$t10 = $t9;
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 328) & 0xFFFFFFFF, $l7, 104);
do {
do {
do {
do {
$t11 = __loadI328U($l4 + 328);
$t12 = ($t11 + 4294967294) & 0xFFFFFFFF;
if ($t12 === 0) { break 3; } elseif ($t12 === 1) { break 1; } else { break 2; }
} while (false);
$t13 = __loadI64($l4 + 376);
$l9 = $t13;
$t14 = __loadI64($l4 + 368);
$l10 = $t14;
$t15 = __loadI32($l4 + 364);
$l8 = $t15;
$t16 = __loadI32($l4 + 360);
$l11 = $t16;
$t17 = __loadI64($l4 + 352);
$t18 = ($t17 < 1);
if ($t18) { break 3; }
F64::run($l6);
break 3;
} while (false);
F289::run(($l4 + 328) & 0xFFFFFFFF);
$l8 = 1060053;
$l11 = 0;
$l9 = 35;
$l10 = 0;
break 4;
} while (false);
$t19 = __loadI64($l4 + 352);
$l9 = $t19;
$t20 = __loadI64($l4 + 344);
$l10 = $t20;
$t21 = __loadI32($l4 + 340);
$l8 = $t21;
$t22 = __loadI32($l4 + 336);
$l11 = $t22;
} while (false);
__storeI64($l4 + 136, $l9);
__storeI64($l4 + 128, $l10);
__storeI32($l4 + 124, $l8);
__storeI32($l4 + 120, $l11);
break 4;
} while (false);
$t23 = __loadI64($l4 + 240);
$l10 = $t23;
$t24 = __loadI64($l4 + 232);
$l9 = $t24;
$t25 = __loadI32($l4 + 228);
$l11 = $t25;
$t26 = __loadI32($l4 + 224);
$l8 = $t26;
} while (false);
__storeI64($l4 + 184, $l10);
__storeI64($l4 + 176, $l9);
__storeI32($l4 + 172, $l11);
__storeI32($l4 + 168, $l8);
__storeI64($l4 + 160, 0);
__storeI64($l4 + 152, 12);
__storeI32($l4 + 148, 0);
__storeI32($l4 + 144, 1090051);
F193::run($l2, ($l4 + 144) & 0xFFFFFFFF);
F188::run(($l4 + 144) & 0xFFFFFFFF, 1093584, 3, 2594317933);
F193::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
do {
$t27 = __loadI64($l4 + 184);
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$t29 = F74::run(($l4 + 192) & 0xFFFFFFFF, 24, 2594317933);
$l8 = $t29;
$t30 = __loadI64($l4 + 160);
__storeI64($l8 + 16, $t30);
$t31 = __loadI64($l4 + 152);
__storeI64($l8 + 8, $t31);
$t32 = __loadI64($l4 + 144);
__storeI64($l8, $t32);
break 3;
} while (false);
$t33 = __loadI64($l4 + 208);
__storeI64($l0 + 16, $t33);
$t34 = __loadI64($l4 + 200);
__storeI64($l0 + 8, $t34);
$t35 = __loadI64($l4 + 192);
__storeI64($l0, $t35);
$__bloodpdfEngineG0 = ($l4 + 432) & 0xFFFFFFFF;
return;
} while (false);
$t36 = __loadI64($l2 + 16);
$l9 = $t36;
__storeI64($l4 + 72, $l9);
$t37 = __loadI64($l2 + 8);
__storeI64($l4 + 64, $t37);
$t38 = __loadI64($l2);
__storeI64($l4 + 56, $t38);
do {
do {
$t39 = ($l9 > 0);
if ($t39) { break 1; }
$t40 = ($l9 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l4 + 56) & 0xFFFFFFFF);
} while (false);
$t41 = __loadI64($l4 + 120);
__storeI64($l5, $t41);
$t42 = __loadI64($l4 + 128);
__storeI64($l5 + 8, $t42);
$t43 = __loadI64($l4 + 136);
__storeI64($l5 + 16, $t43);
$t44 = __loadI328U((($l2 + 108) & 0xFFFFFFFF));
__storeI328($l4 + 116, $t44);
$t45 = __loadI32((($l2 + 104) & 0xFFFFFFFF));
__storeI32($l4 + 112, $t45);
$t46 = __loadF64((($l2 + 96) & 0xFFFFFFFF));
__storeF64($l4 + 104, $t46);
F290::run(($l4 + 216) & 0xFFFFFFFF, $l1, ($l4 + 56) & 0xFFFFFFFF, 1);
$t47 = __loadI328U($l4 + 216);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI64($l4 + 240);
__storeI64($l4 + 48, $t49);
$t50 = __loadI64($l4 + 232);
__storeI64($l4 + 40, $t50);
$t51 = __loadI64($l4 + 224);
__storeI64($l4 + 32, $t51);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 12);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, 1090051);
F193::run($l2, ($l4 + 8) & 0xFFFFFFFF);
F188::run(($l4 + 8) & 0xFFFFFFFF, 1093584, 3, 2594317933);
F193::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
do {
$t52 = __loadI64($l4 + 48);
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t54 = F74::run(($l4 + 192) & 0xFFFFFFFF, 24, 2594317933);
$l8 = $t54;
$t55 = __loadI64($l4 + 24);
__storeI64($l8 + 16, $t55);
$t56 = __loadI64($l4 + 16);
__storeI64($l8 + 8, $t56);
$t57 = __loadI64($l4 + 8);
__storeI64($l8, $t57);
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
}
}
