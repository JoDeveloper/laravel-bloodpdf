<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1745 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
$t0 = __loadI64($l1 + 1344);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t3;
} while (false);
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l8, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l8 = ($t6 + (__mul32($l8, 2936))) & 0xFFFFFFFF;
F148::run(($l7 + 256) & 0xFFFFFFFF, $l8, $l4);
F149::run(($l7 + 224) & 0xFFFFFFFF, $l8);
F150::run(($l7 + 192) & 0xFFFFFFFF, $l8, $l4);
F197::run($l7, ($l8 + 1320) & 0xFFFFFFFF, $l4);
do {
do {
$t7 = __loadI64($l7);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadI328U((($l8 + 2853) & 0xFFFFFFFF));
$t10 = __loadI64($l7 + 8);
$t11 = __loadF64($l7 + 264);
$l9 = $t11;
$t12 = __loadF64($l7 + 280);
$l10 = $t12;
$t13 = __loadF64($l7 + 232);
$l11 = $t13;
$t14 = __loadF64($l7 + 248);
$l12 = $t14;
$t15 = F151::run($t9, \unpack('e', \pack('q', $t10))[1], $l9, $l10, $l11, $l12);
$t16 = F945::run($l8, $t15, $l4, $l9, $l10, $l11, $l12);
$l9 = ((($t16 + $l10) + $l9) + $l12) + $l11;
break 2;
} while (false);
F153::run(($l7 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l11 = 1.0;
$t17 = __loadF64($l7 + 152);
$t18 = __loadF64($l7 + 216);
$l9 = $t18;
$t19 = __loadF64($l7 + 200);
$t20 = (($l9 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l9))[1]) & 9223372036854775807))) ? (0.0) : $l9) : (0.0);
$l9 = $t19;
$l9 = $t20 + ((($l9 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l9))[1]) & 9223372036854775807))) ? (0.0) : $l9) : (0.0));
$l10 = $t17 - $l9;
$l10 = (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0);
$t21 = __loadF64($l7 + 160);
$t22 = F55::run($l10, $t21 - $l9);
$l12 = $t22;
do {
$l9 = $l4 - $l9;
$t23 = ($l9 < (1.0));
if ($t23) { break 1; }
$l13 = \unpack('q', \pack('e', $l9))[1];
$t24 = __ltu64(9218868437227405312, ($l13 & 9223372036854775807));
if ($t24) { break 1; }
$l11 = (($l9 > (1.0))) ? $l9 : (\unpack('e', \pack('q', ($l13 & 4607182418800017408)))[1]);
} while (false);
$t25 = __loadF64($l7 + 280);
$l14 = $t25;
$t26 = __loadF64($l7 + 264);
$l15 = $t26;
$t27 = __loadF64($l7 + 248);
$l16 = $t27;
$t28 = __loadF64($l7 + 232);
$l17 = $t28;
$l9 = (($l14 + $l15) + $l16) + $l17;
$t29 = F55::run($l10, $l11);
$t30 = F54::run($l12, $t29);
$l10 = ($t30 + (0.05)) - $l9;
$t31 = F945::run($l8, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0), $l4, $l15, $l14, $l17, $l16);
$l9 = $l9 + $t31;
} while (false);
F170::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, 1, $l9);
$t32 = __loadI32($l7 + 136);
F233::run(($l7 + 16) & 0xFFFFFFFF, $t32, ($l1 + 1880) & 0xFFFFFFFF);
$t33 = __loadF64($l7 + 24);
$l4 = $t33;
$t34 = __loadF64($l7 + 64);
$l5 = $t34;
$t35 = __loadF64($l7 + 40);
$l9 = $t35;
$t36 = __loadF64($l7 + 32);
$l10 = $t36;
$t37 = __loadF64($l7 + 72);
$l11 = $t37;
$t38 = __loadF64($l7 + 16);
$l12 = $t38;
__copy($__bloodpdfEngineM, $l0, ($l7 + 48) & 0xFFFFFFFF, 104);
__storeF64($l0 + 144, $l10 + ($l11 + $l12));
__storeF64($l0 + 136, $l4 + ($l5 + $l9));
$t39 = __loadI64($l7 + 40);
__storeI64($l0 + 128, $t39);
$t40 = __loadI64($l7 + 32);
__storeI64($l0 + 120, $t40);
$t41 = __loadI64($l7 + 24);
__storeI64($l0 + 112, $t41);
$t42 = __loadI64($l7 + 16);
__storeI64($l0 + 104, $t42);
$__bloodpdfEngineG0 = ($l7 + 288) & 0xFFFFFFFF;
return;
} while (false);
F41::run(256447900, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
