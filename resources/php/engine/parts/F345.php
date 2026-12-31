<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F345 {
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
$l40 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l40;
__storeI64($l40 + 240, 0);
__storeI64($l40 + 232, 0);
__storeI64($l40 + 224, 0);
__storeI64($l40 + 216, 0);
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
$t3 = __loadI64($l1 + 1344);
$t4 = !__ltu64($l43, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 1336);
$t6 = __loadI32((($t5 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $t6;
} while (false);
do {
$t7 = __loadI328U($l42 + 28);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
__storeI64($l0 + 88, -4294967296);
__storeI32($l0 + 84, $l41);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 56, -4167731427214848790);
__storeI64($l0 + 96, 2814749767106560);
__storeI64($l0 + 24, 0);
__storeF64($l0 + 16, $l31);
__storeF64($l0 + 8, $l35);
__storeF64($l0, $l34);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
break 6;
} while (false);
$l44 = ($l40 + 8) & 0xFFFFFFFF;
$l45 = 0;
F1519::run(($l40 + 216) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l15, $l16, $l17, $l18, $l19, $l20, 0, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l32, $l33, $l36, $l37, $l38, $l39);
$l5 = 0;
$t9 = __loadF64($l40 + 240);
$l32 = $t9;
$t10 = __loadI64($l40 + 232);
$l26 = $t10;
$t11 = __loadI64($l40 + 224);
$l4 = $t11;
$t12 = __loadI32($l40 + 220);
$l39 = $t12;
$t13 = __loadI32($l40 + 216);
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
F1959::run($l1, $l2, $l3, ($t19 + $l45) & 0xFFFFFFFF, $l9, $l6, $l7, $l20, $l32, $l35);
} while (false);
$l5 = __add64($l5, 1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$l45 = ($l45 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l40 + 200, -4294967296);
__storeI32($l40 + 196, $l41);
__storeI32($l40 + 192, 0);
__storeI64($l40 + 168, -4167731427214848790);
__storeI64($l40 + 208, 2814749767106560);
__storeF64($l40 + 136, $l32);
__storeF64($l40 + 128, $l31);
__storeF64($l40 + 120, $l35);
__storeF64($l40 + 112, $l34);
__storeI64($l40 + 184, -4167731427214848790);
__storeI64($l40 + 176, 0);
__storeI64($l40 + 160, $l26);
__storeI64($l40 + 152, $l4);
__storeI32($l40 + 148, $l39);
__storeI32($l40 + 144, $l36);
$t20 = __loadI328U($l37);
$t21 = $t20;
if ($t21) { break 3; }
break 4;
} while (false);
F41::run(826120960, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(826120960, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l45 = ($l1 + 2808) & 0xFFFFFFFF;
$t22 = F254::run(($l40 + 112) & 0xFFFFFFFF, $l45);
$l5 = $t22;
F1960::run($l44, ($l37 + 8) & 0xFFFFFFFF, $l38, $l6, $l7, $l8, $l9, $l20);
__storeI328($l40, 1);
do {
$t23 = __loadI64($l1 + 2816);
$l4 = $t23;
$t24 = __ltu64($l5, $l4);
if ($t24) { break 1; }
F41::run(826120960, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI32($l1 + 2808);
$l3 = $t25;
do {
$t26 = __loadI64($l1 + 2824);
$t27 = ($t26 !== 0);
if ($t27) { break 1; }
__storeI64($l40 + 248, 0);
__storeI64($l40 + 264, 0);
__storeI64($l40 + 256, $l4);
__storeI32($l40 + 248, $l3);
F255::run(($l40 + 248) & 0xFFFFFFFF, $l4, $l4, 1652241921);
$t28 = __loadI32($l40 + 248);
$l3 = $t28;
__storeI32($l45, $l3);
$t29 = __loadI64($l40 + 256);
__storeI64($l45 + 8, $t29);
$t30 = __loadI64($l40 + 264);
__storeI64($l45 + 16, $t30);
} while (false);
do {
$l3 = ($l3 + (__mul32((($l5 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t31 = __loadI328U($l3);
$t32 = ($t31 !== 1);
if ($t32) { break 1; }
F856::run($l3);
} while (false);
__copy($__bloodpdfEngineM, $l3, $l40, 112);
} while (false);
do {
$t33 = ($l43 === 4294967295);
if ($t33) { break 1; }
F959::run($l1, ($l40 + 112) & 0xFFFFFFFF, $l43, $l33);
F960::run($l1, $l2, ($l40 + 112) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 112) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l40 + 272) & 0xFFFFFFFF;
}
}
