<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F414 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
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
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = F406::run($l3);
$l5 = $t0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
$l12 = (int)(($l2 === 0));
$t1 = $l12;
if ($t1) { break 1; }
F78::run(($l4 + 128) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 626899159);
$t2 = __loadI64($l4 + 144);
$l9 = $t2;
$t3 = __loadI32($l4 + 128);
$l8 = $t3;
F78::run(($l4 + 104) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 626899159);
$t4 = __loadI32($l4 + 104);
$l10 = $t4;
$t5 = __loadI64($l4 + 120);
$l11 = $t5;
} while (false);
__storeI64($l4 + 216, $l9);
__storeI64($l4 + 208, 0);
__storeI32($l4 + 204, 0);
__storeI32($l4 + 200, $l8);
__storeI64($l4 + 192, $l11);
__storeI64($l4 + 184, 0);
__storeI32($l4 + 180, 0);
__storeI32($l4 + 176, $l10);
$l13 = 0;
$l9 = 0;
$l14 = 0;
$l11 = 0;
$l15 = 0;
$l16 = 0;
do {
$t6 = $l12;
if ($t6) { break 1; }
F78::run(($l4 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, $l2, 0, 626899159);
$t7 = __loadI64($l4 + 96);
$l6 = $t7;
$t8 = __loadI32($l4 + 80);
$l7 = $t8;
F78::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 626899159);
$t9 = __loadI64($l4 + 72);
$l11 = $t9;
$t10 = __loadI32($l4 + 56);
$l14 = $t10;
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 626899159);
$t11 = __loadI64($l4 + 48);
$l9 = $t11;
$t12 = __loadI32($l4 + 32);
$l13 = $t12;
F78::run(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, 1, $l2, 0, 626899159);
$t13 = __loadI32($l4 + 8);
$l16 = $t13;
$t14 = __loadI64($l4 + 24);
$l15 = $t14;
} while (false);
$l17 = $l5 * (0.45);
__storeI64($l4 + 168, $l6);
__storeI64($l4 + 160, 0);
$l8 = 0;
__storeI32($l4 + 156, 0);
__storeI32($l4 + 152, $l7);
$l18 = ($l3 + 4952) & 0xFFFFFFFF;
$l7 = ($l3 + 4112) & 0xFFFFFFFF;
$l6 = $l2;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l6 === 0);
if ($t15) { break 2; }
$t16 = __loadI64($l3 + 4376);
$t17 = __loadI32((($l1 + 84) & 0xFFFFFFFF));
$l12 = $t17;
$t18 = !__ltu64($l12, $t16);
if ($t18) { break 3; }
$t19 = __loadI32($l3 + 4368);
$l19 = $t19;
$t20 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l5 = $t20;
F895::run(($l4 + 200) & 0xFFFFFFFF, $l5);
$t21 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
F895::run(($l4 + 176) & 0xFFFFFFFF, $l5 + $t21);
$t22 = F607::run($l1, $l7, $l18, $l17);
F895::run(($l4 + 152) & 0xFFFFFFFF, $t22);
$l10 = 0;
$t23 = F565::run($l1, $l7, 0);
__storeI328((($l14 + $l8) & 0xFFFFFFFF), $t23 & 255);
$t24 = F566::run($l1, $l7, 0);
__storeI328((($l13 + $l8) & 0xFFFFFFFF), $t24 & 255);
do {
$l12 = ($l19 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
$t25 = __loadI328U($l12 + 3036);
$t26 = (($t25 & 6) === 2);
if ($t26) { break 1; }
$t27 = __loadI328U($l12 + 3087);
$l10 = (int)(($t27 === 0));
} while (false);
__storeI328((($l16 + $l8) & 0xFFFFFFFF), $l10);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = __loadI64($l4 + 216);
__storeI64($l0 + 16, $t28);
$t29 = __loadI64($l4 + 208);
__storeI64($l0 + 8, $t29);
$t30 = __loadI64($l4 + 200);
__storeI64($l0, $t30);
$t31 = __loadI64($l4 + 176);
__storeI64($l0 + 24, $t31);
$t32 = __loadI64($l4 + 184);
__storeI64($l0 + 32, $t32);
$t33 = __loadI64($l4 + 192);
__storeI64($l0 + 40, $t33);
$t34 = __loadI64($l4 + 152);
__storeI64($l0 + 48, $t34);
$t35 = __loadI64($l4 + 160);
__storeI64($l0 + 56, $t35);
$t36 = __loadI64($l4 + 168);
__storeI64($l0 + 64, $t36);
__storeI64($l0 + 136, $l15);
__storeI64($l0 + 128, $l2);
__storeI32($l0 + 124, 0);
__storeI32($l0 + 120, $l16);
__storeI64($l0 + 112, $l9);
__storeI64($l0 + 104, $l2);
__storeI32($l0 + 100, 0);
__storeI32($l0 + 96, $l13);
__storeI64($l0 + 88, $l11);
__storeI64($l0 + 80, $l2);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l14);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return;
} while (false);
F48::run(313449579, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
