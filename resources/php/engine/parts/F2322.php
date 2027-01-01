<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2322 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 568, 0);
__storeI64($l7 + 560, 0);
__storeI64($l7 + 552, 0);
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadF64($l2);
$l8 = $t1;
$t2 = $l4 & 1;
if ($t2) { break 3; }
$l4 = 16;
break 2;
} while (false);
$t3 = __loadF64($l2 + 8);
$l8 = $t3;
$t4 = $l4 & 1;
if ($t4) { break 2; }
$l4 = 24;
} while (false);
$t5 = __loadF64((($l2 + $l4) & 0xFFFFFFFF));
$l8 = $l8 + $t5;
} while (false);
F184::run(($l7 + 312) & 0xFFFFFFFF, $l1, 1234024);
F191::run(($l7 + 72) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, 1097345, 0, 0, 0);
$t6 = __loadI64($l7 + 88);
$l9 = $t6;
__storeI64($l7 + 544, $l9);
$t7 = __loadI64($l7 + 80);
__storeI64($l7 + 536, $t7);
$t8 = __loadI64($l7 + 72);
__storeI64($l7 + 528, $t8);
do {
$t9 = __loadI328U($l7 + 312);
$t10 = ($t9 < 2);
if ($t10) { break 1; }
F180::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
F184::run(($l7 + 256) & 0xFFFFFFFF, $l1, 1246824);
$t11 = F197::run(($l7 + 256) & 0xFFFFFFFF, 0.0);
$l10 = $t11;
do {
$t12 = __loadI328U($l7 + 256);
$t13 = ($t12 < 2);
if ($t13) { break 1; }
F180::run(($l7 + 256) & 0xFFFFFFFF);
} while (false);
F184::run(($l7 + 200) & 0xFFFFFFFF, $l1, 1234720);
$t14 = __loadI328U($l7 + 208);
$l4 = $t14;
do {
$t15 = __loadI328U($l7 + 200);
$l11 = $t15;
$t16 = ($l11 < 2);
if ($t16) { break 1; }
F180::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
$l11 = (int)(($l11 === 1));
F184::run(($l7 + 144) & 0xFFFFFFFF, $l1, 1244832);
$t17 = __loadI328U($l7 + 144);
$l12 = $t17;
$l13 = (int)(($l12 === 1));
$t18 = __loadI328U($l7 + 152);
$l14 = $t18;
do {
$t19 = ($l12 < 2);
if ($t19) { break 1; }
F180::run(($l7 + 144) & 0xFFFFFFFF);
} while (false);
$l12 = $l11 & $l4;
$l11 = $l13 & $l14;
__storeI64($l7 + 520, 0);
__storeI64($l7 + 512, 0);
__storeI64($l7 + 504, 0);
F184::run(($l7 + 448) & 0xFFFFFFFF, $l1, 1247448);
$t20 = F186::run(($l7 + 448) & 0xFFFFFFFF);
$l15 = $t20;
$l5 = $l5 & 1;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t21 = __ltu64($l15, $l16);
if ($t21) { break 1; }
$t22 = !__ltu64($l16, $l15);
if ($t22) { break 2; }
F195::run(($l7 + 392) & 0xFFFFFFFF, ($l7 + 448) & 0xFFFFFFFF, $l16);
$l16 = __add64($l16, 1);
$t23 = __loadI328U($l7 + 392);
$l1 = $t23;
$t24 = ($l1 === 0);
if ($t24) { break 3; }
F2324::run(($l7 + 48) & 0xFFFFFFFF, $l3, ($l7 + 392) & 0xFFFFFFFF, $l2);
$t25 = __loadF64($l7 + 64);
$l17 = $t25;
$t26 = __loadF64($l7 + 56);
$l18 = $t26;
$t27 = __loadF64($l7 + 48);
$l19 = $t27;
do {
$t28 = ($l1 === 1);
if ($t28) { break 1; }
F180::run(($l7 + 392) & 0xFFFFFFFF);
} while (false);
$t29 = F74::run(($l7 + 504) & 0xFFFFFFFF, 24, 3694584805);
$l1 = $t29;
__storeF64($l1 + 16, $l17);
__storeF64($l1, $l19);
__storeF64($l1 + 8, ($l5) ? $l17 : $l18);
continue 5;
} while (false);
do {
$t30 = __loadI328U($l7 + 448);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F180::run(($l7 + 448) & 0xFFFFFFFF);
} while (false);
do {
$t32 = __loadI64($l7 + 520);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
$t34 = __loadI6432U($l7 + 504);
F85::run($t34);
} while (false);
do {
$t35 = ($l9 < 1);
if ($t35) { break 1; }
F64::run(($l7 + 528) & 0xFFFFFFFF);
} while (false);
$t36 = __loadI64($l7 + 568);
__storeI64($l0 + 16, $t36);
$t37 = __loadI64($l7 + 560);
__storeI64($l0 + 8, $t37);
$t38 = __loadI64($l7 + 552);
__storeI64($l0, $t38);
$__bloodpdfEngineG0 = ($l7 + 576) & 0xFFFFFFFF;
return;
} while (false);
$l16 = __add64($l16, 1);
$t39 = (((int)(($l16 === 0))) === 0);
if ($t39) { break 2; }
F45::run(1847292402, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l11;
if ($t40) { continue 2; }
} while (false);
do {
do {
$t41 = __loadI64($l7 + 512);
$l20 = $t41;
$t42 = __ltu64($l20, 2);
if ($t42) { break 1; }
do {
$l1 = $l6 & 1;
$t43 = ($l1 === 0);
if ($t43) { break 1; }
$t44 = ($l20 === 2);
if ($t44) { break 3; }
} while (false);
$t45 = __loadI32($l7 + 504);
$l4 = $t45;
F2329::run(($l7 + 552) & 0xFFFFFFFF, $l4, $l20, $l3, 0, ($l7 + 528) & 0xFFFFFFFF, $l10, $l12);
do {
$t46 = $l1;
if ($t46) { break 1; }
__storeI64($l7 + 384, 0);
__storeI64($l7 + 376, 2);
__storeI32($l7 + 372, 0);
__storeI32($l7 + 368, 1061224);
$t47 = __loadF64($l4);
$l17 = $t47;
$t48 = __loadF64((((($l4 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF));
F2330::run(($l7 + 24) & 0xFFFFFFFF, $l3, $t48, $l8);
$t49 = __loadI64($l7 + 40);
__storeI64($l7 + 136, $t49);
$t50 = __loadI64($l7 + 32);
__storeI64($l7 + 128, $t50);
$t51 = __loadI64($l7 + 24);
__storeI64($l7 + 120, $t51);
F193::run(($l7 + 120) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
do {
$t52 = __loadI64($l7 + 136);
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
F188::run(($l7 + 368) & 0xFFFFFFFF, 1061224, 2, 3694584805);
F2330::run($l7, $l3, $l17, $l8);
$t54 = __loadI64($l7 + 16);
__storeI64($l7 + 112, $t54);
$t55 = __loadI64($l7 + 8);
__storeI64($l7 + 104, $t55);
$t56 = __loadI64($l7);
__storeI64($l7 + 96, $t56);
F193::run(($l7 + 96) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
do {
$t57 = __loadI64($l7 + 112);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l7 + 96) & 0xFFFFFFFF);
} while (false);
F189::run(($l7 + 552) & 0xFFFFFFFF, ($l7 + 368) & 0xFFFFFFFF);
$t59 = __loadI64($l7 + 384);
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l7 + 368) & 0xFFFFFFFF);
} while (false);
F189::run(($l7 + 552) & 0xFFFFFFFF, 1233592);
break 2;
} while (false);
$t61 = ($l20 === 0);
if ($t61) { continue 2; }
} while (false);
__storeI64($l7 + 512, 0);
continue 1;
}
}
}
