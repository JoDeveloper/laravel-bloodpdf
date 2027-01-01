<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F490 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l1 + 1472) & 0xFFFFFFFF;
F482::run(($l6 + 24) & 0xFFFFFFFF, $l7, $l3);
$l8 = 0.0;
$l9 = 0;
do {
do {
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
$t1 = (($l10 & 255) !== 1);
if ($t1) { break 1; }
$l10 = (($l10 >> 32) & 4294967295);
$l11 = ($l10 & 0xFFFFFFFF);
$t2 = F483::run($l7, $l11, 1248024);
$t3 = (($t2 & 1) === 0);
if ($t3) { break 1; }
$l7 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI32((($t6 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t7;
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l7 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t10 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t11;
F507::run(($l6 + 320) & 0xFFFFFFFF, $l11, $l4);
F142::run(($l6 + 288) & 0xFFFFFFFF, $l11, $l4);
F143::run(($l6 + 256) & 0xFFFFFFFF, $l11);
F508::run(($l6 + 8) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l4);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
if (($addr = $l6 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t13;
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t14;
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
$l15 = (($l12 + $l8) + $l13) + $l14;
do {
do {
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
$t18 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = F509::run($t18, \unpack('e', \pack('q', $t19))[1], $l8, $l12, $l14, $l13);
$l16 = $t20;
$t21 = __loadI328U((($l11 + 1632) & 0xFFFFFFFF));
$l17 = $t21;
$t22 = __loadI328U((($l11 + 1680) & 0xFFFFFFFF));
$l18 = $t22;
break 2;
} while (false);
$l16 = 0.0;
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t24 = __loadI328U((($l11 + 1680) & 0xFFFFFFFF));
$l18 = $t24;
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI328U((($l11 + 1632) & 0xFFFFFFFF));
$l17 = $t26;
$l19 = (($l4 - (($l18) ? $t23 : (0.0))) - (($l17) ? $t25 : (0.0))) - $l15;
$t27 = (((int)(($l19 >= (0.0)))) === 0);
if ($t27) { break 1; }
$l16 = 0.0;
$t28 = ($l19 == (0.0));
if ($t28) { break 1; }
$l16 = $l19;
} while (false);
$t29 = F510::run($l11, $l16, $l4, $l8, $l12, $l14, $l13);
$l16 = $t29;
F511::run((int)((($l18 & 255) === 0)), (int)((($l17 & 255) === 0)), $l4, $l15 + $l16, ($l6 + 320) & 0xFFFFFFFF);
if (($addr = $l6 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t30 + $l14) + $l8;
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t31 + $l13) + $l12;
if (($addr = $l6 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t32 + $t33) + $t34;
break 3;
} while (false);
F48::run(1884259865, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$l13 = 0.0;
$l12 = 0.0;
$l16 = $l4;
} while (false);
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = !(($l3 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t38 = __loadI32((($t37 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t38;
} while (false);
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = !(($l9 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN));
if ($t40) { break 1; }
do {
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t42 = __loadI328U((((($t41 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t43 = (($t42 & 30) !== 4);
if ($t43) { break 1; }
__storeI64($l6 + 144, 0);
__storeI64($l6 + 136, 0);
F512::run(($l6 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l16, $l5, 1244976, 0, 0.0, ($l6 + 136) & 0xFFFFFFFF);
break 2;
} while (false);
F513::run(($l6 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l16, $l5, 1244976, 0, 0.0);
} while (false);
do {
do {
$t44 = ($l12 != (0.0));
if ($t44) { break 1; }
$t45 = ($l13 != (0.0));
if ($t45) { break 1; }
$t46 = (($l7 | ((int)(($l8 != (0.0))))) === 0);
if ($t46) { break 2; }
} while (false);
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t48;
$t49 = !(($l3 ^ \PHP_INT_MIN) < ($t47 ^ \PHP_INT_MIN));
if ($t49) { break 3; }
$l9 = ($l6 + 72) & 0xFFFFFFFF;
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t50 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t51);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t52);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t53);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 24, $t54);
$l9 = ($l6 + 104) & 0xFFFFFFFF;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t55);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t56);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t57);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 24, $t58);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t59;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t60;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t61;
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t62;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 56, $t63);
__storeF64($l6 + 48, $l8 + $l4);
__storeF64($l6 + 40, $l12 + $l14);
__storeF64($l6 + 64, $l13 + (($l7) ? (($l16 - $l4) - $l15) : $l5));
$t64 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
__storeI32($l6 + 240, $t64);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l6 + 152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 352) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1884259865, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1884259865, 217);
throw new \RuntimeException('wasm trap: unreachable');
}
}
