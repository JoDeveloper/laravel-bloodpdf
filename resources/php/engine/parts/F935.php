<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F935 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = $l3 & 255;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l1 + (((($l7 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t0 = ($l2 === $l15);
if ($t0) { break 1; }
$t1 = __loadI328U((($l14 + 51) & 0xFFFFFFFF));
$l16 = $t1;
$t2 = __loadI328U((($l14 + 50) & 0xFFFFFFFF));
$l17 = $t2;
$l18 = 0.0;
do {
do {
do {
do {
do {
$t3 = __loadI328U((($l14 + 48) & 0xFFFFFFFF));
$t4 = ($t3 + 4294967295) & 0xFFFFFFFF;
if ($t4 === 0) { break 8; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 1; } elseif ($t4 === 3) { break 11; } elseif ($t4 === 4) { break 3; } elseif ($t4 === 5) { break 11; } elseif ($t4 === 6) { break 11; } elseif ($t4 === 7) { break 4; } else { break 11; }
} while (false);
do {
$t5 = ($l8 === 0);
if ($t5) { break 1; }
$l18 = 0.0;
$t6 = __loadF64($l14);
$t7 = __loadF64((($l14 + 40) & 0xFFFFFFFF));
$l19 = $t6 + ($l4 * (__fdiv($t7, (100.0))));
$t8 = ($l19 < (0.0));
if ($t8) { break 11; }
$t9 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l19))[1]) & 9223372036854775807));
if ($t9) { break 11; }
$l18 = (($l19 > (0.0))) ? $l19 : (0.0);
break 11;
} while (false);
$l18 = 0.0;
$t10 = __loadF64($l14);
$l19 = $t10;
$t11 = ($l19 < (0.0));
if ($t11) { break 10; }
$t12 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l19))[1]) & 9223372036854775807));
if ($t12) { break 10; }
$l18 = (($l19 > (0.0))) ? $l19 : (0.0);
break 10;
} while (false);
$t13 = ($l8 === 0);
if ($t13) { break 9; }
$t14 = __loadF64($l14);
$l18 = $l4 * (__fdiv($t14, (100.0)));
break 9;
} while (false);
$t15 = __loadI328U((($l14 + 54) & 0xFFFFFFFF));
$t16 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$t17 = __loadF64((($l14 + 24) & 0xFFFFFFFF));
F936::run(($l6 + 80) & 0xFFFFFFFF, $t15, $t16, $t17, $l3, $l4);
$t18 = __loadI64($l6 + 80);
$t19 = ($t18 !== 1);
if ($t19) { break 2; }
$t20 = __loadI64($l6 + 88);
$l18 = \unpack('e', \pack('q', $t20))[1];
break 8;
} while (false);
$t21 = __loadI328U((($l14 + 55) & 0xFFFFFFFF));
$t22 = ($t21 !== 3);
if ($t22) { break 3; }
$t23 = ($l8 === 0);
if ($t23) { break 6; }
$l18 = 0.0;
$t24 = __loadF64($l14);
$t25 = __loadF64((($l14 + 40) & 0xFFFFFFFF));
$l19 = $t24 + ($l4 * (__fdiv($t25, (100.0))));
$t26 = ($l19 < (0.0));
if ($t26) { break 7; }
$t27 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l19))[1]) & 9223372036854775807));
if ($t27) { break 7; }
$l18 = (($l19 > (0.0))) ? $l19 : (0.0);
break 7;
} while (false);
$t28 = __loadI328U((($l14 + 55) & 0xFFFFFFFF));
$t29 = __loadF64((($l14 + 16) & 0xFFFFFFFF));
$t30 = __loadF64((($l14 + 32) & 0xFFFFFFFF));
F936::run(($l6 + 64) & 0xFFFFFFFF, $t28, $t29, $t30, $l3, $l4);
$t31 = __loadF64($l6 + 72);
$t32 = __loadI64($l6 + 64);
$l18 = (($t32 === 1)) ? $t31 : (0.0);
break 6;
} while (false);
$l20 = 1;
do {
$t33 = ($l9 === 0);
if ($t33) { break 1; }
$l20 = 1;
$t34 = (($l3 & 255) === 0);
if ($t34) { break 1; }
$l18 = $l5 + (($l4 - $l12) - ($l5 * (__u64tof((__sub64((__add64($l2, $l11)), $l7))))));
$l4 = (($l18 < (0.0))) ? (0.001) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l18))[1]) & 9223372036854775807))) ? (0.001) : (((($l18 > (0.0))) ? $l18 : (0.0)) + (0.001)));
$l12 = 1.0;
do {
$l18 = $l10 + ($l5 * (__u64tof($l9)));
$t35 = ($l18 < (1.0));
if ($t35) { break 1; }
$l15 = \unpack('q', \pack('e', $l18))[1];
$t36 = __ltu64(9218868437227405312, ($l15 & 9223372036854775807));
if ($t36) { break 1; }
$l12 = (($l18 > (1.0))) ? $l18 : (\unpack('e', \pack('q', ($l15 & 4607182418800017408)))[1]);
} while (false);
$l15 = __sat_u64((__fdiv($l4, $l12)));
$l15 = (__ltu64(1, $l15)) ? $l15 : 1;
$l20 = (__ltu64($l15, 64)) ? $l15 : 64;
} while (false);
$l21 = ($l1 + 51) & 0xFFFFFFFF;
$l22 = 0;
$l23 = 0;
$l13 = 0;
$l9 = 0;
$l24 = 0;
$l15 = 0;
$l11 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = __sub64(0, $l22);
$l17 = ((($l15 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l16 = ((($l22 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l14 = ($l21 + $l16) & 0xFFFFFFFF;
$l27 = __sub64($l15, ((__ltu64(256, $l15)) ? $l15 : 256));
$l28 = __sub64($l22, ((__ltu64($l2, $l22)) ? $l22 : $l2));
$l29 = ($l1 + $l16) & 0xFFFFFFFF;
$l16 = ($l13 & 0xFFFFFFFF);
$l30 = $l22;
$l7 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l31 = __add64($l15, $l7);
$l32 = __add64($l13, $l7);
$t37 = ((__add64($l28, $l7)) === 0);
if ($t37) { break 2; }
$t38 = __loadI328U((($l29 + 51) & 0xFFFFFFFF));
$l33 = $t38;
$t39 = __loadI328U((($l29 + 50) & 0xFFFFFFFF));
$t40 = $t39;
if ($t40) { break 3; }
do {
$t41 = (($l33 & 1) === 0);
if ($t41) { break 1; }
$l15 = __add64($l15, $l7);
$l13 = __add64($l13, $l7);
$l22 = __add64($l22, $l7);
$l33 = 1;
break 6;
} while (false);
$t42 = ((__add64($l27, $l7)) === 0);
if ($t42) { break 2; }
do {
$t43 = __ltu64($l31, $l11);
if ($t43) { break 1; }
F180::run(($l6 + 48) & 0xFFFFFFFF, $l25, $l31, $l11, 64, 3068919955);
$t44 = __loadI32($l6 + 48);
$l25 = $t44;
$t45 = __loadI64($l6 + 56);
$l11 = $t45;
} while (false);
__copy($__bloodpdfEngineM, ($l25 + $l17) & 0xFFFFFFFF, $l29, 64);
do {
$t46 = __ltu64($l32, $l9);
if ($t46) { break 1; }
$t47 = ((__add64($l32, 1)) === 0);
if ($t47) { break 5; }
F68::run(($l6 + 32) & 0xFFFFFFFF, $l24, $l32, $l9, 1, 3068919955);
$t48 = __loadI32($l6 + 32);
$l24 = $t48;
$t49 = __loadI64($l6 + 40);
$l9 = $t49;
} while (false);
__storeI328((($l24 + $l16) & 0xFFFFFFFF), 0);
$l26 = __add64($l26, -1);
$l30 = __add64($l30, 1);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l17 = ($l17 + 64) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l29 = ($l29 + 64) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
__storeI64($l0 + 40, $l9);
__storeI64($l0 + 32, $l32);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l24);
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l31);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l25);
__storeI328($l0 + 48, $l23 & 1);
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
return;
} while (false);
$l15 = __add64($l15, $l7);
$l13 = __add64($l13, $l7);
$l22 = __add64($l22, $l7);
break 2;
} while (false);
F44::run(1534459977, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l33 | $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t50 = ($l2 !== $l22);
if ($t50) { break 1; }
$l22 = $l2;
break 3;
} while (false);
do {
$t51 = __loadI328U((($l14 + 4294967295) & 0xFFFFFFFF));
$t52 = $t51;
if ($t52) { break 1; }
$t53 = __loadI328U($l14);
$t54 = ($t53 !== 1);
if ($t54) { break 3; }
} while (false);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l22 = __add64($l22, 1);
continue 1;
}
} while (false);
$l31 = __add64(((__ltu64($l30, $l22)) ? $l22 : $l30), $l26);
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l30 === $l20);
if ($t55) { continue 2; }
$l30 = __add64($l30, 1);
$t56 = __ltu64(255, $l15);
if ($t56) { continue 2; }
$l34 = ((($l15 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF;
$l32 = __add64((__sub64($l13, $l15)), 256);
$l16 = ($l13 & 0xFFFFFFFF);
$l14 = 0;
$l7 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l7 === 0);
if ($t57) { continue 2; }
do {
$t58 = ($l15 !== 256);
if ($t58) { break 1; }
$l13 = $l32;
$l15 = 256;
continue 3;
} while (false);
$l3 = ($l29 + $l14) & 0xFFFFFFFF;
$l8 = ($l3 + 52) & 0xFFFFFFFF;
do {
$t59 = __ltu64($l15, $l11);
if ($t59) { break 1; }
F180::run(($l6 + 16) & 0xFFFFFFFF, $l25, $l15, $l11, 64, 3068919955);
$t60 = __loadI32($l6 + 16);
$l25 = $t60;
$t61 = __loadI64($l6 + 24);
$l11 = $t61;
} while (false);
$l17 = ((($l25 + $l34) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l17, $l3, 50);
__storeI3216((($l17 + 50) & 0xFFFFFFFF), 0);
$t62 = __loadI64($l8);
__storeI64((($l17 + 52) & 0xFFFFFFFF), $t62);
$t63 = __loadI32($l8 + 8);
__storeI32((($l17 + 60) & 0xFFFFFFFF), $t63);
do {
do {
$t64 = __ltu64($l13, $l9);
if ($t64) { break 1; }
$t65 = ($l13 === -1);
if ($t65) { break 2; }
F68::run($l6, $l24, $l13, $l9, 1, 3068919955);
$t66 = __loadI32($l6);
$l24 = $t66;
$t67 = __loadI64($l6 + 8);
$l9 = $t67;
} while (false);
__storeI328((($l24 + $l16) & 0xFFFFFFFF), $l33);
$l15 = __add64($l15, 1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, -1);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 2;
} while (false);
break;
}
break;
}
break;
}
F44::run(1534459977, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t68 = __loadI328U((($l14 + 56) & 0xFFFFFFFF));
$t69 = $t68;
if ($t69) { break 2; }
} while (false);
$t70 = __loadF64($l14);
$l18 = $t70;
break 3;
} while (false);
$t71 = ($l8 === 0);
if ($t71) { break 2; }
$t72 = __loadF64($l14);
$l18 = $l4 * (__fdiv($t72, (100.0)));
break 2;
} while (false);
$l18 = 0.0;
$t73 = __loadF64($l14);
$l19 = $t73;
$t74 = ($l19 < (0.0));
if ($t74) { break 1; }
$t75 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l19))[1]) & 9223372036854775807));
if ($t75) { break 1; }
$l18 = (($l19 > (0.0))) ? $l19 : (0.0);
} while (false);
do {
do {
$t76 = $l17 & 1;
if ($t76) { break 1; }
$t77 = (($l16 & 1) === 0);
if ($t77) { break 2; }
} while (false);
$l7 = __add64($l15, 1);
$l9 = __add64($l9, 1);
$l10 = $l10 + $l18;
$l11 = $l13;
continue 3;
} while (false);
$l15 = __add64($l15, 1);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l12 = $l12 + $l18;
continue 1;
}
break;
}
}
}
