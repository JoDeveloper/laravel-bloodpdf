<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1532 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 3536) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 216, 0);
__storeI64($l13 + 208, 0);
__storeI64($l13 + 200, 0);
__storeI64($l13 + 192, 0);
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t2 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l13 + 408) & 0xFFFFFFFF, $l14, 3128);
F135::run(($l13 + 408) & 0xFFFFFFFF);
F142::run(($l13 + 376) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF, $l6);
F143::run(($l13 + 344) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF);
F507::run(($l13 + 312) & 0xFFFFFFFF, ($l13 + 408) & 0xFFFFFFFF, $l6);
if (($addr = $l13 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t3;
if (($addr = $l13 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t4;
if (($addr = $l13 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t5;
if (($addr = $l13 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t6;
if (($addr = $l13 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t7;
if (($addr = $l13 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t8;
if (($addr = $l13 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t9;
if (($addr = $l13 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t10;
$l23 = (($l19 + $l20) + $l21) + $l22;
do {
$t11 = (($l9 & 255) === 0);
if ($t11) { break 1; }
$l6 = 0.0;
$l10 = $l10 - $l23;
$t12 = (((int)(($l10 >= (0.0)))) === 0);
if ($t12) { break 4; }
$l6 = $l10;
$t13 = ($l10 != (0.0));
if ($t13) { break 4; }
break 3;
} while (false);
F508::run(($l13 + 24) & 0xFFFFFFFF, ($l13 + 1856) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
if (($addr = $l13 + 3445) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = F509::run($t16, \unpack('e', \pack('q', $t17))[1], $l20, $l19, $l22, $l21);
$t19 = F510::run(($l13 + 408) & 0xFFFFFFFF, $t18, $l6, $l20, $l19, $l22, $l21);
$l6 = $t19;
break 4;
} while (false);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t20;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = (((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t21) === 0);
if ($t22) { break 2; }
F1541::run(($l13 + 272) & 0xFFFFFFFF, $l2, $l5, ($l13 + 408) & 0xFFFFFFFF);
$l10 = 0.0;
do {
$l25 = $l6 - $l23;
$t23 = (((int)(($l25 >= (0.0)))) === 0);
if ($t23) { break 1; }
$l10 = $l25;
$t24 = ($l25 != (0.0));
if ($t24) { break 1; }
$l10 = 0.0;
} while (false);
do {
if (($addr = $l13 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t25;
$t26 = ($l10 < $l25);
if ($t26) { break 1; }
$t27 = ($l25 != $l25);
if ($t27) { break 1; }
do {
$t28 = ($l10 == $l25);
if ($t28) { break 1; }
$l10 = $l25;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$t29 = F510::run(($l13 + 408) & 0xFFFFFFFF, $l10, $l6, $l20, $l19, $l22, $l21);
$l6 = $t29;
break 3;
} while (false);
F48::run(1354896484, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0.0;
} while (false);
__storeI64($l13 + 264, 0);
__storeI64($l13 + 256, 0);
__storeI64($l13 + 248, 0);
do {
do {
do {
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t30;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = (((int)((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $t31) === 0))) === 0);
if ($t32) { break 1; }
$l21 = 0.0;
break 2;
} while (false);
__storeI64($l13 + 240, 0);
__storeI64($l13 + 232, 0);
__storeI64($l13 + 224, 0);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t34 = !(($l4 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN));
if ($t34) { break 2; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t36 = __loadI32((((($t35 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1212::run(($l13 + 224) & 0xFFFFFFFF, $l2, $l5, $l14, $l3, $t36, $l8);
if (($addr = $l13 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 56, $t37);
if (($addr = $l13 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 48, $t38);
if (($addr = $l13 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 40, $t39);
$l10 = $l17 + $l16;
$l21 = $l21 + $l19;
$l19 = 1.0;
do {
$t40 = ($l6 < (1.0));
if ($t40) { break 1; }
$t41 = ($l6 != $l6);
if ($t41) { break 1; }
$l19 = $l6;
$t42 = ($l6 != (1.0));
if ($t42) { break 1; }
$l19 = 1.0;
} while (false);
F1187::run(($l13 + 192) & 0xFFFFFFFF, $l1, $l2, ($l13 + 40) & 0xFFFFFFFF, $l21, $l10, $l19, $l3);
if (($addr = $l13 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 264, $t43);
if (($addr = $l13 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 256, $t44);
if (($addr = $l13 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 248, $t45);
if (($addr = $l13 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t46;
F153::run(0, 0, 0);
} while (false);
$l19 = (($l16 + $l15) + $l17) + $l18;
do {
do {
$t47 = (($l11 & 255) === 0);
if ($t47) { break 1; }
$l16 = 0.0;
F865::run(($l13 + 408) & 0xFFFFFFFF);
$l17 = $l12 - $l19;
$t48 = (((int)(($l17 >= (0.0)))) === 0);
if ($t48) { break 2; }
$l16 = $l17;
$t49 = ($l17 != (0.0));
if ($t49) { break 2; }
$l16 = 0.0;
break 2;
} while (false);
F508::run(($l13 + 8) & 0xFFFFFFFF, ($l13 + 1880) & 0xFFFFFFFF, $l7);
do {
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 !== 1);
if ($t51) { break 1; }
if (($addr = $l13 + 3445) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = F1188::run($t52, \unpack('e', \pack('q', $t53))[1], $l16, $l15, $l17, $l18);
$t55 = F1113::run(($l13 + 408) & 0xFFFFFFFF, $t54, $l7, $l16, $l15, $l17, $l18);
$l16 = $t55;
F865::run(($l13 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t56 = (((int)(($l6 > (0.0)))) === 0);
if ($t56) { break 1; }
if (($addr = $l13 + 3336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 > (0.001));
if ($t58) { break 2; }
} while (false);
$t59 = F1113::run(($l13 + 408) & 0xFFFFFFFF, $l21, $l7, $l16, $l15, $l17, $l18);
$l16 = $t59;
F865::run(($l13 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
$t60 = F1542::run(($l13 + 408) & 0xFFFFFFFF, $l6, ($l13 + 376) & 0xFFFFFFFF, ($l13 + 344) & 0xFFFFFFFF);
$t61 = F1113::run(($l13 + 408) & 0xFFFFFFFF, $t60, $l7, $l16, $l15, $l17, $l18);
$l16 = $t61;
F865::run(($l13 + 408) & 0xFFFFFFFF);
} while (false);
if (($addr = $l13 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 152, $t62);
if (($addr = $l13 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 144, $t63);
if (($addr = $l13 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 136, $t64);
if (($addr = $l13 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 128, $t65);
if (($addr = $l13 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 160, $t66);
if (($addr = $l13 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 168, $t67);
if (($addr = $l13 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 176, $t68);
if (($addr = $l13 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 184, $t69);
if (($addr = $l13 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 96, $t70);
if (($addr = $l13 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 104, $t71);
if (($addr = $l13 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 112, $t72);
if (($addr = $l13 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 120, $t73);
$t74 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l13 + 96) & 0xFFFFFFFF);
$l5 = $t74;
__storeI64($l13 + 72, 0);
__storeI64($l13 + 64, 0);
__storeF64($l13 + 88, $l19 + $l16);
__storeF64($l13 + 80, $l23 + $l6);
F145::run($l0, 0, ($l13 + 64) & 0xFFFFFFFF, $l3, $l5, 0, 0, ($l13 + 248) & 0xFFFFFFFF);
F961::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l13 + 3536) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1354896484, 116);
throw new \RuntimeException('wasm trap: unreachable');
}
}
