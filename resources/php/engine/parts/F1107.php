<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1107 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l40 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l40;
__storeI64($l40 + 352, 0);
__storeI64($l40 + 344, 0);
__storeI64($l40 + 336, 0);
__storeI64($l40 + 328, 0);
do {
do {
do {
do {
do {
$t0 = !__ltu64($l5, $l4);
if ($t0) { break 1; }
$l41 = 0;
do {
$l42 = ($l3 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = __loadI32($l42 + 24);
$l43 = $t1;
$t2 = ($l43 === 4294967295);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 1424);
$t4 = !__ltu64($l43, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 1416);
$t6 = __loadI32((($t5 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $t6;
} while (false);
do {
$t7 = __loadI328U($l42 + 28);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
__storeI64($l40 + 216, 0);
__storeF64($l40 + 208, $l31);
__storeF64($l40 + 200, $l35);
__storeF64($l40 + 192, $l34);
__storeI64($l40 + 136, 0);
__storeI64($l40 + 144, 0);
__storeI64($l40 + 152, 0);
F145::run($l0, 10, ($l40 + 192) & 0xFFFFFFFF, $l41, 0, 0, 0, ($l40 + 136) & 0xFFFFFFFF);
break 6;
} while (false);
$l44 = ($l40 + 8) & 0xFFFFFFFF;
$l45 = 0;
F1097::run(($l40 + 328) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, 0, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l32, $l33, $l36, $l37, $l38, $l39);
$l5 = 0;
$t9 = __loadF64($l40 + 352);
$l32 = $t9;
$t10 = __loadI64($l40 + 344);
$l26 = $t10;
$t11 = __loadI64($l40 + 336);
$l4 = $t11;
$t12 = __loadI32($l40 + 332);
$l39 = $t12;
$t13 = __loadI32($l40 + 328);
$l36 = $t13;
$l3 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l4 === $l5);
if ($t14) { break 2; }
do {
$t15 = __loadI328U((($l3 + 103) & 0xFFFFFFFF));
$t16 = $t15 & 4;
if ($t16) { break 1; }
$t17 = __loadI64($l42 + 8);
$t18 = !__ltu64($l5, $t17);
if ($t18) { break 5; }
$t19 = __loadI32($l42);
F1100::run($l1, $l2, $l3, ($t19 + $l45) & 0xFFFFFFFF, $l9, $l6, $l7, $l20, $l32, $l35);
} while (false);
$l5 = __add64($l5, 1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$l45 = ($l45 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l40 + 184, $l32);
__storeF64($l40 + 176, $l31);
__storeF64($l40 + 168, $l35);
__storeF64($l40 + 160, $l34);
__storeI64($l40 + 128, $l26);
__storeI64($l40 + 120, $l4);
__storeI32($l40 + 116, $l39);
__storeI32($l40 + 112, $l36);
F145::run(($l40 + 224) & 0xFFFFFFFF, 10, ($l40 + 160) & 0xFFFFFFFF, $l41, 0, 0, 0, ($l40 + 112) & 0xFFFFFFFF);
$t20 = __loadI328U($l37);
$t21 = $t20;
if ($t21) { break 3; }
break 4;
} while (false);
F48::run(826120960, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(826120960, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = F147::run(($l40 + 224) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l5 = $t22;
F1101::run($l44, ($l37 + 8) & 0xFFFFFFFF, $l38, $l6, $l7, $l8, $l9, $l20);
__storeI328($l40, 1);
do {
$t23 = __loadI64($l1 + 3088);
$l4 = $t23;
$t24 = __ltu64($l5, $l4);
if ($t24) { break 1; }
F48::run(826120960, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI32($l1 + 3080);
$l3 = $t25;
do {
$t26 = __loadI64($l1 + 3096);
$t27 = ($t26 !== 0);
if ($t27) { break 1; }
__storeI64($l40 + 376, 0);
__storeI64($l40 + 368, $l4);
__storeI32($l40 + 364, 0);
__storeI32($l40 + 360, $l3);
F148::run(($l40 + 360) & 0xFFFFFFFF, $l4, $l4, 1652241921);
$t28 = __loadI32($l40 + 360);
$l3 = $t28;
$t29 = __loadI64($l40 + 368);
$l4 = $t29;
$t30 = __loadI64($l40 + 376);
__storeI64($l1 + 3096, $t30);
__storeI64($l1 + 3088, $l4);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l3);
} while (false);
do {
$l3 = ($l3 + (__mul32((($l5 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t31 = __loadI328U($l3);
$t32 = ($t31 !== 1);
if ($t32) { break 1; }
F705::run($l3);
} while (false);
__copy($__bloodpdfEngineM, $l3, $l40, 112);
} while (false);
do {
$t33 = ($l43 === 4294967295);
if ($t33) { break 1; }
F813::run($l1, ($l40 + 224) & 0xFFFFFFFF, $l43, $l33);
F907::run($l1, $l2, ($l40 + 224) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 224) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l40 + 384) & 0xFFFFFFFF;
}
}
