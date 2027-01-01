<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F614 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = F403::run($l0);
$t1 = F414::run($l0);
$l4 = $t1;
do {
do {
do {
do {
if (($addr = $l0 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 === 0);
if ($t3) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$t6 = !(($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t7 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F785::run(($l3 + 112) & 0xFFFFFFFF, $l0, $l1, $t8, $t9, $t10);
$l6 = 0.0;
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11 - $t12;
$t13 = (((int)(($l7 >= (0.0)))) === 0);
if ($t13) { break 2; }
$l6 = $l7;
$t14 = ($l7 != (0.0));
if ($t14) { break 2; }
} while (false);
$l6 = 0.0;
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
$t16 = (((int)((($l6 + $l7) > ($l4 + (0.02))))) === 0);
if ($t16) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = $t17 & 1;
if ($t18) { break 1; }
F417::run($l0);
} while (false);
$t19 = F414::run($l0);
$l4 = $t19;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t20;
do {
if (($addr = $l0 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = F414::run($l0);
$t24 = (((int)(($l7 <= ($t23 + (0.5))))) === 0);
if ($t24) { break 1; }
$l5 = ($l0 + 1304) & 0xFFFFFFFF;
$t25 = F608::run($l1, $l5);
$t26 = (($t25 & 1) === 0);
if ($t26) { break 1; }
$t27 = F609::run($l1, $l5, 0);
$l7 = $l4 + $l6;
$t28 = (((int)(($t27 > ($l7 + (0.5))))) === 0);
if ($t28) { break 1; }
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
F677::run($l1, $l7, $l5, ($l3 + 88) & 0xFFFFFFFF, 0);
$l8 = ($l0 + 2712) & 0xFFFFFFFF;
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t29;
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t30;
$l11 = $l10;
if (($addr = $l3 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t31;
$l13 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l11 === 0);
if ($t32) { break 2; }
$t33 = __loadF64((($l13 + 8) & 0xFFFFFFFF));
$l6 = $t33;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t34;
__copy($__bloodpdfEngineM, $l3, ($l13 + 16) & 0xFFFFFFFF, 88);
$t35 = F803::run($l8, 128, 3802157223);
$l5 = $t35;
__storeF64($l5 + 16, $l6);
__storeF64($l5 + 8, $l4);
__storeI328($l5, 1);
__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, $l3, 88);
__storeF64($l5 + 120, $l6 - $l7);
__storeF64($l5 + 112, $l2);
if (($addr = $l0 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2720, (\is_int($v64 = $t36 + 1) ? $v64 : __add64($t36, 1)));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l13 = ($l13 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t37 = __loadI64(0 + 1298456);
$l11 = $t37;
$l14 = $l11 & 4294967295;
__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)))) | ($l11 & -4294967296));
F153::run($l12, ($l12) ? ((($l9 === 0)) ? $l10 : 0) : $l10, $l9);
__storeI6432(0 + 1298456, $l11);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t38;
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t39;
$t40 = F555::run($l0);
$t41 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run($l1, $l2 + $t40, ($t41 + $t42) - $l6, ($l0 + 1896) & 0xFFFFFFFF, ($l0 + 2616) & 0xFFFFFFFF);
F557::run($l0, $l1, $l5);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t43;
F558::run($l0, $l5, $l1);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l6 + $t44);
do {
do {
$t45 = ($l6 > (0.0));
if ($t45) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = !(($l5 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN));
if ($t47) { break 4; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t49 = __loadI64((((($t48 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$t50 = ($t49 === 0);
if ($t50) { break 2; }
} while (false);
__storeI328($l0 + 3254, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1901078611, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1901078611, 176);
throw new \RuntimeException('wasm trap: unreachable');
}
}
