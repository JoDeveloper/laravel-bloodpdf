<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1497 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l9 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
if (($addr = $l3 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$l12 = $l11;
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l3 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = !(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t4) { break 5; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F471::run(($l9 + 32) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $t6);
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
__storeI64($l9 + 128, $l10);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 120, $t8);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 112, $t9);
$l3 = ($l4 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l9 + 8) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $t10);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
__storeI64($l9 + 104, $l12);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 96, $t12);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 88, $t13);
do {
$t14 = ($l10 < 1);
if ($t14) { break 1; }
F64::run(($l9 + 112) & 0xFFFFFFFF);
} while (false);
F1541::run(($l9 + 328) & 0xFFFFFFFF, $l2, ($l9 + 88) & 0xFFFFFFFF, $l3);
do {
$t15 = ($l12 < 1);
if ($t15) { break 1; }
F64::run(($l9 + 88) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t16;
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t17;
break 2;
} while (false);
$t18 = !(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t18) { break 5; }
$l13 = 0.0;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = ($l4 & 255) ? $l5 : (0.0);
F142::run(($l9 + 296) & 0xFFFFFFFF, $l11, $l14);
F143::run(($l9 + 264) & 0xFFFFFFFF, $l11);
F507::run(($l9 + 328) & 0xFFFFFFFF, $l11, $l14);
if (($addr = $l9 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t20;
if (($addr = $l9 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t21;
$l14 = 0.0;
do {
if (($addr = $l9 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t22;
$t23 = (((int)(($l17 >= (0.0)))) === 0);
if ($t23) { break 1; }
$l14 = $l17;
$t24 = ($l17 != (0.0));
if ($t24) { break 1; }
$l14 = 0.0;
} while (false);
$l18 = $l16 + $l15;
if (($addr = $l9 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t25;
do {
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t26;
$t27 = (((int)(($l19 >= (0.0)))) === 0);
if ($t27) { break 1; }
$l13 = $l19;
$t28 = ($l19 != (0.0));
if ($t28) { break 1; }
$l13 = 0.0;
} while (false);
$l19 = $l18 + $l17;
if (($addr = $l9 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t29;
do {
do {
$t30 = (($l4 & 255) === 0);
if ($t30) { break 1; }
F508::run(($l9 + 72) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l5);
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($t31 === 1));
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t32;
break 2;
} while (false);
$l20 = 1;
do {
if (($addr = $l11 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 === 1);
if ($t34) { break 1; }
$l20 = 0;
$l10 = 0;
break 2;
} while (false);
if (($addr = $l11 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t35;
} while (false);
$l19 = $l19 + $l18;
$l14 = $l14 + $l13;
if (($addr = $l3 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 !== 1);
if ($t37) { break 3; }
do {
do {
do {
if (($addr = $l3 + 50) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = ($t38 !== 1);
if ($t39) { break 1; }
__storeI32($l9 + 140, 0);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t40;
$l3 = (int)(($l12 === 0));
__storeI64($l9 + 152, ($l3) ? 0 : -5764607523034234880);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l12 < -6917529027641081856));
__storeI32($l9 + 136, ($l1) ? $l6 : $t41);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 144, ($l1) ? (((($l12 >> 56) & 255)) & 31) : $t42);
$t43 = ($l3 === 0);
if ($t43) { break 2; }
break 3;
} while (false);
__storeI32($l9 + 140, 0);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t44;
$l3 = (int)(($l12 === 0));
__storeI64($l9 + 152, ($l3) ? 0 : -5764607523034234880);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l12 < -6917529027641081856));
__storeI32($l9 + 136, ($l1) ? $l7 : $t45);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 144, ($l1) ? (((($l12 >> 56) & 255)) & 31) : $t46);
$t47 = $l3;
if ($t47) { break 2; }
} while (false);
F73::run(($l9 + 136) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 256, $t48);
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 248, $t49);
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 240, $t50);
do {
do {
do {
do {
$t51 = (($l4 & 255) === 0);
if ($t51) { break 1; }
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t52;
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t53) === 0);
if ($t54) { break 2; }
F1541::run(($l9 + 200) & 0xFFFFFFFF, $l2, ($l9 + 240) & 0xFFFFFFFF, $l11);
if (($addr = $l9 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 < 1);
if ($t56) { break 3; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 3;
} while (false);
F1618::run(($l9 + 328) & 0xFFFFFFFF, $l2, $l11, ($l9 + 240) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t59;
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t60;
break 3;
} while (false);
do {
if (($addr = $l9 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l9 + 200) & 0xFFFFFFFF, 0, 40);
} while (false);
F508::run(($l9 + 56) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l5);
do {
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 !== 1);
if ($t64) { break 1; }
$t65 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = F509::run($t65, \unpack('e', \pack('q', $t66))[1], $l15, $l16, $l18, $l17);
$l5 = $l14 + ($l19 + $t67);
$l13 = $l5;
break 2;
} while (false);
if (($addr = $l9 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l14 + ($l19 + $t68);
if (($addr = $l9 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l14 + ($l19 + $t69);
} while (false);
$t70 = $l20;
if ($t70) { break 2; }
} while (false);
$l14 = $l5;
break 7;
} while (false);
$t71 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t72 = F509::run($t71, \unpack('e', \pack('q', $l10))[1], $l15, $l16, $l18, $l17);
$l14 = $l14 + ($l19 + $t72);
break 6;
} while (false);
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F942::run(($l9 + 160) & 0xFFFFFFFF, $l1, $l2, $t73, $l8);
do {
$t74 = ($l20 === 0);
if ($t74) { break 1; }
$t75 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t76 = F509::run($t75, \unpack('e', \pack('q', $l10))[1], $l15, $l16, $l18, $l17);
$l14 = $l14 + ($l19 + $t76);
break 5;
} while (false);
$t77 = F923::run($l11);
$t78 = (($t77 & 1) === 0);
if ($t78) { break 3; }
do {
do {
$t79 = __loadI328U((($l11 + 1464) & 0xFFFFFFFF));
$l3 = $t79;
$t80 = $l3;
if ($t80 === 0) { break 2; } elseif ($t80 === 1) { break 1; } elseif ($t80 === 2) { break 2; } else { break 1; }
} while (false);
$t81 = ($l3 !== 3);
if ($t81) { break 4; }
$t82 = __loadF64((($l11 + 1456) & 0xFFFFFFFF));
$t83 = ($t82 == (0.0));
if ($t83) { break 4; }
} while (false);
$l14 = $l19 + $l14;
break 4;
} while (false);
F48::run(1525738678, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1525738678, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l9 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t84;
} while (false);
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t85;
if (($addr = $l9 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t86;
} while (false);
__storeF64($l0 + 16, $l14);
__storeF64($l0 + 8, $l13);
__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l9 + 368) & 0xFFFFFFFF;
}
}
