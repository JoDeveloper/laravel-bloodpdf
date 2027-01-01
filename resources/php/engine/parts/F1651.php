<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1651 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 528) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l1 + 2136);
$t1 = __loadI32($l2 + 88);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 2128);
$l5 = ($t3 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t4 = __loadF64($l5 + 80);
$l6 = $t4;
$t5 = __loadF64($l5 + 64);
$l7 = $t5;
$t6 = __loadF64($l5 + 48);
$l8 = $t6;
$t7 = __loadF64($l5 + 32);
$l9 = $t7;
$t8 = __loadI32($l1 + 3080);
$t9 = __loadI64($l1 + 3088);
$l10 = $t9;
F413::run(($l4 + 496) & 0xFFFFFFFF, $l2, ($l1 + 2000) & 0xFFFFFFFF, (($l10 === 0)) ? 1298368 : $t8, $l10);
$t10 = __loadI32($l2 + 32);
$l11 = $t10;
__storeI64($l2 + 32, 0);
$t11 = __loadI64($l2 + 40);
$l12 = $t11;
__storeI64($l2 + 40, 0);
$t12 = __loadI64($l2 + 48);
$l13 = $t12;
__storeI64($l2 + 48, 0);
__storeI64($l4 + 472, 0);
__storeI64($l4 + 480, 0);
__storeI64($l4 + 488, 0);
__storeI64($l4 + 448, 0);
__storeI64($l4 + 456, 0);
__storeI64($l4 + 464, 0);
$t13 = __loadF64($l2 + 8);
$l14 = $t13;
$l15 = ($l3 + $l14) + (0.5);
$t14 = __loadI3216U($l2 + 100);
$l16 = $t14;
$t15 = __loadI32($l2 + 96);
$l17 = $t15;
$l10 = $l12;
$l5 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l10 === 0);
if ($t16) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, $l5, 104);
do {
$t17 = ($l13 !== 0);
if ($t17) { break 1; }
F332::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
$l18 = ($l4 + 448) & 0xFFFFFFFF;
do {
$t18 = __loadI64($l4 + 456);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
$t20 = __loadF64($l4 + 352);
$t21 = __loadF64($l4 + 368);
$t22 = (((int)((($t20 + $t21) <= $l15))) === 0);
if ($t22) { break 1; }
$l18 = ($l4 + 472) & 0xFFFFFFFF;
} while (false);
F114::run($l18, ($l4 + 344) & 0xFFFFFFFF);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t23 = __loadI64(0 + 1298136);
$l10 = $t23;
$l19 = $l10 & 4294967295;
__storeI64(0 + 1298136, ((($l19 === 4294967295)) ? 4294967295 : (__add64($l19, 1))) | ($l10 & -4294967296));
F154::run($l11, ($l11) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeI6432(0 + 1298136, $l10);
$l15 = $l9 + $l7;
do {
$t24 = __loadI64($l4 + 480);
$l10 = $t24;
$t25 = ($l10 === 0);
if ($t25) { break 1; }
$t26 = __loadF64($l2 + 24);
$l9 = $t26;
$t27 = __loadI32($l4 + 472);
$l5 = ($t27 + (__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t28 = __loadF64((($l5 + 4294967200) & 0xFFFFFFFF));
$t29 = __loadF64((($l5 + 4294967216) & 0xFFFFFFFF));
$t30 = F152::run($l3, ($t28 + $t29) - $l14);
$t31 = F157::run($l9, $t30);
$l3 = $t31;
break 3;
} while (false);
$t32 = __loadF64($l2 + 24);
$l9 = $t32;
break 2;
} while (false);
F48::run(1906615346, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l8 + $l6;
__storeF64($l4 + 320, $l14);
$t33 = __loadF64($l2 + 16);
$l8 = $t33;
__storeF64($l4 + 328, $l8);
$t34 = __loadF64($l2);
$l20 = $t34;
__storeF64($l4 + 312, $l20);
__storeF64($l4 + 336, $l3);
$t35 = F152::run(0.0, $l3 - $l15);
__storeF64($l4 + 304, $t35);
$t36 = __loadF64($l4 + 512);
$l21 = $t36;
__storeF64($l4 + 296, $l21);
$t37 = __loadF64($l4 + 504);
__storeF64($l4 + 288, $t37);
$t38 = __loadF64($l4 + 496);
$l22 = $t38;
__storeF64($l4 + 280, $l22);
F1653::run(($l4 + 176) & 0xFFFFFFFF, $l1, $l2, ($l4 + 312) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF, 1, 0, ($l4 + 472) & 0xFFFFFFFF);
__storeI3216($l4 + 276, $l16);
__storeI32($l4 + 272, $l17);
$t39 = F152::run(0.0, $l9 - $l3);
$l6 = $t39;
do {
$t40 = __loadI64($l4 + 456);
$l13 = $t40;
$t41 = ($l13 === 0);
if ($t41) { break 1; }
$t42 = __loadI32($l4 + 448);
$l18 = $t42;
$t43 = __loadF64($l18 + 8);
$t44 = F152::run(-$l3, $l14 - $t43);
$l15 = $t44;
$l10 = $l13;
$l5 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l10 === 0);
if ($t45) { break 2; }
F113::run($l1, $l5, 0.0, $l15);
$l10 = __add64($l10, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = ($l18 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t46 = __loadF64((($l5 + 4294967200) & 0xFFFFFFFF));
$t47 = __loadF64((($l5 + 4294967216) & 0xFFFFFFFF));
$t48 = F152::run($l6, $l7 + (($t46 + $t47) - $l14));
$l6 = $t48;
} while (false);
__storeF64($l4 + 160, $l8);
__storeF64($l4 + 152, $l14);
__storeF64($l4 + 144, $l20);
__storeF64($l4 + 168, $l6);
$t49 = F152::run(0.0, $l6 - $l7);
__storeF64($l4 + 136, $t49);
__storeF64($l4 + 128, $l21);
__storeF64($l4 + 120, $l14);
__storeF64($l4 + 112, $l22);
F1653::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, ($l4 + 144) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF, 0, 1, ($l4 + 448) & 0xFFFFFFFF);
$t50 = __loadI32($l2 + 32);
$t51 = __loadI64($l2 + 40);
$t52 = __loadI64($l2 + 48);
F476::run($t50, $t51, $t52);
__copy($__bloodpdfEngineM, $l0, ($l4 + 176) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l0 + 104) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l4 + 528) & 0xFFFFFFFF;
}
}
