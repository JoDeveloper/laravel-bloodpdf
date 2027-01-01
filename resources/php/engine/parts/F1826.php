<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1826 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, 0);
F65::run(($l7 + 8) & 0xFFFFFFFF, $l6);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
__storeI64($l7 + 296, $l8);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
__storeI64($l7 + 288, $l9);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 280, $t2);
do {
do {
do {
do {
$t3 = __ltu64((__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9), -8)), -3);
if ($t3) { break 1; }
$l10 = 1;
$t4 = F299::run(($l7 + 280) & 0xFFFFFFFF, 1240216);
$l11 = $t4;
$t5 = F299::run(($l7 + 280) & 0xFFFFFFFF, 1235496);
$l12 = $t5;
$t6 = F299::run(($l7 + 280) & 0xFFFFFFFF, 1235568);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 2; }
$t8 = ($l8 < 1);
if ($t8) { break 3; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t9 = ($l8 < 1);
if ($t9) { break 1; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
__storeI64($l7 + 152, $l8);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 144, $t11);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 136, $t12);
do {
do {
$t13 = ($l8 > 0);
if ($t13) { break 1; }
$t14 = ($l8 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F73::run(($l7 + 136) & 0xFFFFFFFF);
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
} while (false);
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t16;
if (($addr = $l7 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
if (($addr = $l7 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t18;
break 3;
} while (false);
$t19 = F299::run(($l7 + 280) & 0xFFFFFFFF, 1235592);
$l10 = $t19;
do {
$t20 = ($l8 < 1);
if ($t20) { break 1; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t21 = (($l11 | $l12) | $l10) & 1;
if ($t21) { break 1; }
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t22;
__storeI64($l7 + 128, $l8);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 120, $t23);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 112, $t24);
do {
do {
$t25 = ($l8 > 0);
if ($t25) { break 1; }
$t26 = ($l8 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l7 + 112) & 0xFFFFFFFF);
if (($addr = $l7 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
} while (false);
if (($addr = $l7 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t28;
if (($addr = $l7 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
if (($addr = $l7 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t30;
break 2;
} while (false);
F998::run(($l7 + 192) & 0xFFFFFFFF, $l4, $l5);
$l6 = 0;
do {
do {
if (($addr = $l7 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t31;
if (($addr = $l7 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$l13 = ((int)(($l12 !== 0))) & ($t32 ^ 1);
$t33 = ($l11 | ($l10 & $l13)) & 1;
if ($t33) { break 1; }
if (($addr = $l4 + 128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t34;
$t35 = ($l6 === 0);
if ($t35) { break 2; }
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t37;
F1820::run(($l7 + 160) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $t36, $l8, $l5);
if (($addr = $l7 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = ($t38 === 0);
if ($t39) { break 2; }
if (($addr = $l7 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t40;
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t41;
if (($addr = $l7 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t42;
if (($addr = $l7 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t43;
$t44 = (($l12 & 255) === 0);
if ($t44) { break 3; }
F2391::run(($l7 + 192) & 0xFFFFFFFF);
break 3;
} while (false);
$l8 = 0;
$l9 = 19;
$l4 = 1060322;
$t45 = (($l12 & 255) === 0);
if ($t45) { break 2; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
do {
if (($addr = $l7 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = (($t46 & 1) === 0);
if ($t47) { break 1; }
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t48;
__storeI64($l7 + 104, $l8);
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 96, $t49);
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 88, $t50);
do {
do {
$t51 = ($l8 > 0);
if ($t51) { break 1; }
$t52 = ($l8 !== -5764607523034234880);
if ($t52) { break 2; }
} while (false);
F73::run(($l7 + 88) & 0xFFFFFFFF);
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t53;
} while (false);
F972::run($l5);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t54;
if (($addr = $l7 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t55;
if (($addr = $l7 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t56;
break 3;
} while (false);
F972::run($l5);
break 2;
} while (false);
do {
do {
do {
do {
$t57 = $l6 & $l13;
if ($t57) { break 1; }
$t58 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t58) { break 1; }
$t59 = __loadI32((($l1 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t59;
$t60 = ($l6 !== 4294967295);
if ($t60) { break 2; }
} while (false);
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1060322;
$t61 = (($l12 & 255) === 0);
if ($t61) { break 4; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
if (($addr = $l7 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 2; }
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t64;
__storeI64($l7 + 80, $l8);
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 72, $t65);
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 64, $t66);
do {
do {
$t67 = ($l8 > 0);
if ($t67) { break 1; }
$t68 = ($l8 !== -5764607523034234880);
if ($t68) { break 2; }
} while (false);
F73::run(($l7 + 64) & 0xFFFFFFFF);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t69;
} while (false);
F972::run($l5);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t70;
if (($addr = $l7 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t71;
if (($addr = $l7 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t72;
break 4;
} while (false);
do {
$t73 = (($l12 & 255) === 0);
if ($t73) { break 1; }
F2391::run(($l7 + 192) & 0xFFFFFFFF);
} while (false);
F1821::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2, $l6, $l4, $l5);
if (($addr = $l7 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$t75 = $t74;
if ($t75) { break 2; }
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1060322;
break 3;
} while (false);
F972::run($l5);
break 2;
} while (false);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t76;
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t77;
if (($addr = $l7 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t78;
if (($addr = $l7 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t79;
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l7 + 304) & 0xFFFFFFFF;
}
}
