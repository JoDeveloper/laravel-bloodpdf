<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F405 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$t5 = !(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t7;
do {
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 6);
if ($t9) { break 1; }
$l7 = 0;
if (($addr = $l1 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$l7 = 1;
$l2 = ($l2 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = __loadF64((($l2 + 64) & 0xFFFFFFFF));
$t13 = ($t12 > (0.0));
if ($t13) { break 1; }
$t14 = __loadF64((($l2 + 72) & 0xFFFFFFFF));
$t15 = ($t14 > (0.0));
if ($t15) { break 1; }
$t16 = __loadF64((($l2 + 80) & 0xFFFFFFFF));
$t17 = ($t16 > (0.0));
if ($t17) { break 1; }
$t18 = __loadF64((($l2 + 88) & 0xFFFFFFFF));
$t19 = ($t18 > (0.0));
if ($t19) { break 1; }
$l7 = 0;
} while (false);
$l5 = 1;
$l2 = 1;
do {
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t20;
$t21 = ($l0 === 4294967295);
if ($t21) { break 1; }
$l2 = 1;
$t22 = !(($l0 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$l2 = 0;
$l0 = ($l3 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t23 = __loadI64((($l0 + 200) & 0xFFFFFFFF));
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
$t25 = __loadI64((($l0 + 464) & 0xFFFFFFFF));
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
$t27 = __loadI64((($l0 + 488) & 0xFFFFFFFF));
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = $t29;
if ($t30) { break 1; }
$t31 = __loadI64((($l0 + 512) & 0xFFFFFFFF));
$l2 = (int)(($t31 === 0));
} while (false);
do {
$t32 = __loadI328U((($l1 + 3027) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 1; }
if (($addr = $l1 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = $t34;
if ($t35) { break 1; }
if (($addr = $l1 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = $t36;
if ($t37) { break 1; }
if (($addr = $l1 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = $t38;
if ($t39) { break 1; }
$l5 = 1;
$t40 = __loadI64((($l1 + 2536) & 0xFFFFFFFF));
$t41 = ($l2 ^ 1) | ((int)(($t40 !== 0)));
if ($t41) { break 1; }
$t42 = __loadI64((($l1 + 1792) & 0xFFFFFFFF));
$t43 = ($t42 !== 0);
if ($t43) { break 1; }
$t44 = F2013::run($l1);
$t45 = ($l7 | $t44) & 1;
if ($t45) { break 4; }
do {
if (($addr = $l1 + 2760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t47 = (((int)(($t46 > (0.0)))) === 0);
if ($t47) { break 1; }
$l5 = 1;
if (($addr = $l1 + 2772) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$t49 = ($t48 > 1);
if ($t49) { break 2; }
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$t51 = $t50;
if ($t51) { break 4; }
if (($addr = $l1 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$t53 = $t52;
if ($t53) { break 4; }
if (($addr = $l1 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = $t54;
if ($t55) { break 4; }
if (($addr = $l1 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$t57 = $t56;
if ($t57) { break 4; }
$l5 = 1;
if (($addr = $l1 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 < (1.0));
if ($t59) { break 1; }
$l5 = 1;
$t60 = F168::run($l1);
$t61 = $t60 & 1;
if ($t61) { break 1; }
$t62 = __loadI64((($l1 + 1936) & 0xFFFFFFFF));
$t63 = ($t62 !== 0);
if ($t63) { break 1; }
$l5 = 1;
$t64 = F546::run($l1);
$t65 = $t64 & 1;
if ($t65) { break 1; }
if (($addr = $l1 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$t67 = $t66;
if ($t67) { break 1; }
if (($addr = $l1 + 3111) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t68;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F48::run(1444883, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1444883, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 1;
}
}
