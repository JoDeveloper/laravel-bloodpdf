<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2243 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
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
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l2 = ($__bloodpdfEngineG0 - 5840) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U($l0);
$l3 = $t0;
__storeI328($l0, 0);
do {
do {
do {
do {
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 2864) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 2800);
do {
$t2 = __loadI328U($l2 + 5658);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI64($l2 + 3992);
$l4 = $t4;
$l5 = __sub64($l4, $l1);
$l4 = (__ltu64($l4, $l5)) ? 0 : $l5;
$l3 = ((__mul32($l1, 28)) + 26) & 0xFFFFFFFF;
$l6 = ($l2 + 4480) & 0xFFFFFFFF;
$l7 = ($l2 + 4456) & 0xFFFFFFFF;
$l8 = ($l2 + 4424) & 0xFFFFFFFF;
$l9 = ((($l2 + 5736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = (($l2 + 5688) & 0xFFFFFFFF) | 4;
$l11 = ($l2 + 4376) & 0xFFFFFFFF;
$l12 = ($l2 + 3840) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l4 === 0);
if ($t5) { break 2; }
do {
$t6 = __loadI32($l2 + 3984);
$t7 = __loadI328U((($t6 + $l3) & 0xFFFFFFFF));
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
F672::run(($l2 + 5736) & 0xFFFFFFFF, $l12, $l1, 1234936);
$t9 = __loadI328U($l2 + 5736);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l9 + 16);
__storeI64($l2 + 5784, $t11);
$t12 = __loadI64($l9 + 8);
__storeI64($l2 + 5776, $t12);
$t13 = __loadI64($l9);
__storeI64($l2 + 5768, $t13);
F65::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 5768) & 0xFFFFFFFF);
$t14 = __loadI64($l2 + 48);
$l5 = $t14;
__storeI64($l2 + 5728, $l5);
$t15 = __loadI64($l2 + 40);
$l13 = $t15;
__storeI64($l2 + 5720, $l13);
$t16 = __loadI64($l2 + 32);
__storeI64($l2 + 5712, $t16);
do {
$t17 = __loadI64($l2 + 5784);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l2 + 5768) & 0xFFFFFFFF);
} while (false);
do {
$t19 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l13) === 0);
if ($t19) { break 1; }
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 16, 0);
__storeI32($l2 + 5688, 1097374);
F473::run($l12, $l1, ($l2 + 5688) & 0xFFFFFFFF, 0);
$t20 = __loadI64($l2 + 5728);
$l13 = $t20;
__storeI64($l2 + 5680, $l13);
$t21 = __loadI64($l2 + 5720);
__storeI64($l2 + 5672, $t21);
$t22 = __loadI64($l2 + 5712);
__storeI64($l2 + 5664, $t22);
do {
do {
$t23 = ($l13 > 0);
if ($t23) { break 1; }
$t24 = ($l13 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run(($l2 + 5664) & 0xFFFFFFFF);
} while (false);
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F64::run(($l2 + 5712) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 5688) & 0xFFFFFFFF);
$t26 = __loadI64($l2 + 24);
$l14 = $t26;
$t27 = __loadI64($l2 + 16);
$l15 = $t27;
$t28 = __loadI32($l2 + 12);
$l16 = $t28;
$t29 = __loadI32($l2 + 8);
$l17 = $t29;
do {
$t30 = __loadI64($l2 + 5704);
$t31 = ($t30 < 1);
if ($t31) { break 1; }
F64::run(($l2 + 5688) & 0xFFFFFFFF);
} while (false);
$t32 = __loadI32($l2 + 5664);
$l18 = $t32;
$t33 = __loadI32($l2 + 5668);
$l19 = $t33;
$t34 = __loadI64($l2 + 5672);
$l13 = $t34;
$t35 = __loadI64($l2 + 5680);
$l20 = $t35;
__storeI64($l2 + 5808, $l20);
__storeI64($l2 + 5800, $l13);
__storeI32($l2 + 5796, $l19);
__storeI32($l2 + 5792, $l18);
$t36 = F773::run(($l2 + 5792) & 0xFFFFFFFF);
$l5 = __rotl64((__mul64($t36, -3372029247567499371)), 32);
do {
$t37 = __loadI64($l2 + 4384);
$l21 = $t37;
$t38 = __ltu64($l21, 2);
if ($t38) { break 1; }
$t39 = __loadI64($l2 + 4448);
$l22 = $t39;
$t40 = ($l22 < 1);
if ($t40) { break 1; }
do {
$l23 = (__shru64($l5, 25)) & 127;
$l24 = ($l23 & 0xFFFFFFFF);
$t41 = __loadI32($l2 + 4376);
$l25 = $t41;
$l26 = (__add64($l21, -2)) & $l5;
$l27 = ($l25 + ((((((__add64($l21, 4294967294)) & $l26) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t42 = __loadI64($l27);
$l28 = $t42;
$l29 = ($l28 & 0xFFFFFFFF);
$l30 = $l29 & 255;
$l31 = ($l29 & 65280) >> (8 & 31);
$l32 = $l29 >> (24 & 31);
$l33 = ($l29 >> (16 & 31)) & 255;
$l29 = ((__shru64($l28, 32)) & 0xFFFFFFFF);
$l34 = $l29 & 255;
$l35 = ($l29 & 65280) >> (8 & 31);
$l36 = ((__shru64($l28, 56)) & 0xFFFFFFFF);
$l37 = (((__shru64($l28, 48)) & 0xFFFFFFFF)) & 255;
$t43 = __loadI64((($l27 + 8) & 0xFFFFFFFF));
$l28 = $t43;
$l29 = ((__shru64($l28, 32)) & 0xFFFFFFFF);
$l27 = $l29 & 255;
$l38 = ($l29 & 65280) >> (8 & 31);
$l39 = ((__shru64($l28, 56)) & 0xFFFFFFFF);
$l40 = (((__shru64($l28, 48)) & 0xFFFFFFFF)) & 255;
$l29 = ($l28 & 0xFFFFFFFF);
$l41 = $l29 & 255;
$l42 = ($l29 & 65280) >> (8 & 31);
$l43 = $l29 >> (24 & 31);
$l29 = ($l29 >> (16 & 31)) & 255;
$l24 = ((((((int)(($l24 === $l30))) | ((((int)(($l24 === $l31))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l32))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l33))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l24 === $l34))) | ((((int)(($l24 === $l35))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l36))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l37))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l24 === $l27))) | ((((int)(($l24 === $l38))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l39))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l40))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l24 === $l41))) | ((((int)(($l24 === $l42))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === $l43))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === $l29))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t44 = ($l24 === 0);
if ($t44) { break 1; }
$t45 = $l24 & (($l24 + 4294967295) & 0xFFFFFFFF);
if ($t45) { break 2; }
$l28 = ($l26 << (3 & 63)) | ((__ctz32($l24)));
$t46 = __loadI64($l2 + 4408);
$t47 = !__ltu64($l28, $t46);
if ($t47) { break 9; }
$t48 = __loadI64($l2 + 4432);
$t49 = __loadI32($l2 + 4400);
$t50 = __loadI32((($t49 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t50;
$l28 = $l24;
$t51 = !__ltu64($l28, $t48);
if ($t51) { break 8; }
$t52 = __loadI32($l2 + 4424);
$t53 = __loadI32((($t52 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t54 = ($t53 !== (($l5 & 0xFFFFFFFF)));
if ($t54) { break 1; }
$t55 = F2264::run($l11, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, $l28);
break 4;
} while (false);
$l24 = (((((int)(($l30 === 128))) | ((((int)(($l31 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l32 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l33 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l34 === 128))) | ((((int)(($l35 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l36 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l37 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l27 === 128))) | ((((int)(($l38 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l39 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l40 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l41 === 128))) | ((((int)(($l42 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l43 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l29 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t56 = (($l24 & 65535) === 0);
if ($t56) { break 1; }
__storeI64($l2 + 4448, __add64($l22, -1));
$l28 = ($l26 << (3 & 63)) | ((__ctz32($l24)));
$l22 = __shru64($l28, 3);
$t57 = !__ltu64($l22, $l21);
if ($t57) { break 9; }
$t58 = __loadI64($l2 + 4464);
$l26 = $t58;
$l24 = ((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t59 = __loadI64((($l25 + $l24) & 0xFFFFFFFF));
$l22 = $t59 ^ (($l23 | 128) << (($l28 << (3 & 63)) & 63));
do {
$t60 = __loadI64($l2 + 4392);
$t61 = ($t60 !== 0);
if ($t61) { break 1; }
__storeI64($l2 + 5832, 0);
__storeI64($l2 + 5824, $l21);
__storeI32($l2 + 5820, 0);
__storeI32($l2 + 5816, $l25);
F536::run(($l2 + 5816) & 0xFFFFFFFF, $l21, $l21, 543884325);
__storeI32($l2 + 4380, 0);
$t62 = __loadI64($l2 + 5832);
__storeI64($l2 + 4392, $t62);
$t63 = __loadI64($l2 + 5824);
__storeI64($l2 + 4384, $t63);
$t64 = __loadI32($l2 + 5816);
$l25 = $t64;
__storeI32($l2 + 4376, $l25);
} while (false);
__storeI64((($l25 + $l24) & 0xFFFFFFFF), $l22);
$t65 = __loadI64($l2 + 4408);
$l21 = $t65;
$t66 = !__ltu64($l28, $l21);
if ($t66) { break 10; }
$t67 = __loadI32($l2 + 4400);
$l24 = $t67;
do {
$t68 = __loadI64($l2 + 4416);
$t69 = ($t68 !== 0);
if ($t69) { break 1; }
__storeI64($l2 + 5832, 0);
__storeI64($l2 + 5824, $l21);
__storeI32($l2 + 5820, 0);
__storeI32($l2 + 5816, $l24);
F528::run(($l2 + 5816) & 0xFFFFFFFF, $l21, $l21, 543884325);
__storeI32($l2 + 4404, 0);
$t70 = __loadI64($l2 + 5832);
__storeI64($l2 + 4416, $t70);
$t71 = __loadI64($l2 + 5824);
__storeI64($l2 + 4408, $t71);
$t72 = __loadI32($l2 + 5816);
$l24 = $t72;
__storeI32($l2 + 4400, $l24);
} while (false);
__storeI6432((($l24 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l26);
$t73 = F74::run($l8, 4, 543884325);
__storeI6432($t73, $l5);
$t74 = F74::run($l7, 24, 543884325);
$l24 = $t74;
__storeI64($l24 + 16, $l20);
__storeI64($l24 + 8, $l13);
__storeI32($l24 + 4, $l19);
__storeI32($l24, $l18);
$t75 = F74::run($l6, 24, 543884325);
$l24 = $t75;
__storeI64($l24 + 16, $l14);
__storeI64($l24 + 8, $l15);
__storeI32($l24 + 4, $l16);
__storeI32($l24, $l17);
break 3;
} while (false);
$t76 = F2264::run($l11, $l18, $l19, $l13, $l20, $l17, $l16, $l15, $l14, $l5, -1);
break 2;
} while (false);
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 5712) & 0xFFFFFFFF);
} while (false);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 28) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 64) & 0xFFFFFFFF, ($l2 + 2864) & 0xFFFFFFFF, 2800);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l2 + 57) & 0xFFFFFFFF, 2807);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 5840) & 0xFFFFFFFF;
return;
} while (false);
F48::run(685772678, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(685772678, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 42);
throw new \RuntimeException('wasm trap: unreachable');
}
}
