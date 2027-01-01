<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2038 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l8 = ($__bloodpdfEngineG0 - 1328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI32($l2 + 40);
$l9 = $t0;
$t1 = __loadI64($l2 + 48);
$l10 = $t1;
$l11 = (($l10 === 0)) ? 1298368 : $l9;
$t2 = __loadI64($l1 + 8);
$l12 = $t2;
$t3 = __loadI64($l1 + 16);
$l13 = $t3;
$l14 = $l13;
$l15 = 0;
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
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !__ltu64($l15, $l14);
if ($t4) { break 2; }
$l16 = __add64($l15, $l14);
$t5 = __ltu64($l16, $l15);
if ($t5) { break 3; }
$l16 = __shru64($l16, 1);
F20::run($l8, $l16, 0, 6, 0);
$t6 = __loadI64($l8 + 8);
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 4; }
$t8 = __loadI64($l8);
$l17 = __add64($l12, $t8);
$t9 = __ltu64($l17, $l12);
if ($t9) { break 5; }
$t10 = F259::run($l11, $l10, $l17);
$l18 = (int)((($t10 & 65535) < ($l3 & 65535)));
$l15 = ($l18) ? (__add64($l16, 1)) : $l15;
$l14 = ($l18) ? $l14 : $l16;
continue 1;
}
} while (false);
F20::run(($l8 + 16) & 0xFFFFFFFF, $l15, 0, 6, 0);
$t11 = __loadI64($l8 + 24);
$t12 = (((int)(($t11 === 0))) === 0);
if ($t12) { break 4; }
$t13 = __loadI64($l8 + 16);
$l14 = __add64($l12, $t13);
$t14 = __ltu64($l14, $l12);
if ($t14) { break 5; }
$l18 = 0;
$t15 = ($l15 === $l13);
if ($t15) { break 7; }
$t16 = F259::run($l11, $l10, $l14);
$t17 = (($t16 & 65535) !== ($l3 & 65535));
if ($t17) { break 7; }
$l15 = __add64($l14, 2);
$t18 = __ltu64($l15, $l14);
if ($t18) { break 8; }
$t19 = F259::run($l11, $l10, $l15);
$l3 = $t19;
$l15 = __add64($l14, 4);
$t20 = __ltu64($l15, $l14);
if ($t20) { break 9; }
$t21 = F259::run($l11, $l10, $l15);
$l19 = $t21;
$t22 = (((($l19 + 4294967167) & 0xFFFFFFFF) & 65535) < 65408);
if ($t22) { break 7; }
$l14 = $l19 & 65535;
$l15 = $l3 & 65535;
$t23 = __loadI64($l1 + 32);
$t24 = __ltu64($t23, (__add64($l14, $l15)));
if ($t24) { break 7; }
__storeI64($l8 + 1304, 0);
__storeI64($l8 + 1312, 0);
__storeI64($l8 + 1320, 0);
$l12 = $l15 << (2 & 63);
$t25 = __loadI3216U($l2 + 768);
$l6 = __fdiv($l6, ((float)$t25));
$t26 = __loadI32($l7);
$l20 = $t26;
$l21 = __fdiv(((float)($l20 >> (24 & 31))), (255.0));
$t27 = __loadI64($l1 + 40);
$l22 = $t27;
$t28 = __loadI64($l1 + 48);
$l23 = $t28;
$l7 = ($l8 + 1288) & 0xFFFFFFFF;
$l24 = ($l8 + 1208) & 0xFFFFFFFF;
$t29 = __loadI64($l1 + 24);
$l13 = $t29;
$l17 = 32768;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l14 === 0);
if ($t30) { break 3; }
$l15 = __add64($l13, $l12);
$t31 = __ltu64($l15, $l13);
if ($t31) { break 13; }
$l16 = __add64($l15, 2);
$t32 = __ltu64($l16, $l15);
if ($t32) { break 14; }
$t33 = F259::run($l11, $l10, $l16);
$l18 = $t33;
__storeI328($l8 + 1088, 0);
__storeI328($l8 + 688, 0);
__storeI328($l8 + 1008, 0);
__storeI328($l8 + 1168, 0);
__storeI328($l8 + 848, 0);
__fill($__bloodpdfEngineM, $l24, 0, 48);
__storeI32($l7 + 7, 0);
__storeI64($l7, 0);
__storeI3216($l8 + 1299, 0);
__storeI64($l8 + 1256, 4607182418800017408);
__storeI328($l8 + 1301, 0);
__storeI64($l8 + 1280, 4607182418800017408);
__storeI64($l8 + 1272, 4607182418800017408);
__storeI64($l8 + 1264, 0);
do {
do {
$t34 = (($l18 & 65535) !== 65535);
if ($t34) { break 1; }
__storeI32($l8 + 1289, $l20);
__storeI328($l8 + 1288, 1);
break 2;
} while (false);
do {
$l16 = $l18 & 65535;
$t35 = __ltu64($l16, $l23);
if ($t35) { break 1; }
F1530::run(($l8 + 688) & 0xFFFFFFFF);
$t36 = __loadI32($l8 + 1304);
$t37 = __loadI64($l8 + 1312);
$t38 = __loadI64($l8 + 1320);
F2314::run($t36, $t37, $t38);
$l18 = 0;
break 12;
} while (false);
$l16 = __add64($l22, ($l16 << (2 & 63)));
$t39 = __ltu64($l16, $l22);
if ($t39) { break 16; }
$l25 = __add64($l16, 2);
$t40 = __ltu64($l25, $l16);
if ($t40) { break 17; }
$t41 = !__ltu64($l25, $l10);
if ($t41) { break 18; }
$l26 = __add64($l16, 3);
$t42 = !__ltu64($l26, $l10);
if ($t42) { break 19; }
__storeF64($l8 + 1272, $l21);
$l18 = ($l9 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t43 = __loadI328U($l18);
$l3 = $t43;
$t44 = __loadI328U((($l9 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t44;
__storeI328($l8 + 1288, 1);
$t45 = __loadI328U((($l18 + 1) & 0xFFFFFFFF));
$t46 = __loadI328U((($l9 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI32($l8 + 1289, (((($l1 << (24 & 31)) & 0xFFFFFFFF) | (($l3 << (16 & 31)) & 0xFFFFFFFF)) | (($t45 << (8 & 31)) & 0xFFFFFFFF)) | $t46);
} while (false);
do {
$t47 = F259::run($l11, $l10, $l15);
$l18 = $t47;
$t48 = __loadI3216U($l2 + 772);
$t49 = (($l18 & 65535) >= $t48);
if ($t49) { break 1; }
$t50 = __loadI3216U($l2 + 770);
$l3 = $t50;
$t51 = ($l3 > 1);
if ($t51) { break 1; }
$l15 = $l18 & 65535;
$t52 = __loadI6432U($l2 + 716);
$l16 = $t52;
$t53 = __ltu64($l16, ((__add64($l15, 2)) << ((($l3) ? 2 : 1) & 63)));
if ($t53) { break 1; }
$t54 = __loadI6432U($l2 + 712);
$t55 = __ltu64($l10, (__add64($t54, $l16)));
if ($t55) { break 1; }
$t56 = __loadI32($l2 + 724);
$l1 = $t56;
$t57 = __loadI32($l2 + 720);
$l19 = $t57;
$t58 = __ltu64($l10, (__add64($l1, $l19)));
if ($t58) { break 1; }
$t59 = F653::run($l2, $l15);
$l3 = $t59;
$t60 = F653::run($l2, __add64($l15, 1));
$l27 = $t60;
$t61 = ($l27 > $l1);
if ($t61) { break 1; }
$l15 = $l3;
$l16 = $l27;
$t62 = __ltu64($l16, (__add64($l15, 10)));
if ($t62) { break 1; }
$t63 = F264::run(((($l9 + $l19) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, __sub64($l16, $l15), 0);
$t64 = (__s32((__s16_32($t63 & 65535))) < __s32(1));
if ($t64) { break 1; }
F1828::run(($l8 + 656) & 0xFFFFFFFF, $l2, $l18, $l4, $l5, $l6);
$t65 = __loadI328U($l8 + 656);
$t66 = ($t65 === 0);
if ($t66) { break 3; }
$t67 = __loadI64($l8 + 680);
$l16 = $t67;
$t68 = __loadI32($l8 + 664);
$l18 = $t68;
do {
$t69 = __loadI64($l8 + 672);
$l15 = $t69;
$t70 = !__ltu64($l17, $l15);
if ($t70) { break 1; }
do {
$t71 = ($l16 === 0);
if ($t71) { break 1; }
F85::run($l18);
} while (false);
F1530::run(($l8 + 688) & 0xFFFFFFFF);
$t72 = __loadI32($l8 + 1304);
$t73 = __loadI64($l8 + 1312);
$t74 = __loadI64($l8 + 1320);
F2314::run($t72, $t73, $t74);
$l18 = 0;
break 12;
} while (false);
$t75 = __loadI32($l8 + 668);
$l3 = $t75;
__storeI64($l8 + 1224, $l16);
__storeI32($l8 + 1212, $l3);
__storeI32($l8 + 1208, $l18);
__storeI64($l8 + 1216, $l15);
$t76 = F74::run(($l8 + 1304) & 0xFFFFFFFF, 616, 1125002533);
__copy($__bloodpdfEngineM, $t76, ($l8 + 688) & 0xFFFFFFFF, 616);
$l14 = __add64($l14, -1);
$l12 = __add64($l12, 4);
$l17 = __sub64($l17, $l15);
continue 2;
} while (false);
break;
}
__storeI328($l8 + 656, 0);
} while (false);
F1530::run(($l8 + 688) & 0xFFFFFFFF);
$t77 = __loadI32($l8 + 1304);
$t78 = __loadI64($l8 + 1312);
$t79 = __loadI64($l8 + 1320);
F2314::run($t77, $t78, $t79);
$l18 = 0;
break 8;
} while (false);
$t80 = __loadI64($l8 + 1320);
$l14 = $t80;
$t81 = __loadI64($l8 + 1312);
$l16 = $t81;
$l15 = $l16;
$t82 = __loadI32($l8 + 1304);
$l11 = $t82;
$l18 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l15 === 0);
if ($t83) { break 7; }
__copy($__bloodpdfEngineM, ($l8 + 40) & 0xFFFFFFFF, $l18, 616);
$t84 = F74::run($l0, 616, 1125002533);
__copy($__bloodpdfEngineM, $t84, ($l8 + 40) & 0xFFFFFFFF, 616);
$l15 = __add64($l15, -1);
$l18 = ($l18 + 616) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(562501266, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t85 = __loadI64(0 + 1298136);
$l15 = $t85;
$l12 = $l15 & 4294967295;
__storeI64(0 + 1298136, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l15 & -4294967296));
F2314::run($l11, ($l11) ? ((($l14 === 0)) ? $l16 : 0) : $l16, $l14);
__storeI6432(0 + 1298136, $l15);
$l18 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l8 + 1328) & 0xFFFFFFFF;
$s0 = $l18;
return $s0;
} while (false);
F45::run(562501266, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(562501266, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(562501266, 163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(562501266, 176);
throw new \RuntimeException('wasm trap: unreachable');
}
}
