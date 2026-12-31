<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1036 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0.0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0.0;
$l63 = 0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0;
$l68 = 0.0;
$l69 = 0;
$l70 = 0;
$l71 = 0.0;
$l72 = 0;
$l4 = ($__bloodpdfEngineG0 - 11904) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$t2 = !__ltu64($l1, $l5);
if ($t2) { break 1; }
F138::run(($l4 + 520) & 0xFFFFFFFF, 0, 0, 0, 584, __sub64($l5, $l1), 0, 439075471);
__storeI32($l4 + 5508, 0);
$t3 = __loadI32($l4 + 520);
$l6 = $t3;
__storeI32($l4 + 5504, $l6);
$l7 = ($l4 + 552) & 0xFFFFFFFF;
$t4 = __loadI64($l4 + 536);
$l8 = $t4;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !__ltu64($l1, $l5);
if ($t5) { break 2; }
F1037::run(($l4 + 544) & 0xFFFFFFFF, $l0);
do {
$t6 = __loadI328U($l4 + 544);
$t7 = $t6;
if ($t7) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 4920) & 0xFFFFFFFF, $l7, 584);
do {
$t8 = __ltu64($l9, $l8);
if ($t8) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l9, $l8, 584, 439075471);
__storeI64($l4 + 5504, 0);
$t9 = __loadI32($l4 + 8);
$l6 = $t9;
__storeI32($l4 + 5504, $l6);
$t10 = __loadI64($l4 + 16);
$l8 = $t10;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l4 + 4920) & 0xFFFFFFFF, 584);
$l9 = __add64($l9, 1);
} while (false);
$t11 = __loadI64($l0 + 8);
$l5 = $t11;
continue 1;
}
} while (false);
__storeI64($l4 + 5520, $l8);
__storeI64($l4 + 5512, $l9);
$l10 = 0;
$l5 = 0;
$l1 = 0;
do {
$t12 = ($l9 === 0);
if ($t12) { break 1; }
F138::run(($l4 + 496) & 0xFFFFFFFF, 0, 0, 0, 584, $l9, 0, 439075471);
$t13 = __loadI32($l4 + 496);
$l10 = $t13;
$t14 = __loadI64($l4 + 512);
$l1 = $t14;
} while (false);
$l6 = ($l4 + 552) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l9 === 0);
if ($t15) { break 2; }
F1037::run(($l4 + 544) & 0xFFFFFFFF, ($l4 + 5504) & 0xFFFFFFFF);
do {
$t16 = __loadI328U($l4 + 544);
$t17 = $t16;
if ($t17) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 4336) & 0xFFFFFFFF, $l6, 584);
do {
$t18 = __ltu64($l5, $l1);
if ($t18) { break 1; }
F68::run(($l4 + 480) & 0xFFFFFFFF, $l10, $l5, $l1, 584, 439075471);
$t19 = __loadI32($l4 + 480);
$l10 = $t19;
$t20 = __loadI64($l4 + 488);
$l1 = $t20;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + (__mul32((($l5 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l4 + 4336) & 0xFFFFFFFF, 584);
$l5 = __add64($l5, 1);
} while (false);
$t21 = __loadI64($l4 + 5512);
$l9 = $t21;
continue 1;
}
} while (false);
$t22 = __loadI32($l4 + 5504);
$t23 = __loadI64($l4 + 5520);
F420::run($t22, 0, $t23);
$l11 = ((($l4 + 8296) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l12 = ((($l4 + 6768) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l13 = ((($l4 + 7080) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l14 = ((($l4 + 544) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l15 = ((($l4 + 9752) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l16 = ((($l4 + 11664) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l17 = ((($l4 + 6024) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l18 = ($l4 + 11193) & 0xFFFFFFFF;
$l19 = ((($l4 + 6609) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l20 = ((($l4 + 10576) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l21 = ($l4 + 11200) & 0xFFFFFFFF;
$l22 = ($l4 + 11192) & 0xFFFFFFFF;
$l23 = (($l4 + 11032) & 0xFFFFFFFF) | 1;
$l24 = ((($l4 + 6921) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l25 = ((($l4 + 10728) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l26 = ((($l4 + 11032) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ($l4 + 11433) & 0xFFFFFFFF;
$l28 = ((($l4 + 7233) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l29 = ($l4 + 11440) & 0xFFFFFFFF;
$l30 = ($l4 + 11432) & 0xFFFFFFFF;
$l31 = ($l4 + 11353) & 0xFFFFFFFF;
$l32 = ((($l4 + 7385) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l33 = ($l4 + 11360) & 0xFFFFFFFF;
$l34 = ((($l4 + 11032) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
$l35 = ($l4 + 11598) & 0xFFFFFFFF;
$l36 = ($l4 + 11593) & 0xFFFFFFFF;
$l37 = ((($l4 + 5528) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l38 = ((($l4 + 10336) & 0xFFFFFFFF) + 221) & 0xFFFFFFFF;
$l39 = ((($l4 + 8584) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l40 = ((($l4 + 9168) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l41 = ((($l4 + 9752) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l42 = ((($l4 + 544) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l43 = ((($l4 + 11032) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l44 = ((($l4 + 9752) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
$l45 = ((($l4 + 544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l46 = ((($l4 + 1968) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l47 = ((($l4 + 1968) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l48 = ((($l4 + 1720) & 0xFFFFFFFF) + 221) & 0xFFFFFFFF;
$l49 = ($l4 + 1820) & 0xFFFFFFFF;
$l50 = ((($l4 + 1968) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF;
$l51 = ((($l4 + 1968) & 0xFFFFFFFF) + 108) & 0xFFFFFFFF;
$l52 = (($l4 + 1968) & 0xFFFFFFFF) | 1;
$l53 = ($l4 + 11596) & 0xFFFFFFFF;
$l54 = ($l4 + 11601) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __sub64(512, $l5);
$l55 = (__ltu64(512, $l8)) ? 0 : $l8;
$t24 = __loadI32($l4 + 3748);
$l56 = $t24;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l9 === $l3);
if ($t25) { break 2; }
$l8 = __add64($l9, 1);
$l6 = ($l2 + (__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t26 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l57 = $t26;
do {
do {
do {
$t27 = __loadI328U($l6);
$l7 = $t27;
$t28 = ($l7 + 4294967288) & 0xFFFFFFFF;
if ($t28 === 0) { break 2; } elseif ($t28 === 1) { break 1; } else { break 3; }
} while (false);
$t29 = __loadI32($l6 + 32);
$l56 = $t29;
$l9 = $l8;
$t30 = __loadI64($l0 + 8);
$l58 = __sub64(4096, (__add64($l5, $t30)));
$l58 = (__ltu64(4096, $l58)) ? 0 : $l58;
$l59 = (__ltu64($l55, $l58)) ? $l55 : $l58;
$t31 = __ltu64($l59, 4);
if ($t31) { continue 3; }
$l9 = $l8;
$t32 = __ltu64($l5, 512);
if ($t32) { break 8; }
continue 3;
} while (false);
$l9 = $l8;
$t33 = (((int)(($l57 > (0.25)))) === 0);
if ($t33) { continue 2; }
$l9 = $l8;
$t34 = __loadI64($l0 + 8);
$l58 = $t34;
$l60 = (__ltu64($l58, 4096)) ? ((__ltu64(3584, $l58)) ? (__sub64(4096, $l58)) : 512) : 0;
$t35 = __ltu64($l5, $l60);
if ($t35) { break 6; }
continue 2;
} while (false);
do {
$t36 = $l7;
if ($t36) { break 1; }
$l9 = $l8;
$t37 = (((int)(($l57 < (0.999)))) === 0);
if ($t37) { continue 2; }
__storeI32($l4 + 3748, $l56);
$l6 = 0;
$l58 = 0;
F138::run(($l4 + 72) & 0xFFFFFFFF, 0, 0, 0, 584, __add64($l5, 2), 0, 439075471);
$t38 = __loadI64($l4 + 88);
$l55 = $t38;
$t39 = __loadI32($l4 + 72);
$l7 = $t39;
__storeF64($l7 + 8, (($l57 < (0.0))) ? (0.0) : $l57);
__storeI328($l7, 5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l58, 1);
$t40 = ($l5 === $l58);
if ($t40) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 3752) & 0xFFFFFFFF, ($l10 + $l6) & 0xFFFFFFFF, 584);
do {
$t41 = ($l1 !== 0);
if ($t41) { break 1; }
F456::run(($l4 + 3752) & 0xFFFFFFFF);
} while (false);
do {
$t42 = __ltu64($l9, $l55);
if ($t42) { break 1; }
$t43 = ($l58 === -2);
if ($t43) { break 7; }
F68::run(($l4 + 56) & 0xFFFFFFFF, $l7, $l9, $l55, 584, 439075471);
$t44 = __loadI32($l4 + 56);
$l7 = $t44;
$t45 = __loadI64($l4 + 64);
$l55 = $t45;
} while (false);
$l6 = ($l6 + 584) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + $l7) & 0xFFFFFFFF, ($l4 + 3752) & 0xFFFFFFFF, 584);
$l58 = $l9;
continue 1;
}
} while (false);
$t46 = __loadI64(0 + 437080);
$l58 = $t46;
$l60 = $l58 & 4294967295;
__storeI64(0 + 437080, ((($l60 === 4294967295)) ? 4294967295 : (__add64($l60, 1))) | ($l58 & -4294967296));
F420::run($l10, ($l10) ? ((($l1 === 0)) ? $l5 : 0) : $l5, $l1);
__storeI6432(0 + 437080, $l58);
do {
do {
$t47 = !__ltu64($l9, $l55);
if ($t47) { break 1; }
$l1 = $l55;
$l10 = $l7;
break 2;
} while (false);
$t48 = ($l9 === -1);
if ($t48) { break 6; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l7, $l9, $l55, 584, 439075471);
$t49 = __loadI32($l4 + 40);
$l10 = $t49;
$t50 = __loadI64($l4 + 48);
$l1 = $t50;
} while (false);
__storeI328((($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
$l5 = __add64($l9, 1);
break 8;
} while (false);
$l9 = $l5;
$l6 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l9 === 0);
if ($t51) { break 2; }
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
$t52 = __loadI328U($l6);
$t53 = ($t52 + 4294967281) & 0xFFFFFFFF;
if ($t53 === 0) { break 5; } elseif ($t53 === 1) { break 6; } elseif ($t53 === 2) { break 1; } elseif ($t53 === 3) { break 2; } elseif ($t53 === 4) { break 3; } elseif ($t53 === 5) { break 7; } elseif ($t53 === 6) { break 8; } elseif ($t53 === 7) { break 4; } elseif ($t53 === 8) { break 9; } else { break 10; }
} while (false);
$l61 = ($l6 + 8) & 0xFFFFFFFF;
$t54 = __loadF64($l61);
$l62 = $t54;
$l63 = ($l6 + 16) & 0xFFFFFFFF;
$t55 = __loadF64($l63);
$l64 = $t55;
$l65 = ($l6 + 24) & 0xFFFFFFFF;
$t56 = __loadF64($l65);
$l66 = $t56;
$l67 = ($l6 + 32) & 0xFFFFFFFF;
$t57 = __loadF64($l67);
$l68 = $t57;
$l69 = ($l6 + 40) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 8448) & 0xFFFFFFFF, $l69, 64);
$l70 = ($l6 + 104) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 8512) & 0xFFFFFFFF, $l70, 72);
F1038::run(($l4 + 8512) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 11816) & 0xFFFFFFFF, ($l4 + 8512) & 0xFFFFFFFF, 72);
F1034::run(($l4 + 11816) & 0xFFFFFFFF, $l7, $l57);
F592::run($l6);
__storeF64($l67, $l68);
__storeF64($l65, $l66);
__storeF64($l63, $l64);
__storeF64($l61, $l62);
__storeI328($l6, 17);
__copy($__bloodpdfEngineM, $l69, ($l4 + 8448) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, $l70, ($l4 + 11816) & 0xFFFFFFFF, 72);
break 9;
} while (false);
$l61 = ($l6 + 8) & 0xFFFFFFFF;
$t58 = __loadF64($l61);
$l62 = $t58;
$l63 = ($l6 + 16) & 0xFFFFFFFF;
$t59 = __loadF64($l63);
$l64 = $t59;
$l65 = ($l6 + 24) & 0xFFFFFFFF;
$t60 = __loadF64($l65);
$l66 = $t60;
$l67 = ($l6 + 32) & 0xFFFFFFFF;
$t61 = __loadF64($l67);
$l68 = $t61;
$l69 = ($l6 + 40) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 8232) & 0xFFFFFFFF, $l69, 64);
$l70 = ($l6 + 104) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 8296) & 0xFFFFFFFF, $l70, 152);
F1038::run($l11);
__copy($__bloodpdfEngineM, ($l4 + 11664) & 0xFFFFFFFF, ($l4 + 8296) & 0xFFFFFFFF, 152);
F1034::run($l16, $l7, $l57);
F592::run($l6);
__storeF64($l67, $l68);
__storeF64($l65, $l66);
__storeF64($l63, $l64);
__storeF64($l61, $l62);
__storeI328($l6, 18);
__copy($__bloodpdfEngineM, $l69, ($l4 + 8232) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, $l70, ($l4 + 11664) & 0xFFFFFFFF, 152);
break 8;
} while (false);
$l61 = ($l6 + 8) & 0xFFFFFFFF;
$t62 = __loadF64($l61);
$l62 = $t62;
$l63 = ($l6 + 16) & 0xFFFFFFFF;
$t63 = __loadF64($l63);
$l64 = $t63;
$l65 = ($l6 + 24) & 0xFFFFFFFF;
$t64 = __loadF64($l65);
$l66 = $t64;
$l67 = ($l6 + 32) & 0xFFFFFFFF;
$t65 = __loadF64($l67);
$l68 = $t65;
$l69 = ($l6 + 40) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 8112) & 0xFFFFFFFF, $l69, 64);
$l70 = ($l6 + 104) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 8176) & 0xFFFFFFFF, $l70, 56);
F1038::run(($l4 + 8176) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 11608) & 0xFFFFFFFF, ($l4 + 8176) & 0xFFFFFFFF, 56);
F1034::run(($l4 + 11608) & 0xFFFFFFFF, $l7, $l57);
F592::run($l6);
__storeF64($l67, $l68);
__storeF64($l65, $l66);
__storeF64($l63, $l64);
__storeF64($l61, $l62);
__storeI328($l6, 19);
__copy($__bloodpdfEngineM, $l69, ($l4 + 8112) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, $l70, ($l4 + 11608) & 0xFFFFFFFF, 56);
break 7;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 7536) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 576);
F1039::run(($l4 + 7536) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 11032) & 0xFFFFFFFF, ($l4 + 7536) & 0xFFFFFFFF, 576);
do {
$t66 = __loadI6432U($l4 + 11592);
$l58 = $t66;
$t67 = (((($l58 & 0xFFFFFFFF)) & 255) !== 1);
if ($t67) { break 1; }
$t68 = __loadI648U($l53);
__storeI6432($l4 + 11028, __shru64(($l58 | ($t68 << (32 & 63))), 8));
F1030::run($l36, ($l4 + 11028) & 0xFFFFFFFF, $l7, $l57);
__storeI328($l4 + 11592, 1);
} while (false);
do {
$t69 = __loadI6432U($l4 + 11597);
$l58 = $t69;
$t70 = (((($l58 & 0xFFFFFFFF)) & 255) !== 1);
if ($t70) { break 1; }
$t71 = __loadI648U($l54);
__storeI6432($l4 + 11024, __shru64(($l58 | ($t71 << (32 & 63))), 8));
F1030::run($l35, ($l4 + 11024) & 0xFFFFFFFF, $l7, $l57);
__storeI328($l4 + 11597, 1);
} while (false);
do {
$t72 = __loadI328U($l4 + 11352);
$t73 = ($t72 === 0);
if ($t73) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 7464) & 0xFFFFFFFF, $l33, 72);
F1038::run(($l4 + 7464) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 10952) & 0xFFFFFFFF, ($l4 + 7464) & 0xFFFFFFFF, 72);
F1034::run(($l4 + 10952) & 0xFFFFFFFF, $l7, $l57);
__copy($__bloodpdfEngineM, $l32, ($l4 + 10952) & 0xFFFFFFFF, 72);
F249::run($l34);
__storeI328($l4 + 11352, 1);
__copy($__bloodpdfEngineM, $l31, ($l4 + 7385) & 0xFFFFFFFF, 79);
} while (false);
do {
$t74 = __loadI328U($l4 + 11432);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 7312) & 0xFFFFFFFF, $l29, 72);
F1038::run(($l4 + 7312) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 10880) & 0xFFFFFFFF, ($l4 + 7312) & 0xFFFFFFFF, 72);
F1034::run(($l4 + 10880) & 0xFFFFFFFF, $l7, $l57);
__copy($__bloodpdfEngineM, $l28, ($l4 + 10880) & 0xFFFFFFFF, 72);
F249::run($l30);
__storeI328($l4 + 11432, 1);
__copy($__bloodpdfEngineM, $l27, ($l4 + 7233) & 0xFFFFFFFF, 79);
} while (false);
do {
$t76 = __loadI328U($l4 + 11032);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 7080) & 0xFFFFFFFF, $l26, 152);
F1038::run($l13);
__copy($__bloodpdfEngineM, ($l4 + 10728) & 0xFFFFFFFF, ($l4 + 7080) & 0xFFFFFFFF, 152);
F1034::run($l25, $l7, $l57);
__copy($__bloodpdfEngineM, $l24, ($l4 + 10728) & 0xFFFFFFFF, 152);
F250::run(($l4 + 11032) & 0xFFFFFFFF);
__storeI328($l4 + 11032, 1);
__copy($__bloodpdfEngineM, $l23, ($l4 + 6921) & 0xFFFFFFFF, 159);
} while (false);
do {
$t78 = __loadI328U($l4 + 11192);
$t79 = ($t78 === 0);
if ($t79) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 6768) & 0xFFFFFFFF, $l21, 152);
F1038::run($l12);
__copy($__bloodpdfEngineM, ($l4 + 10576) & 0xFFFFFFFF, ($l4 + 6768) & 0xFFFFFFFF, 152);
F1034::run($l20, $l7, $l57);
__copy($__bloodpdfEngineM, $l19, ($l4 + 10576) & 0xFFFFFFFF, 152);
F250::run($l22);
__storeI328($l4 + 11192, 1);
__copy($__bloodpdfEngineM, $l18, ($l4 + 6609) & 0xFFFFFFFF, 159);
} while (false);
__copy($__bloodpdfEngineM, $l17, ($l4 + 11032) & 0xFFFFFFFF, 576);
F592::run($l6);
__storeI328($l6, 22);
__copy($__bloodpdfEngineM, ($l6 + 1) & 0xFFFFFFFF, ($l4 + 6024) & 0xFFFFFFFF, 583);
break 6;
} while (false);
$t80 = __loadI32((($l6 + 104) & 0xFFFFFFFF));
__storeI32($l4 + 11900, $t80);
$t81 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l62 = $t81;
$t82 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$l64 = $t82;
$t83 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$l66 = $t83;
$t84 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$l68 = $t84;
F1030::run($l42, ($l4 + 11900) & 0xFFFFFFFF, $l7, $l57);
__storeF64($l4 + 576, $l68);
__storeF64($l4 + 568, $l66);
__storeF64($l4 + 560, $l64);
__storeF64($l4 + 552, $l62);
__storeI328($l4 + 544, 15);
__copy($__bloodpdfEngineM, $l14, ($l6 + 40) & 0xFFFFFFFF, 64);
F592::run($l6);
__copy($__bloodpdfEngineM, $l6, ($l4 + 544) & 0xFFFFFFFF, 584);
break 5;
} while (false);
$t85 = __loadI32((($l6 + 104) & 0xFFFFFFFF));
__storeI32($l4 + 11896, $t85);
$t86 = __loadF64((($l6 + 112) & 0xFFFFFFFF));
$l62 = $t86;
$t87 = __loadI328U((($l6 + 120) & 0xFFFFFFFF));
$l61 = $t87;
$t88 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l64 = $t88;
$t89 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$l66 = $t89;
$t90 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$l68 = $t90;
$t91 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$l71 = $t91;
F1030::run($l41, ($l4 + 11896) & 0xFFFFFFFF, $l7, $l57);
__storeF64($l4 + 9784, $l71);
__storeF64($l4 + 9776, $l68);
__storeF64($l4 + 9768, $l66);
__storeF64($l4 + 9760, $l64);
__storeI328($l4 + 9752, 16);
__copy($__bloodpdfEngineM, $l15, ($l6 + 40) & 0xFFFFFFFF, 64);
__storeI328($l4 + 9872, $l61);
__storeF64($l4 + 9864, $l62);
F592::run($l6);
__copy($__bloodpdfEngineM, $l6, ($l4 + 9752) & 0xFFFFFFFF, 584);
break 4;
} while (false);
$t92 = __loadI32((($l6 + 40) & 0xFFFFFFFF));
__storeI32($l4 + 11892, $t92);
$t93 = __loadF64((($l6 + 48) & 0xFFFFFFFF));
$l62 = $t93;
$t94 = __loadI328U((($l6 + 56) & 0xFFFFFFFF));
$l61 = $t94;
$t95 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l64 = $t95;
$t96 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$l66 = $t96;
$t97 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$l68 = $t97;
$t98 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$l71 = $t98;
F1030::run($l40, ($l4 + 11892) & 0xFFFFFFFF, $l7, $l57);
__storeF64($l4 + 9200, $l71);
__storeF64($l4 + 9192, $l68);
__storeF64($l4 + 9184, $l66);
__storeF64($l4 + 9176, $l64);
__storeI328($l4 + 9224, $l61);
__storeF64($l4 + 9216, $l62);
__storeI328($l4 + 9168, 20);
F592::run($l6);
__copy($__bloodpdfEngineM, $l6, ($l4 + 9168) & 0xFFFFFFFF, 584);
break 3;
} while (false);
$t99 = __loadI32((($l6 + 40) & 0xFFFFFFFF));
__storeI32($l4 + 11888, $t99);
$t100 = __loadF64((($l6 + 48) & 0xFFFFFFFF));
$l62 = $t100;
$t101 = __loadI328U((($l6 + 56) & 0xFFFFFFFF));
$l61 = $t101;
$t102 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l64 = $t102;
$t103 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$l66 = $t103;
$t104 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$l68 = $t104;
$t105 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$l71 = $t105;
F1030::run($l39, ($l4 + 11888) & 0xFFFFFFFF, $l7, $l57);
__storeF64($l4 + 8616, $l71);
__storeF64($l4 + 8608, $l68);
__storeF64($l4 + 8600, $l66);
__storeF64($l4 + 8592, $l64);
__storeI328($l4 + 8640, $l61);
__storeF64($l4 + 8632, $l62);
__storeI328($l4 + 8584, 21);
F592::run($l6);
__copy($__bloodpdfEngineM, $l6, ($l4 + 8584) & 0xFFFFFFFF, 584);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 5784) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 240);
F97::run(($l4 + 5784) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 10336) & 0xFFFFFFFF, ($l4 + 5784) & 0xFFFFFFFF, 240);
F1030::run(($l4 + 5780) & 0xFFFFFFFF, $l38, $l7, $l57);
$t106 = __loadI32($l4 + 5780);
__storeI32($l4 + 10557, $t106);
__copy($__bloodpdfEngineM, $l37, ($l4 + 10336) & 0xFFFFFFFF, 240);
F592::run($l6);
__storeI328($l6, 23);
__copy($__bloodpdfEngineM, ($l6 + 1) & 0xFFFFFFFF, ($l4 + 5528) & 0xFFFFFFFF, 247);
} while (false);
$l9 = __add64($l9, -1);
$l6 = ($l6 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = $l8;
continue 1;
}
} while (false);
__storeI32($l4 + 3748, $l56);
$t107 = __loadI64($l0 + 8);
$l3 = $t107;
$l2 = __mul32((($l3 & 0xFFFFFFFF)), 584);
$t108 = __loadI64($l0 + 16);
$l8 = $t108;
$l6 = 0;
$l9 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l9 === 0);
if ($t109) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 1136) & 0xFFFFFFFF, ($l10 + $l6) & 0xFFFFFFFF, 584);
do {
$t110 = ($l1 !== 0);
if ($t110) { break 1; }
F456::run(($l4 + 1136) & 0xFFFFFFFF);
} while (false);
$t111 = __loadI32($l0);
$l7 = $t111;
do {
$t112 = __ltu64($l3, $l8);
if ($t112) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l3, $l8, 584, 439075471);
$t113 = __loadI32($l4 + 24);
$l7 = $t113;
$t114 = __loadI64($l4 + 32);
$l8 = $t114;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l7);
} while (false);
__copy($__bloodpdfEngineM, ((($l7 + $l2) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF, ($l4 + 1136) & 0xFFFFFFFF, 584);
$l3 = __add64($l3, 1);
__storeI64($l0 + 8, $l3);
$l9 = __add64($l9, -1);
$l6 = ($l6 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t115 = __loadI64(0 + 437080);
$l9 = $t115;
$l3 = $l9 & 4294967295;
__storeI64(0 + 437080, ((($l3 === 4294967295)) ? 4294967295 : (__add64($l3, 1))) | ($l9 & -4294967296));
F420::run($l10, ($l10) ? ((($l1 === 0)) ? $l5 : 0) : $l5, $l1);
__storeI6432(0 + 437080, $l9);
break 8;
} while (false);
F44::run(219537735, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(219537735, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l4 + 3748, $l56);
do {
do {
$t116 = (((int)(($l5 === 0))) === 0);
if ($t116) { break 1; }
$l9 = 0;
$l6 = 0;
break 2;
} while (false);
$l9 = $l5 << (2 & 63);
F138::run(($l4 + 456) & 0xFFFFFFFF, 0, 0, 0, 584, (__ltu64($l9, $l60)) ? $l9 : $l60, 0, 439075471);
$t117 = __loadI32($l4 + 456);
$l6 = $t117;
$t118 = __loadI64($l4 + 472);
$l9 = $t118;
} while (false);
__storeI64($l4 + 2568, $l9);
__storeI64($l4 + 2560, 0);
__storeI32($l4 + 2556, 0);
__storeI32($l4 + 2552, $l6);
$l9 = $l5;
$l6 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t119 = ($l9 === 0);
if ($t119) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 1968) & 0xFFFFFFFF, $l6, 584);
do {
$t120 = ($l1 !== 0);
if ($t120) { break 1; }
F456::run(($l4 + 1968) & 0xFFFFFFFF);
} while (false);
do {
do {
$t121 = __loadI64($l4 + 2560);
$l58 = $t121;
$t122 = !__ltu64($l60, (__add64($l58, 18)));
if ($t122) { break 1; }
$t123 = __loadI32($l4 + 2552);
$l7 = $t123;
do {
$t124 = __loadI64($l4 + 2568);
$l55 = $t124;
$t125 = __ltu64($l58, $l55);
if ($t125) { break 1; }
F68::run(($l4 + 376) & 0xFFFFFFFF, $l7, $l58, $l55, 584, 439075471);
__storeI64($l4 + 2552, 0);
$t126 = __loadI32($l4 + 376);
$l7 = $t126;
__storeI32($l4 + 2552, $l7);
$t127 = __loadI64($l4 + 384);
__storeI64($l4 + 2568, $t127);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + (__mul32((($l58 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l4 + 1968) & 0xFFFFFFFF, 584);
__storeI64($l4 + 2560, __add64($l58, 1));
break 2;
} while (false);
$t128 = __loadI32($l4 + 2072);
$l7 = $t128;
do {
$t129 = __loadI328U($l4 + 1968);
$l61 = $t129;
$t130 = ($l61 === 15);
if ($t130) { break 1; }
do {
$t131 = ($l61 !== 23);
if ($t131) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 1720) & 0xFFFFFFFF, $l47, 96);
__copy($__bloodpdfEngineM, $l49, $l51, 140);
__storeI32($l4 + 1816, $l7);
F1040::run(($l4 + 2552) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF, 0.0, 0.0, $l57, $l48);
$t132 = __loadI32($l4 + 2552);
$l7 = $t132;
do {
$t133 = __loadI64($l4 + 2560);
$l58 = $t133;
$t134 = __loadI64($l4 + 2568);
$l55 = $t134;
$t135 = __ltu64($l58, $l55);
if ($t135) { break 1; }
F68::run(($l4 + 440) & 0xFFFFFFFF, $l7, $l58, $l55, 584, 439075471);
__storeI64($l4 + 2552, 0);
$t136 = __loadI32($l4 + 440);
$l7 = $t136;
__storeI32($l4 + 2552, $l7);
$t137 = __loadI64($l4 + 448);
$l55 = $t137;
__storeI64($l4 + 2568, $l55);
} while (false);
$l61 = ($l7 + (__mul32((($l58 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l61 + 8, 0);
__storeI328($l61, 5);
do {
$l59 = __add64($l58, 1);
$t138 = __ltu64($l59, $l55);
if ($t138) { break 1; }
F68::run(($l4 + 424) & 0xFFFFFFFF, $l7, $l59, $l55, 584, 439075471);
__storeI64($l4 + 2552, 0);
$t139 = __loadI32($l4 + 424);
$l7 = $t139;
__storeI32($l4 + 2552, $l7);
$t140 = __loadI64($l4 + 432);
$l55 = $t140;
__storeI64($l4 + 2568, $l55);
} while (false);
$l61 = ($l7 + (__mul32((($l59 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l61 + 8) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF, 240);
__storeI328($l61, 23);
do {
$l59 = __add64($l58, 2);
$t141 = __ltu64($l59, $l55);
if ($t141) { break 1; }
F68::run(($l4 + 408) & 0xFFFFFFFF, $l7, $l59, $l55, 584, 439075471);
__storeI64($l4 + 2552, 0);
$t142 = __loadI32($l4 + 408);
$l7 = $t142;
__storeI32($l4 + 2552, $l7);
$t143 = __loadI64($l4 + 416);
__storeI64($l4 + 2568, $t143);
} while (false);
__storeI328((($l7 + (__mul32((($l59 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 6);
__storeI64($l4 + 2560, __add64($l58, 3));
break 3;
} while (false);
$t144 = __loadI32($l4 + 2552);
$l63 = $t144;
do {
$t145 = __loadI64($l4 + 2568);
$l55 = $t145;
$t146 = __ltu64($l58, $l55);
if ($t146) { break 1; }
F68::run(($l4 + 392) & 0xFFFFFFFF, $l63, $l58, $l55, 584, 439075471);
__storeI64($l4 + 2552, 0);
$t147 = __loadI32($l4 + 392);
$l63 = $t147;
__storeI32($l4 + 2552, $l63);
$t148 = __loadI64($l4 + 400);
__storeI64($l4 + 2568, $t148);
} while (false);
$l63 = ($l63 + (__mul32((($l58 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l63, $l61);
__copy($__bloodpdfEngineM, ($l63 + 1) & 0xFFFFFFFF, $l52, 103);
__storeI32($l63 + 104, $l7);
__copy($__bloodpdfEngineM, ($l63 + 108) & 0xFFFFFFFF, $l51, 140);
__copy($__bloodpdfEngineM, ($l63 + 248) & 0xFFFFFFFF, $l50, 336);
__storeI64($l4 + 2560, __add64($l58, 1));
break 2;
} while (false);
__storeI32($l4 + 1964, $l7);
F1041::run(($l4 + 2552) & 0xFFFFFFFF, $l47, $l46, ($l4 + 1964) & 0xFFFFFFFF, $l57);
} while (false);
$l9 = __add64($l9, -1);
$l6 = ($l6 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t149 = __loadI64(0 + 437080);
$l9 = $t149;
$l58 = $l9 & 4294967295;
__storeI64(0 + 437080, ((($l58 === 4294967295)) ? 4294967295 : (__add64($l58, 1))) | ($l9 & -4294967296));
F420::run($l10, ($l10) ? ((($l1 === 0)) ? $l5 : 0) : $l5, $l1);
__storeI6432(0 + 437080, $l9);
$t150 = __loadI64($l4 + 2568);
$l1 = $t150;
$t151 = __loadI64($l4 + 2560);
$l5 = $t151;
$t152 = __loadI32($l4 + 2552);
$l10 = $t152;
break 2;
} while (false);
__storeI32($l4 + 3748, $l56);
$l55 = 0;
$l7 = 0;
$l61 = 0;
$l58 = 0;
$l60 = 0;
do {
$l63 = $l56 >> (24 & 31);
$t153 = ($l63 === 0);
if ($t153) { break 1; }
$t154 = __loadF64($l6 + 16);
$l64 = $t154;
$t155 = __loadF64($l6 + 24);
$l62 = $t155;
F68::run(($l4 + 360) & 0xFFFFFFFF, 0, 0, 0, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t156 = __loadI64($l4 + 368);
$l9 = $t156;
__storeI64($l4 + 5544, $l9);
$t157 = __loadI64($l4 + 360);
$l58 = $t157;
$l61 = ($l58 & 0xFFFFFFFF);
__storeI32($l4 + 5528, $l61);
__storeI328($l61, 2);
do {
$t158 = __ltu64(1, $l9);
if ($t158) { break 1; }
F68::run(($l4 + 344) & 0xFFFFFFFF, $l58 & 4294967295, 1, $l9, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t159 = __loadI32($l4 + 344);
$l61 = $t159;
__storeI32($l4 + 5528, $l61);
$t160 = __loadI64($l4 + 352);
__storeI64($l4 + 5544, $t160);
} while (false);
$l6 = (($l5 === 0)) ? 437376 : $l10;
$l69 = $l56 >> (16 & 31);
$l70 = $l56 >> (8 & 31);
$l58 = __add64($l59, -1);
__storeI64((($l61 + 600) & 0xFFFFFFFF), 0);
__storeI64((($l61 + 592) & 0xFFFFFFFF), 4607182418800017408);
__storeI328((($l61 + 584) & 0xFFFFFFFF), 11);
__storeI64((($l61 + 608) & 0xFFFFFFFF), 0);
__storeF64((($l61 + 632) & 0xFFFFFFFF), $l64);
__storeF64((($l61 + 624) & 0xFFFFFFFF), $l57);
__storeI64((($l61 + 616) & 0xFFFFFFFF), 4607182418800017408);
__storeI64($l4 + 5536, 2);
$l67 = $l56 & 16777215;
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t161 = ($l9 === 0);
if ($t161) { break 1; }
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
$t162 = __loadI328U($l6);
$t163 = ($t162 + 4294967294) & 0xFFFFFFFF;
if ($t163 === 0) { break 1; } elseif ($t163 === 1) { break 2; } elseif ($t163 === 2) { break 17; } elseif ($t163 === 3) { break 17; } elseif ($t163 === 4) { break 17; } elseif ($t163 === 5) { break 17; } elseif ($t163 === 6) { break 17; } elseif ($t163 === 7) { break 17; } elseif ($t163 === 8) { break 17; } elseif ($t163 === 9) { break 3; } elseif ($t163 === 10) { break 4; } elseif ($t163 === 11) { break 5; } elseif ($t163 === 12) { break 17; } elseif ($t163 === 13) { break 8; } elseif ($t163 === 14) { break 9; } elseif ($t163 === 15) { break 6; } elseif ($t163 === 16) { break 6; } elseif ($t163 === 17) { break 6; } elseif ($t163 === 18) { break 10; } elseif ($t163 === 19) { break 17; } elseif ($t163 === 20) { break 7; } elseif ($t163 === 21) { break 11; } else { break 17; }
} while (false);
$t164 = __loadI32($l4 + 5528);
$l61 = $t164;
do {
$t165 = __loadI64($l4 + 5536);
$l60 = $t165;
$t166 = __loadI64($l4 + 5544);
$l59 = $t166;
$t167 = __ltu64($l60, $l59);
if ($t167) { break 1; }
F68::run(($l4 + 168) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t168 = __loadI32($l4 + 168);
$l61 = $t168;
__storeI32($l4 + 5528, $l61);
$t169 = __loadI64($l4 + 176);
__storeI64($l4 + 5544, $t169);
} while (false);
__storeI328((($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
__storeI64($l4 + 5536, __add64($l60, 1));
break 16;
} while (false);
$t170 = __loadI32($l4 + 5528);
$l61 = $t170;
do {
$t171 = __loadI64($l4 + 5536);
$l60 = $t171;
$t172 = __loadI64($l4 + 5544);
$l59 = $t172;
$t173 = __ltu64($l60, $l59);
if ($t173) { break 1; }
F68::run(($l4 + 184) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t174 = __loadI32($l4 + 184);
$l61 = $t174;
__storeI32($l4 + 5528, $l61);
$t175 = __loadI64($l4 + 192);
__storeI64($l4 + 5544, $t175);
} while (false);
__storeI328((($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l4 + 5536, __add64($l60, 1));
break 15;
} while (false);
$t176 = __loadI64($l4 + 5536);
$l60 = $t176;
$t177 = !__ltu64($l60, $l58);
if ($t177) { break 14; }
$t178 = __loadI32($l4 + 5528);
$l61 = $t178;
do {
$t179 = __loadI64($l4 + 5544);
$l59 = $t179;
$t180 = __ltu64($l60, $l59);
if ($t180) { break 1; }
F68::run(($l4 + 200) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t181 = __loadI32($l4 + 200);
$l61 = $t181;
__storeI32($l4 + 5528, $l61);
$t182 = __loadI64($l4 + 208);
__storeI64($l4 + 5544, $t182);
} while (false);
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l61, 11);
__copy($__bloodpdfEngineM, ($l61 + 8) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 48);
__storeI64($l4 + 5536, __add64($l60, 1));
break 14;
} while (false);
$t183 = __loadI64($l4 + 5536);
$l60 = $t183;
$t184 = !__ltu64($l60, $l58);
if ($t184) { break 13; }
$t185 = __loadI32($l4 + 5528);
$l61 = $t185;
do {
$t186 = __loadI64($l4 + 5544);
$l59 = $t186;
$t187 = __ltu64($l60, $l59);
if ($t187) { break 1; }
F68::run(($l4 + 216) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t188 = __loadI32($l4 + 216);
$l61 = $t188;
__storeI32($l4 + 5528, $l61);
$t189 = __loadI64($l4 + 224);
__storeI64($l4 + 5544, $t189);
} while (false);
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l61, 12);
$l65 = ($l6 + 8) & 0xFFFFFFFF;
$t190 = __loadI64($l65);
__storeI64($l61 + 8, $t190);
$t191 = __loadI64($l65 + 8);
__storeI64($l61 + 16, $t191);
$t192 = __loadI64($l65 + 16);
__storeI64($l61 + 24, $t192);
$t193 = __loadI64($l65 + 24);
__storeI64($l61 + 32, $t193);
__copy($__bloodpdfEngineM, ($l61 + 40) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF, 64);
__storeI64($l4 + 5536, __add64($l60, 1));
break 13;
} while (false);
$t194 = __loadI64($l4 + 5536);
$t195 = !__ltu64($t194, $l58);
if ($t195) { break 12; }
$t196 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
__storeI64($l45, $t196);
$t197 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
__storeI64($l45 + 8, $t197);
$t198 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
__storeI64($l45 + 16, $t198);
$t199 = __loadI328U((($l6 + 32) & 0xFFFFFFFF));
$l61 = $t199;
F123::run($l45);
__storeI328($l4 + 576, $l61);
__storeI328($l4 + 544, 13);
$t200 = __loadI32($l4 + 5528);
$l61 = $t200;
do {
$t201 = __loadI64($l4 + 5536);
$l60 = $t201;
$t202 = __loadI64($l4 + 5544);
$l59 = $t202;
$t203 = __ltu64($l60, $l59);
if ($t203) { break 1; }
F68::run(($l4 + 232) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t204 = __loadI32($l4 + 232);
$l61 = $t204;
__storeI32($l4 + 5528, $l61);
$t205 = __loadI64($l4 + 240);
__storeI64($l4 + 5544, $t205);
} while (false);
__copy($__bloodpdfEngineM, ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l4 + 544) & 0xFFFFFFFF, 584);
__storeI64($l4 + 5536, __add64($l60, 1));
break 12;
} while (false);
$t206 = __loadI64((($l6 + 32) & 0xFFFFFFFF));
__storeI64($l4 + 7560, $t206);
$t207 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
__storeI64($l4 + 7552, $t207);
$t208 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
__storeI64($l4 + 7544, $t208);
$t209 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
__storeI64($l4 + 7536, $t209);
__copy($__bloodpdfEngineM, ($l4 + 6024) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF, 64);
do {
$t210 = __loadI64($l4 + 5536);
$l60 = $t210;
$t211 = __ltu64($l58, (__add64($l60, 18)));
if ($t211) { break 1; }
F1041::run(($l4 + 5528) & 0xFFFFFFFF, ($l4 + 7536) & 0xFFFFFFFF, ($l4 + 6024) & 0xFFFFFFFF, ($l4 + 3748) & 0xFFFFFFFF, $l62);
break 12;
} while (false);
$t212 = !__ltu64($l60, $l58);
if ($t212) { break 11; }
$t213 = __loadI32($l4 + 5528);
$l61 = $t213;
do {
$t214 = __loadI64($l4 + 5544);
$l59 = $t214;
$t215 = __ltu64($l60, $l59);
if ($t215) { break 1; }
F68::run(($l4 + 264) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t216 = __loadI32($l4 + 264);
$l61 = $t216;
__storeI32($l4 + 5528, $l61);
$t217 = __loadI64($l4 + 272);
__storeI64($l4 + 5544, $t217);
} while (false);
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t218 = __loadI64($l4 + 7560);
__storeI64($l61 + 32, $t218);
$t219 = __loadI64($l4 + 7552);
__storeI64($l61 + 24, $t219);
$t220 = __loadI64($l4 + 7544);
__storeI64($l61 + 16, $t220);
$t221 = __loadI64($l4 + 7536);
__storeI64($l61 + 8, $t221);
__copy($__bloodpdfEngineM, ($l61 + 40) & 0xFFFFFFFF, ($l4 + 6024) & 0xFFFFFFFF, 64);
__storeI328($l61, 15);
__storeI32($l61 + 104, $l56);
__storeI64($l4 + 5536, __add64($l60, 1));
break 11;
} while (false);
$t222 = __loadI64($l4 + 5536);
$t223 = !__ltu64($t222, $l58);
if ($t223) { break 10; }
__copy($__bloodpdfEngineM, ($l4 + 9752) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 576);
F1039::run(($l4 + 9752) & 0xFFFFFFFF);
do {
do {
do {
$t224 = __loadI328U($l4 + 10312);
$t225 = ($t224 !== 1);
if ($t225) { break 1; }
$t226 = __loadI328U($l4 + 10316);
$l61 = (((__divu(((((__mul32($t226, $l63)) + 127) & 0xFFFFFFFF) & 65535), 255)) << (24 & 31)) & 0xFFFFFFFF) | $l67;
break 2;
} while (false);
do {
do {
do {
do {
$t227 = __loadI328U($l4 + 10072);
$t228 = $t227;
if ($t228 === 0) { break 1; } elseif ($t228 === 1) { break 2; } else { break 3; }
} while (false);
$t229 = __loadI328U($l4 + 9752);
$l61 = $t229;
$t230 = $l61;
if ($t230) { break 3; }
break 5;
} while (false);
F249::run($l44);
} while (false);
$t231 = __loadI328U($l4 + 9752);
$l61 = $t231;
} while (false);
__storeI328($l4 + 10072, 0);
do {
$t232 = (($l61 & 255) !== 1);
if ($t232) { break 1; }
F250::run(($l4 + 9752) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 10312, 1);
__storeI328($l4 + 9752, 0);
$l61 = $l56;
} while (false);
__storeI32($l4 + 10313, $l61);
} while (false);
do {
$t233 = __loadI328U($l4 + 10317);
$t234 = ($t233 !== 1);
if ($t234) { break 1; }
$t235 = __loadI328U($l4 + 10321);
__storeI32($l4 + 10318, (((__divu(((((__mul32($t235, $l63)) + 127) & 0xFFFFFFFF) & 65535), 255)) << (24 & 31)) & 0xFFFFFFFF) | $l67);
} while (false);
$t236 = __loadI32($l4 + 5528);
$l61 = $t236;
do {
$t237 = __loadI64($l4 + 5536);
$l60 = $t237;
$t238 = __loadI64($l4 + 5544);
$l59 = $t238;
$t239 = __ltu64($l60, $l59);
if ($t239) { break 1; }
F68::run(($l4 + 312) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t240 = __loadI32($l4 + 312);
$l61 = $t240;
__storeI32($l4 + 5528, $l61);
$t241 = __loadI64($l4 + 320);
__storeI64($l4 + 5544, $t241);
} while (false);
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l61, 22);
__copy($__bloodpdfEngineM, ($l61 + 8) & 0xFFFFFFFF, ($l4 + 9752) & 0xFFFFFFFF, 576);
__storeI64($l4 + 5536, __add64($l60, 1));
break 10;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 8584) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF, 64);
$t242 = __loadI32((($l6 + 104) & 0xFFFFFFFF));
$l65 = $t242;
$t243 = ($l65 < 16777216);
if ($t243) { break 9; }
$t244 = __loadI64($l4 + 5536);
$l60 = $t244;
$t245 = !__ltu64($l60, $l58);
if ($t245) { break 9; }
$l61 = ($l6 + 8) & 0xFFFFFFFF;
$l72 = (((__divu(((((__mul32($l63, ($l65 >> (24 & 31)))) + 127) & 0xFFFFFFFF) & 65535), 255)) << (24 & 31)) & 0xFFFFFFFF) | $l67;
__storeI32($l4 + 10336, $l72);
$t246 = __ltu64($l58, (__add64($l60, 18)));
if ($t246) { break 8; }
F1041::run(($l4 + 5528) & 0xFFFFFFFF, $l61, ($l4 + 8584) & 0xFFFFFFFF, ($l4 + 10336) & 0xFFFFFFFF, $l62);
break 9;
} while (false);
$t247 = __loadI32((($l6 + 104) & 0xFFFFFFFF));
$l61 = $t247;
$t248 = ($l61 < 16777216);
if ($t248) { break 8; }
$t249 = __loadI64($l4 + 5536);
$l60 = $t249;
$t250 = __ltu64($l60, $l58);
if ($t250) { break 6; }
break 8;
} while (false);
$t251 = __loadI32((($l6 + 40) & 0xFFFFFFFF));
$l61 = $t251;
$t252 = ($l61 < 16777216);
if ($t252) { break 7; }
$t253 = __loadI64($l4 + 5536);
$l60 = $t253;
$t254 = __ltu64($l60, $l58);
if ($t254) { break 4; }
break 7;
} while (false);
$t255 = __loadI64($l4 + 5536);
$t256 = __ltu64($t255, $l58);
if ($t256) { break 2; }
break 6;
} while (false);
$t257 = __loadI32($l4 + 5528);
$l61 = $t257;
do {
$t258 = __loadI64($l4 + 5536);
$l9 = $t258;
$t259 = __loadI64($l4 + 5544);
$l60 = $t259;
$t260 = __ltu64($l9, $l60);
if ($t260) { break 1; }
F68::run(($l4 + 152) & 0xFFFFFFFF, $l61, $l9, $l60, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t261 = __loadI32($l4 + 152);
$l61 = $t261;
__storeI32($l4 + 5528, $l61);
$t262 = __loadI64($l4 + 160);
$l60 = $t262;
__storeI64($l4 + 5544, $l60);
} while (false);
__storeI328((($l61 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
$l58 = __add64($l9, 1);
break 7;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 9168) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 240);
F97::run(($l4 + 9168) & 0xFFFFFFFF);
$t263 = __loadI328U($l4 + 9392);
__storeI32($l4 + 9389, (((__divu(((((__mul32($l63, $t263)) + 127) & 0xFFFFFFFF) & 65535), 255)) << (24 & 31)) & 0xFFFFFFFF) | $l67);
$t264 = __loadI32($l4 + 5528);
$l61 = $t264;
do {
$t265 = __loadI64($l4 + 5536);
$l60 = $t265;
$t266 = __loadI64($l4 + 5544);
$l59 = $t266;
$t267 = __ltu64($l60, $l59);
if ($t267) { break 1; }
F68::run(($l4 + 328) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t268 = __loadI32($l4 + 328);
$l61 = $t268;
__storeI32($l4 + 5528, $l61);
$t269 = __loadI64($l4 + 336);
__storeI64($l4 + 5544, $t269);
} while (false);
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l61, 23);
__copy($__bloodpdfEngineM, ($l61 + 8) & 0xFFFFFFFF, ($l4 + 9168) & 0xFFFFFFFF, 240);
__storeI64($l4 + 5536, __add64($l60, 1));
break 4;
} while (false);
$t270 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$l57 = $t270;
$t271 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$l64 = $t271;
$t272 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$l66 = $t272;
$t273 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$l68 = $t273;
$t274 = __loadI328U((($l6 + 56) & 0xFFFFFFFF));
$l65 = $t274;
$t275 = __loadF64((($l6 + 48) & 0xFFFFFFFF));
$l71 = $t275;
$l72 = __divu(((((__mul32($l63, ($l61 >> (24 & 31)))) + 127) & 0xFFFFFFFF) & 65535), 255);
$t276 = __loadI32($l4 + 5528);
$l61 = $t276;
do {
$t277 = __loadI64($l4 + 5544);
$l59 = $t277;
$t278 = __ltu64($l60, $l59);
if ($t278) { break 1; }
F68::run(($l4 + 296) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t279 = __loadI32($l4 + 296);
$l61 = $t279;
__storeI32($l4 + 5528, $l61);
$t280 = __loadI64($l4 + 304);
__storeI64($l4 + 5544, $t280);
} while (false);
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l61 + 56, $l65);
__storeF64($l61 + 48, $l71);
__storeI328($l61 + 43, $l72);
__storeI328($l61 + 42, $l69);
__storeI328($l61 + 41, $l70);
__storeI328($l61 + 40, $l56);
__storeI328($l61, 20);
__storeF64($l61 + 32, $l57);
__storeF64($l61 + 24, $l64);
__storeF64($l61 + 16, $l66);
__storeF64($l61 + 8, $l68);
__storeI64($l4 + 5536, __add64($l60, 1));
break 3;
} while (false);
$t281 = __loadI328U((($l6 + 120) & 0xFFFFFFFF));
$l65 = $t281;
$t282 = __loadF64((($l6 + 112) & 0xFFFFFFFF));
$l57 = $t282;
$t283 = __loadI64((($l6 + 32) & 0xFFFFFFFF));
__storeI64($l43 + 24, $t283);
$t284 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
__storeI64($l43 + 16, $t284);
$t285 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
__storeI64($l43 + 8, $t285);
$t286 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
__storeI64($l43, $t286);
$l72 = __divu(((((__mul32($l63, ($l61 >> (24 & 31)))) + 127) & 0xFFFFFFFF) & 65535), 255);
$t287 = __loadI32($l4 + 5528);
$l61 = $t287;
do {
$t288 = __loadI64($l4 + 5544);
$l59 = $t288;
$t289 = __ltu64($l60, $l59);
if ($t289) { break 1; }
F68::run(($l4 + 280) & 0xFFFFFFFF, $l61, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t290 = __loadI32($l4 + 280);
$l61 = $t290;
__storeI32($l4 + 5528, $l61);
$t291 = __loadI64($l4 + 288);
__storeI64($l4 + 5544, $t291);
} while (false);
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l61, 16);
__copy($__bloodpdfEngineM, ($l61 + 1) & 0xFFFFFFFF, ($l4 + 11032) & 0xFFFFFFFF, 39);
__copy($__bloodpdfEngineM, ($l61 + 40) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF, 64);
__storeI328($l61 + 120, $l65);
__storeF64($l61 + 112, $l57);
__storeI328($l61 + 107, $l72);
__storeI328($l61 + 106, $l69);
__storeI328($l61 + 105, $l70);
__storeI328($l61 + 104, $l56);
__storeI64($l4 + 5536, __add64($l60, 1));
break 2;
} while (false);
$t292 = __loadI32($l4 + 5528);
$l65 = $t292;
do {
$t293 = __loadI64($l4 + 5544);
$l59 = $t293;
$t294 = __ltu64($l60, $l59);
if ($t294) { break 1; }
F68::run(($l4 + 248) & 0xFFFFFFFF, $l65, $l60, $l59, 584, 491733699);
__storeI64($l4 + 5528, 0);
$t295 = __loadI32($l4 + 248);
$l65 = $t295;
__storeI32($l4 + 5528, $l65);
$t296 = __loadI64($l4 + 256);
__storeI64($l4 + 5544, $t296);
} while (false);
$l65 = ($l65 + (__mul32((($l60 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t297 = __loadI64($l61 + 24);
__storeI64($l65 + 32, $t297);
$t298 = __loadI64($l61 + 16);
__storeI64($l65 + 24, $t298);
$t299 = __loadI64($l61 + 8);
__storeI64($l65 + 16, $t299);
$t300 = __loadI64($l61);
__storeI64($l65 + 8, $t300);
__copy($__bloodpdfEngineM, ($l65 + 40) & 0xFFFFFFFF, ($l4 + 8584) & 0xFFFFFFFF, 64);
__storeI328($l65, 15);
__storeI32($l65 + 104, $l72);
__storeI64($l4 + 5536, __add64($l60, 1));
} while (false);
$l9 = __add64($l9, -1);
$l6 = ($l6 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$l9 = __add64($l58, $l5);
$t301 = ($l9 === 0);
if ($t301) { break 1; }
F138::run(($l4 + 128) & 0xFFFFFFFF, 0, 0, 0, 584, $l9, 0, 439075471);
$t302 = __loadI32($l4 + 128);
$l7 = $t302;
$t303 = __loadI64($l4 + 144);
$l55 = $t303;
} while (false);
$l9 = 0;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t304 = ($l58 === $l9);
if ($t304) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 3160) & 0xFFFFFFFF, ($l61 + $l6) & 0xFFFFFFFF, 584);
do {
$t305 = ($l60 !== 0);
if ($t305) { break 1; }
F456::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
do {
$t306 = __ltu64($l9, $l55);
if ($t306) { break 1; }
F68::run(($l4 + 112) & 0xFFFFFFFF, $l7, $l9, $l55, 584, 439075471);
$t307 = __loadI32($l4 + 112);
$l7 = $t307;
$t308 = __loadI64($l4 + 120);
$l55 = $t308;
} while (false);
__copy($__bloodpdfEngineM, ($l7 + $l6) & 0xFFFFFFFF, ($l4 + 3160) & 0xFFFFFFFF, 584);
$l9 = __add64($l9, 1);
$l6 = ($l6 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = 0;
$t309 = __loadI64(0 + 437080);
$l59 = $t309;
$l9 = $l59 & 4294967295;
__storeI64(0 + 437080, ((($l9 === 4294967295)) ? 4294967295 : (__add64($l9, 1))) | ($l59 & -4294967296));
$l9 = 0;
F420::run($l61, ($l61) ? ((($l60 === 0)) ? $l58 : 0) : $l58, $l60);
__storeI6432(0 + 437080, $l59);
$l61 = __mul32((($l58 & 0xFFFFFFFF)), 584);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = __add64($l58, $l9);
$t310 = ($l5 === $l9);
if ($t310) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 2576) & 0xFFFFFFFF, ($l10 + $l6) & 0xFFFFFFFF, 584);
do {
$t311 = ($l1 !== 0);
if ($t311) { break 1; }
F456::run(($l4 + 2576) & 0xFFFFFFFF);
} while (false);
do {
$t312 = __ltu64($l60, $l55);
if ($t312) { break 1; }
$t313 = ((__add64($l60, 1)) === 0);
if ($t313) { break 5; }
F68::run(($l4 + 96) & 0xFFFFFFFF, $l7, $l60, $l55, 584, 439075471);
$t314 = __loadI32($l4 + 96);
$l7 = $t314;
$t315 = __loadI64($l4 + 104);
$l55 = $t315;
} while (false);
__copy($__bloodpdfEngineM, ((($l7 + $l61) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF, 584);
$l9 = __add64($l9, 1);
$l6 = ($l6 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t316 = __loadI64(0 + 437080);
$l9 = $t316;
$l58 = $l9 & 4294967295;
__storeI64(0 + 437080, ((($l58 === 4294967295)) ? 4294967295 : (__add64($l58, 1))) | ($l9 & -4294967296));
F420::run($l10, ($l10) ? ((($l1 === 0)) ? $l5 : 0) : $l5, $l1);
__storeI6432(0 + 437080, $l9);
$l5 = $l60;
$l1 = $l55;
$l10 = $l7;
} while (false);
$l9 = $l8;
continue 2;
} while (false);
break;
}
F44::run(219537735, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 11904) & 0xFFFFFFFF;
}
}
