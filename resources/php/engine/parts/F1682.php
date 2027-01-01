<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1682 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = F1631::run($l1, $l2, $l4, $l5, $l6, $l7);
$l2 = $t0;
$t1 = __loadI64($l1 + 32);
$l13 = $t1;
__storeI64($l1 + 32, 0);
$t2 = __loadI64($l1 + 40);
$l14 = $t2;
__storeI64($l1 + 40, 0);
$t3 = __loadI64($l1 + 48);
$l15 = $t3;
__storeI64($l1 + 48, 0);
__storeI64($l12 + 520, 0);
__storeI64($l12 + 528, 0);
__storeI64($l12 + 536, 0);
__storeI64($l12 + 496, $l13);
__storeI64($l12 + 504, $l14);
__storeI64($l12 + 512, $l15);
do {
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t4 = ($l11 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l7 + 8);
$l16 = $t5;
F1672::run(($l12 + 224) & 0xFFFFFFFF, ($l12 + 496) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 520) & 0xFFFFFFFF, $l9, $l10, $l11);
$l17 = ($l1 + 32) & 0xFFFFFFFF;
$t6 = __loadI32($l17);
$t7 = __loadI64($l17 + 8);
$t8 = __loadI64($l17 + 16);
F154::run($t6, $t7, $t8);
$t9 = __loadI64($l12 + 240);
__storeI64($l17 + 16, $t9);
$t10 = __loadI64($l12 + 232);
__storeI64($l17 + 8, $t10);
$t11 = __loadI64($l12 + 224);
__storeI64($l17, $t11);
do {
$t12 = (($l2 & 1) === 0);
if ($t12) { break 1; }
$t13 = __loadI64($l7 + 8);
$l13 = $t13;
$t14 = ($l13 === 0);
if ($t14) { break 1; }
__storeI64($l7 + 8, __add64($l13, -1));
} while (false);
$l1 = 0;
$l13 = 0;
do {
$t15 = __loadI64($l12 + 528);
$l18 = $t15;
$t16 = ($l18 === 0);
if ($t16) { break 1; }
F78::run($l12, 0, 0, 0, 176, $l18, 0, 1623323545);
$t17 = __loadI32($l12);
$l1 = $t17;
$t18 = __loadI64($l12 + 16);
$l13 = $t18;
} while (false);
$l7 = ($l12 + 200) & 0xFFFFFFFF;
$l2 = ($l12 + 176) & 0xFFFFFFFF;
__storeI64($l12 + 488, $l13);
__storeI64($l12 + 480, 0);
__storeI32($l12 + 476, 0);
__storeI32($l12 + 472, $l1);
$l19 = __sub64(0, $l16);
$l8 = __mul32((($l16 & 0xFFFFFFFF)), 96);
$l11 = ((($l12 + 48) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$t19 = __loadI64($l12 + 536);
$l20 = $t19;
$t20 = __loadI32($l12 + 520);
$l9 = $t20;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l14 === $l18);
if ($t21) { break 2; }
$l1 = ($l9 + (__mul32((($l14 & 0xFFFFFFFF)), 176))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l12 + 368) & 0xFFFFFFFF, $l1, 104);
$t22 = __loadI64($l1 + 128);
__storeI64($l12 + 344, $t22);
$t23 = __loadI64($l1 + 136);
__storeI64($l12 + 352, $t23);
$t24 = __loadI64($l1 + 144);
__storeI64($l12 + 360, $t24);
$t25 = __loadI64($l1 + 152);
__storeI64($l12 + 320, $t25);
$t26 = __loadI64($l1 + 160);
__storeI64($l12 + 328, $t26);
$t27 = __loadI64($l1 + 168);
__storeI64($l12 + 336, $t27);
$t28 = __loadI64($l1 + 120);
$l21 = $t28;
$t29 = __loadI32($l1 + 104);
$l10 = $t29;
$t30 = __loadI64($l1 + 112);
$l15 = $t30;
__storeI64($l12 + 64, 0);
__storeI64($l12 + 56, 0);
__storeI64($l12 + 48, 0);
do {
$t31 = !__ltu64($l16, $l15);
if ($t31) { break 1; }
$l13 = __add64($l19, $l15);
$l1 = (((($l15 === 0)) ? 1298624 : $l10) + $l8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l13 === 0);
if ($t32) { break 2; }
$t33 = F68::run(($l12 + 48) & 0xFFFFFFFF, 96, 1063451357);
__copy($__bloodpdfEngineM, $t33, $l1, 96);
$l13 = __add64($l13, -1);
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t34 = __loadI64($l12 + 64);
__storeI64($l12 + 312, $t34);
$t35 = __loadI64($l12 + 56);
__storeI64($l12 + 304, $t35);
$t36 = __loadI64($l12 + 48);
__storeI64($l12 + 296, $t36);
do {
$t37 = ($l21 === 0);
if ($t37) { break 1; }
F85::run($l10);
} while (false);
$l14 = __add64($l14, 1);
__copy($__bloodpdfEngineM, ($l12 + 48) & 0xFFFFFFFF, ($l12 + 368) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l12 + 368) & 0xFFFFFFFF, 0, 104);
$t38 = __loadI64($l12 + 360);
__storeI64($l2 + 16, $t38);
$t39 = __loadI64($l12 + 352);
__storeI64($l2 + 8, $t39);
$t40 = __loadI64($l12 + 344);
__storeI64($l2, $t40);
$t41 = __loadI64($l12 + 320);
__storeI64($l7, $t41);
$t42 = __loadI64($l12 + 328);
__storeI64($l7 + 8, $t42);
$t43 = __loadI64($l12 + 336);
__storeI64($l7 + 16, $t43);
$t44 = __loadI64($l12 + 312);
__storeI64($l11 + 16, $t44);
$t45 = __loadI64($l12 + 304);
__storeI64($l11 + 8, $t45);
$t46 = __loadI64($l12 + 296);
__storeI64($l11, $t46);
__storeI64($l12 + 344, 0);
__storeI64($l12 + 352, 0);
__storeI64($l12 + 360, 0);
__storeI64($l12 + 320, 0);
__storeI64($l12 + 328, 0);
__storeI64($l12 + 336, 0);
F1632::run(($l12 + 472) & 0xFFFFFFFF, ($l12 + 48) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t47 = __loadI64(0 + 1298392);
$l13 = $t47;
$l14 = $l13 & 4294967295;
__storeI64(0 + 1298392, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l13 & -4294967296));
F1674::run($l9, ($l9) ? ((($l20 === 0)) ? $l18 : 0) : $l18, $l20);
__storeI6432(0 + 1298392, $l13);
__storeI64($l12 + 272, 0);
__storeI64($l12 + 280, 0);
__storeI64($l12 + 288, 0);
do {
$t48 = __loadI64($l12 + 480);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
__storeI64($l17, 0);
__storeI64($l17 + 8, 0);
__storeI64($l17 + 16, 0);
__storeI64($l12 + 264, 0);
__storeI64($l12 + 256, 0);
__storeI64($l12 + 248, 0);
F1626::run(($l12 + 24) & 0xFFFFFFFF, ($l12 + 224) & 0xFFFFFFFF, 1, $l3, $l4, $l5, $l6, ($l12 + 248) & 0xFFFFFFFF, ($l12 + 272) & 0xFFFFFFFF, 0);
do {
$t50 = __loadI64($l12 + 264);
$t51 = ($t50 === 0);
if ($t51) { break 1; }
$t52 = __loadI6432U($l12 + 248);
F85::run($t52);
} while (false);
$t53 = __loadI32($l17);
$t54 = __loadI64($l17 + 8);
$t55 = __loadI64($l17 + 16);
F154::run($t53, $t54, $t55);
$t56 = __loadI64($l12 + 40);
__storeI64($l17 + 16, $t56);
$t57 = __loadI64($l12 + 32);
__storeI64($l17 + 8, $t57);
$t58 = __loadI64($l12 + 24);
__storeI64($l17, $t58);
} while (false);
$t59 = __loadI64($l12 + 488);
__storeI64($l0 + 16, $t59);
$t60 = __loadI64($l12 + 480);
__storeI64($l0 + 8, $t60);
$t61 = __loadI64($l12 + 472);
__storeI64($l0, $t61);
$t62 = __loadI64($l12 + 272);
__storeI64($l0 + 24, $t62);
$t63 = __loadI64($l12 + 280);
__storeI64($l0 + 32, $t63);
$t64 = __loadI64($l12 + 288);
__storeI64($l0 + 40, $t64);
$__bloodpdfEngineG0 = ($l12 + 544) & 0xFFFFFFFF;
return;
} while (false);
F45::run(811661772, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
