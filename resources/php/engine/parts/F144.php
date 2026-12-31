<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F144 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
F145::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l3);
$t1 = __loadI64($l5 + 32);
$l6 = $t1;
break 2;
} while (false);
F146::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l3);
$t2 = __loadI64($l5 + 48);
$l6 = $t2;
} while (false);
$l4 = 0;
do {
$t3 = (($l6 & 255) !== 1);
if ($t3) { break 1; }
do {
$l6 = __shru64($l6, 32);
$t4 = __loadI64($l1 + 264);
$t5 = __ltu64($l6, $t4);
if ($t5) { break 1; }
F41::run(1871516466, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = __loadI32($l1 + 256);
$l7 = ($t6 + (__mul32((($l6 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t7 = __loadI328U($l7 + 2900);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadI328U($l7 + 2851);
$t10 = ($t9 === 20);
if ($t10) { break 1; }
$t11 = __loadI328U($l7 + 2852);
$t12 = (($t11 & 6) === 2);
if ($t12) { break 1; }
$t13 = __loadI32($l7 + 2040);
$t14 = __loadI64($l7 + 2048);
$l6 = $t14;
F147::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l7, (($l6 === 0)) ? 437376 : $t13, $l6, $l3);
$t15 = __loadI64($l5 + 24);
$l6 = $t15;
__storeI64($l5 + 80, $l6);
$t16 = __loadI64($l5 + 16);
__storeI64($l5 + 72, $t16);
$t17 = __loadI64($l5 + 8);
__storeI64($l5 + 64, $t17);
F148::run(($l5 + 160) & 0xFFFFFFFF, $l7, 0.0);
F149::run(($l5 + 128) & 0xFFFFFFFF, $l7);
F150::run(($l5 + 88) & 0xFFFFFFFF, $l7, 0.0);
$t18 = __loadF64($l5 + 184);
$l8 = $t18;
$t19 = __loadF64($l5 + 168);
$l9 = $t19;
$t20 = __loadF64($l5 + 152);
$l10 = $t20;
$t21 = __loadF64($l5 + 136);
$l11 = $t21;
$t22 = __loadF64($l5 + 112);
$l12 = $t22;
$t23 = __loadF64($l5 + 96);
$t24 = ((($l8 + $l9) + $l10) + $l11) + ((($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0));
$l12 = $t23;
$l12 = $t24 + ((($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0));
do {
do {
$t25 = __loadI328U($l7 + 1336);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
$t27 = __loadI328U((($l7 + 2853) & 0xFFFFFFFF));
$t28 = __loadF64($l7 + 1320);
$t29 = F151::run($t27, $t28, $l9, $l8, $l11, $l10);
$l12 = $l12 + $t29;
$l8 = $l12;
break 2;
} while (false);
F152::run(($l5 + 88) & 0xFFFFFFFF, $l2, ($l5 + 64) & 0xFFFFFFFF, $l7);
$t30 = __loadF64($l5 + 96);
$l8 = $l12 + $t30;
$t31 = __loadF64($l5 + 88);
$l12 = $l12 + $t31;
} while (false);
__storeI64($l0 + 24, 0);
__storeF64($l0 + 16, $l8);
__storeF64($l0 + 8, $l12);
__storeI64($l0 + 32, 0);
__storeI328($l0 + 40, 0);
$l4 = 1;
$t32 = ($l6 < 1);
if ($t32) { break 1; }
F61::run(($l5 + 64) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
