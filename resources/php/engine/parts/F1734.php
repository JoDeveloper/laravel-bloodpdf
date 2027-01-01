<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1734 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l16 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l5, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l17 = ($t2 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t3 = F156::run($l17);
$l18 = $t3;
$t4 = __loadI328U($l17 + 3038);
$l19 = $t4;
$t5 = __loadI328U($l17 + 3104);
$l20 = $t5;
do {
do {
$t6 = __loadI64($l1 + 3184);
$l21 = $t6;
$l17 = $l11 & ((int)(__ltu64($l12, $l21)));
$t7 = $l17;
if ($t7) { break 1; }
$t8 = __loadI64($l1 + 3208);
$t9 = (($l18 & ((int)(__ltu64($l13, $t8)))) !== 1);
if ($t9) { break 2; }
} while (false);
$t10 = __loadF64($l7 + 24);
$l22 = $t10;
$t11 = __loadF64($l7 + 8);
$t12 = F152::run(0.0, ($l9 - $l22) - $t11);
$l23 = $t12;
$t13 = __loadF64($l7);
$l24 = $t13;
$t14 = __loadF64($l7 + 16);
$t15 = F152::run(0.0, ($l10 - $l24) - $t14);
__storeF64($l16 + 160, $t15);
__storeF64($l16 + 152, $l23);
__storeF64($l16 + 144, $l24);
__storeF64($l16 + 136, $l22);
do {
$t16 = ($l17 === 0);
if ($t16) { break 1; }
__storeI64($l16 + 168, 0);
__storeI64($l16 + 176, 0);
__storeI64($l16 + 184, 0);
$l11 = ($l1 + 3176) & 0xFFFFFFFF;
$l17 = ($l16 + 344) & 0xFFFFFFFF;
$l25 = ($l16 + 200) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = !__ltu64($l12, $l21);
if ($t17) { break 2; }
F487::run(($l16 + 192) & 0xFFFFFFFF, $l11);
do {
$t18 = __loadI328U($l16 + 192);
$t19 = $t18;
if ($t19) { break 1; }
__copy($__bloodpdfEngineM, $l17, $l25, 136);
__copy($__bloodpdfEngineM, ($l16 + 480) & 0xFFFFFFFF, $l17, 136);
F488::run(($l16 + 168) & 0xFFFFFFFF, ($l16 + 480) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI64($l1 + 3184);
$l21 = $t20;
continue 1;
}
} while (false);
F489::run($l1, $l2, ($l16 + 168) & 0xFFFFFFFF, ($l16 + 136) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
} while (false);
$t21 = __loadI64($l1 + 3208);
$l21 = $t21;
$t22 = (($l18 & ((int)(__ltu64($l13, $l21)))) !== 1);
if ($t22) { break 1; }
__storeI64($l16 + 616, 0);
__storeI64($l16 + 624, 0);
__storeI64($l16 + 632, 0);
$l11 = ($l1 + 3200) & 0xFFFFFFFF;
$l17 = ($l16 + 344) & 0xFFFFFFFF;
$l25 = ($l16 + 200) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = !__ltu64($l13, $l21);
if ($t23) { break 2; }
F487::run(($l16 + 192) & 0xFFFFFFFF, $l11);
do {
$t24 = __loadI328U($l16 + 192);
$t25 = $t24;
if ($t25) { break 1; }
__copy($__bloodpdfEngineM, $l17, $l25, 136);
__copy($__bloodpdfEngineM, ($l16 + 480) & 0xFFFFFFFF, $l17, 136);
F488::run(($l16 + 616) & 0xFFFFFFFF, ($l16 + 480) & 0xFFFFFFFF);
} while (false);
$t26 = __loadI64($l1 + 3208);
$l21 = $t26;
continue 1;
}
} while (false);
F489::run($l1, $l2, ($l16 + 616) & 0xFFFFFFFF, ($l16 + 136) & 0xFFFFFFFF, (int)((($l20 & 255) !== 0)), (int)((($l19 & 255) !== 0)), 0, $l15);
} while (false);
$t27 = __loadI64($l8 + 24);
__storeI64($l16 + 64, $t27);
$t28 = __loadI64($l8 + 16);
__storeI64($l16 + 56, $t28);
$t29 = __loadI64($l8 + 8);
__storeI64($l16 + 48, $t29);
$t30 = __loadI64($l8);
__storeI64($l16 + 40, $t30);
$t31 = __loadI64($l6);
__storeI64($l16 + 72, $t31);
$t32 = __loadI64($l6 + 8);
__storeI64($l16 + 80, $t32);
$t33 = __loadI64($l6 + 16);
__storeI64($l16 + 88, $t33);
$t34 = __loadI64($l6 + 24);
__storeI64($l16 + 96, $t34);
$t35 = __loadI64($l7);
__storeI64($l16 + 104, $t35);
$t36 = __loadI64($l7 + 8);
__storeI64($l16 + 112, $t36);
$t37 = __loadI64($l7 + 16);
__storeI64($l16 + 120, $t37);
$t38 = __loadI64($l7 + 24);
__storeI64($l16 + 128, $t38);
$t39 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l16 + 40) & 0xFFFFFFFF);
$l17 = $t39;
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeF64($l16 + 32, $l10);
__storeF64($l16 + 24, $l9);
F145::run($l0, $l3, ($l16 + 8) & 0xFFFFFFFF, $l5, $l17, 0, 0, $l15);
F813::run($l1, $l0, $l4, $l14);
F907::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l16 + 640) & 0xFFFFFFFF;
return;
} while (false);
F48::run(530330718, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
