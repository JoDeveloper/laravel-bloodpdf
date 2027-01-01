<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1214 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t2 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l7 + 256) & 0xFFFFFFFF, $l8, $l4);
F143::run(($l7 + 224) & 0xFFFFFFFF, $l8);
F507::run(($l7 + 192) & 0xFFFFFFFF, $l8, $l4);
F508::run(($l7 + 24) & 0xFFFFFFFF, ($l8 + 1448) & 0xFFFFFFFF, $l4);
do {
do {
do {
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI328U((($l8 + 3037) & 0xFFFFFFFF));
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
$t11 = F509::run($t5, \unpack('e', \pack('q', $t6))[1], $l9, $l10, $l11, $l12);
$l13 = $t11;
break 2;
} while (false);
$l13 = 0.0;
$t12 = (($l6 & 1) === 0);
if ($t12) { break 2; }
$l13 = 0.0;
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t14;
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t15;
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ((((($l4 - $l10) - $l9) - $l12) - $l11) - $t17) - $t18;
$t19 = (((int)(($l14 >= (0.0)))) === 0);
if ($t19) { break 1; }
$l13 = 0.0;
$t20 = ($l14 == (0.0));
if ($t20) { break 1; }
$l13 = $l14;
} while (false);
$t21 = F510::run($l8, $l13, $l4, $l9, $l10, $l11, $l12);
$l13 = $t21;
} while (false);
F508::run(($l7 + 8) & 0xFFFFFFFF, ($l8 + 1472) & 0xFFFFFFFF, $l5);
do {
do {
do {
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
$t24 = __loadI328U((($l8 + 3037) & 0xFFFFFFFF));
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t26;
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t27;
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t28;
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t29;
$t30 = F1188::run($t24, \unpack('e', \pack('q', $t25))[1], $l4, $l9, $l10, $l11);
$l12 = $t30;
break 2;
} while (false);
$l12 = 0.0;
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t31;
do {
do {
$t32 = (((int)(($l13 > (0.0)))) === 0);
if ($t32) { break 1; }
if (($addr = $l8 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t34 = ($t33 > (0.001));
if ($t34) { break 2; }
} while (false);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t35;
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t36;
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t37;
break 3;
} while (false);
$t38 = F1542::run($l8, $l13, ($l7 + 256) & 0xFFFFFFFF, ($l7 + 224) & 0xFFFFFFFF);
$l12 = $t38;
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t39;
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t40;
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t41;
} while (false);
$t42 = F1113::run($l8, $l12, $l5, $l4, $l9, $l10, $l11);
$l12 = $t42;
} while (false);
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 128, $t43);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t44);
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 144, $t45);
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 152, $t46);
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 160, $t47);
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 168, $t48);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 176, $t49);
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 184, $t50);
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t51;
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t52;
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t53;
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t54;
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 120, $t55);
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 112, $t56);
if (($addr = $l7 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 104, $t57);
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 96, $t58);
$t59 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l7 + 96) & 0xFFFFFFFF);
$l8 = $t59;
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 0);
__storeF64($l7 + 88, ((($l12 + $l4) + $l9) + $l10) + $l11);
__storeF64($l7 + 80, $l5 + ($l14 + ($l15 + ($l13 + $l16))));
__storeI64($l7 + 40, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 56, 0);
F145::run($l0, ($l6 & 1) ? 0 : 2, ($l7 + 64) & 0xFFFFFFFF, $l3, $l8, 0, 0, ($l7 + 40) & 0xFFFFFFFF);
F961::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l7 + 288) & 0xFFFFFFFF;
return;
} while (false);
F48::run(939933614, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
