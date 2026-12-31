<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F678 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l5 = ((($l4 + 104) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
F68::run(($l4 + 88) & 0xFFFFFFFF, 0, 0, 0, 72, 1145882689);
$t1 = __loadI64($l4 + 96);
$l6 = $t1;
$t2 = __loadI32($l4 + 88);
$l7 = $t2;
__storeI64($l7 + 4, 0);
__storeI32($l7, 309776);
__storeI64($l7 + 12, 0);
__storeI32($l7 + 20, 0);
__storeI32($l7 + 24, 309776);
__fill($__bloodpdfEngineM, ($l7 + 28) & 0xFFFFFFFF, 0, 44);
$l8 = ((($l4 + 104) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l9 = 1;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l10 === $l1);
if ($t3) { break 2; }
F687::run(($l4 + 392) & 0xFFFFFFFF, ($l0 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 46);
$l11 = 0;
__storeI64($l4 + 384, 0);
__storeI64($l4 + 376, 0);
__storeI64($l4 + 368, 0);
__storeI64($l4 + 360, 0);
$l10 = __add64($l10, 1);
$l12 = 0;
$t4 = __loadI32($l4 + 392);
$l13 = $t4;
$t5 = __loadI64($l4 + 400);
$l14 = $t5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l14 === $l11);
if ($t6) { break 2; }
F59::run(($l4 + 64) & 0xFFFFFFFF, $l15);
$t7 = __loadI64($l4 + 80);
$l16 = $t7;
__storeI64($l4 + 352, $l16);
$t8 = __loadI64($l4 + 72);
$l17 = $t8;
__storeI64($l4 + 344, $l17);
$t9 = __loadI32($l4 + 68);
__storeI32($l4 + 340, $t9);
$t10 = __loadI32($l4 + 64);
$l18 = $t10;
__storeI32($l4 + 336, $l18);
do {
$l19 = (int)(($l16 < -6917529027641081856));
$l20 = ($l19) ? ((__shru64($l16, 56)) & 31) : $l17;
$t11 = (((int)(($l20 === 0))) === 0);
if ($t11) { break 1; }
do {
$t12 = ($l16 < 1);
if ($t12) { break 1; }
F61::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
$l11 = __add64($l11, 1);
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t13 = __loadI64($l4 + 384);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
F88::run(($l4 + 360) & 0xFFFFFFFF, 46);
} while (false);
F89::run(($l4 + 360) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF);
F120::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF);
$t15 = __loadI32($l4 + 48);
$t16 = __loadI64($l4 + 56);
F598::run(($l4 + 24) & 0xFFFFFFFF, $t15, $t16);
$t17 = __loadI64($l4 + 40);
$l21 = $t17;
__storeI64($l4 + 328, $l21);
$t18 = __loadI64($l4 + 32);
__storeI64($l4 + 320, $t18);
$t19 = __loadI64($l4 + 24);
__storeI64($l4 + 312, $t19);
$t20 = !__ltu64($l12, $l9);
if ($t20) { break 2; }
$l11 = __add64($l11, 1);
$l22 = __mul32($l12, 72);
$l15 = ($l7 + $l22) & 0xFFFFFFFF;
$t21 = __loadI32($l15 + 48);
$t22 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
$l17 = $t22;
$l15 = (($l17 === 0)) ? 437376 : $t21;
$l23 = ($l19) ? (($l4 + 336) & 0xFFFFFFFF) : $l18;
$l24 = ($l20 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l17 === 0);
if ($t23) { break 2; }
$t24 = __loadI32($l15);
$l12 = $t24;
$t25 = !__ltu64($l12, $l9);
if ($t25) { break 5; }
do {
do {
$l18 = ($l7 + (__mul32($l12, 72))) & 0xFFFFFFFF;
$t26 = __loadI64($l18 + 16);
$l25 = $t26;
$t27 = __loadI64($l18 + 8);
$l19 = (int)(($l25 < -6917529027641081856));
$t28 = ((($l19) ? ((__shru64($l25, 56)) & 31) : $t27) !== $l20);
if ($t28) { break 1; }
$t29 = __loadI32($l18);
$t30 = F20::run(($l19) ? $l18 : $t29, $l23, $l24);
$t31 = ($t30 === 0);
if ($t31) { break 2; }
} while (false);
$l17 = __add64($l17, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t32 = ($l21 < 1);
if ($t32) { break 1; }
F61::run(($l4 + 312) & 0xFFFFFFFF);
} while (false);
$t33 = ($l16 < 1);
if ($t33) { continue 7; }
F61::run(($l4 + 336) & 0xFFFFFFFF);
continue 7;
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$t34 = __loadI64($l4 + 336);
__storeI64($l4 + 104, $t34);
$t35 = __loadI64($l4 + 344);
__storeI64($l4 + 112, $t35);
$t36 = __loadI64($l4 + 352);
$l17 = $t36;
__storeI64($l4 + 120, $l17);
$t37 = ($l17 > 0);
if ($t37) { break 4; }
$t38 = ($l17 === -5764607523034234880);
if ($t38) { break 4; }
break 5;
} while (false);
F118::run(($l4 + 360) & 0xFFFFFFFF);
$t39 = __loadI64($l4 + 408);
F69::run($l13, $l14, $t39);
continue 6;
} while (false);
F41::run(572941344, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(572941344, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
do {
$t40 = ($l16 < 1);
if ($t40) { break 1; }
F61::run(($l4 + 336) & 0xFFFFFFFF);
} while (false);
$t41 = __loadI64($l4 + 328);
__storeI64($l8 + 16, $t41);
$t42 = __loadI64($l4 + 320);
__storeI64($l8 + 8, $t42);
$t43 = __loadI64($l4 + 312);
__storeI64($l8, $t43);
do {
$t44 = __ltu64($l9, $l6);
if ($t44) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l9, $l6, 72, 1145882689);
$t45 = __loadI32($l4 + 8);
$l7 = $t45;
$t46 = __loadI64($l4 + 16);
$l6 = $t46;
} while (false);
$l12 = ($l9 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l7 + (__mul32($l12, 72))) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF, 72);
F688::run(((($l7 + $l22) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, $l12);
$l9 = __add64($l9, 1);
continue 1;
}
break;
}
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 184) & 0xFFFFFFFF, 0, 128);
__storeI32($l4 + 180, 1);
F689::run((($l9 === 0)) ? 437376 : $l7, $l9, 0, ($l4 + 180) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF);
F690::run($l7, $l9, $l6);
$l15 = ($l2 + 100) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l3 === 0);
if ($t47) { break 2; }
do {
$t48 = __loadI32($l15);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$t50 = __loadI64((($l15 + 4294967260) & 0xFFFFFFFF));
$l16 = $t50;
$t51 = __loadI64((($l15 + 4294967252) & 0xFFFFFFFF));
$t52 = (((($l16 < -6917529027641081856)) ? ((__shru64($l16, 56)) & 31) : $t51) === 0);
if ($t52) { break 1; }
$t53 = F492::run(($l4 + 184) & 0xFFFFFFFF, ($l15 + 4294967244) & 0xFFFFFFFF);
$l16 = $t53;
$t54 = (($l16 & 255) !== 1);
if ($t54) { break 1; }
__storeI6432($l15, __shru64($l16, 32));
} while (false);
$l3 = __add64($l3, -1);
$l15 = ($l15 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F440::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
