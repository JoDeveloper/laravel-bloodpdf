<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F888 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 112) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 504, $l3);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
__storeI64($l2 + 496, $l4);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 488, $t2);
do {
do {
$t3 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 0);
if ($t3) { break 1; }
$l1 = 0;
$t4 = ($l3 < 1);
if ($t4) { break 2; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
F670::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
__storeI64($l2 + 480, $l3);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
__storeI64($l2 + 472, $l4);
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 468, $t7);
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t8;
__storeI32($l2 + 464, $l1);
do {
$t9 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 4);
if ($t9) { break 1; }
$t10 = __loadI32(((($l3 < -6917529027641081856)) ? (($l2 + 464) & 0xFFFFFFFF) : $l1));
$t11 = ($t10 !== 1701736302);
if ($t11) { break 1; }
do {
$t12 = ($l3 < 1);
if ($t12) { break 1; }
F64::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, 0);
$l1 = 1;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t15 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1244304);
$t16 = $t15 & 1;
if ($t16) { break 1; }
$t17 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235328);
$t18 = $t17 & 1;
if ($t18) { break 1; }
$t19 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235232);
$t20 = $t19 & 1;
if ($t20) { break 1; }
$t21 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235808);
$t22 = $t21 & 1;
if ($t22) { break 1; }
$t23 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235160);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235520);
$t26 = $t25 & 1;
if ($t26) { break 1; }
$t27 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235712);
$t28 = $t27 & 1;
if ($t28) { break 1; }
$t29 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235472);
$t30 = $t29 & 1;
if ($t30) { break 1; }
$t31 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235424);
$t32 = $t31 & 1;
if ($t32) { break 1; }
$t33 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235760);
$t34 = $t33 & 1;
if ($t34) { break 1; }
$t35 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1235136);
$t36 = (($t35 & 1) === 0);
if ($t36) { break 2; }
} while (false);
$t37 = F887::run(($l2 + 464) & 0xFFFFFFFF, 1244328);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 2; }
$t39 = F66::run(($l2 + 464) & 0xFFFFFFFF, 1244304);
$l1 = $t39;
do {
$t40 = ($l3 < 1);
if ($t40) { break 1; }
F64::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
do {
do {
$t41 = (($l1 & 1) === 0);
if ($t41) { break 1; }
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t42;
if (($addr = $l2 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t43;
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t44 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t44) { break 5; }
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 5, $l4);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t45;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t46;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t47;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t48;
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 < 1);
if ($t50) { break 2; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t51;
if (($addr = $l2 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t52;
if (($addr = $l2 + 492) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t53;
if (($addr = $l2 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t54;
} while (false);
__storeI64($l2 + 320, $l3);
__storeI64($l2 + 312, $l4);
__storeI32($l2 + 308, $l1);
__storeI32($l2 + 304, $l5);
$l1 = 0;
__storeI328($l2 + 280, 0);
__storeI328($l2 + 192, 0);
__fill($__bloodpdfEngineM, ($l2 + 328) & 0xFFFFFFFF, 0, 40);
__storeI64($l2 + 408, 0);
__storeI64($l2 + 400, 4618441417868443648);
__storeI64($l2 + 392, 4636737291354636288);
__storeI64($l2 + 384, 4636737291354636288);
__storeI64($l2 + 376, 4622945017495814144);
__storeI64($l2 + 368, 4622945017495814144);
__storeI64($l2 + 416, 0);
__storeI64($l2 + 440, 0);
__storeI64($l2 + 432, 4624971637328130867);
__storeI64($l2 + 424, 4624971637328130867);
__storeI64($l2 + 448, 0);
__storeI64($l2 + 453, 0);
F1002::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$t56 = ($t55 !== 1);
if ($t56) { break 1; }
if (($addr = $l2 + 184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t57;
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t58;
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t59;
F1746::run(($l2 + 192) & 0xFFFFFFFF);
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t60;
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t61;
if (($addr = $l2 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t62;
F1003::run(($l2 + 192) & 0xFFFFFFFF);
$t63 = ($l8 !== ((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4));
if ($t63) { break 7; }
do {
$t64 = (($l5 & 1) === 0);
if ($t64) { break 1; }
__storeI328($l0 + 16, 0);
__storeF64($l0 + 8, $l7);
$l1 = 1;
break 8;
} while (false);
$t65 = ($l7 != (0.0));
if ($t65) { break 7; }
$l1 = 1;
__storeI328($l0 + 16, 1);
__storeF64($l0 + 8, $l6);
break 7;
} while (false);
F1003::run(($l2 + 192) & 0xFFFFFFFF);
break 6;
} while (false);
$t66 = ($l3 < 1);
if ($t66) { break 4; }
break 3;
} while (false);
$t67 = ($l3 >= 1);
if ($t67) { break 2; }
break 3;
} while (false);
F45::run(1997463110, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t68 = F887::run(($l2 + 488) & 0xFFFFFFFF, 1246584);
$t69 = (($t68 & 1) === 0);
if ($t69) { break 1; }
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t70;
if (($addr = $l2 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t71;
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t72 = (($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t72) { break 2; }
F67::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 0, $l4);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t73;
__storeI64($l2 + 152, $l3);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 144, $t74);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 136, $t75);
do {
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
F889::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t78;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t79;
do {
$t80 = ($l3 < 1);
if ($t80) { break 1; }
F64::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$t81 = ($l4 !== 1);
if ($t81) { break 3; }
$l1 = 1;
__storeI328($l0 + 16, 1);
__storeI64($l0 + 8, $l8);
break 4;
} while (false);
F889::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t82;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t83;
do {
if (($addr = $l2 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = ($t84 < 1);
if ($t85) { break 1; }
F64::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
$t86 = ($l3 !== 1);
if ($t86) { break 2; }
__storeI328($l0 + 16, 0);
__storeI64($l0 + 8, $l4);
$l1 = 1;
break 3;
} while (false);
F45::run(1997463110, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 512) & 0xFFFFFFFF;
}
}
