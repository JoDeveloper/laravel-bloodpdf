<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F677 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l5 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
__storeI64($l0 + 32, 0);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
__storeI64($l0 + 40, 0);
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
__storeI64($l0 + 48, 0);
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
$t3 = ($l7 === 0);
if ($t3) { break 1; }
F78::run($l5, 0, 0, 0, 104, $l7, 0, 3972957859);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t4;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t5;
$l9 = $l7;
} while (false);
$l12 = ($l0 + 32) & 0xFFFFFFFF;
__storeI64($l5 + 456, $l11);
__storeI64($l5 + 448, 0);
__storeI32($l5 + 444, 0);
__storeI32($l5 + 440, $l10);
$l13 = ($l4 + 1) & 0xFFFFFFFF;
$l14 = $l1 + (-0.05);
$l15 = $l1 + (0.5);
$l16 = (int)(($l4 > 15));
$l17 = (int)(($l4 < 16));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t6 = ($l7 === $l9);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 232) & 0xFFFFFFFF, ($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t7 = ($l8 !== 0);
if ($t7) { break 1; }
F329::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 336) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
if (($addr = $l5 + 420) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t9;
$t10 = !(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
$t12 = __loadI328U((((($l10 + ((($l0 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$l0 = $t12;
do {
do {
if (($addr = $l5 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t13;
$t14 = (((int)(($l18 >= (0.0)))) === 0);
if ($t14) { break 1; }
$t15 = ($l18 != (0.0));
if ($t15) { break 2; }
} while (false);
$l18 = 0.0;
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t16 = (($l0 & 6) === 2);
if ($t16) { break 3; }
if (($addr = $l5 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t17;
$t18 = F609::run(($l5 + 232) & 0xFFFFFFFF, $l2, 0);
$t19 = ($t18 <= $l15);
if ($t19) { break 3; }
do {
$t20 = (((int)(($l19 >= $l14))) === 0);
if ($t20) { break 1; }
F406::run($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 6;
} while (false);
$l18 = $l18 + $l19;
$t21 = $l16;
if ($t21) { break 4; }
$t22 = (((int)(($l18 <= $l15))) === 0);
if ($t22) { break 4; }
$t23 = F608::run(($l5 + 232) & 0xFFFFFFFF, $l2);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 4; }
__copy($__bloodpdfEngineM, ($l5 + 128) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
F677::run(($l5 + 128) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
F406::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 128) & 0xFFFFFFFF);
continue 5;
} while (false);
$t25 = __loadI64(0 + 1298456);
$l7 = $t25;
$l11 = $l7 & 4294967295;
__storeI64(0 + 1298456, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1)))) | ($l7 & -4294967296));
F153::run($l6, ($l6) ? ((($l8 === 0)) ? $l9 : 0) : $l9, $l8);
__storeI6432(0 + 1298456, $l7);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t26, $t27, $t28);
if (($addr = $l5 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t29);
if (($addr = $l5 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t30);
if (($addr = $l5 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t31);
$__bloodpdfEngineG0 = ($l5 + 464) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1986478929, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F406::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
do {
do {
do {
if (($addr = $l5 + 438) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t32;
$t33 = ($l0 !== 3);
if ($t33) { break 1; }
$t34 = ($l18 > $l15);
if ($t34) { break 2; }
} while (false);
$l20 = ($l11 & 0xFFFFFFFF);
$l21 = 0;
$l22 = ($l5 + 336) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l21 > 15);
if ($t35) { break 4; }
$t36 = (($l0 & 255) === 3);
if ($t36) { break 4; }
if (($addr = $l22 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = (\is_int($v64 = $t37 + 1) ? $v64 : __add64($t37, 1));
$l0 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t38 = ($l11 === 0);
if ($t38) { break 5; }
if (($addr = $l22 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t39;
$t40 = __loadI32((($l23 + $l0) & 0xFFFFFFFF));
$l4 = $t40;
$t41 = ($l4 >= $l20);
if ($t41) { break 4; }
$l0 = ($l0 + 104) & 0xFFFFFFFF;
$t42 = __loadI328U((((($l10 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t43 = (($t42 & 6) === 2);
if ($t43) { continue 1; }
break;
}
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ((($l23 + $l0) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
if (($addr = $l22 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$l0 = $t44;
continue 1;
}
} while (false);
F406::run($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 3;
} while (false);
F48::run(1543405892, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l22 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t47 = (((int)((($t45 + $t46) > $l15))) === 0);
if ($t47) { break 1; }
F406::run($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t48 = ($l17 === 0);
if ($t48) { break 1; }
$t49 = F608::run(($l5 + 232) & 0xFFFFFFFF, $l2);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
F677::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
F406::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
continue 2;
} while (false);
F406::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
continue 1;
}
}
}
