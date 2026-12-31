<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1362 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F648::run(($l2 + 152) & 0xFFFFFFFF, $l1);
$t0 = __loadI32($l2 + 152);
$l3 = $t0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t1 = __loadI64($l2 + 160);
$l7 = $t1;
$l1 = (int)(($l7 === 0));
$t2 = $l1;
if ($t2) { break 1; }
F138::run(($l2 + 128) & 0xFFFFFFFF, 0, 0, 0, 4, $l7, 0, 3802495561);
$t3 = __loadI32($l2 + 128);
$l6 = $t3;
$t4 = __loadI64($l2 + 144);
$l5 = $t4;
} while (false);
$l8 = ($l1) ? 437376 : $l3;
$l1 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t5 = !__ltu64($l4, $l7);
if ($t5) { break 1; }
do {
$l10 = ($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI328S($l10);
$l11 = $t6;
$t7 = (__s32($l11) < __s32(0));
if ($t7) { break 1; }
do {
$t8 = __ltu64($l9, $l5);
if ($t8) { break 1; }
$t9 = ($l9 === -1);
if ($t9) { break 4; }
F68::run($l2, $l6, $l9, $l5, 4, 3802495561);
$t10 = __loadI32($l2);
$l6 = $t10;
$t11 = __loadI64($l2 + 8);
$l5 = $t11;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), $l11);
$l4 = __add64($l4, 1);
break 7;
} while (false);
$t12 = (($l11 & 4294967264) !== 4294967232);
if ($t12) { break 5; }
$l12 = __add64($l4, 1);
$t13 = !__ltu64($l12, $l7);
if ($t13) { break 5; }
do {
$t14 = __loadI328S((($l8 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t14;
$t15 = (__s32($l10) > __s32(4294967231));
if ($t15) { break 1; }
$l11 = $l11 & 31;
$t16 = ($l11 < 2);
if ($t16) { break 1; }
do {
$t17 = __ltu64($l9, $l5);
if ($t17) { break 1; }
$t18 = ($l9 === -1);
if ($t18) { break 5; }
F68::run(($l2 + 16) & 0xFFFFFFFF, $l6, $l9, $l5, 4, 3802495561);
$t19 = __loadI32($l2 + 16);
$l6 = $t19;
$t20 = __loadI64($l2 + 24);
$l5 = $t20;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), (($l11 << (6 & 31)) & 0xFFFFFFFF) | ($l10 & 63));
$l4 = __add64($l4, 2);
break 7;
} while (false);
do {
$t21 = __ltu64($l9, $l5);
if ($t21) { break 1; }
$t22 = ($l9 === -1);
if ($t22) { break 5; }
F68::run(($l2 + 32) & 0xFFFFFFFF, $l6, $l9, $l5, 4, 3802495561);
$t23 = __loadI32($l2 + 32);
$l6 = $t23;
$t24 = __loadI64($l2 + 40);
$l5 = $t24;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), 65533);
$l4 = $l12;
break 6;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
do {
$t25 = __loadI64($l2 + 168);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
F70::run($l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return;
} while (false);
F44::run(1901247780, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1901247780, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1901247780, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t27 = (($l11 & 4294967280) !== 4294967264);
if ($t27) { break 1; }
$l12 = __add64($l4, 2);
$t28 = !__ltu64($l12, $l7);
if ($t28) { break 1; }
do {
do {
do {
$l13 = __add64($l4, 1);
$t29 = __loadI328S((($l8 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t29;
$t30 = (__s32($l10) > __s32(4294967231));
if ($t30) { break 1; }
$t31 = __loadI328S((($l8 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t31;
$t32 = (__s32($l14) > __s32(4294967231));
if ($t32) { break 1; }
$t33 = (($l10 & 63) << (6 & 31)) & 0xFFFFFFFF;
$l10 = $l11 & 15;
$l11 = $t33 | (($l10 << (12 & 31)) & 0xFFFFFFFF);
$t34 = ($l11 < 2048);
if ($t34) { break 1; }
do {
$t35 = ($l11 < 55296);
if ($t35) { break 1; }
$t36 = ($l10 < 14);
if ($t36) { break 2; }
} while (false);
do {
$t37 = __ltu64($l9, $l5);
if ($t37) { break 1; }
$t38 = ($l9 === -1);
if ($t38) { break 3; }
F68::run(($l2 + 48) & 0xFFFFFFFF, $l6, $l9, $l5, 4, 3802495561);
$t39 = __loadI32($l2 + 48);
$l6 = $t39;
$t40 = __loadI64($l2 + 56);
$l5 = $t40;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), $l11 | ($l14 & 63));
$l4 = __add64($l4, 3);
break 5;
} while (false);
do {
$t41 = __ltu64($l9, $l5);
if ($t41) { break 1; }
$t42 = ($l9 === -1);
if ($t42) { break 3; }
F68::run(($l2 + 64) & 0xFFFFFFFF, $l6, $l9, $l5, 4, 3802495561);
$t43 = __loadI32($l2 + 64);
$l6 = $t43;
$t44 = __loadI64($l2 + 72);
$l5 = $t44;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), 65533);
$l4 = $l13;
break 4;
} while (false);
F44::run(1901247780, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1901247780, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t45 = (($l11 & 4294967288) !== 4294967280);
if ($t45) { break 1; }
$l12 = __add64($l4, 3);
$t46 = !__ltu64($l12, $l7);
if ($t46) { break 1; }
do {
do {
do {
$l13 = __add64($l4, 1);
$t47 = __loadI328S((($l8 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t47;
$t48 = (__s32($l14) > __s32(4294967231));
if ($t48) { break 1; }
$t49 = __loadI328S((($l10 + 2) & 0xFFFFFFFF));
$l10 = $t49;
$t50 = (__s32($l10) > __s32(4294967231));
if ($t50) { break 1; }
$t51 = __loadI328S((($l8 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t51;
$t52 = (__s32($l15) > __s32(4294967231));
if ($t52) { break 1; }
$l11 = ((($l14 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l11 & 7) << (18 & 31)) & 0xFFFFFFFF);
$t53 = ((($l11 + 4294901760) & 0xFFFFFFFF) > 1048575);
if ($t53) { break 1; }
do {
$t54 = __ltu64($l9, $l5);
if ($t54) { break 1; }
$t55 = ($l9 === -1);
if ($t55) { break 3; }
F68::run(($l2 + 80) & 0xFFFFFFFF, $l6, $l9, $l5, 4, 3802495561);
$t56 = __loadI32($l2 + 80);
$l6 = $t56;
$t57 = __loadI64($l2 + 88);
$l5 = $t57;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), (((($l10 & 63) << (6 & 31)) & 0xFFFFFFFF) | ($l15 & 63)) | $l11);
$l4 = __add64($l4, 4);
break 5;
} while (false);
do {
$t58 = __ltu64($l9, $l5);
if ($t58) { break 1; }
$t59 = ($l9 === -1);
if ($t59) { break 3; }
F68::run(($l2 + 96) & 0xFFFFFFFF, $l6, $l9, $l5, 4, 3802495561);
$t60 = __loadI32($l2 + 96);
$l6 = $t60;
$t61 = __loadI64($l2 + 104);
$l5 = $t61;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), 65533);
$l4 = $l13;
break 4;
} while (false);
F44::run(1901247780, 266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1901247780, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t62 = __ltu64($l9, $l5);
if ($t62) { break 1; }
$t63 = ($l9 === -1);
if ($t63) { break 4; }
F68::run(($l2 + 112) & 0xFFFFFFFF, $l6, $l9, $l5, 4, 3802495561);
$t64 = __loadI32($l2 + 112);
$l6 = $t64;
$t65 = __loadI64($l2 + 120);
$l5 = $t65;
} while (false);
__storeI32((($l6 + $l1) & 0xFFFFFFFF), 65533);
$l4 = __add64($l4, 1);
} while (false);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
F44::run(1901247780, 286);
throw new \RuntimeException('wasm trap: unreachable');
}
}
