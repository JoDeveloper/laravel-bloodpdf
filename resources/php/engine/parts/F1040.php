<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1040 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadI328U($l5 + 3);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l7 = 0;
do {
$t2 = __loadI64((($l1 + 80) & 0xFFFFFFFF));
$t3 = ($t2 !== 0);
if ($t3) { break 1; }
$t4 = __loadI64((($l1 + 64) & 0xFFFFFFFF));
$l8 = $t4;
$t5 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
$t6 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t5) === 0);
if ($t6) { break 2; }
} while (false);
$l9 = (int)(($l4 <= (0.125)));
$l8 = ($l9) ? 1 : 37;
$l10 = 8;
$l11 = 0;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l8 === $l7);
if ($t7) { break 2; }
__copy($__bloodpdfEngineM, ($l6 + 144) & 0xFFFFFFFF, $l1, 240);
F97::run(($l6 + 144) & 0xFFFFFFFF);
__storeI328($l6 + 371, 1);
__storeI32($l6 + 356, 0);
__storeI328($l6 + 360, 0);
__storeI64($l6 + 361, -4294967296);
$t8 = __loadF64($l6 + 288);
$l13 = $l2 + $t8;
__storeF64($l6 + 288, $l13);
$t9 = __loadF64($l6 + 296);
$l14 = $l3 + $t9;
__storeF64($l6 + 296, $l14);
do {
$t10 = $l9;
if ($t10) { break 1; }
do {
do {
$l15 = __u64tof($l7);
$l16 = (__fdiv(($l15 + (0.5)), (-37.0))) + (1.0);
$l17 = \unpack('q', \pack('e', $l16))[1];
$t11 = __ltu64(-9218868437227405312, (__add64($l17, -9218868437227405312)));
if ($t11) { break 1; }
$t12 = (($l17 > -1)) ? $l16 : (NAN);
$l17 = $l17 & 9223372036854775807;
$l16 = (__ltu64(9218868437227405312, $l17)) ? $l16 : ((($l17 === 0)) ? (-INF) : $t12);
break 2;
} while (false);
F706::run(($l6 + 72) & 0xFFFFFFFF, $l16);
$t13 = __loadF64($l6 + 72);
$l16 = $t13;
$t14 = __loadF64($l6 + 88);
$t15 = __loadF64($l6 + 80);
$l16 = ($l16 * (0.693147175014019)) + (($t14 + $t15) + (($l16 * (5.545926273775592E-9)) + ($l16 * (2.3190468138462996E-17))));
} while (false);
$l15 = $l15 * (2.399963229728653);
$t16 = F323::run($l15);
$l16 = $l4 * (sqrt(($l16 * (-2.0))));
__storeF64($l6 + 288, $l13 + ($t16 * $l16));
$t17 = F332::run($l15);
$l13 = $t17;
__storeI3216($l6 + 368, 9);
__storeF64($l6 + 296, $l14 + ($l16 * $l13));
} while (false);
do {
$t18 = __ltu64($l7, $l11);
if ($t18) { break 1; }
F68::run(($l6 + 56) & 0xFFFFFFFF, $l12, $l7, $l11, 584, 2999661661);
$t19 = __loadI32($l6 + 56);
$l12 = $t19;
$t20 = __loadI64($l6 + 64);
$l11 = $t20;
} while (false);
$l18 = ($l12 + $l10) & 0xFFFFFFFF;
__storeI328((($l18 + 4294967288) & 0xFFFFFFFF), 23);
__copy($__bloodpdfEngineM, $l18, ($l6 + 144) & 0xFFFFFFFF, 240);
$l7 = __add64($l7, 1);
$l10 = ($l10 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t21 = __loadF64($l1 + 152);
$l16 = $l3 + $t21;
$t22 = __loadF64($l1 + 144);
$l3 = $l2 + $t22;
$t23 = __loadF64($l1 + 160);
$l13 = ($l4 * (3.0)) + ($t23 * (1.5));
$l14 = $l13 + $l13;
$t24 = __loadF64($l1 + 184);
$l2 = $t24;
$t25 = __loadI32($l0);
$l18 = $t25;
do {
$t26 = __loadI64($l0 + 8);
$l7 = $t26;
$t27 = __loadI64($l0 + 16);
$l17 = $t27;
$t28 = __ltu64($l7, $l17);
if ($t28) { break 1; }
F68::run(($l6 + 40) & 0xFFFFFFFF, $l18, $l7, $l17, 584, 2999661661);
$t29 = __loadI32($l6 + 40);
$l18 = $t29;
$t30 = __loadI64($l6 + 48);
$l17 = $t30;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l17);
__storeI32($l0, $l18);
} while (false);
$l16 = $l16 - $l13;
$l13 = $l3 - $l13;
$l3 = $l2 + $l14;
$l10 = ($l18 + (__mul32((($l7 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l10 + 32, $l11);
__storeI64($l10 + 24, $l8);
__storeI32($l10 + 20, 0);
__storeI32($l10 + 16, $l12);
__storeI328($l10 + 8, 1);
__storeI328($l10, 9);
__storeI64($l6 + 112, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 136, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 104, 0);
$t31 = __loadI32($l5);
$l1 = $t31;
do {
$l8 = __add64($l7, 1);
$t32 = __ltu64($l8, $l17);
if ($t32) { break 1; }
F68::run(($l6 + 24) & 0xFFFFFFFF, $l18, $l8, $l17, 584, 2999661661);
$t33 = __loadI32($l6 + 24);
$l18 = $t33;
$t34 = __loadI64($l6 + 32);
$l11 = $t34;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l18);
} while (false);
$l10 = ($l18 + (__mul32((($l8 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeF64($l10 + 32, $l14);
__storeF64($l10 + 24, $l3);
__storeF64($l10 + 16, $l16);
__storeF64($l10 + 8, $l13);
__storeI328($l10, 15);
$t35 = __loadI64($l6 + 128);
__storeI64($l10 + 56, $t35);
$t36 = __loadI64($l6 + 120);
__storeI64($l10 + 48, $t36);
$t37 = __loadI64($l6 + 112);
__storeI64($l10 + 40, $t37);
$t38 = __loadI64($l6 + 136);
$l8 = $t38;
__storeI64($l10 + 80, -4647714812233515008);
__storeI64($l10 + 72, -4647714812233515008);
__storeI64($l10 + 64, $l8);
$t39 = __loadI64($l6 + 104);
$l8 = $t39;
$t40 = __loadI64($l6 + 96);
$l11 = $t40;
__storeI32($l10 + 104, $l1);
__storeI64($l10 + 88, $l11);
__storeI64($l10 + 96, $l8);
$t41 = __loadI32($l0);
$l10 = $t41;
do {
$l8 = __add64($l7, 2);
$t42 = __loadI64($l0 + 16);
$l11 = $t42;
$t43 = __ltu64($l8, $l11);
if ($t43) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l10, $l8, $l11, 584, 2999661661);
$t44 = __loadI32($l6 + 8);
$l10 = $t44;
$t45 = __loadI64($l6 + 16);
$l11 = $t45;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l10);
} while (false);
__storeI64($l0 + 8, __add64($l7, 3));
__storeI328((($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 10);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 384) & 0xFFFFFFFF;
}
}
