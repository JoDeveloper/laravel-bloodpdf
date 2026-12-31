<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1650 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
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
F68::run(($l5 + 80) & 0xFFFFFFFF, 0, 0, 0, 56, 3939273729);
$t2 = __loadI64($l5 + 88);
$l6 = $t2;
$t3 = __loadI64($l5 + 80);
$l7 = $t3;
$l8 = ($l7 & 0xFFFFFFFF);
__storeF64($l8 + 16, $l2);
$l9 = $l1 + $l3;
__storeF64($l8 + 8, $l9);
__storeI328($l8, 0);
$l10 = $l2 + $l4;
$l11 = $l3 * (0.5522847498307936);
$l12 = $l1 + $l11;
$l13 = $l4 * (0.5522847498307936);
$l14 = $l2 + $l13;
do {
$t4 = __ltu64(1, $l6);
if ($t4) { break 1; }
F68::run(($l5 + 64) & 0xFFFFFFFF, $l7 & 4294967295, 1, $l6, 56, 3939273729);
$t5 = __loadI32($l5 + 64);
$l8 = $t5;
$t6 = __loadI64($l5 + 72);
$l6 = $t6;
} while (false);
__storeF64((($l8 + 104) & 0xFFFFFFFF), $l10);
__storeF64((($l8 + 96) & 0xFFFFFFFF), $l1);
__storeF64((($l8 + 88) & 0xFFFFFFFF), $l10);
__storeF64((($l8 + 80) & 0xFFFFFFFF), $l12);
__storeF64((($l8 + 72) & 0xFFFFFFFF), $l14);
__storeF64((($l8 + 64) & 0xFFFFFFFF), $l9);
__storeI328((($l8 + 56) & 0xFFFFFFFF), 2);
$l3 = $l1 - $l3;
$l11 = $l1 - $l11;
do {
$t7 = __ltu64(2, $l6);
if ($t7) { break 1; }
F68::run(($l5 + 48) & 0xFFFFFFFF, $l8, 2, $l6, 56, 3939273729);
$t8 = __loadI32($l5 + 48);
$l8 = $t8;
$t9 = __loadI64($l5 + 56);
$l6 = $t9;
} while (false);
__storeF64((($l8 + 160) & 0xFFFFFFFF), $l2);
__storeF64((($l8 + 152) & 0xFFFFFFFF), $l3);
__storeF64((($l8 + 144) & 0xFFFFFFFF), $l14);
__storeF64((($l8 + 136) & 0xFFFFFFFF), $l3);
__storeF64((($l8 + 128) & 0xFFFFFFFF), $l10);
__storeF64((($l8 + 120) & 0xFFFFFFFF), $l11);
__storeI328((($l8 + 112) & 0xFFFFFFFF), 2);
$l4 = $l2 - $l4;
$l10 = $l2 - $l13;
do {
$t10 = __ltu64(3, $l6);
if ($t10) { break 1; }
F68::run(($l5 + 32) & 0xFFFFFFFF, $l8, 3, $l6, 56, 3939273729);
$t11 = __loadI32($l5 + 32);
$l8 = $t11;
$t12 = __loadI64($l5 + 40);
$l6 = $t12;
} while (false);
__storeF64((($l8 + 216) & 0xFFFFFFFF), $l4);
__storeF64((($l8 + 208) & 0xFFFFFFFF), $l1);
__storeF64((($l8 + 200) & 0xFFFFFFFF), $l4);
__storeF64((($l8 + 192) & 0xFFFFFFFF), $l11);
__storeF64((($l8 + 184) & 0xFFFFFFFF), $l10);
__storeF64((($l8 + 176) & 0xFFFFFFFF), $l3);
__storeI328((($l8 + 168) & 0xFFFFFFFF), 2);
do {
$t13 = __ltu64(4, $l6);
if ($t13) { break 1; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l8, 4, $l6, 56, 3939273729);
$t14 = __loadI32($l5 + 16);
$l8 = $t14;
$t15 = __loadI64($l5 + 24);
$l6 = $t15;
} while (false);
__storeF64((($l8 + 272) & 0xFFFFFFFF), $l2);
__storeF64((($l8 + 264) & 0xFFFFFFFF), $l9);
__storeF64((($l8 + 256) & 0xFFFFFFFF), $l10);
__storeF64((($l8 + 248) & 0xFFFFFFFF), $l9);
__storeF64((($l8 + 240) & 0xFFFFFFFF), $l4);
__storeF64((($l8 + 232) & 0xFFFFFFFF), $l12);
__storeI328((($l8 + 224) & 0xFFFFFFFF), 2);
do {
$t16 = __ltu64(5, $l6);
if ($t16) { break 1; }
F68::run($l5, $l8, 5, $l6, 56, 3939273729);
$t17 = __loadI32($l5);
$l8 = $t17;
$t18 = __loadI64($l5 + 8);
$l6 = $t18;
} while (false);
__storeI328((($l8 + 280) & 0xFFFFFFFF), 3);
__storeI64($l0 + 16, $l6);
__storeI64($l0 + 8, 6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 96) & 0xFFFFFFFF;
}
}
