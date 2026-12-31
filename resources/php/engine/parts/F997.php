<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F997 {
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
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 6512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__fill($__bloodpdfEngineM, ($l5 + 3496) & 0xFFFFFFFF, 0, 80);
do {
$t0 = __loadI64($l0 + 264);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
do {
$t2 = __loadI32($l0 + 256);
$l6 = ($t2 + (__mul32($l1, 2936))) & 0xFFFFFFFF;
$t3 = __loadI64((($l6 + 1208) & 0xFFFFFFFF));
$l7 = $t3;
$t4 = ($l7 === 0);
if ($t4) { break 1; }
__storeI64($l5 + 3128, 0);
__storeI64($l5 + 3120, 7);
__storeI32($l5 + 3116, 0);
__storeI32($l5 + 3112, 302541);
$l7 = __add64($l7, 1);
$l8 = 4294967240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l7, -1);
$t5 = ($l7 === 0);
if ($t5) { break 2; }
$t6 = __loadI32($l6 + 1200);
$l8 = ($l8 + 80) & 0xFFFFFFFF;
$t7 = F210::run(($t6 + $l8) & 0xFFFFFFFF, ($l5 + 3112) & 0xFFFFFFFF);
$t8 = $t7 & 1;
if ($t8) { continue 1; }
break;
}
F365::run(($l5 + 3576) & 0xFFFFFFFF, $l0, $l1);
$t9 = __loadI32($l5 + 4776);
$l9 = $t9;
__storeI64($l5 + 4776, 0);
$t10 = __loadI64($l5 + 4784);
$l10 = $t10;
__storeI64($l5 + 4784, 0);
$t11 = __loadI64($l5 + 4792);
$l11 = $t11;
__storeI64($l5 + 4792, 0);
$l12 = (($l5 + 3392) & 0xFFFFFFFF) | 2;
$l13 = (($l5 + 3392) & 0xFFFFFFFF) | 1;
$l1 = ($l5 + 3368) & 0xFFFFFFFF;
$l14 = ($l5 + 3288) & 0xFFFFFFFF;
$l15 = \unpack('q', \pack('e', $l2))[1];
$l16 = \unpack('q', \pack('e', $l3))[1];
$l8 = ($l5 + 3520) & 0xFFFFFFFF;
$l7 = $l10;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t12 = ($l7 === 0);
if ($t12) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 3416) & 0xFFFFFFFF, $l6, 80);
do {
$t13 = ($l11 !== 0);
if ($t13) { break 1; }
F998::run(($l5 + 3416) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 3496) & 0xFFFFFFFF, ($l5 + 3416) & 0xFFFFFFFF, 80);
__storeI64($l5 + 3104, 0);
__storeI64($l5 + 3096, 7);
__storeI32($l5 + 3092, 0);
__storeI32($l5 + 3088, 302541);
do {
$t14 = F210::run($l8, ($l5 + 3088) & 0xFFFFFFFF);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 2984) & 0xFFFFFFFF, ($l5 + 3496) & 0xFFFFFFFF, 80);
__fill($__bloodpdfEngineM, ($l5 + 3496) & 0xFFFFFFFF, 0, 80);
$t16 = __loadI32($l5 + 4776);
$l17 = $t16;
do {
$t17 = __loadI64($l5 + 4784);
$l18 = $t17;
$t18 = __loadI64($l5 + 4792);
$l19 = $t18;
$t19 = __ltu64($l18, $l19);
if ($t19) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l17, $l18, $l19, 80, 3644408341);
__storeI64($l5 + 4776, 0);
$t20 = __loadI32($l5 + 8);
$l17 = $t20;
__storeI32($l5 + 4776, $l17);
$t21 = __loadI64($l5 + 16);
__storeI64($l5 + 4792, $t21);
} while (false);
__copy($__bloodpdfEngineM, ($l17 + (__mul32((($l18 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, ($l5 + 2984) & 0xFFFFFFFF, 80);
__storeI64($l5 + 4784, __add64($l18, 1));
break 6;
} while (false);
$t22 = __loadI64($l5 + 3512);
$l18 = $t22;
__storeI64($l5 + 3408, $l18);
$t23 = __loadI64($l5 + 3504);
$l19 = $t23;
__storeI64($l5 + 3400, $l19);
$t24 = __loadI64($l5 + 3496);
$l20 = $t24;
__storeI64($l5 + 3392, $l20);
__storeI64($l5 + 3496, 0);
__storeI64($l5 + 3504, 0);
__storeI64($l5 + 3512, 0);
$l21 = ($l20 & 0xFFFFFFFF);
$l17 = (int)(($l18 < -6917529027641081856));
$l22 = ($l17) ? (($l5 + 3392) & 0xFFFFFFFF) : $l21;
$l20 = 1;
do {
do {
do {
$l19 = ($l17) ? ((__shru64($l18, 56)) & 31) : $l19;
$l23 = __add64($l19, -6);
$t25 = !__ltu64(4, $l23);
if ($t25) { break 1; }
$t26 = ($l19 === 3);
if ($t26) { break 2; }
break 6;
} while (false);
$l19 = $l15;
do {
do {
$t27 = ($l23 & 0xFFFFFFFF);
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 8; } elseif ($t27 === 2) { break 8; } elseif ($t27 === 3) { break 8; } elseif ($t27 === 4) { break 2; } else { break 1; }
} while (false);
do {
$t28 = __loadI6432U((($l17) ? $l12 : (($l21 + 2) & 0xFFFFFFFF)));
$t29 = __loadI6432U($l22);
$l19 = ($t28 << (32 & 63)) | $t29;
$t30 = ($l19 === 7885649516067843938);
if ($t30) { break 1; }
$t31 = ($l19 !== 8388068008381736296);
if ($t31) { break 7; }
} while (false);
$l19 = $l16;
$t32 = ($l3 < (0.0));
if ($t32) { break 5; }
break 7;
} while (false);
$l19 = $l15;
do {
do {
$t33 = __loadI328U((($l17) ? $l13 : (($l21 + 1) & 0xFFFFFFFF)));
$l17 = $t33;
$t34 = ($l17 + 4294967191) & 0xFFFFFFFF;
if ($t34 === 0) { break 2; } elseif ($t34 === 1) { break 8; } elseif ($t34 === 2) { break 8; } elseif ($t34 === 3) { break 4; } else { break 1; }
} while (false);
$t35 = ($l17 !== 97);
if ($t35) { break 6; }
$t36 = F20::run($l22, 264631, 10);
$l17 = $t36;
$l19 = ($l17) ? $l15 : $l16;
$t37 = $l17;
if ($t37) { break 7; }
$t38 = ($l3 < (0.0));
if ($t38) { break 5; }
break 7;
} while (false);
$t39 = F20::run($l22, 264642, 10);
$l17 = $t39;
$l19 = ($l17) ? $l15 : $l16;
$t40 = $l17;
if ($t40) { break 6; }
$t41 = (((int)(($l3 < (0.0)))) === 0);
if ($t41) { break 6; }
break 4;
} while (false);
$t42 = __loadI648U((($l17) ? $l13 : (($l21 + 1) & 0xFFFFFFFF)));
$t43 = __loadI648U($l22);
$t44 = __loadI648U((($l17) ? $l12 : (($l21 + 2) & 0xFFFFFFFF)));
$l17 = (int)((((($t42 << (8 & 63)) | $t43) | ($t44 << (16 & 63))) !== 7368564));
$l19 = ($l17) ? $l15 : $l16;
$t45 = $l17;
if ($t45) { break 5; }
$t46 = ($l3 < (0.0));
if ($t46) { break 3; }
break 5;
} while (false);
$t47 = F20::run($l22, 265678, 10);
$l17 = $l4 & ((int)(($t47 === 0)));
do {
$t48 = (((int)(($l3 < (0.0)))) === 0);
if ($t48) { break 1; }
$t49 = $l17;
if ($t49) { break 3; }
} while (false);
$l19 = \unpack('q', \pack('e', (($l17) ? $l3 : $l2)))[1];
break 4;
} while (false);
$t50 = __loadI64(0 + 437080);
$l7 = $t50;
$l18 = $l7 & 4294967295;
__storeI64(0 + 437080, ((($l18 === 4294967295)) ? 4294967295 : (__add64($l18, 1))) | ($l7 & -4294967296));
F999::run($l9, ($l9) ? ((($l11 === 0)) ? $l10 : 0) : $l10, $l11);
__storeI6432(0 + 437080, $l7);
__copy($__bloodpdfEngineM, ($l5 + 48) & 0xFFFFFFFF, ($l5 + 3576) & 0xFFFFFFFF, 2936);
$t51 = F168::run($l0, ($l5 + 48) & 0xFFFFFFFF);
$l1 = $t51;
break 6;
} while (false);
$l20 = 0;
$l19 = 0;
break 2;
} while (false);
$l19 = $l15;
} while (false);
F59::run(($l5 + 24) & 0xFFFFFFFF, $l8);
$t52 = __loadI64($l5 + 40);
$l23 = $t52;
$t53 = __loadI64($l5 + 32);
$l24 = $t53;
$t54 = __loadI32($l5 + 28);
$l17 = $t54;
$t55 = __loadI32($l5 + 24);
$l21 = $t55;
do {
$t56 = __loadI64($l5 + 3536);
$t57 = ($t56 < 1);
if ($t57) { break 1; }
F61::run($l8);
} while (false);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
__storeI64($l5 + 3280, $l19);
__storeI64($l5 + 3272, $l20);
__storeI64($l5 + 3264, $l23);
__storeI64($l5 + 3256, $l24);
__storeI32($l5 + 3252, $l17);
__storeI32($l5 + 3248, $l21);
__storeI328($l5 + 3224, 0);
__storeI328($l5 + 3136, 0);
$t58 = __loadF64($l0 + 3192);
$l25 = $t58;
$t59 = __loadF64($l0 + 3200);
$l26 = $t59;
$t60 = __loadF64($l5 + 6208);
$l27 = $t60;
$t61 = __loadF64($l5 + 3544);
$l28 = $t61;
$t62 = __loadF64($l5 + 3552);
$l29 = $t62;
$t63 = __loadF64($l5 + 3560);
$l30 = $t63;
$t64 = __loadF64($l5 + 3568);
$l31 = $t64;
__storeI64($l14 + 16, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14, 0);
__storeI64($l1 + 13, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeF64($l5 + 3360, $l31);
__storeF64($l5 + 3352, $l30);
__storeF64($l5 + 3344, $l29);
__storeF64($l5 + 3336, $l26);
__storeF64($l5 + 3328, $l25);
__storeF64($l5 + 3320, $l28);
__storeF64($l5 + 3312, $l27);
F207::run(($l5 + 48) & 0xFFFFFFFF, ($l5 + 3136) & 0xFFFFFFFF);
do {
do {
$t65 = __loadI328U($l5 + 48);
$t66 = ($t65 !== 1);
if ($t66) { break 1; }
$t67 = __loadF64($l5 + 56);
$l25 = $t67;
$t68 = __loadI64($l5 + 3264);
$l19 = $t68;
$t69 = __loadI64($l5 + 3256);
$l20 = $t69;
$t70 = __loadI64($l5 + 3304);
$l23 = $t70;
F1000::run(($l5 + 3136) & 0xFFFFFFFF);
$t71 = ($l23 !== ((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l20));
if ($t71) { break 2; }
__storeI328($l5 + 3080, 1);
__storeI64($l5 + 3072, 0);
__storeF64($l5 + 3064, $l25);
F1001::run(($l5 + 3576) & 0xFFFFFFFF, ($l5 + 3392) & 0xFFFFFFFF, ($l5 + 3064) & 0xFFFFFFFF);
$t72 = ($l18 < 1);
if ($t72) { break 3; }
F61::run(($l5 + 3392) & 0xFFFFFFFF);
break 3;
} while (false);
F1000::run(($l5 + 3136) & 0xFFFFFFFF);
$t73 = ($l18 < 1);
if ($t73) { break 2; }
F61::run(($l5 + 3392) & 0xFFFFFFFF);
break 2;
} while (false);
$t74 = ($l18 < 1);
if ($t74) { break 1; }
F61::run(($l5 + 3392) & 0xFFFFFFFF);
} while (false);
$l7 = __add64($l7, -1);
$l6 = ($l6 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 6512) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
F41::run(1822204170, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
