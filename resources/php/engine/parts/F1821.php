<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1821 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = __loadI64((($l4 + 168) & 0xFFFFFFFF));
$t1 = ($t0 !== 0);
if ($t1) { break 1; }
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = (((int)(($t2 === 0))) === 0);
if ($t3) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
F998::run(($l6 + 280) & 0xFFFFFFFF, $l4, $l5);
do {
do {
do {
do {
if (($addr = $l6 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 368) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, 80);
if (($addr = $l6 + 440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 1);
if ($t7) { break 3; }
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l9 = $l8;
$t8 = ($l9 === 4294967295);
if ($t8) { break 1; }
F1822::run(($l6 + 168) & 0xFFFFFFFF, $l4, $l9, $l5);
do {
if (($addr = $l6 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
F972::run(($l6 + 368) & 0xFFFFFFFF);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t11;
__storeI64($l6 + 216, $l2);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
__storeI64($l6 + 208, $l10);
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 200, $t13);
$l9 = ($l6 + 176) & 0xFFFFFFFF;
do {
do {
$l3 = (int)(($l2 < -6917529027641081856));
$t14 = ((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19);
if ($t14) { break 1; }
if (($addr = $l6 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = F21::run(($l3) ? (($l6 + 200) & 0xFFFFFFFF) : $t15, 1060322, 19);
$t17 = ($t16 === 0);
if ($t17) { break 2; }
} while (false);
__storeI328($l0, 1);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t18);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t19);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t20);
break 10;
} while (false);
do {
$t21 = ($l2 < 1);
if ($t21) { break 1; }
F64::run($l9);
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
$t22 = ($l9 === $l3);
if ($t22) { break 2; }
break 3;
} while (false);
do {
if (($addr = $l6 + 441) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
F1823::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t25;
if (($addr = $l6 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t26;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t27;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t28);
__storeI64($l0 + 16, $l2);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l9);
F972::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 8;
} while (false);
F972::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 7;
} while (false);
if (($addr = $l4 + 128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t32;
F1820::run(($l6 + 112) & 0xFFFFFFFF, (($l10 === 0)) ? 1298688 : $t31, $l10, $l5);
if (($addr = $l6 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
F972::run(($l6 + 368) & 0xFFFFFFFF);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t35;
__storeI64($l6 + 160, $l2);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t36;
__storeI64($l6 + 152, $l10);
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 144, $t37);
$l9 = ($l6 + 120) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
$t38 = ((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19);
if ($t38) { break 4; }
if (($addr = $l6 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t40 = F21::run(($l3) ? (($l6 + 144) & 0xFFFFFFFF) : $t39, 1060322, 19);
$t41 = $t40;
if ($t41) { break 4; }
do {
$t42 = ($l2 < 1);
if ($t42) { break 1; }
F64::run($l9);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
$l8 = 4294967295;
$t43 = !(($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t43) { continue 1; }
$t44 = __loadI32((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t44;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l3;
$t45 = ($l9 === 4294967295);
if ($t45) { break 2; }
F1822::run(($l6 + 56) & 0xFFFFFFFF, $l4, $l9, $l5);
do {
do {
if (($addr = $l6 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = $t46;
if ($t47) { break 1; }
$l3 = 4294967295;
$t48 = (($l9 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t48) { break 2; }
continue 3;
} while (false);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t49;
__storeI64($l6 + 104, $l2);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t50;
__storeI64($l6 + 96, $l10);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 88, $t51);
$l9 = ($l6 + 64) & 0xFFFFFFFF;
do {
$l3 = (int)(($l2 < -6917529027641081856));
$t52 = ((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19);
if ($t52) { break 1; }
if (($addr = $l6 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t54 = F21::run(($l3) ? (($l6 + 88) & 0xFFFFFFFF) : $t53, 1060322, 19);
$t55 = $t54;
if ($t55) { break 1; }
do {
$t56 = ($l2 < 1);
if ($t56) { break 1; }
F64::run($l9);
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
__storeI328($l0, 1);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t57);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t58);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t59);
break 6;
} while (false);
$t60 = __loadI32((($l1 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l3 = $t60;
continue 1;
}
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
__storeI328($l0, 1);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t61);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t62);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t63);
break 2;
} while (false);
do {
do {
if (($addr = $l4 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = $t64;
if ($t65) { break 1; }
F1822::run(($l6 + 224) & 0xFFFFFFFF, $l4, $l3, $l5);
if (($addr = $l6 + 224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
if (($addr = $l6 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t68;
__storeI64($l6 + 272, $l2);
if (($addr = $l6 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t69;
__storeI64($l6 + 264, $l10);
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 256, $t70);
$l9 = ($l6 + 232) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
$t71 = ((($l3) ? (((($l2 >> 56) & 255)) & 31) : $l10) !== 19);
if ($t71) { break 2; }
if (($addr = $l6 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t73 = F21::run(($l3) ? (($l6 + 256) & 0xFFFFFFFF) : $t72, 1060322, 19);
$t74 = $t73;
if ($t74) { break 2; }
$t75 = ($l2 < 1);
if ($t75) { break 1; }
F64::run($l9);
} while (false);
do {
if (($addr = $l6 + 441) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = ($t76 !== 1);
if ($t77) { break 1; }
F1823::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
if (($addr = $l6 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t78;
if (($addr = $l6 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t79;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t80;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t81);
__storeI64($l0 + 16, $l2);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l9);
F972::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 3;
} while (false);
F972::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 2;
} while (false);
F972::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 1);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t82);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t83);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t84);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 448) & 0xFFFFFFFF;
}
}
