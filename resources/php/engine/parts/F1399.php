<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1399 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
$t1 = (((int)(($l4 <= (0.0)))) === 0);
if ($t1) { break 2; }
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t2 = F620::run($l5, 0.0, $l3 * (0.5));
$l5 = $t2;
$t3 = F620::run($l6, 0.0, $l4 * (0.5));
$l6 = $t3;
do {
$t4 = (((int)(($l5 <= (1.0E-6)))) === 0);
if ($t4) { break 1; }
$t5 = (((int)(($l6 <= (1.0E-6)))) === 0);
if ($t5) { break 1; }
F68::run(($l7 + 224) & 0xFFFFFFFF, 0, 0, 0, 56, 4185886263);
$t6 = __loadI64($l7 + 232);
$l8 = $t6;
$t7 = __loadI64($l7 + 224);
$l9 = $t7;
$l10 = ($l9 & 0xFFFFFFFF);
__storeF64($l10 + 16, $l2);
__storeF64($l10 + 8, $l1);
__storeI328($l10, 0);
$l3 = $l1 + $l3;
do {
$t8 = __ltu64(1, $l8);
if ($t8) { break 1; }
F68::run(($l7 + 208) & 0xFFFFFFFF, $l9 & 4294967295, 1, $l8, 56, 4185886263);
$t9 = __loadI32($l7 + 208);
$l10 = $t9;
$t10 = __loadI64($l7 + 216);
$l8 = $t10;
} while (false);
__storeF64((($l10 + 72) & 0xFFFFFFFF), $l2);
__storeF64((($l10 + 64) & 0xFFFFFFFF), $l3);
__storeI328((($l10 + 56) & 0xFFFFFFFF), 1);
$l4 = $l2 + $l4;
do {
$t11 = __ltu64(2, $l8);
if ($t11) { break 1; }
F68::run(($l7 + 192) & 0xFFFFFFFF, $l10, 2, $l8, 56, 4185886263);
$t12 = __loadI32($l7 + 192);
$l10 = $t12;
$t13 = __loadI64($l7 + 200);
$l8 = $t13;
} while (false);
__storeF64((($l10 + 128) & 0xFFFFFFFF), $l4);
__storeF64((($l10 + 120) & 0xFFFFFFFF), $l3);
__storeI328((($l10 + 112) & 0xFFFFFFFF), 1);
do {
$t14 = __ltu64(3, $l8);
if ($t14) { break 1; }
F68::run(($l7 + 176) & 0xFFFFFFFF, $l10, 3, $l8, 56, 4185886263);
$t15 = __loadI32($l7 + 176);
$l10 = $t15;
$t16 = __loadI64($l7 + 184);
$l8 = $t16;
} while (false);
__storeF64((($l10 + 184) & 0xFFFFFFFF), $l4);
__storeF64((($l10 + 176) & 0xFFFFFFFF), $l1);
__storeI328((($l10 + 168) & 0xFFFFFFFF), 1);
do {
$t17 = __ltu64(4, $l8);
if ($t17) { break 1; }
F68::run(($l7 + 160) & 0xFFFFFFFF, $l10, 4, $l8, 56, 4185886263);
$t18 = __loadI32($l7 + 160);
$l10 = $t18;
$t19 = __loadI64($l7 + 168);
$l8 = $t19;
} while (false);
__storeI328((($l10 + 224) & 0xFFFFFFFF), 3);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, 5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
break 2;
} while (false);
F68::run(($l7 + 144) & 0xFFFFFFFF, 0, 0, 0, 56, 4185886263);
$t20 = __loadI64($l7 + 152);
$l8 = $t20;
$t21 = __loadI64($l7 + 144);
$l9 = $t21;
$l10 = ($l9 & 0xFFFFFFFF);
__storeF64($l10 + 16, $l2);
$l11 = $l1 + $l5;
__storeF64($l10 + 8, $l11);
__storeI328($l10, 0);
$l12 = $l6 * (0.5522847498307936);
$l13 = $l5 * (0.5522847498307936);
$l3 = $l1 + $l3;
$l5 = $l3 - $l5;
do {
$t22 = __ltu64(1, $l8);
if ($t22) { break 1; }
F68::run(($l7 + 128) & 0xFFFFFFFF, $l9 & 4294967295, 1, $l8, 56, 4185886263);
$t23 = __loadI32($l7 + 128);
$l10 = $t23;
$t24 = __loadI64($l7 + 136);
$l8 = $t24;
} while (false);
__storeF64((($l10 + 72) & 0xFFFFFFFF), $l2);
__storeF64((($l10 + 64) & 0xFFFFFFFF), $l5);
__storeI328((($l10 + 56) & 0xFFFFFFFF), 1);
$l14 = $l5 + $l13;
$l15 = $l2 + $l6;
$l16 = $l15 - $l12;
do {
$t25 = __ltu64(2, $l8);
if ($t25) { break 1; }
F68::run(($l7 + 112) & 0xFFFFFFFF, $l10, 2, $l8, 56, 4185886263);
$t26 = __loadI32($l7 + 112);
$l10 = $t26;
$t27 = __loadI64($l7 + 120);
$l8 = $t27;
} while (false);
__storeF64((($l10 + 160) & 0xFFFFFFFF), $l15);
__storeF64((($l10 + 152) & 0xFFFFFFFF), $l3);
__storeF64((($l10 + 144) & 0xFFFFFFFF), $l16);
__storeF64((($l10 + 136) & 0xFFFFFFFF), $l3);
__storeF64((($l10 + 128) & 0xFFFFFFFF), $l2);
__storeF64((($l10 + 120) & 0xFFFFFFFF), $l14);
__storeI328((($l10 + 112) & 0xFFFFFFFF), 2);
$l4 = $l2 + $l4;
$l6 = $l4 - $l6;
do {
$t28 = __ltu64(3, $l8);
if ($t28) { break 1; }
F68::run(($l7 + 96) & 0xFFFFFFFF, $l10, 3, $l8, 56, 4185886263);
$t29 = __loadI32($l7 + 96);
$l10 = $t29;
$t30 = __loadI64($l7 + 104);
$l8 = $t30;
} while (false);
__storeF64((($l10 + 184) & 0xFFFFFFFF), $l6);
__storeF64((($l10 + 176) & 0xFFFFFFFF), $l3);
__storeI328((($l10 + 168) & 0xFFFFFFFF), 1);
$l12 = $l6 + $l12;
do {
$t31 = __ltu64(4, $l8);
if ($t31) { break 1; }
F68::run(($l7 + 80) & 0xFFFFFFFF, $l10, 4, $l8, 56, 4185886263);
$t32 = __loadI32($l7 + 80);
$l10 = $t32;
$t33 = __loadI64($l7 + 88);
$l8 = $t33;
} while (false);
__storeF64((($l10 + 272) & 0xFFFFFFFF), $l4);
__storeF64((($l10 + 264) & 0xFFFFFFFF), $l5);
__storeF64((($l10 + 256) & 0xFFFFFFFF), $l4);
__storeF64((($l10 + 248) & 0xFFFFFFFF), $l14);
__storeF64((($l10 + 240) & 0xFFFFFFFF), $l12);
__storeF64((($l10 + 232) & 0xFFFFFFFF), $l3);
__storeI328((($l10 + 224) & 0xFFFFFFFF), 2);
do {
$t34 = __ltu64(5, $l8);
if ($t34) { break 1; }
F68::run(($l7 + 64) & 0xFFFFFFFF, $l10, 5, $l8, 56, 4185886263);
$t35 = __loadI32($l7 + 64);
$l10 = $t35;
$t36 = __loadI64($l7 + 72);
$l8 = $t36;
} while (false);
__storeF64((($l10 + 296) & 0xFFFFFFFF), $l4);
__storeF64((($l10 + 288) & 0xFFFFFFFF), $l11);
__storeI328((($l10 + 280) & 0xFFFFFFFF), 1);
$l3 = $l11 - $l13;
do {
$t37 = __ltu64(6, $l8);
if ($t37) { break 1; }
F68::run(($l7 + 48) & 0xFFFFFFFF, $l10, 6, $l8, 56, 4185886263);
$t38 = __loadI32($l7 + 48);
$l10 = $t38;
$t39 = __loadI64($l7 + 56);
$l8 = $t39;
} while (false);
__storeF64((($l10 + 384) & 0xFFFFFFFF), $l6);
__storeF64((($l10 + 376) & 0xFFFFFFFF), $l1);
__storeF64((($l10 + 368) & 0xFFFFFFFF), $l12);
__storeF64((($l10 + 360) & 0xFFFFFFFF), $l1);
__storeF64((($l10 + 352) & 0xFFFFFFFF), $l4);
__storeF64((($l10 + 344) & 0xFFFFFFFF), $l3);
__storeI328((($l10 + 336) & 0xFFFFFFFF), 2);
do {
$t40 = __ltu64(7, $l8);
if ($t40) { break 1; }
F68::run(($l7 + 32) & 0xFFFFFFFF, $l10, 7, $l8, 56, 4185886263);
$t41 = __loadI32($l7 + 32);
$l10 = $t41;
$t42 = __loadI64($l7 + 40);
$l8 = $t42;
} while (false);
__storeF64((($l10 + 408) & 0xFFFFFFFF), $l15);
__storeF64((($l10 + 400) & 0xFFFFFFFF), $l1);
__storeI328((($l10 + 392) & 0xFFFFFFFF), 1);
do {
$t43 = __ltu64(8, $l8);
if ($t43) { break 1; }
F68::run(($l7 + 16) & 0xFFFFFFFF, $l10, 8, $l8, 56, 4185886263);
$t44 = __loadI32($l7 + 16);
$l10 = $t44;
$t45 = __loadI64($l7 + 24);
$l8 = $t45;
} while (false);
__storeF64((($l10 + 496) & 0xFFFFFFFF), $l2);
__storeF64((($l10 + 488) & 0xFFFFFFFF), $l11);
__storeF64((($l10 + 480) & 0xFFFFFFFF), $l2);
__storeF64((($l10 + 472) & 0xFFFFFFFF), $l3);
__storeF64((($l10 + 464) & 0xFFFFFFFF), $l16);
__storeF64((($l10 + 456) & 0xFFFFFFFF), $l1);
__storeI328((($l10 + 448) & 0xFFFFFFFF), 2);
do {
$t46 = __ltu64(9, $l8);
if ($t46) { break 1; }
F68::run($l7, $l10, 9, $l8, 56, 4185886263);
$t47 = __loadI32($l7);
$l10 = $t47;
$t48 = __loadI64($l7 + 8);
$l8 = $t48;
} while (false);
__storeI328((($l10 + 504) & 0xFFFFFFFF), 3);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, 10);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 240) & 0xFFFFFFFF;
}
}
