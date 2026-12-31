<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1722 {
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
$l6 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F238::run(($l6 + 208) & 0xFFFFFFFF, $l4, $l5);
$t0 = __loadI32($l6 + 208);
$l7 = $t0;
$t1 = __loadI64($l6 + 216);
$l8 = $t1;
$t2 = F1853::run($l4, $l7, $l8);
$l9 = $t2;
$t3 = __loadI64($l4 + 8);
$l10 = $t3;
$t4 = __loadI64($l4 + 16);
$l11 = $t4;
F273::run(($l6 + 208) & 0xFFFFFFFF, $l4, $l5);
$l12 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l10;
$t5 = __loadI64($l6 + 216);
$l13 = $t5;
$t6 = __loadI32($l6 + 208);
$l14 = $t6;
$l15 = $l5;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = (($l14 & 4294967294) !== 8204);
if ($t7) { break 2; }
$l10 = __add64($l15, $l13);
$t8 = __ltu64($l10, $l15);
if ($t8) { break 3; }
$t9 = !__ltu64($l10, $l12);
if ($t9) { break 2; }
F273::run(($l6 + 208) & 0xFFFFFFFF, $l4, $l10);
$t10 = __loadI64($l6 + 216);
$l13 = $t10;
$t11 = __loadI32($l6 + 208);
$l14 = $t11;
$l15 = $l10;
continue 1;
}
} while (false);
$t12 = __loadI32($l3 + 1848);
$l16 = $t12;
$t13 = __loadI64((($l3 + 1856) & 0xFFFFFFFF));
$l17 = $t13;
$t14 = __loadI3216U($l3 + 2828);
$l18 = $t14;
$t15 = __loadI328U($l3 + 2865);
$l19 = $t15;
$t16 = F1146::run($l1, $l2, $l16, $l17, $l18, $l19, $l14);
$l20 = $t16;
$t17 = !__ltu64($l8, $l9);
if ($t17) { break 10; }
$t18 = __ltu64($l9, $l5);
if ($t18) { break 2; }
$t19 = __ltu64($l12, $l9);
if ($t19) { break 2; }
$t20 = __loadI32($l4);
$l14 = (($l11 < -6917529027641081856)) ? $l4 : $t20;
do {
$t21 = ($l5 === $l12);
if ($t21) { break 1; }
$t22 = __loadI328S((($l14 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t23 = (__s32($t22) <= __s32(4294967231));
if ($t23) { break 4; }
} while (false);
do {
$t24 = ($l9 === $l12);
if ($t24) { break 1; }
$t25 = __loadI328S((($l14 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t26 = (__s32($t25) <= __s32(4294967231));
if ($t26) { break 5; }
} while (false);
__storeI64($l6 + 24, -5764607523034234880);
__storeI32($l6 + 12, 0);
__storeI64($l6 + 16, __sub64($l9, $l5));
__storeI32($l6 + 8, ($l14 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF);
F1362::run(($l6 + 280) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, 3);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, 262270);
$t27 = F210::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF);
$l14 = $t27;
$t28 = __loadI32($l6 + 280);
$l21 = $t28;
$t29 = __loadI64($l6 + 288);
$l13 = $t29;
$l22 = (($l13 === 0)) ? 437376 : $l21;
$l23 = ($l6 + 44) & 0xFFFFFFFF;
$t30 = __loadI64($l1 + 32);
$l15 = $t30;
__storeI3216($l6 + 278, 1);
$l24 = (($l6 + 208) & 0xFFFFFFFF) | 1;
$l25 = $l14 ^ 4294967295;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l5 === 2);
if ($t31) { break 9; }
$l11 = __add64($l5, 1);
$l10 = 0;
$l14 = 0;
$t32 = __loadI328U((((($l6 + 278) & 0xFFFFFFFF) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l26 = $t32;
$l27 = $l26 & 255;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t33 = ($l15 !== $l10);
if ($t33) { break 1; }
$l5 = $l11;
continue 3;
} while (false);
do {
do {
$t34 = __loadI32($l1 + 24);
$l3 = ($t34 + $l14) & 0xFFFFFFFF;
$t35 = __loadI328U((($l3 + 1375) & 0xFFFFFFFF));
$t36 = ($t35 !== $l27);
if ($t36) { break 1; }
do {
$t37 = F1856::run($l3, $l22, $l13, 0);
$l29 = $t37;
$t38 = ($l25 | ((int)((($l29 & 65535) !== 0)))) & 1;
if ($t38) { break 1; }
$t39 = F1856::run($l3, $l22, $l13, 1);
$l29 = $t39;
} while (false);
$t40 = (($l29 & 65535) === 0);
if ($t40) { break 1; }
$t41 = F738::run($l3, $l29);
$t42 = (($t41 & 65535) === 0);
if ($t42) { break 1; }
$t43 = (($l26 & 1) === 0);
if ($t43) { break 2; }
F722::run(($l6 + 208) & 0xFFFFFFFF, $l3, $l10);
$t44 = __loadI328U($l6 + 208);
$l30 = $t44;
__copy($__bloodpdfEngineM, ($l6 + 37) & 0xFFFFFFFF, $l24, 63);
$t45 = ($l30 !== 1);
if ($t45) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 152) & 0xFFFFFFFF, $l23, 56);
__storeI64($l6 + 144, 0);
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 0);
__storeI32($l6 + 100, 4278190080);
$t46 = F1632::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF, $l3, $l29, 0.0, 0.0, 1.0, ($l6 + 100) & 0xFFFFFFFF);
$l3 = $t46;
$t47 = __loadI32($l6 + 128);
$t48 = __loadI64($l6 + 136);
$t49 = __loadI64($l6 + 144);
F1855::run($t47, $t48, $t49);
$t50 = $l3 & 1;
if ($t50) { break 9; }
} while (false);
$l10 = __add64($l10, 1);
$l14 = ($l14 + 1384) & 0xFFFFFFFF;
$l28 = ($l28 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
$t51 = __loadI64($l6 + 296);
$t52 = ($t51 === 0);
if ($t52) { break 7; }
break 6;
} while (false);
F38::run(817526842, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1226677753, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1226677753, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1226677753, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = __loadI64($l6 + 296);
$t54 = ($t53 === 0);
if ($t54) { break 2; }
} while (false);
F70::run($l21);
} while (false);
do {
$l14 = ($l28 + 14) & 0xFFFFFFFF;
$t55 = ($l14 < $l28);
if ($t55) { break 1; }
$l13 = $l29 & 65535;
$l10 = ($l14 << (32 & 63)) | 1;
break 3;
} while (false);
F38::run(1237494333, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t56 = __loadI64($l6 + 296);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
F70::run($l21);
} while (false);
$l10 = 0;
$l13 = 0;
} while (false);
do {
$t58 = (($l10 & 255) !== 1);
if ($t58) { break 1; }
$l20 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$l3 = ($l13 & 0xFFFFFFFF);
break 5;
} while (false);
F238::run(($l6 + 208) & 0xFFFFFFFF, $l4, $l8);
$t59 = __loadI64($l6 + 216);
$l10 = $t59;
do {
do {
$t60 = __loadI32($l6 + 208);
$l14 = $t60;
$t61 = ($l14 === 65039);
if ($t61) { break 1; }
$l9 = $l10;
break 2;
} while (false);
$t62 = !__ltu64($l10, $l9);
if ($t62) { break 2; }
F238::run(($l6 + 208) & 0xFFFFFFFF, $l4, $l10);
$t63 = __loadI64($l6 + 216);
$l9 = $t63;
$t64 = __loadI32($l6 + 208);
$l14 = $t64;
} while (false);
do {
$t65 = ((($l14 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t65) { break 1; }
$t66 = ($l14 !== 8419);
if ($t66) { break 2; }
} while (false);
$l3 = 0;
$t67 = ($l20 < 14);
if ($t67) { break 3; }
$t68 = F1147::run($l1, $l20, $l7);
$t69 = (($t68 & 1) === 0);
if ($t69) { break 3; }
$l10 = __add64($l20, -14);
$t70 = !__ltu64($l10, $l15);
if ($t70) { break 2; }
$t71 = __loadI32($l1 + 24);
$t72 = F183::run(($t71 + (__mul32((($l10 & 0xFFFFFFFF)), 1384))) & 0xFFFFFFFF, $l7);
$l3 = $t72;
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = 0;
$l9 = $l8;
$t73 = !__ltu64($l9, $l12);
if ($t73) { break 4; }
F238::run(($l6 + 208) & 0xFFFFFFFF, $l4, $l9);
$t74 = __loadI32($l6 + 208);
$l14 = $t74;
$t75 = __loadI64($l6 + 216);
$l8 = $t75;
$t76 = F1853::run($l4, $l14, $l8);
$t77 = __ltu64($l8, $t76);
if ($t77) { break 4; }
$t78 = ((($l14 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t78) { break 4; }
$t79 = ($l14 === 8419);
if ($t79) { break 4; }
$t80 = ((($l14 + 4294959090) & 0xFFFFFFFF) > 4294967293);
if ($t80) { continue 1; }
do {
$t81 = F184::run($l14);
$t82 = (($t81 & 1) === 0);
if ($t82) { break 1; }
$t83 = F1147::run($l1, $l20, $l14);
$t84 = $t83 & 1;
if ($t84) { continue 2; }
} while (false);
$t85 = F1146::run($l1, $l2, $l16, $l17, $l18, $l19, $l14);
$t86 = ($t85 !== $l20);
if ($t86) { break 4; }
continue 1;
}
} while (false);
F41::run(1226677753, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l8;
} while (false);
__storeI3216($l0 + 16, $l3);
__storeI64($l0 + 8, $l9);
__storeI32($l0, $l20);
$__bloodpdfEngineG0 = ($l6 + 304) & 0xFFFFFFFF;
}
}
