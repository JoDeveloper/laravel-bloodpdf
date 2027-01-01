<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2320 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = __loadI328U($l1 + 552);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 553);
$l9 = $t2;
$t3 = ($l9 < 16777216);
if ($t3) { break 1; }
__storeI64($l8 + 464, 0);
__storeI64($l8 + 472, 0);
$t4 = __loadF64($l1 + 472);
__storeF64($l8 + 488, $t4);
$t5 = __loadF64($l1 + 464);
__storeF64($l8 + 480, $t5);
F1814::run($l0, ($l8 + 464) & 0xFFFFFFFF, $l9);
} while (false);
$t6 = __loadF64($l1 + 848);
$l10 = $t6;
__storeF64($l8 + 552, $l10);
$t7 = __loadF64($l1 + 840);
$l11 = $t7;
__storeF64($l8 + 544, $l11);
$t8 = __loadF64($l1 + 816);
$l12 = $t8;
__storeF64($l8 + 536, $l12);
$t9 = __loadF64($l1 + 808);
$l13 = $t9;
__storeF64($l8 + 528, $l13);
do {
do {
$t10 = ($l3 === 4294967295);
if ($t10) { break 1; }
$t11 = __loadI64($l5 + 264);
$t12 = !__ltu64($l3, $t11);
if ($t12) { break 1; }
do {
$t13 = __loadI32($l5 + 256);
$l3 = ($t13 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t14 = __loadI328U((($l3 + 3027) & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI32($l3 + 3024);
F1814::run($l0, ($l8 + 528) & 0xFFFFFFFF, $t16);
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 368) & 0xFFFFFFFF, 0, 96);
__fill($__bloodpdfEngineM, ($l8 + 304) & 0xFFFFFFFF, 0, 64);
__storeI64($l8 + 344, -4647714812233515008);
__storeI64($l8 + 336, -4647714812233515008);
__fill($__bloodpdfEngineM, ($l8 + 240) & 0xFFFFFFFF, 0, 64);
__storeI64($l8 + 280, -4647714812233515008);
__storeI64($l8 + 272, -4647714812233515008);
F1889::run($l0, $l3, $l4, $l6, $l7, ($l8 + 528) & 0xFFFFFFFF, ($l8 + 368) & 0xFFFFFFFF, ($l8 + 304) & 0xFFFFFFFF, ($l8 + 528) & 0xFFFFFFFF, ($l8 + 240) & 0xFFFFFFFF, 1);
break 2;
} while (false);
$t17 = __loadI328U($l2 + 3);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI32($l2);
F1814::run($l0, ($l8 + 528) & 0xFFFFFFFF, $t19);
} while (false);
$t20 = __loadI328U($l1 + 428);
$l2 = $t20;
$t21 = __loadF64($l1 + 416);
$l14 = $t21;
$t22 = __loadI328U($l1 + 412);
$l3 = $t22;
$t23 = __loadF64($l1 + 400);
$l15 = $t23;
do {
do {
$t24 = __loadF64($l1 + 368);
$t25 = __loadI328U($l1 + 380);
$t26 = F622::run($t24, $t25);
$t27 = ($t26 > (0.0));
if ($t27) { break 1; }
$t28 = __loadF64($l1 + 384);
$t29 = __loadI328U($l1 + 396);
$t30 = F622::run($t28, $t29);
$t31 = ($t30 > (0.0));
if ($t31) { break 1; }
$t32 = F622::run($l15, $l3);
$t33 = ($t32 > (0.0));
if ($t33) { break 1; }
$t34 = F622::run($l14, $l2);
$t35 = (((int)(($t34 > (0.0)))) === 0);
if ($t35) { break 2; }
} while (false);
$t36 = __loadF64($l1 + 464);
$t37 = __loadF64($l1 + 504);
$l15 = $t37;
$t38 = __loadF64($l1 + 488);
$t39 = F152::run(1.0, ($t36 - $l15) - $t38);
$l14 = $t39;
$t40 = __loadF64($l1 + 472);
$t41 = __loadF64($l1 + 480);
$l16 = $t41;
$t42 = __loadF64($l1 + 496);
$t43 = F152::run(1.0, ($t40 - $l16) - $t42);
__storeF64($l8 + 520, $t43);
__storeF64($l8 + 512, $l14);
__storeF64($l8 + 504, $l16);
__storeF64($l8 + 496, $l15);
__fill($__bloodpdfEngineM, ($l8 + 176) & 0xFFFFFFFF, 0, 64);
__storeI64($l8 + 216, -4647714812233515008);
__storeI64($l8 + 208, -4647714812233515008);
__storeI328($l8 + 136, 0);
F1547::run($l0, ($l8 + 496) & 0xFFFFFFFF, ($l8 + 176) & 0xFFFFFFFF, ($l1 + 368) & 0xFFFFFFFF, ($l1 + 384) & 0xFFFFFFFF, ($l1 + 400) & 0xFFFFFFFF, ($l1 + 416) & 0xFFFFFFFF, 0, ($l8 + 136) & 0xFFFFFFFF);
} while (false);
__storeF64($l8 + 128, $l10);
__storeF64($l8 + 120, $l11);
__storeF64($l8 + 112, $l12);
__storeF64($l8 + 104, $l13);
F919::run($l0, ($l8 + 104) & 0xFFFFFFFF);
$t44 = F1550::run($l13);
$l11 = $l13 - $t44;
do {
do {
do {
$t45 = __loadF64($l1 + 864);
$l10 = $t45;
$t46 = ($l10 == (1.0));
if ($t46) { break 1; }
__storeF64($l8 + 56, $l10);
$l15 = (1.0) - $l10;
$l11 = ($l13 * $l15) + ($l11 * $l10);
$l13 = $l15 * $l12;
$l1 = ($l8 + 56) & 0xFFFFFFFF;
break 2;
} while (false);
$t47 = (((int)(((\abs($l11)) > (1.0E-5)))) === 0);
if ($t47) { break 2; }
__storeI64($l8 + 8, 4607182418800017408);
$l13 = 0.0;
$l10 = 1.0;
$l1 = ($l8 + 8) & 0xFFFFFFFF;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeF64($l1 + 40, $l13);
__storeF64($l1 + 32, $l11);
__storeF64($l1 + 24, $l10);
F1525::run($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 560) & 0xFFFFFFFF;
}
}
