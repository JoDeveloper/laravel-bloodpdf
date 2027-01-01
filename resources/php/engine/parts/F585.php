<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F585 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
$l11 = (\is_int($v64 = $l5 - $l4) ? $v64 : __sub64($l5, $l4));
$t0 = (($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t1;
$l13 = $l12 & 1;
$t2 = __ltu64(((\is_int($v64 = $l13 + $l11) ? $v64 : __add64($l13, $l11))), $l13);
if ($t2) { break 1; }
$l14 = (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4));
$l15 = $l9 + (0.02);
$l16 = __sub64($l4, ((\is_int($v64 = $l5 + $l13) ? $v64 : __add64($l5, $l13))));
$l17 = ($l10 + 152) & 0xFFFFFFFF;
$l18 = -1.0;
$l12 = $l12 & 255;
$l13 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l11 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3 = (((\is_int($v64 = $l16 + $l13) ? $v64 : __add64($l16, $l13))) === 0);
if ($t3) { break 1; }
$l8 = (\is_int($v64 = $l4 + $l13) ? $v64 : __add64($l4, $l13));
$l23 = ((int)(($l12 !== 0))) & ((int)(($l13 === 0)));
do {
$t4 = $l12;
if ($t4) { break 1; }
$l24 = $l8;
break 4;
} while (false);
$l24 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t5 = (($l8 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
$t6 = ($l23 === 0);
if ($t6) { break 3; }
__copy($__bloodpdfEngineM, $l10, $l1, 112);
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 1);
if ($t8) { break 4; }
break 5;
} while (false);
do {
$t9 = (($l21 & ((int)(($l20 > (0.0))))) !== 1);
if ($t9) { break 1; }
$l22 = $l20 + $l22;
$t10 = (((int)(($l22 > $l15))) === 0);
if ($t10) { break 1; }
$l22 = $l22 - $l9;
$l18 = (($l18 < (0.0))) ? $l22 : ((($l22 < $l18)) ? $l22 : $l18);
} while (false);
__storeF64($l0 + 8, $l18);
__storeI64($l0, $l11);
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
return;
} while (false);
F45::run(188312764, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = (($l24 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
F48::run(188312764, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l10, ($l2 + (__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 !== 1);
if ($t13) { break 2; }
} while (false);
F793::run($l10);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 144) & 0xFFFFFFFF, $l10, 112);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
if (($addr = $l10 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 === 0);
if ($t15) { continue 1; }
do {
do {
do {
do {
do {
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
if (($addr = $l10 + 236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t17;
$t18 = !(($l25 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
if (($addr = $l6 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t19;
if (($addr = $l10 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t20;
if (($addr = $l10 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l10 + 112) & 0xFFFFFFFF, $t21, $l7);
$l28 = 0;
$t22 = F587::run($l17, $l26, $l8, 0);
$l29 = $t22;
$l30 = 0.0;
do {
do {
$t23 = (($l21 & 1) === 0);
if ($t23) { break 1; }
do {
do {
do {
$t24 = F586::run($l17, $l26, $l8, 0);
$t25 = (($t24 & 255) === 7);
if ($t25) { break 1; }
$t26 = (($l19 & 255) !== 7);
if ($t26) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t27 = ($l11 !== 0);
if ($t27) { break 2; }
F45::run(188312764, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l28 = 1;
if (($addr = $l10 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t29 = F582::run($l20, $t28);
$l20 = $t29;
break 3;
} while (false);
$l22 = 0.0;
if (($addr = $l10 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t30;
$t31 = (((int)(($l20 >= (0.0)))) === 0);
if ($t31) { break 1; }
$l22 = 0.0;
$t32 = ($l20 != (0.0));
if ($t32) { break 2; }
$l22 = 0.0;
} while (false);
$l20 = 0.0;
} while (false);
do {
$t33 = $l23;
if ($t33) { break 1; }
$t34 = __loadI328U((((($l26 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
if (($addr = $l10 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t36 = F588::run($l2, $l3, $l24, $l5, $t34, $t35, $l6, $l7, $l9);
$l30 = $t36;
} while (false);
$l19 = $l29 & 255;
$t37 = F584::run($l17, $l6, $l7);
$l23 = ((int)(($l30 <= (0.0)))) & $t37;
F571::run($l10);
do {
$t38 = ($l28 === 0);
if ($t38) { break 1; }
do {
$l31 = $l27 + ($l22 + $l20);
$l30 = $l31 + $l30;
$t39 = ($l30 > $l15);
if ($t39) { break 1; }
$l22 = $l31;
break 7;
} while (false);
do {
$t40 = ($l23 === 0);
if ($t40) { break 1; }
$l22 = ($l9 - $l22) - $l20;
$t41 = (((int)(($l22 > (0.5)))) === 0);
if ($t41) { break 1; }
$t42 = (((int)(($l22 < ($l27 + (-0.5))))) === 0);
if ($t42) { break 1; }
$l22 = $l27 - $l22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = (((int)(($l22 > $l15))) === 0);
if ($t43) { break 2; }
$t44 = (($l14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t44) { break 2; }
$l22 = $l22 - $l9;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t45 = ($l11 === 0);
if ($t45) { break 4; }
break 7;
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$t46 = ($l11 === 0);
if ($t46) { break 4; }
$l22 = $l30 - $l9;
$l18 = (($l18 < (0.0))) ? $l22 : ((($l22 < $l18)) ? $l22 : $l18);
$l22 = $l27;
break 6;
} while (false);
$t47 = (($l23 & (((int)(($l9 > (0.5)))) & ((int)(($l27 > $l15))))) !== 1);
if ($t47) { break 4; }
$l22 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l11;
$l22 = $l22 - $l9;
$t48 = (((int)(($l22 > $l15))) === 0);
if ($t48) { break 2; }
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t49 = !(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t49) { continue 1; }
break;
}
} while (false);
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t50 = ($l11 !== 0);
if ($t50) { break 5; }
F45::run(188312764, 317);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(188312764, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(188312764, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(188312764, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = $l27 + ($l22 + $l20);
} while (false);
$l21 = 1;
if (($addr = $l10 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t51;
continue 1;
}
} while (false);
F45::run(188312764, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(188312764, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
