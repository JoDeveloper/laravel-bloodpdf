<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F870 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI328U($l4);
__storeI328($l4, $t0 & 7);
$t1 = __loadI64($l1 + 16);
$l6 = $t1;
$t2 = __loadI64($l1 + 8);
$l7 = $t2;
do {
do {
do {
do {
$t3 = $l2 & 255;
if ($t3) { break 1; }
$l8 = (__shru64($l6, 56)) & 31;
break 2;
} while (false);
$l8 = (__shru64($l6, 56)) & 31;
$l9 = (($l6 < -6917529027641081856)) ? $l8 : $l7;
$t4 = ($l9 !== 0);
if ($t4) { break 2; }
} while (false);
$t5 = __loadI32($l1);
$l3 = (int)(($l6 < -6917529027641081856));
$l2 = ($l3) ? $l1 : $t5;
do {
$l6 = ($l3) ? $l8 : $l7;
$t6 = __ltu64($l6, 2);
if ($t6) { break 1; }
$l3 = ($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = __loadI328S((($l3 + 4294967295) & 0xFFFFFFFF));
$t8 = (__s32($t7) < __s32(0));
if ($t8) { break 1; }
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t9 = __loadI328S($l3);
$t10 = (__s32($t9) < __s32(0));
if ($t10) { break 1; }
__storeI64($l5 + 264, 0);
__storeI64($l5 + 256, 2);
__storeI32($l5 + 248, $l3);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = F659::run(($l5 + 248) & 0xFFFFFFFF);
$l2 = $t11;
$t12 = ($l2 === 1114112);
if ($t12) { break 2; }
$t13 = F2122::run($l4, $l2);
continue 1;
}
} while (false);
$t14 = __loadI64($l1 + 16);
$l6 = $t14;
__storeI64($l5 + 120, $l6);
$t15 = __loadI64($l1 + 8);
__storeI64($l5 + 112, $t15);
$t16 = __loadI64($l1);
__storeI64($l5 + 104, $t16);
do {
do {
$t17 = ($l6 > 0);
if ($t17) { break 1; }
$t18 = ($l6 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F73::run(($l5 + 104) & 0xFFFFFFFF);
$t19 = __loadI64($l5 + 120);
$l6 = $t19;
} while (false);
$t20 = __loadI64($l5 + 112);
$l7 = $t20;
$t21 = __loadI32($l5 + 108);
$l4 = $t21;
$t22 = __loadI32($l5 + 104);
$l2 = $t22;
break 3;
} while (false);
__storeI64($l5 + 240, 0);
__storeI64($l5 + 232, $l6);
__storeI32($l5 + 224, $l2);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = F659::run(($l5 + 224) & 0xFFFFFFFF);
$l2 = $t23;
$t24 = ($l2 === 1114112);
if ($t24) { break 2; }
$t25 = F2122::run($l4, $l2);
continue 1;
}
} while (false);
$t26 = __loadI64($l1 + 16);
$l6 = $t26;
__storeI64($l5 + 96, $l6);
$t27 = __loadI64($l1 + 8);
__storeI64($l5 + 88, $t27);
$t28 = __loadI64($l1);
__storeI64($l5 + 80, $t28);
do {
do {
$t29 = ($l6 > 0);
if ($t29) { break 1; }
$t30 = ($l6 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F73::run(($l5 + 80) & 0xFFFFFFFF);
$t31 = __loadI64($l5 + 96);
$l6 = $t31;
} while (false);
$t32 = __loadI64($l5 + 88);
$l7 = $t32;
$t33 = __loadI32($l5 + 84);
$l4 = $t33;
$t34 = __loadI32($l5 + 80);
$l2 = $t34;
break 2;
} while (false);
F65::run(($l5 + 56) & 0xFFFFFFFF, $l3);
$t35 = __loadI64($l5 + 72);
$l10 = $t35;
__storeI64($l5 + 288, $l10);
$t36 = __loadI64($l5 + 64);
__storeI64($l5 + 280, $t36);
$t37 = __loadI64($l5 + 56);
__storeI64($l5 + 272, $t37);
F831::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 272) & 0xFFFFFFFF);
$t38 = __loadI64($l5 + 48);
$l7 = $t38;
$t39 = __loadI64($l5 + 40);
$l8 = $t39;
$t40 = __loadI32($l5 + 36);
$l11 = $t40;
$t41 = __loadI32($l5 + 32);
$l3 = $t41;
do {
$t42 = ($l10 < 1);
if ($t42) { break 1; }
F64::run(($l5 + 272) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 300, $l11);
__storeI32($l5 + 296, $l3);
__storeI64($l5 + 312, $l7);
__storeI64($l5 + 304, $l8);
do {
do {
$l10 = __shru64($l7, 56);
$t43 = __ltu64(1, ((($l7 < -6917529027641081856)) ? ($l10 & 30) : $l8));
if ($t43) { break 1; }
$l3 = 0;
$t44 = ($l7 < 1);
if ($t44) { break 2; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
$t45 = F66::run(($l5 + 296) & 0xFFFFFFFF, 1248192);
$l11 = $t45;
$t46 = F66::run(($l5 + 296) & 0xFFFFFFFF, 1229928);
$l12 = $t46;
do {
$t47 = $l11 & 1;
if ($t47) { break 1; }
$t48 = $l12 & 1;
if ($t48) { break 1; }
$l3 = 0;
$t49 = ($l7 < 1);
if ($t49) { break 2; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l11 = (int)(($l7 < -6917529027641081856));
$t50 = ((($l11) ? ($l10 & 31) : $l8) !== 2);
if ($t50) { break 1; }
$l3 = 1;
$t51 = ($l7 < 1);
if ($t51) { break 2; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t52 = __loadI328U((((($l11) ? (($l5 + 296) & 0xFFFFFFFF) : $l3) + 2) & 0xFFFFFFFF));
$l3 = $t52;
$t53 = ($l3 !== 45);
if ($t53) { break 1; }
$l3 = 1;
$t54 = ($l7 < 1);
if ($t54) { break 2; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t55 = ($l7 < 1);
if ($t55) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$l3 = (int)(($l3 === 95));
} while (false);
F97::run(($l5 + 200) & 0xFFFFFFFF, $l9);
$t56 = __loadI32($l1);
$l1 = (($l6 < -6917529027641081856)) ? $l1 : $t56;
do {
do {
do {
do {
$t57 = (($l2 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t57 === 0) { break 1; } elseif ($t57 === 1) { break 2; } elseif ($t57 === 2) { break 3; } else { break 1; }
} while (false);
__storeI64($l5 + 192, 0);
__storeI64($l5 + 184, $l9);
__storeI32($l5 + 176, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = F659::run(($l5 + 176) & 0xFFFFFFFF);
$l2 = $t58;
$t59 = ($l2 === 1114112);
if ($t59) { break 4; }
F2123::run(($l5 + 200) & 0xFFFFFFFF, $l2, $l3);
$t60 = F2122::run($l4, $l2);
continue 1;
}
} while (false);
__storeI64($l5 + 168, 0);
__storeI64($l5 + 160, $l9);
__storeI32($l5 + 152, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = F659::run(($l5 + 152) & 0xFFFFFFFF);
$l2 = $t61;
$t62 = ($l2 === 1114112);
if ($t62) { break 3; }
$l1 = 305;
do {
$t63 = $l3 & ((int)(($l2 === 73)));
if ($t63) { break 1; }
do {
$t64 = ((($l2 + 4294967231) & 0xFFFFFFFF) < 26);
if ($t64) { break 1; }
do {
$t65 = ($l2 === 215);
if ($t65) { break 1; }
$t66 = ((($l2 + 4294967104) & 0xFFFFFFFF) < 31);
if ($t66) { break 2; }
} while (false);
$t67 = ((($l2 + 4294966256) & 0xFFFFFFFF) < 32);
if ($t67) { break 1; }
$t68 = ((int)(($l2 !== 930))) & ((int)(((($l2 + 4294966383) & 0xFFFFFFFF) < 27)));
if ($t68) { break 1; }
do {
$t69 = ((($l2 + 4294966392) & 0xFFFFFFFF) >= 3);
if ($t69) { break 1; }
$l1 = ($l2 + 37) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t70 = (($l2 & 2097150) !== 910);
if ($t70) { break 1; }
$l1 = ($l2 + 63) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t71 = (($l2 & 2097136) !== 1024);
if ($t71) { break 1; }
$l1 = $l2 | 80;
break 3;
} while (false);
$l1 = 105;
do {
$t72 = ($l2 === 304);
if ($t72) { break 1; }
$l1 = $l2;
$t73 = ($l2 > 65535);
if ($t73) { break 1; }
$l1 = 1230142;
$l6 = -2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l6, 2);
$t74 = !__ltu64(17, $l6);
if ($t74) { break 1; }
$l1 = $l2;
break 3;
} while (false);
$t75 = __loadI3216U($l1);
$l11 = $t75;
$l12 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l12;
$t76 = ($l11 !== ($l2 & 65535));
if ($t76) { continue 1; }
break;
}
$t77 = __loadI3216U((($l12 + 4294967290) & 0xFFFFFFFF));
$l1 = $t77;
} while (false);
$t78 = ($l2 < 128);
if ($t78) { break 2; }
$t79 = ($l1 !== $l2);
if ($t79) { break 2; }
do {
$t80 = F2124::run($l2, 0);
$l1 = $t80;
$t81 = ($l1 > 1114111);
if ($t81) { break 1; }
$t82 = ((($l1 + 4294909952) & 0xFFFFFFFF) < 4294965248);
if ($t82) { break 3; }
} while (false);
F51::run(929531700, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l2 + 32) & 0xFFFFFFFF;
} while (false);
F953::run(($l5 + 200) & 0xFFFFFFFF, $l1);
$t83 = F2122::run($l4, $l2);
continue 1;
}
} while (false);
__storeI64($l5 + 144, 0);
__storeI64($l5 + 136, $l9);
__storeI32($l5 + 128, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = F659::run(($l5 + 128) & 0xFFFFFFFF);
$l2 = $t84;
$t85 = ($l2 === 1114112);
if ($t85) { break 2; }
do {
$t86 = F2122::run($l4, $l2);
$t87 = (($t86 & 1) === 0);
if ($t87) { break 1; }
do {
do {
$t88 = ($l2 === 223);
if ($t88) { break 1; }
$t89 = ($l2 === 329);
if ($t89) { break 1; }
$t90 = ($l2 === 496);
if ($t90) { break 1; }
$t91 = ($l2 === 912);
if ($t91) { break 1; }
$t92 = ($l2 === 944);
if ($t92) { break 1; }
$t93 = ((($l2 + 4294903040) & 0xFFFFFFFF) >= 24);
if ($t93) { break 2; }
} while (false);
F953::run(($l5 + 200) & 0xFFFFFFFF, $l2);
continue 3;
} while (false);
do {
$l1 = ($l2 + 4294966844) & 0xFFFFFFFF;
$t94 = ($l1 >= 9);
if ($t94) { break 1; }
F953::run(($l5 + 200) & 0xFFFFFFFF, ((($l2 - (__remu(($l1 & 255), 3))) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF);
continue 3;
} while (false);
do {
$t95 = ((($l2 + 4294966799) & 0xFFFFFFFF) > 2);
if ($t95) { break 1; }
F953::run(($l5 + 200) & 0xFFFFFFFF, 498);
continue 3;
} while (false);
F2123::run(($l5 + 200) & 0xFFFFFFFF, $l2, 0);
continue 2;
} while (false);
F953::run(($l5 + 200) & 0xFFFFFFFF, $l2);
continue 1;
}
} while (false);
F267::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 200) & 0xFFFFFFFF);
$t96 = __loadI64($l5 + 24);
$l6 = $t96;
$t97 = __loadI64($l5 + 16);
$l7 = $t97;
$t98 = __loadI32($l5 + 12);
$l4 = $t98;
$t99 = __loadI32($l5 + 8);
$l2 = $t99;
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l4);
__storeI64($l0 + 8, $l7);
__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
}
}
