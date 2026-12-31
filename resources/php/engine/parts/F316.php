<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F316 {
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
$l2 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
do {
$t0 = __ltu64($l1, 100);
if ($t0) { break 1; }
do {
do {
$t1 = __ltu64(9999999999999999, $l1);
if ($t1) { break 1; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 === 16);
if ($t2) { break 3; }
__storeI328((((($l2 + 160) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), 0);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = 32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l2 + 220, 3472328296227680304);
__storeI32($l2 + 228, 808464432);
$l4 = __divu64($l1, 100000000);
$l5 = ((__add64((__mul64($l4, 4194967296)), $l1)) & 0xFFFFFFFF);
$l3 = __divu($l5, 10000);
$l6 = ((__mul32(((__mul32($l3, 5243)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 212, ((((($l6 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l6, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l1 = __divu64($l1, 10000000000000000);
$l7 = ((__add64((__mul64($l1, 4194967296)), $l4)) & 0xFFFFFFFF);
$l6 = __divu($l7, 10000);
$l8 = ((__mul32(((__mul32($l6, 5243)) >> (19 & 31)), 4288413697)) + (($l6 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 204, ((((($l8 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l8, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l3 = ((__mul32($l3, 4294957296)) + $l5) & 0xFFFFFFFF;
$l3 = ((__mul32(((__mul32($l3, 5243)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 216, ((((($l3 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l3, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l3 = ((__mul32($l6, 4294957296)) + $l7) & 0xFFFFFFFF;
$l3 = ((__mul32(((__mul32($l3, 5243)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l2 + 208, ((((($l3 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l3, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF);
$l3 = ($l1 & 0xFFFFFFFF);
$l3 = ((__mul32(((__mul32($l3, 5243)) >> (19 & 31)), 4288413697)) + (($l3 << (16 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ((((($l3 << (8 & 31)) & 0xFFFFFFFF) + (__mul32((((__mul32($l3, 103)) >> (10 & 31)) & 983055), 4294964737))) & 0xFFFFFFFF) + 808464432) & 0xFFFFFFFF;
__storeI32($l2 + 200, $l3);
$l3 = (__ctz32((($l3 & 4278190079) ^ 825241648))) >> (3 & 31);
F1443::run(($l2 + 48) & 0xFFFFFFFF, ((($l2 + 200) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, ((20 - $l3) & 0xFFFFFFFF), 2911014497);
$t4 = __loadI64($l2 + 64);
$l1 = $t4;
__storeI64($l2 + 192, $l1);
$t5 = __loadI64($l2 + 56);
$l9 = $t5;
__storeI64($l2 + 184, $l9);
$t6 = __loadI32($l2 + 52);
$l6 = $t6;
__storeI32($l2 + 180, $l6);
$t7 = __loadI32($l2 + 48);
$l3 = $t7;
__storeI32($l2 + 176, $l3);
do {
$t8 = __loadI64($l0 + 16);
$l4 = $t8;
$t9 = __loadI64($l0 + 8);
$l10 = $t9;
$t10 = ((int)(($l4 !== (PHP_INT_MIN)))) & ((int)((($l4 | $l10) !== 0)));
if ($t10) { break 1; }
$t11 = __ltu64(-6917529027641081857, $l1);
if ($t11) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l3);
break 6;
} while (false);
do {
$l6 = (int)(($l1 < -6917529027641081856));
$l9 = ($l6) ? ((__shru64($l1, 56)) & 31) : $l9;
$t12 = ($l9 === 0);
if ($t12) { break 1; }
$l6 = ($l6) ? (($l2 + 176) & 0xFFFFFFFF) : $l3;
$t13 = __loadI32($l0);
$l3 = $t13;
do {
$t14 = __ltu64($l4, $l10);
if ($t14) { break 1; }
$t15 = __ltu64((__sub64($l4, $l10)), $l9);
if ($t15) { break 1; }
$t16 = ($l4 < 1);
if ($t16) { break 1; }
$t17 = ($l3 === 0);
if ($t17) { break 1; }
do {
$l5 = ($l9 & 0xFFFFFFFF);
$t18 = ($l5 === 0);
if ($t18) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6, $l5);
} while (false);
__storeI64($l0 + 8, __add64($l10, $l9));
break 2;
} while (false);
__storeI64($l2 + 248, $l4);
__storeI64($l2 + 240, $l10);
__storeI32($l2 + 232, $l3);
$t19 = __loadI32($l0 + 4);
__storeI32($l2 + 236, $t19);
F265::run(($l2 + 24) & 0xFFFFFFFF, (($l2 + 232) & 0xFFFFFFFF), $l6, $l9, 2911014497);
$t20 = __loadI32($l2 + 24);
$l3 = $t20;
$t21 = __loadI32($l2 + 28);
$l6 = $t21;
$t22 = __loadI64($l2 + 32);
$l4 = $t22;
$t23 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t23);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l3);
} while (false);
$t24 = ($l1 < 1);
if ($t24) { break 5; }
$t25 = __loadI64($l2 + 192);
$t26 = ($t25 < 1);
if ($t26) { break 5; }
F61::run(($l2 + 176) & 0xFFFFFFFF);
break 5;
} while (false);
$t27 = __loadI64($l2 + 168);
__storeI64($l2 + 184, $t27);
$t28 = __loadI64($l2 + 160);
__storeI64($l2 + 176, $t28);
$t29 = F2038::run($l1);
$l4 = $t29;
$t30 = !__ltu64(99999999, $l1);
if ($t30) { break 2; }
F2062::run(($l2 + 120) & 0xFFFFFFFF, $l1, $l4);
$t31 = __loadI64($l2 + 128);
__storeI64($l2 + 184, $t31);
$t32 = __loadI64($l2 + 120);
$l1 = $t32;
break 3;
} while (false);
$l3 = (int)(__ltu64($l1, 10));
$l6 = ((((($l1 << (1 & 63)) | $l3) & 0xFFFFFFFF)) + 300393) & 0xFFFFFFFF;
$l10 = ($l3) ? 1 : 2;
$t33 = __loadI64($l0 + 8);
$l1 = $t33;
$t34 = __loadI64($l0 + 16);
$l4 = $t34;
do {
$t35 = __loadI32($l0);
$l3 = $t35;
$t36 = ($l3 === 0);
if ($t36) { break 1; }
$t37 = ($l4 < 1);
if ($t37) { break 1; }
$t38 = __ltu64($l4, $l1);
if ($t38) { break 1; }
$t39 = __ltu64((__sub64($l4, $l1)), $l10);
if ($t39) { break 1; }
do {
$l5 = ($l10 & 0xFFFFFFFF);
$t40 = ($l5 === 0);
if ($t40) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6, $l5);
} while (false);
__storeI64($l0 + 8, __add64($l1, $l10));
break 4;
} while (false);
__storeI64($l2 + 152, $l4);
__storeI64($l2 + 144, $l1);
__storeI32($l2 + 136, $l3);
$t41 = __loadI32($l0 + 4);
__storeI32($l2 + 140, $t41);
F265::run($l2, (($l2 + 136) & 0xFFFFFFFF), $l6, $l10, 2286894327);
$t42 = __loadI32($l2);
$l3 = $t42;
$t43 = __loadI32($l2 + 4);
$l6 = $t43;
$t44 = __loadI64($l2 + 8);
$l1 = $t44;
$t45 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t45);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l3);
break 3;
} while (false);
$t46 = F2039::run(($l1 & 0xFFFFFFFF));
$l1 = __shru64($t46, (__mul64($l4, 56)));
} while (false);
__storeI64($l2 + 176, $l1);
$t47 = !__ltu64($l4, 17);
if ($t47) { break 2; }
F1443::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF, $l4, 2911014497);
$t48 = __loadI64($l2 + 112);
$l1 = $t48;
__storeI64($l2 + 248, $l1);
$t49 = __loadI64($l2 + 104);
$l9 = $t49;
__storeI64($l2 + 240, $l9);
$t50 = __loadI32($l2 + 100);
$l6 = $t50;
__storeI32($l2 + 236, $l6);
$t51 = __loadI32($l2 + 96);
$l3 = $t51;
__storeI32($l2 + 232, $l3);
do {
$t52 = __loadI64($l0 + 16);
$l4 = $t52;
$t53 = __loadI64($l0 + 8);
$l10 = $t53;
$t54 = ((int)(($l4 !== (PHP_INT_MIN)))) & ((int)((($l4 | $l10) !== 0)));
if ($t54) { break 1; }
$t55 = __ltu64(-6917529027641081857, $l1);
if ($t55) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l3);
break 2;
} while (false);
do {
$l6 = (int)(($l1 < -6917529027641081856));
$l9 = ($l6) ? ((__shru64($l1, 56)) & 31) : $l9;
$t56 = ($l9 === 0);
if ($t56) { break 1; }
$l6 = ($l6) ? (($l2 + 232) & 0xFFFFFFFF) : $l3;
$t57 = __loadI32($l0);
$l3 = $t57;
do {
$t58 = __ltu64($l4, $l10);
if ($t58) { break 1; }
$t59 = __ltu64((__sub64($l4, $l10)), $l9);
if ($t59) { break 1; }
$t60 = ($l4 < 1);
if ($t60) { break 1; }
$t61 = ($l3 === 0);
if ($t61) { break 1; }
do {
$l5 = ($l9 & 0xFFFFFFFF);
$t62 = ($l5 === 0);
if ($t62) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6, $l5);
} while (false);
__storeI64($l0 + 8, __add64($l10, $l9));
break 2;
} while (false);
__storeI64($l2 + 216, $l4);
__storeI64($l2 + 208, $l10);
__storeI32($l2 + 200, $l3);
$t63 = __loadI32($l0 + 4);
__storeI32($l2 + 204, $t63);
F265::run(($l2 + 72) & 0xFFFFFFFF, (($l2 + 200) & 0xFFFFFFFF), $l6, $l9, 2911014497);
$t64 = __loadI32($l2 + 72);
$l3 = $t64;
$t65 = __loadI32($l2 + 76);
$l6 = $t65;
$t66 = __loadI64($l2 + 80);
$l4 = $t66;
$t67 = __loadI64($l2 + 88);
__storeI64($l0 + 16, $t67);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l3);
} while (false);
$t68 = ($l1 < 1);
if ($t68) { break 1; }
$t69 = __loadI64($l2 + 248);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F61::run(($l2 + 232) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 256) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1455507248, 72);
throw new \RuntimeException('wasm trap: unreachable');
}
}
