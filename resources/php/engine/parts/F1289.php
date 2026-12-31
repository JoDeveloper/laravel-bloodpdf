<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1289 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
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
$l28 = 0.0;
$l29 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$l3 = (__ltu64($l4, $l5)) ? $l5 : $l4;
$l12 = ($l2 + 12) & 0xFFFFFFFF;
$l13 = $l7 * (0.5);
$t0 = __loadI64($l9 + 16);
$l14 = $t0;
$t1 = __loadI64($l9 + 8);
$l5 = $t1;
$l15 = __mul32((($l1 & 0xFFFFFFFF)), 1384);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l12 + (__mul32((($l4 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l16;
$t2 = ($l3 === $l4);
if ($t2) { break 2; }
$t3 = ($l11 === $l4);
if ($t3) { break 3; }
$l16 = ($l2 + 20) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
$t4 = __loadI3216U($l2);
$l17 = $t4;
$t5 = ($l17 === 65535);
if ($t5) { continue 1; }
break;
}
do {
do {
$t6 = $l17;
if ($t6) { break 1; }
$l2 = ($l2 + 4294967284) & 0xFFFFFFFF;
$t7 = __loadI32($l2);
F1283::run($l0, $t7);
$l17 = 0;
break 2;
} while (false);
$l2 = ($l16 + 4294967264) & 0xFFFFFFFF;
} while (false);
$t8 = __loadI64($l0 + 32);
$l18 = $t8;
$t9 = !__ltu64($l1, $l18);
if ($t9) { break 3; }
$t10 = __loadI32($l0 + 24);
$l19 = $t10;
$l16 = ($l19 + $l15) & 0xFFFFFFFF;
$t11 = F738::run($l16, $l17);
$l20 = $t11;
$t12 = __loadI328U($l2 + 16);
$t13 = $t12;
if ($t13) { break 4; }
$l21 = 0;
$l22 = 0;
do {
$t14 = __loadI3216U($l16 + 696);
$t15 = ($l17 >= $t14);
if ($t15) { break 1; }
do {
do {
do {
$t16 = __loadI3216U($l16 + 692);
$l23 = $t16;
$t17 = $l23;
if ($t17) { break 1; }
$l21 = 0;
break 2;
} while (false);
$l24 = $l17;
$t18 = __loadI6432U($l16 + 640);
$l25 = $t18;
$t19 = __loadI32($l16 + 40);
$l26 = $t19;
$t20 = __loadI64($l16 + 48);
$l27 = $t20;
do {
do {
$t21 = __loadI3216U($l16 + 694);
$t22 = $t21;
if ($t22) { break 1; }
$l21 = 0;
$l22 = 0;
$l25 = __add64(($l24 << (1 & 63)), $l25);
$t23 = __ltu64($l27, (__add64($l25, 4)));
if ($t23) { break 5; }
$t24 = F724::run($l26, $l27, $l25);
$l24 = ($t24 & 65535) << (1 & 63);
$t25 = F724::run($l26, $l27, __add64($l25, 2));
$l25 = ($t25 & 65535) << (1 & 63);
break 2;
} while (false);
$l21 = 0;
$l22 = 0;
$l25 = __add64(($l24 << (2 & 63)), $l25);
$t26 = __ltu64($l27, (__add64($l25, 8)));
if ($t26) { break 4; }
$t27 = F723::run($l26, $l27, $l25);
$l24 = $t27;
$t28 = F723::run($l26, $l27, __add64($l25, 4));
$l25 = $t28;
} while (false);
$l21 = 0;
$t29 = __ltu64($l24, $l25);
if ($t29) { break 2; }
} while (false);
$l22 = 0;
break 2;
} while (false);
$l22 = 0;
$t30 = __ltu64((__sub64($l25, $l24)), 10);
if ($t30) { break 1; }
$l21 = 0;
$l22 = 0;
$t31 = __loadI6432U($l16 + 648);
$l24 = __add64($l24, $t31);
$t32 = __ltu64($l27, (__add64($l24, 10)));
if ($t32) { break 1; }
$t33 = F724::run($l26, $l27, __add64($l24, 2));
$t34 = F724::run($l26, $l27, __add64($l24, 6));
$l22 = \unpack('q', \pack('e', (__fdiv((((((float)__s32((__s16_32($t33 & 65535)))) + ((float)__s32((__s16_32($t34 & 65535))))) * (0.5)) * (1000.0)), ((float)$l23)))))[1];
$l21 = 1;
} while (false);
do {
$t35 = ($l21 !== 1);
if ($t35) { break 1; }
$l28 = $l13 - (\unpack('e', \pack('q', $l22))[1]);
break 6;
} while (false);
$l16 = $l20 & 65535;
$l28 = ($l16) ? (($l7 - ((float)$l16)) * (0.5)) : $l7;
break 5;
} while (false);
$__bloodpdfEngineG0 = ($l10 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(2049599813, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2049599813, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t36 = __loadF32($l2 + 4);
$l28 = $t36;
} while (false);
do {
$t37 = __loadI64($l0 + 40);
$t38 = ($t37 !== 0);
if ($t38) { break 1; }
__storeI64($l10 + 56, 0);
__storeI64($l10 + 72, 0);
__storeI64($l10 + 64, $l18);
__storeI32($l10 + 56, $l19);
F237::run(($l10 + 56) & 0xFFFFFFFF, $l18, $l18, 4099199627);
$t39 = __loadI32($l10 + 56);
$l19 = $t39;
__storeI32($l0 + 24, $l19);
$t40 = __loadI64($l10 + 64);
__storeI64($l0 + 32, $t40);
$t41 = __loadI64($l10 + 72);
__storeI64($l0 + 40, $t41);
} while (false);
$l29 = __f32(($l8 * (__fdiv(($l6 + $l28), (1000.0)))));
$t42 = F240::run(($l19 + $l15) & 0xFFFFFFFF, $l17, 0, 65535);
$l17 = $t42;
$t43 = __loadI32($l9);
$l16 = $t43;
do {
$t44 = __ltu64($l5, $l14);
if ($t44) { break 1; }
F68::run(($l10 + 40) & 0xFFFFFFFF, $l16, $l5, $l14, 4, 4099199627);
$t45 = __loadI32($l10 + 40);
$l16 = $t45;
$t46 = __loadI64($l10 + 48);
$l14 = $t46;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l16);
} while (false);
__storeF32((($l16 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l29);
$t47 = __loadF32($l2 + 8);
$l29 = __f32(($l8 * (__fdiv($t47, (1000.0)))));
do {
$l21 = __add64($l5, 1);
$t48 = __ltu64($l21, $l14);
if ($t48) { break 1; }
F68::run(($l10 + 24) & 0xFFFFFFFF, $l16, $l21, $l14, 4, 4099199627);
$t49 = __loadI32($l10 + 24);
$l16 = $t49;
$t50 = __loadI64($l10 + 32);
$l14 = $t50;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l16);
} while (false);
__storeF32((($l16 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l29);
$l29 = __f32((float)($l17 & 65535));
$t51 = __loadI32($l9);
$l2 = $t51;
do {
$l21 = __add64($l5, 2);
$t52 = __ltu64($l21, $l14);
if ($t52) { break 1; }
F68::run(($l10 + 8) & 0xFFFFFFFF, $l2, $l21, $l14, 4, 4099199627);
$t53 = __loadI32($l10 + 8);
$l2 = $t53;
$t54 = __loadI64($l10 + 16);
$l14 = $t54;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l14);
__storeI32($l9, $l2);
} while (false);
$l5 = __add64($l5, 3);
__storeI64($l9 + 8, $l5);
__storeF32((($l2 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l29);
continue 1;
}
}
}
