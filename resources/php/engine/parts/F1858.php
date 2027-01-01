<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1858 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
do {
do {
do {
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
$t2 = !(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t3;
$l2 = ($l15 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = $l12 & 1;
if ($t4) { break 4; }
$t5 = __loadI328U((($l2 + 3027) & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 4; }
do {
if (($addr = $l2 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = F1419::run($l8);
$l12 = $t9;
$t10 = $l11 & 1;
if ($t10) { break 1; }
$t11 = $l12 & 1;
if ($t11) { break 1; }
$l12 = ($l2 + 2696) & 0xFFFFFFFF;
$t12 = F1852::run($l12, ($l2 + 2712) & 0xFFFFFFFF, ($l2 + 2728) & 0xFFFFFFFF, ($l2 + 2744) & 0xFFFFFFFF);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = F1551::run($l12);
$t15 = (((int)(($t14 > (0.0)))) === 0);
if ($t15) { break 1; }
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t19;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
$t21 = ($l16 > ($l17 + (0.001)));
if ($t21) { break 1; }
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t22;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t23;
$t24 = ($l18 > ($l19 + (0.001)));
if ($t24) { break 1; }
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t27 = (($l16 + $t25) < (($l17 + $t26) + (-0.001)));
if ($t27) { break 1; }
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t30 = (($l18 + $t28) < (($l19 + $t29) + (-0.001)));
if ($t30) { break 1; }
if (($addr = $l12 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t31;
$t32 = !(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t32) { break 3; }
$l12 = ($l15 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = $t33;
if ($t34) { break 1; }
if (($addr = $l12 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 != (1.0));
if ($t36) { break 1; }
if (($addr = $l12 + 3027) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = ($t37 !== 255);
if ($t38) { break 1; }
if (($addr = $l12 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = $t39;
if ($t40) { break 1; }
$t41 = F1419::run(($l12 + 760) & 0xFFFFFFFF);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
$t43 = F168::run($l12);
$t44 = $t43 & 1;
if ($t44) { break 1; }
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = $t45;
if ($t46) { break 1; }
$t47 = __loadI64((($l12 + 1936) & 0xFFFFFFFF));
$t48 = ($t47 !== 0);
if ($t48) { break 1; }
$t49 = F546::run($l12);
$t50 = $t49 & 1;
if ($t50) { break 1; }
if (($addr = $l12 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 === 0);
if ($t52) { break 5; }
} while (false);
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 12);
if ($t54) { break 3; }
$t55 = F1419::run($l10);
$t56 = $t55 & 1;
if ($t56) { break 3; }
F974::run($l0, $l9, $l10);
if (($addr = $l2 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, $l9, $t57);
F1409::run($l0);
break 4;
} while (false);
F48::run(67117142, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2074831987, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1553::run($l0, $l9, $l10, $t58);
} while (false);
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t59;
F1926::run($l0, $l2, (($l1 !== 4294967295)) ? (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l1 : 4294967295) : 4294967295, $l3, $l4, $l5, $l6, $l8, $l9, $l10, 0);
}
}
