<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F616 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = F406::run($l0);
$t1 = F417::run($l0);
$l4 = $t1;
do {
do {
do {
do {
$t2 = __loadI64($l0 + 6672);
$t3 = (((int)(($t2 === 0))) === 0);
if ($t3) { break 1; }
$l5 = 0.0;
break 2;
} while (false);
$t4 = __loadI64($l0 + 6336);
$t5 = __loadI32($l0 + 6848);
$l6 = $t5;
$t6 = !__ltu64($l6, $t4);
if ($t6) { break 2; }
$t7 = __loadI32($l0 + 6328);
$l6 = ($t7 + (__mul32($l6, 920))) & 0xFFFFFFFF;
$t8 = __loadF64($l6 + 888);
$t9 = __loadF64($l6 + 896);
$t10 = __loadI64($l6 + 744);
F724::run(($l3 + 112) & 0xFFFFFFFF, $l0, $l1, $t8, $t9, $t10);
$t11 = __loadF64($l3 + 112);
$t12 = __loadF64($l6 + 888);
$t13 = F152::run(0.0, $t11 - $t12);
$l5 = $t13;
} while (false);
do {
$t14 = __loadF64($l1 + 24);
$l7 = $t14;
$t15 = (((int)((($l5 + $l7) > ($l4 + (0.02))))) === 0);
if ($t15) { break 1; }
$t16 = __loadI328U($l0 + 6894);
$t17 = $t16 & 1;
if ($t17) { break 1; }
F420::run($l0);
} while (false);
$t18 = F417::run($l0);
$l5 = $t18;
$t19 = __loadF64($l1 + 8);
$l4 = $t19;
do {
$t20 = __loadI328U($l0 + 6896);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = F417::run($l0);
$t23 = (((int)(($l7 <= ($t22 + (0.5))))) === 0);
if ($t23) { break 1; }
$l6 = ($l0 + 4992) & 0xFFFFFFFF;
$t24 = F610::run($l1, $l6);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
$t26 = F611::run($l1, $l6, 0);
$l7 = $l5 + $l4;
$t27 = (((int)(($t26 > ($l7 + (0.5))))) === 0);
if ($t27) { break 1; }
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
F751::run($l1, $l7, $l6, ($l3 + 88) & 0xFFFFFFFF, 0);
$l8 = ($l0 + 6400) & 0xFFFFFFFF;
$t28 = __loadI64($l3 + 104);
$l9 = $t28;
$t29 = __loadI64($l3 + 96);
$l10 = $t29;
$l11 = $l10;
$t30 = __loadI32($l3 + 88);
$l12 = $t30;
$l13 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l11 === 0);
if ($t31) { break 2; }
$t32 = __loadF64((($l13 + 8) & 0xFFFFFFFF));
$l4 = $t32;
$t33 = __loadF64($l13);
$l5 = $t33;
__copy($__bloodpdfEngineM, $l3, ($l13 + 16) & 0xFFFFFFFF, 88);
$t34 = F742::run($l8, 128, 3802157223);
$l6 = $t34;
__storeF64($l6 + 16, $l4);
__storeF64($l6 + 8, $l5);
__storeI328($l6, 1);
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, $l3, 88);
__storeF64($l6 + 120, $l4 - $l7);
__storeF64($l6 + 112, $l2);
$t35 = __loadI64($l0 + 6408);
__storeI64($l0 + 6408, __add64($t35, 1));
$l11 = __add64($l11, -1);
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t36 = __loadI64(0 + 1298136);
$l11 = $t36;
$l14 = $l11 & 4294967295;
__storeI64(0 + 1298136, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l11 & -4294967296));
F154::run($l12, ($l12) ? ((($l9 === 0)) ? $l10 : 0) : $l10, $l9);
__storeI6432(0 + 1298136, $l11);
$t37 = __loadF64($l1 + 8);
$l4 = $t37;
} while (false);
$t38 = __loadI32($l0 + 6848);
$l6 = $t38;
$t39 = F557::run($l0);
$t40 = F411::run($l0);
$t41 = __loadF64($l0 + 6784);
F558::run($l1, $l2 + $t39, ($t40 + $t41) - $l4, ($l0 + 5584) & 0xFFFFFFFF, ($l0 + 6304) & 0xFFFFFFFF);
F559::run($l0, $l1, $l6);
$t42 = __loadF64($l1 + 24);
$l4 = $t42;
F560::run($l0, $l6, $l1);
$t43 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $l4 + $t43);
do {
do {
$t44 = ($l4 > (0.0));
if ($t44) { break 1; }
$t45 = __loadI64($l0 + 6336);
$t46 = !__ltu64($l6, $t45);
if ($t46) { break 4; }
$t47 = __loadI32($l0 + 6328);
$t48 = __loadI64((((($t47 + (__mul32($l6, 920))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$t49 = ($t48 === 0);
if ($t49) { break 2; }
} while (false);
__storeI328($l0 + 6894, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1901078611, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1901078611, 176);
throw new \RuntimeException('wasm trap: unreachable');
}
}
