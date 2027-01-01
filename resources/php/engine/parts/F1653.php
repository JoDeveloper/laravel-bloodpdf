<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1653 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l15 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
__fill($__bloodpdfEngineM, ($l15 + 320) & 0xFFFFFFFF, 0, 208);
do {
$t0 = __loadI64($l1 + 8);
$l16 = $t0;
$t1 = ($l16 === 0);
if ($t1) { break 1; }
__storeI64($l1 + 8, 0);
$t2 = __loadI32($l1);
$l17 = $t2;
__storeI64($l1, 0);
$t3 = __loadI64($l1 + 16);
$l18 = $t3;
__storeI64($l1 + 16, 0);
do {
do {
$t4 = (($l9 & 1) === 0);
if ($t4) { break 1; }
$l19 = ((__u64tof($l3)) + (-1.0)) - (__u64tof($l2));
break 2;
} while (false);
$l19 = __u64tof($l2);
} while (false);
$t5 = __loadI64($l13);
$l20 = $t5;
$l21 = (__ltu64($l20, $l2)) ? $l2 : $l20;
$l22 = $l8 + (0.5);
$l23 = ($l0 + 2000) & 0xFFFFFFFF;
$l24 = $l6 + (($l4 + $l5) * $l19);
$l25 = __add64($l2, 1);
$l26 = (int)(($l25 === 0));
$l27 = ((($l15 + 320) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$t6 = __loadF64($l12);
$l4 = $t6;
$t7 = __loadF64($l11);
$l5 = $t7;
$l28 = $l10 & 1;
$l2 = $l16;
$l10 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
__copy($__bloodpdfEngineM, ($l15 + 528) & 0xFFFFFFFF, $l10, 104);
do {
$t9 = ($l18 !== 0);
if ($t9) { break 1; }
F332::run(($l15 + 528) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l15 + 632) & 0xFFFFFFFF, ($l15 + 528) & 0xFFFFFFFF, 104);
$t10 = __loadI64($l0 + 264);
$l20 = $t10;
$t11 = __loadI32($l15 + 716);
$l9 = $t11;
$t12 = !__ltu64($l9, $l20);
if ($t12) { break 2; }
$t13 = __loadF64($l15 + 656);
$l19 = $t13;
do {
do {
$t14 = __loadI64($l15 + 672);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI32($l15 + 664);
$l9 = $t16;
$t17 = __loadF64($l9 + 8);
$t18 = __loadF64($l9 + 24);
$t19 = __loadF64($l15 + 640);
$l29 = ($t17 + $t18) - $t19;
break 2;
} while (false);
$t20 = __loadI32($l0 + 256);
$t21 = __loadI32($l0 + 2128);
$t22 = __loadI64($l0 + 2136);
$t23 = F1651::run(($l15 + 528) & 0xFFFFFFFF, ($t20 + (__mul32($l9, 3128))) & 0xFFFFFFFF, $t21, $t22);
$l29 = $t23;
} while (false);
do {
$t24 = $l28;
if ($t24) { break 1; }
$t25 = $l26;
if ($t25) { break 4; }
$t26 = !__ltu64($l25, $l3);
if ($t26) { break 5; }
} while (false);
$t27 = (((int)(($l19 > $l22))) === 0);
if ($t27) { break 4; }
$t28 = (((int)(($l29 <= $l22))) === 0);
if ($t28) { break 4; }
$t29 = __loadI32($l0 + 256);
$t30 = F1650::run(($l15 + 528) & 0xFFFFFFFF, $t29, $l20);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 4; }
__copy($__bloodpdfEngineM, ($l15 + 8) & 0xFFFFFFFF, ($l15 + 528) & 0xFFFFFFFF, 104);
F1654::run(($l15 + 320) & 0xFFFFFFFF, $l0, ($l15 + 8) & 0xFFFFFFFF, $l8);
__copy($__bloodpdfEngineM, ($l15 + 216) & 0xFFFFFFFF, ($l15 + 320) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l15 + 320) & 0xFFFFFFFF, 0, 104);
__copy($__bloodpdfEngineM, ($l15 + 112) & 0xFFFFFFFF, $l27, 104);
__fill($__bloodpdfEngineM, $l27, 0, 104);
$t32 = __loadF64($l15 + 216);
$l19 = $t32;
$t33 = __loadF64($l15 + 224);
F113::run($l0, ($l15 + 216) & 0xFFFFFFFF, ($l24 + ($l19 - $l6)) - $l19, $l7 - $t33);
$t34 = __loadF64($l15 + 240);
$t35 = F152::run($l5, $l7 + $t34);
$l5 = $t35;
__storeF64($l11, $l5);
__storeI64($l13, $l21);
$t36 = F152::run($l4, $l5 - $l7);
$l4 = $t36;
__storeF64($l12, $l4);
F114::run($l14, ($l15 + 216) & 0xFFFFFFFF);
F114::run($l1, ($l15 + 112) & 0xFFFFFFFF);
break 5;
} while (false);
$t37 = __loadI64(0 + 1298392);
$l2 = $t37;
$l20 = $l2 & 4294967295;
__storeI64(0 + 1298392, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l2 & -4294967296));
F154::run($l17, ($l17) ? ((($l18 === 0)) ? $l16 : 0) : $l16, $l18);
__storeI6432(0 + 1298392, $l2);
break 6;
} while (false);
F48::run(1623540528, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1623540528, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = __loadI32($l15 + 720);
F111::run(($l15 + 8) & 0xFFFFFFFF, $t38, $l23);
$t39 = __loadF64($l15 + 632);
$l19 = $t39;
$t40 = __loadF64($l15 + 640);
F113::run($l0, ($l15 + 632) & 0xFFFFFFFF, ($l24 + ($l19 - $l6)) - $l19, $l7 - $t40);
$t41 = __loadF64($l15 + 656);
$t42 = __loadF64($l15 + 24);
$t43 = F152::run(0.0, $t42);
$t44 = F152::run($l5, ($l7 + $t41) + $t43);
$l5 = $t44;
__storeF64($l11, $l5);
__storeI64($l13, $l21);
$t45 = F152::run($l4, $l5 - $l7);
$l4 = $t45;
__storeF64($l12, $l4);
F114::run($l14, ($l15 + 632) & 0xFFFFFFFF);
} while (false);
$l2 = __add64($l2, -1);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l15 + 736) & 0xFFFFFFFF;
}
}
