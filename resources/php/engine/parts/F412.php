<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F412 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l16 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
if (($addr = $l0 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t0);
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t1);
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2;
__storeI64($l16 + 24, $l17);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t3;
do {
do {
$t4 = ($l17 > 0);
if ($t4) { break 1; }
$t5 = ($l17 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F73::run(($l16 + 8) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t6;
if (($addr = $l0 + 3256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t7;
if (($addr = $l0 + 3255) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t8;
if (($addr = $l0 + 3253) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t9;
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t10;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t11;
do {
$t12 = F415::run($l0, $l10, $l4, $l5, $l7);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$l8 = $l5 - $l8;
do {
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t14;
$t15 = ($l4 === 1);
if ($t15) { break 1; }
$t16 = F416::run($l7);
$t17 = $t16 & 1;
if ($t17) { break 1; }
do {
$t18 = F414::run($l0);
$t19 = (((int)(($l8 > ($t18 + (0.02))))) === 0);
if ($t19) { break 1; }
F417::run($l0);
break 3;
} while (false);
do {
$t20 = (((int)(($l8 > (0.0)))) === 0);
if ($t20) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l8 + $t21);
break 3;
} while (false);
$t22 = (((int)(($l8 < (0.0)))) === 0);
if ($t22) { break 2; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t23;
$l26 = $l8 + $l25;
$l8 = 0.0;
do {
do {
$t24 = (((int)(($l25 < (0.0)))) === 0);
if ($t24) { break 1; }
$l8 = $l26;
break 2;
} while (false);
$t25 = (((int)(($l26 >= (0.0)))) === 0);
if ($t25) { break 1; }
$l8 = $l26;
$t26 = ($l26 != (0.0));
if ($t26) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l0 + 3144, $l8);
break 2;
} while (false);
$t27 = (($l9 & 1) === 0);
if ($t27) { break 1; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = $t28;
if ($t29) { break 1; }
$t30 = (((int)(($l8 > (0.0)))) === 0);
if ($t30) { break 1; }
$t31 = ($l4 === 0);
if ($t31) { break 1; }
$t32 = F414::run($l0);
$t33 = (((int)(($l8 <= $t32))) === 0);
if ($t33) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l8 + $t34);
} while (false);
do {
do {
do {
do {
do {
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t35 + 1) & 0xFFFFFFFF;
$t36 = ($l7 === 0);
if ($t36) { break 1; }
__storeI32($l0 + 3232, $l7);
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t37 + 1) & 0xFFFFFFFF;
$t38 = ($l7 === 0);
if ($t38) { break 2; }
__storeI328($l0 + 3256, 1);
__storeI32($l0 + 3220, $l7);
F407::run($l0, $l1, $l2, $l11, $l12, $l13, $l14, $l15);
__storeF64($l0 + 3168, $l19);
__storeI328($l0 + 3256, $l20);
if (($addr = $l0 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t39;
$l4 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t40 = ($l4 > $l7);
if ($t40) { break 3; }
__storeI32($l0 + 3220, $l4);
$l5 = $l5 + $l6;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t41;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t42;
do {
do {
do {
$t43 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t43 === 0) { break 1; } elseif ($t43 === 1) { break 2; } else { break 3; }
} while (false);
do {
do {
if (($addr = $l10 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t44;
$t45 = ($l4 !== 1);
if ($t45) { break 1; }
if (($addr = $l10 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t46;
$t47 = ($l7 > $l14);
if ($t47) { break 1; }
$t48 = ($l7 !== $l14);
if ($t48) { break 2; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t50 = (((int)(($l2 > $t49))) === 0);
if ($t50) { break 2; }
} while (false);
__storeF64($l10, $l2);
__storeI32($l10 + 32, $l7);
} while (false);
do {
do {
$t51 = ($l4 === 0);
if ($t51) { break 1; }
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t53 = (((int)(($l5 > $t52))) === 0);
if ($t53) { break 2; }
} while (false);
__storeF64($l10 + 8, $l5);
} while (false);
__storeI328($l10 + 40, 1);
break 2;
} while (false);
do {
do {
if (($addr = $l10 + 41) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t54;
$t55 = ($l4 !== 1);
if ($t55) { break 1; }
if (($addr = $l10 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t56;
$t57 = ($l7 > $l14);
if ($t57) { break 1; }
$t58 = ($l7 !== $l14);
if ($t58) { break 2; }
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t60 = (((int)(($l2 > $t59))) === 0);
if ($t60) { break 2; }
} while (false);
__storeF64($l10 + 16, $l2);
__storeI32($l10 + 36, $l7);
} while (false);
do {
do {
$t61 = ($l4 === 0);
if ($t61) { break 1; }
if (($addr = $l10 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t63 = (((int)(($l5 > $t62))) === 0);
if ($t63) { break 2; }
} while (false);
__storeF64($l10 + 24, $l5);
} while (false);
__storeI328($l10 + 41, 1);
} while (false);
$l10 = ($l0 + 2688) & 0xFFFFFFFF;
__storeI32($l0 + 3208, $l18);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F64::run($l10);
} while (false);
if (($addr = $l16 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t66);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t67);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t68);
__storeF64($l0 + 3144, $l24);
$l10 = 0;
do {
$t69 = (($l23 & 1) === 0);
if ($t69) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = !(($l18 ^ \PHP_INT_MIN) < ($t70 ^ \PHP_INT_MIN));
if ($t71) { break 5; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t73 = __loadI64((((($t72 + ((($l18 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l10 = (int)(($t73 === 0));
} while (false);
__storeI328($l0 + 3255, $l21);
__storeI328($l0 + 3253, $l22);
__storeI328($l0 + 3254, $l10);
if (($addr = $l0 + 3232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t74;
$l18 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t75 = ($l18 > $l10);
if ($t75) { break 5; }
__storeI32($l0 + 3232, $l18);
$__bloodpdfEngineG0 = ($l16 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1507965215, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1507965215, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1507965215, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1507965215, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1507965215, 204);
throw new \RuntimeException('wasm trap: unreachable');
}
}
