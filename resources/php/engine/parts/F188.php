<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F188 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI32($l1 + 3256);
$t1 = ($t0 <= 127);
if ($t1) { break 1; }
F143::run($l0, 2, 0);
break 2;
} while (false);
do {
do {
do {
do {
$t2 = __loadI64($l1 + 1512);
$l8 = $l3;
$t3 = !__ltu64($l8, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1504);
$t5 = __loadI328U((($t4 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 27);
$l9 = $t5;
F189::run(($l7 + 32) & 0xFFFFFFFF, ($l1 + 1360) & 0xFFFFFFFF, $l3);
$t6 = __loadI64($l7 + 48);
$l10 = $t6;
__storeI64($l7 + 312, $l10);
$t7 = __loadI64($l7 + 40);
$l11 = $t7;
__storeI64($l7 + 304, $l11);
$t8 = __loadI32($l7 + 36);
__storeI32($l7 + 300, $t8);
$t9 = __loadI32($l7 + 32);
$l12 = $t9;
__storeI32($l7 + 296, $l12);
do {
$t10 = F190::run(($l7 + 296) & 0xFFFFFFFF, $l9);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
do {
$t12 = ($l10 < 1);
if ($t12) { break 1; }
F61::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
F191::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
break 6;
} while (false);
do {
$l9 = (int)(($l10 < -6917529027641081856));
$t13 = ((($l9) ? ((__shru64($l10, 56)) & 31) : $l11) !== 3);
if ($t13) { break 1; }
$t14 = F20::run(($l9) ? (($l7 + 296) & 0xFFFFFFFF) : $l12, 269543, 3);
$t15 = $t14;
if ($t15) { break 1; }
do {
$t16 = ($l10 < 1);
if ($t16) { break 1; }
F61::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
F192::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
break 6;
} while (false);
$t17 = F193::run(($l7 + 296) & 0xFFFFFFFF);
$l9 = $t17;
do {
$t18 = ($l10 < 1);
if ($t18) { break 1; }
F61::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
do {
$t19 = (($l9 & 1) === 0);
if ($t19) { break 1; }
F194::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
break 6;
} while (false);
$l9 = 0;
do {
$t20 = __loadI64($l1 + 1344);
$t21 = !__ltu64($l8, $t20);
if ($t21) { break 1; }
$t22 = __loadI32($l1 + 1336);
$t23 = __loadI32((($t22 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t23;
} while (false);
$t24 = __loadI64($l1 + 264);
$t25 = !__ltu64($l9, $t24);
if ($t25) { break 2; }
do {
$t26 = __loadI32($l1 + 256);
$l9 = ($t26 + (__mul32($l9, 2936))) & 0xFFFFFFFF;
$t27 = __loadI328U($l9 + 2851);
$t28 = ($t27 !== 9);
if ($t28) { break 1; }
F195::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
break 6;
} while (false);
F148::run(($l7 + 264) & 0xFFFFFFFF, $l9, $l4);
F149::run(($l7 + 232) & 0xFFFFFFFF, $l9);
F150::run(($l7 + 200) & 0xFFFFFFFF, $l9, $l4);
$t29 = __loadF64($l7 + 272);
$l13 = $t29;
$t30 = __loadF64($l7 + 288);
$l14 = $t30;
$t31 = __loadF64($l7 + 240);
$l15 = $t31;
$t32 = __loadF64($l7 + 256);
$l16 = $t32;
$t33 = __loadF64($l7 + 208);
$l17 = $t33;
$t34 = __loadF64($l7 + 224);
$l18 = $t34;
F196::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l9, ($l9 + 1320) & 0xFFFFFFFF, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l19 = $l15 + ($l16 + ($l14 + $l13));
do {
$t35 = __loadI64($l7 + 16);
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
$t37 = __loadI64($l7 + 24);
$l20 = \unpack('e', \pack('q', $t37))[1];
break 5;
} while (false);
$t38 = __loadF64($l9 + 2752);
$t39 = (((int)(($t38 > (0.001)))) === 0);
if ($t39) { break 3; }
F197::run($l7, ($l9 + 1344) & 0xFFFFFFFF, $l5);
$t40 = __loadI64($l7);
$t41 = ($t40 !== 1);
if ($t41) { break 3; }
$t42 = __loadI64($l7 + 8);
$t43 = F198::run($l9, \unpack('e', \pack('q', $t42))[1], ($l7 + 264) & 0xFFFFFFFF, ($l7 + 232) & 0xFFFFFFFF);
$l20 = $t43;
break 4;
} while (false);
F41::run(724132716, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(724132716, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F153::run(($l7 + 160) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l20 = 0.0;
$t44 = __loadF64($l7 + 160);
$l21 = ((($l18 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l18))[1]) & 9223372036854775807))) ? (0.0) : $l18) : (0.0)) + ((($l17 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17) : (0.0));
$l22 = $t44 - $l21;
$l22 = (($l22 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l22))[1]) & 9223372036854775807))) ? (0.0) : $l22) : (0.0);
$t45 = __loadF64($l7 + 168);
$t46 = F55::run($l22, $t45 - $l21);
$l23 = $t46;
$l21 = $l4 - $l21;
$t47 = F55::run($l22, (($l21 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807))) ? (0.0) : $l21) : (0.0));
$t48 = F54::run($t47, $l23);
$l21 = $t48 - $l19;
$t49 = ($l21 < (0.0));
if ($t49) { break 1; }
$t50 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l21))[1]) & 9223372036854775807));
if ($t50) { break 1; }
$l20 = (($l21 > (0.0))) ? $l21 : (0.0);
} while (false);
$t51 = F199::run($l1, $l2, $l3, $l9, $l20, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l4 = $l19 + $t51;
do {
$t52 = __loadI328U($l9 + 2851);
$l9 = $t52;
$t53 = ($l9 !== 5);
if ($t53) { break 1; }
F200::run($l0, $l1, $l2, $l3, ($l4 + $l18) + $l17, $l5, $l6, 1, $l4, 0, 0.0);
break 2;
} while (false);
$l17 = ($l4 + $l18) + $l17;
do {
$t54 = ($l9 !== 7);
if ($t54) { break 1; }
F201::run($l0, $l1, $l2, $l3, $l17, $l5, $l6, 1, $l4, 0, 0.0);
break 2;
} while (false);
F202::run(($l7 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l17, $l5, $l6, 1, $l4);
__storeI328($l7 + 158, 2);
__copy($__bloodpdfEngineM, $l0, ($l7 + 56) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 320) & 0xFFFFFFFF;
}
}
