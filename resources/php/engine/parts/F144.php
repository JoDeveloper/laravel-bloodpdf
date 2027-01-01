<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F144 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 != (0.0));
if ($t1) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 != (0.0));
if ($t3) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 != (0.0));
if ($t5) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 != (0.0));
if ($t7) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 != (0.0));
if ($t9) { break 1; }
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 != (0.0));
if ($t11) { break 1; }
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 != (0.0));
if ($t13) { break 1; }
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 != (0.0));
if ($t15) { break 1; }
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 != (0.0));
if ($t17) { break 1; }
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 != (0.0));
if ($t19) { break 1; }
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 != (0.0));
if ($t21) { break 1; }
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 != (0.0));
if ($t23) { break 1; }
$l4 = 0;
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = (((int)(($t24 === 0))) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = F844::run(-3750763034362895579, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t28 = F844::run($t26, $t27);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t30 = F844::run($t28, $t29);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t32 = F844::run($t30, $t31);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t34 = F844::run($t32, $t33);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t36 = F844::run($t34, $t35);
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t38 = F844::run($t36, $t37);
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t40 = F844::run($t38, $t39);
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t42 = F844::run($t40, $t41);
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t44 = F844::run($t42, $t43);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t46 = F844::run($t44, $t45);
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t48 = F844::run($t46, $t47);
$l5 = $t48;
$l6 = ((((($l5 >> 32) & 4294967295)) ^ $l5) & 0xFFFFFFFF);
F545::run($l2, $l0, $l6);
$l7 = ($l0 + 152) & 0xFFFFFFFF;
$l8 = ($l0 + 128) & 0xFFFFFFFF;
$l9 = ($l1 + 64) & 0xFFFFFFFF;
$l10 = ($l1 + 32) & 0xFFFFFFFF;
if (($addr = $l0 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t49;
if (($addr = $l0 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t50;
if (($addr = $l0 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t51;
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t52;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t53;
$l15 = ((($l5 & 255) === 0)) ? 4294967295 : ((((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l4 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l4 === 4294967295);
if ($t54) { break 2; }
$l5 = $l4;
$t55 = !(($l5 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t55) { break 4; }
do {
$l16 = ($l13 + ((($l4 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t56 = F1747::run($l16, $l1);
$t57 = (($t56 & 1) === 0);
if ($t57) { break 1; }
$t58 = F1747::run(($l16 + 32) & 0xFFFFFFFF, $l10);
$t59 = (($t58 & 1) === 0);
if ($t59) { break 1; }
$t60 = F1747::run(($l16 + 64) & 0xFFFFFFFF, $l9);
$t61 = $t60 & 1;
if ($t61) { break 4; }
} while (false);
$t62 = !(($l5 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t62) { break 5; }
$t63 = __loadI32((($l11 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t63;
continue 1;
}
} while (false);
$t64 = F68::run($l8, 96, 3566404515);
__copy($__bloodpdfEngineM, $t64, $l1, 96);
$t65 = F74::run($l7, 4, 3566404515);
__storeI32($t65, $l15);
$l4 = ($l14 & 0xFFFFFFFF);
F291::run($l0, $l6, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(1783202257, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1783202257, 120);
throw new \RuntimeException('wasm trap: unreachable');
}
}
