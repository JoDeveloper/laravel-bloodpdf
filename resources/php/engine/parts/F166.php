<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F166 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 6032) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l4, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l6 + 3048) & 0xFFFFFFFF, ($t2 + (__mul32($l4, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l6 + 3048) & 0xFFFFFFFF);
$t3 = __loadI328U($l6 + 5899);
$l7 = $t3;
$t4 = __loadI328U($l6 + 4384);
$l8 = $t4;
do {
$t5 = __loadI64($l6 + 5536);
$t6 = ($t5 < 1);
if ($t6) { break 1; }
F61::run(($l6 + 5520) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 5524, 0);
__storeI32($l6 + 5520, 309776);
__storeI64($l6 + 5532, 0);
$t7 = __loadI328U($l6 + 5899);
$l9 = $t7;
__storeI32($l6 + 5540, 0);
__storeI328($l6 + 5899, (($l9 === 2)) ? 0 : $l9);
__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, ($l6 + 3048) & 0xFFFFFFFF, 2936);
$t8 = F168::run($l1, ($l6 + 8) & 0xFFFFFFFF);
$l10 = $t8;
$t9 = __loadI64($l1 + 1344);
$l11 = $t9;
$l12 = $l3;
$t10 = !__ltu64($l12, $l11);
if ($t10) { break 2; }
$t11 = __loadI32($l1 + 1336);
$l9 = $t11;
do {
$t12 = __loadI64($l1 + 1352);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l6 + 6008, 0);
__storeI64($l6 + 6024, 0);
__storeI64($l6 + 6016, $l11);
__storeI32($l6 + 6008, $l9);
F169::run(($l6 + 6008) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$t14 = __loadI32($l6 + 6008);
$l9 = $t14;
__storeI32($l1 + 1336, $l9);
$t15 = __loadI64($l6 + 6016);
__storeI64($l1 + 1344, $t15);
$t16 = __loadI64($l6 + 6024);
__storeI64($l1 + 1352, $t16);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$t17 = __loadI328U($l1 + 3295);
$l10 = $t17;
__storeI328($l1 + 3295, 1);
$l13 = 1.0;
$l14 = 1.0;
do {
$t18 = __loadF64($l1 + 2792);
$l15 = $t18;
$t19 = ($l15 < (1.0));
if ($t19) { break 1; }
$l14 = 1.0;
$l11 = \unpack('q', \pack('e', $l15))[1];
$t20 = __ltu64(9218868437227405312, ($l11 & 9223372036854775807));
if ($t20) { break 1; }
$l14 = (($l15 > (1.0))) ? $l15 : (\unpack('e', \pack('q', ($l11 & 4607182418800017408)))[1]);
} while (false);
$l9 = 2096143 >> ($l7 & 31);
$l7 = (int)(($l8 === 0));
do {
$t21 = __loadF64($l1 + 2800);
$l15 = $t21;
$t22 = ($l15 < (1.0));
if ($t22) { break 1; }
$l11 = \unpack('q', \pack('e', $l15))[1];
$t23 = __ltu64(9218868437227405312, ($l11 & 9223372036854775807));
if ($t23) { break 1; }
$l13 = (($l15 > (1.0))) ? $l15 : (\unpack('e', \pack('q', ($l11 & 4607182418800017408)))[1]);
} while (false);
$l9 = $l7 & $l9;
F170::run(($l6 + 2944) & 0xFFFFFFFF, $l1, $l2, $l3, $l14, $l13, $l5, 0, 0.0);
$t24 = __loadF64($l6 + 2952);
$l14 = $t24;
do {
do {
$t25 = __loadF64($l6 + 2944);
$l15 = $t25;
$t26 = ((\abs($l15)) > (0.001));
if ($t26) { break 1; }
$t27 = (((int)(((\abs($l14)) > (0.001)))) === 0);
if ($t27) { break 2; }
} while (false);
F171::run($l1, ($l6 + 2944) & 0xFFFFFFFF, -$l15, -$l14);
} while (false);
do {
$t28 = ($l9 === 0);
if ($t28) { break 1; }
$l5 = ($l1 + 1880) & 0xFFFFFFFF;
$l2 = ($l1 + 1632) & 0xFFFFFFFF;
$t29 = __loadI32($l1 + 2808);
$t30 = __loadI64($l1 + 2816);
$l11 = $t30;
$t31 = F172::run(($l6 + 2944) & 0xFFFFFFFF, $l5, $l2, (($l11 === 0)) ? 437376 : $t29, $l11, 0);
$l14 = $t31;
$t32 = (((int)(($l14 > (0.0)))) === 0);
if ($t32) { break 1; }
$t33 = __loadI64($l1 + 2016);
$t34 = __loadI32($l6 + 3032);
$l9 = $t34;
$t35 = !__ltu64($l9, $t33);
if ($t35) { break 4; }
$t36 = __loadI32($l1 + 2008);
$l9 = ($t36 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t37 = __loadF64($l9 + 72);
$t38 = __loadF64($l9 + 40);
$t39 = __loadF64($l9 + 56);
$l15 = $t39;
$t40 = __loadF64($l9 + 88);
$l13 = $t40;
$l14 = $t37 + (($t38 + ($l14 + $l15)) + $l13);
$t41 = __loadF64($l6 + 2960);
$t42 = (((int)(($l14 < $t41))) === 0);
if ($t42) { break 1; }
$t43 = __loadF64($l6 + 2944);
$l16 = $t43;
do {
$t44 = __loadI32($l1 + 2808);
$t45 = __loadI64($l1 + 2816);
$l11 = $t45;
$t46 = F173::run(($l6 + 2944) & 0xFFFFFFFF, $l5, $l2, (($l11 === 0)) ? 437376 : $t44, $l11, 0);
$l17 = $t46;
$t47 = (((int)(($l17 < (1000000000000000.0)))) === 0);
if ($t47) { break 1; }
$l15 = $l15 + ($l13 + $l16);
$t48 = (((int)(($l17 > ($l15 + (0.01))))) === 0);
if ($t48) { break 1; }
F174::run($l1, ($l6 + 2944) & 0xFFFFFFFF, $l15 - $l17);
} while (false);
__storeF64($l6 + 2960, $l14);
} while (false);
$t49 = __loadI64($l1 + 1344);
$l11 = $t49;
$t50 = !__ltu64($l12, $l11);
if ($t50) { break 4; }
$t51 = __loadI32($l1 + 1336);
$l9 = $t51;
do {
$t52 = __loadI64($l1 + 1352);
$t53 = ($t52 !== 0);
if ($t53) { break 1; }
__storeI64($l6 + 5984, 0);
__storeI64($l6 + 6000, 0);
__storeI64($l6 + 5992, $l11);
__storeI32($l6 + 5984, $l9);
F169::run(($l6 + 5984) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$t54 = __loadI32($l6 + 5984);
$l9 = $t54;
__storeI32($l1 + 1336, $l9);
$t55 = __loadI64($l6 + 5992);
__storeI64($l1 + 1344, $t55);
$t56 = __loadI64($l6 + 6000);
__storeI64($l1 + 1352, $t56);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
__storeI328($l1 + 3295, $l10);
__copy($__bloodpdfEngineM, $l0, ($l6 + 2944) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 6032) & 0xFFFFFFFF;
return;
} while (false);
F41::run(581547517, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(581547517, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(581547517, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(581547517, 231);
throw new \RuntimeException('wasm trap: unreachable');
}
}
