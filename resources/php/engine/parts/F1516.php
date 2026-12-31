<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1516 {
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
$l2 = ($__bloodpdfEngineG0 - 2144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__fill($__bloodpdfEngineM, ($l2 + 1896) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l2 + 1776) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l2 + 1632) & 0xFFFFFFFF, 0, 48);
F59::run(($l2 + 984) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 1000);
$l4 = $t0;
__storeI64($l2 + 2136, $l4);
$t1 = __loadI64($l2 + 992);
$l5 = $t1;
__storeI64($l2 + 2128, $l5);
$t2 = __loadI64($l2 + 984);
__storeI64($l2 + 2120, $t2);
F60::run(($l2 + 960) & 0xFFFFFFFF, ($l2 + 2120) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 976);
$l6 = $t3;
__storeI64($l2 + 2112, $l6);
$t4 = __loadI64($l2 + 968);
$l7 = $t4;
__storeI64($l2 + 2104, $l7);
$t5 = __loadI32($l2 + 964);
__storeI32($l2 + 2100, $t5);
$t6 = __loadI32($l2 + 960);
$l1 = $t6;
__storeI32($l2 + 2096, $l1);
do {
do {
do {
do {
do {
do {
do {
$t7 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t7) { break 1; }
$t8 = ($l6 >= 1);
if ($t8) { break 2; }
break 5;
} while (false);
$l5 = __add64(((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7), -4);
$t9 = __ltu64(2, $l5);
if ($t9) { break 3; }
do {
$t10 = ($l5 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 3; } else { break 1; }
} while (false);
$t11 = __loadI32(((($l6 < -6917529027641081856)) ? (($l2 + 2096) & 0xFFFFFFFF) : $l1));
$t12 = ($t11 !== 1701736302);
if ($t12) { break 3; }
$t13 = ($l6 < 1);
if ($t13) { break 4; }
} while (false);
F61::run(($l2 + 2096) & 0xFFFFFFFF);
$t14 = __loadI64($l2 + 2136);
$l4 = $t14;
break 3;
} while (false);
$t15 = F20::run((($l6 < -6917529027641081856)) ? (($l2 + 2096) & 0xFFFFFFFF) : $l1, 268421, 6);
$l3 = (int)(($t15 === 0));
} while (false);
do {
$t16 = ($l6 < 1);
if ($t16) { break 1; }
F61::run(($l2 + 2096) & 0xFFFFFFFF);
$t17 = __loadI64($l2 + 2136);
$l4 = $t17;
} while (false);
$t18 = ($l3 === 0);
if ($t18) { break 2; }
} while (false);
do {
$t19 = ($l4 < 1);
if ($t19) { break 1; }
F61::run(($l2 + 2120) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t20 = __loadI64($l2 + 2128);
$l6 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t20;
$l8 = ((($l2 + 1896) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l9 = ((($l2 + 1776) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l10 = ((($l2 + 1632) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l5 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t21 = !__ltu64($l5, $l6);
if ($t21) { break 1; }
$t22 = __loadI32($l2 + 2120);
$t23 = __loadI64($l2 + 2136);
$l7 = $t23;
$l1 = (((($l7 < -6917529027641081856)) ? (($l2 + 2120) & 0xFFFFFFFF) : $t22) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l6 === $l4);
if ($t24) { break 2; }
$t25 = __loadI328U($l1);
$l3 = $t25;
$t26 = ($l3 > 32);
if ($t26) { break 3; }
$t27 = (((((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t27) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
$t28 = ($l7 >= 1);
if ($t28) { break 3; }
break 4;
} while (false);
$t29 = ($l3 === 34);
if ($t29) { break 4; }
$t30 = ($l3 === 39);
if ($t30) { break 4; }
$l5 = (__ltu64($l4, $l6)) ? $l6 : $l4;
$l7 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = !__ltu64($l7, $l6);
if ($t31) { break 7; }
$t32 = __loadI328U($l1);
$l3 = $t32;
$t33 = ($l3 === 40);
if ($t33) { break 6; }
do {
$t34 = ($l3 > 32);
if ($t34) { break 1; }
$t35 = (((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1;
if ($t35) { break 7; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t36 = __loadI64($l2 + 2136);
$t37 = ($t36 < 1);
if ($t37) { break 2; }
} while (false);
F61::run(($l2 + 2120) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, $l12);
__storeI64($l0 + 8, $l11);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l13);
break 6;
} while (false);
__storeI64($l2 + 2088, 0);
__storeI64($l2 + 2080, 0);
__storeI64($l2 + 2072, 0);
__storeI64($l2 + 2064, 0);
$l5 = __add64($l4, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t38 = !__ltu64($l5, $l6);
if ($t38) { break 1; }
do {
$t39 = __loadI32($l2 + 2120);
$t40 = __loadI64($l2 + 2136);
$l14 = (($t40 < -6917529027641081856)) ? (($l2 + 2120) & 0xFFFFFFFF) : $t39;
$l15 = ($l5 & 0xFFFFFFFF);
$l16 = ($l14 + $l15) & 0xFFFFFFFF;
$t41 = __loadI328U($l16);
$l1 = $t41;
$t42 = ($l1 === $l3);
if ($t42) { break 1; }
$l4 = __add64($l5, 1);
do {
do {
$t43 = ($l1 !== 92);
if ($t43) { break 1; }
$t44 = __ltu64($l4, $l6);
if ($t44) { break 2; }
} while (false);
F88::run(($l2 + 2064) & 0xFFFFFFFF, $l1);
$l5 = $l4;
continue 7;
} while (false);
do {
$t45 = __loadI328U((($l14 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t45;
$t46 = ($l1 !== 110);
if ($t46) { break 1; }
$l1 = 10;
break 6;
} while (false);
do {
$t47 = ($l1 !== 116);
if ($t47) { break 1; }
$l1 = 9;
break 6;
} while (false);
$t48 = F1591::run($l1);
$t49 = (($t48 & 255) !== 1);
if ($t49) { break 5; }
$l17 = ($l16 + 1) & 0xFFFFFFFF;
$l1 = 0;
$l16 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = (int)(!__ltu64($l4, $l6));
$t50 = $l18;
if ($t50) { break 2; }
$t51 = ($l1 > 5);
if ($t51) { break 2; }
$t52 = __loadI328U((($l17 + $l1) & 0xFFFFFFFF));
$t53 = F1591::run($t52);
$l5 = $t53;
$t54 = (($l5 & 255) !== 1);
if ($t54) { break 3; }
do {
$t55 = ($l16 > 268435455);
if ($t55) { break 1; }
$l18 = ($l16 << (4 & 31)) & 0xFFFFFFFF;
$l16 = ($l18 + ((($l5 & 0xFFFFFFFF)) >> (8 & 31))) & 0xFFFFFFFF;
$t56 = ($l16 < $l18);
if ($t56) { break 9; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
F38::run(1000786436, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t57 = ($l18 === 0);
if ($t57) { break 1; }
$l5 = $l4;
break 4;
} while (false);
$l1 = ((($l15 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l1 = ((($l15 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
} while (false);
$t58 = __loadI648U((($l14 + $l1) & 0xFFFFFFFF));
$l5 = $t58;
$l5 = __add64($l4, ((((int)(__ltu64($l5, 33)))) & (__shru64(4294981120, $l5))));
} while (false);
$l1 = $l16 & 2095104;
$t59 = ((($l16 + 4293853184) & 0xFFFFFFFF) < 4293853185);
if ($t59) { continue 6; }
$t60 = ($l1 === 55296);
if ($t60) { continue 6; }
do {
$t61 = ($l16 > 127);
if ($t61) { break 1; }
F88::run(($l2 + 2064) & 0xFFFFFFFF, $l16);
continue 7;
} while (false);
do {
$t62 = ($l16 > 2047);
if ($t62) { break 1; }
F88::run(($l2 + 2064) & 0xFFFFFFFF, ($l16 >> (6 & 31)) | 4294967232);
F88::run(($l2 + 2064) & 0xFFFFFFFF, ($l16 & 63) | 4294967168);
continue 7;
} while (false);
do {
$t63 = ($l16 > 65535);
if ($t63) { break 1; }
F88::run(($l2 + 2064) & 0xFFFFFFFF, ($l16 >> (12 & 31)) | 4294967264);
F88::run(($l2 + 2064) & 0xFFFFFFFF, (($l16 >> (6 & 31)) & 63) | 4294967168);
F88::run(($l2 + 2064) & 0xFFFFFFFF, ($l16 & 63) | 4294967168);
continue 7;
} while (false);
F88::run(($l2 + 2064) & 0xFFFFFFFF, ($l16 >> (18 & 31)) | 4294967280);
F88::run(($l2 + 2064) & 0xFFFFFFFF, (($l16 >> (12 & 31)) & 63) | 4294967168);
F88::run(($l2 + 2064) & 0xFFFFFFFF, (($l16 >> (6 & 31)) & 63) | 4294967168);
F88::run(($l2 + 2064) & 0xFFFFFFFF, ($l16 & 63) | 4294967168);
continue 6;
} while (false);
$l5 = __add64($l5, 1);
} while (false);
F120::run(($l2 + 944) & 0xFFFFFFFF, ($l2 + 2064) & 0xFFFFFFFF);
$t64 = __loadI32($l2 + 944);
$t65 = __loadI64($l2 + 952);
F598::run(($l2 + 920) & 0xFFFFFFFF, $t64, $t65);
$t66 = __loadI64($l2 + 936);
$l4 = $t66;
$t67 = __loadI64($l2 + 928);
$l7 = $t67;
$t68 = __loadI32($l2 + 924);
$l3 = $t68;
$t69 = __loadI32($l2 + 920);
$l16 = $t69;
F118::run(($l2 + 2064) & 0xFFFFFFFF);
do {
$t70 = __ltu64($l11, $l12);
if ($t70) { break 1; }
$t71 = ($l11 === -1);
if ($t71) { break 3; }
F68::run(($l2 + 904) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t72 = __loadI32($l2 + 904);
$l13 = $t72;
$t73 = __loadI64($l2 + 912);
$l12 = $t73;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI64($l1 + 24, $l4);
__storeI64($l1 + 16, $l7);
__storeI32($l1 + 12, $l3);
__storeI32($l1 + 8, $l16);
__storeI328($l1, 0);
break 7;
} while (false);
F38::run(1000786436, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1000786436, 354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F88::run(($l2 + 2064) & 0xFFFFFFFF, $l1);
$l5 = __add64($l5, 2);
continue 1;
}
} while (false);
$l5 = $l7;
} while (false);
F78::run(($l2 + 880) & 0xFFFFFFFF, ($l2 + 2120) & 0xFFFFFFFF, $l4, $l5);
$t74 = __loadI64($l2 + 896);
$l19 = $t74;
__storeI64($l2 + 1528, $l19);
$t75 = __loadI64($l2 + 888);
__storeI64($l2 + 1520, $t75);
$t76 = __loadI64($l2 + 880);
__storeI64($l2 + 1512, $t76);
F60::run(($l2 + 856) & 0xFFFFFFFF, ($l2 + 1512) & 0xFFFFFFFF);
$t77 = __loadI64($l2 + 872);
$l20 = $t77;
__storeI64($l2 + 2056, $l20);
$t78 = __loadI64($l2 + 864);
__storeI64($l2 + 2048, $t78);
$t79 = __loadI64($l2 + 856);
__storeI64($l2 + 2040, $t79);
do {
$t80 = ($l19 < 1);
if ($t80) { break 1; }
F61::run(($l2 + 1512) & 0xFFFFFFFF);
} while (false);
do {
$t81 = !__ltu64($l7, $l6);
if ($t81) { break 1; }
$t82 = __loadI32($l2 + 2120);
$t83 = __loadI64($l2 + 2136);
$l14 = (($t83 < -6917529027641081856)) ? (($l2 + 2120) & 0xFFFFFFFF) : $t82;
$t84 = __loadI328U((($l14 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t85 = ($t84 !== 40);
if ($t85) { break 1; }
$l18 = 1;
$l3 = 0;
$l7 = __add64($l5, 1);
$l5 = $l7;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l14 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = $l3;
$l16 = $l17 & 255;
$l4 = $l5;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = (int)(__ltu64($l4, $l6));
$t86 = !__ltu64($l4, $l6);
if ($t86) { break 6; }
$t87 = (__s32($l18) < __s32(1));
if ($t87) { break 6; }
$t88 = __loadI328U($l1);
$l3 = $t88;
$t89 = ($l16 === 0);
if ($t89) { break 2; }
do {
$t90 = ($l3 !== 92);
if ($t90) { break 1; }
$t91 = !__ltu64((__add64($l4, 1)), $l6);
if ($t91) { break 1; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l4 = __add64($l4, 2);
continue 2;
} while (false);
break;
}
$l3 = (($l3 === $l16)) ? 0 : $l17;
$l5 = $l4;
break 2;
} while (false);
do {
do {
do {
$t92 = ($l3 + 4294967262) & 0xFFFFFFFF;
if ($t92 === 0) { break 4; } elseif ($t92 === 1) { break 1; } elseif ($t92 === 2) { break 1; } elseif ($t92 === 3) { break 1; } elseif ($t92 === 4) { break 1; } elseif ($t92 === 5) { break 4; } elseif ($t92 === 6) { break 3; } elseif ($t92 === 7) { break 2; } else { break 1; }
} while (false);
$l3 = 0;
break 3;
} while (false);
$l3 = 0;
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
$t93 = $l18;
if ($t93) { break 2; }
$l3 = 1;
break 6;
} while (false);
$l1 = ($l18 + 1) & 0xFFFFFFFF;
$t94 = (__s32($l1) < __s32($l18));
if ($t94) { break 2; }
$l3 = 0;
$l18 = $l1;
} while (false);
$l5 = __add64($l5, 1);
continue 2;
} while (false);
break;
}
F38::run(1000786436, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l4;
} while (false);
F78::run(($l2 + 768) & 0xFFFFFFFF, ($l2 + 2120) & 0xFFFFFFFF, $l7, $l5);
$t95 = __loadI64($l2 + 784);
__storeI64($l2 + 1504, $t95);
$t96 = __loadI64($l2 + 776);
__storeI64($l2 + 1496, $t96);
$t97 = __loadI64($l2 + 768);
__storeI64($l2 + 1488, $t97);
F59::run(($l2 + 744) & 0xFFFFFFFF, ($l2 + 1488) & 0xFFFFFFFF);
$t98 = __loadI64($l2 + 760);
$l4 = $t98;
$t99 = __loadI64($l2 + 752);
$l7 = $t99;
$t100 = __loadI32($l2 + 748);
$l1 = $t100;
$t101 = __loadI32($l2 + 744);
$l16 = $t101;
do {
$t102 = __loadI64($l2 + 1504);
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F61::run(($l2 + 1488) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 2032, $l4);
__storeI64($l2 + 2024, $l7);
__storeI32($l2 + 2020, $l1);
__storeI32($l2 + 2016, $l16);
do {
$t104 = ($l3 === 0);
if ($t104) { break 1; }
$t105 = __loadI32($l2 + 2120);
$t106 = __loadI64($l2 + 2136);
$t107 = __loadI328U(((((($t106 < -6917529027641081856)) ? (($l2 + 2120) & 0xFFFFFFFF) : $t105) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = __add64($l5, (((int)(($t107 === 41)))));
} while (false);
__storeI64($l2 + 1480, 0);
__storeI64($l2 + 1472, 96);
__storeI32($l2 + 1468, 0);
__storeI32($l2 + 1464, 285199);
$t108 = F58::run(($l2 + 1464) & 0xFFFFFFFF, ($l2 + 2040) & 0xFFFFFFFF);
$l1 = $t108;
do {
$t109 = ($l20 < 1);
if ($t109) { break 1; }
F61::run(($l2 + 2040) & 0xFFFFFFFF);
} while (false);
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
$t110 = $l1;
if ($t110 === 0) { break 1; } elseif ($t110 === 1) { break 2; } elseif ($t110 === 2) { break 3; } elseif ($t110 === 3) { break 4; } elseif ($t110 === 4) { break 5; } elseif ($t110 === 5) { break 6; } elseif ($t110 === 6) { break 7; } elseif ($t110 === 7) { break 8; } elseif ($t110 === 8) { break 9; } elseif ($t110 === 9) { break 10; } else { break 11; }
} while (false);
F687::run(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF, 44);
do {
$t111 = __loadI64($l2 + 2032);
$t112 = ($t111 < 1);
if ($t112) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t113 = __loadI64($l2 + 1024);
$l20 = $t113;
$t114 = __loadI32($l2 + 1008);
$l1 = $t114;
do {
do {
$t115 = __loadI64($l2 + 1016);
$l4 = $t115;
$t116 = (((int)(($l4 === 0))) === 0);
if ($t116) { break 1; }
$l7 = 0;
$l19 = 4;
$l3 = 0;
$l16 = 271241;
break 2;
} while (false);
F59::run(($l2 + 72) & 0xFFFFFFFF, $l1);
$t117 = __loadI64($l2 + 88);
$l7 = $t117;
$t118 = __loadI64($l2 + 80);
$l19 = $t118;
$t119 = __loadI32($l2 + 76);
$l3 = $t119;
$t120 = __loadI32($l2 + 72);
$l16 = $t120;
} while (false);
__storeI64($l2 + 2008, $l7);
__storeI64($l2 + 2000, $l19);
__storeI32($l2 + 1996, $l3);
__storeI32($l2 + 1992, $l16);
do {
do {
do {
do {
do {
$t121 = __ltu64(1, $l4);
if ($t121) { break 1; }
__storeI64($l2 + 1456, 0);
__storeI64($l2 + 1448, 12);
__storeI32($l2 + 1444, 0);
__storeI32($l2 + 1440, 294702);
F60::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 1992) & 0xFFFFFFFF);
$t122 = __loadI64($l2 + 64);
$l19 = $t122;
__storeI64($l2 + 1432, $l19);
$t123 = __loadI64($l2 + 56);
__storeI64($l2 + 1424, $t123);
$t124 = __loadI64($l2 + 48);
__storeI64($l2 + 1416, $t124);
$t125 = F58::run(($l2 + 1440) & 0xFFFFFFFF, ($l2 + 1416) & 0xFFFFFFFF);
$l3 = $t125;
do {
$t126 = ($l19 < 1);
if ($t126) { break 1; }
F61::run(($l2 + 1416) & 0xFFFFFFFF);
} while (false);
$t127 = $l3;
if ($t127 === 0) { break 4; } elseif ($t127 === 1) { break 5; } else { break 2; }
} while (false);
$t128 = F1652::run(($l1 + 24) & 0xFFFFFFFF);
$l3 = $t128;
F69::run($l1, $l4, $l20);
$l1 = $l3 & 255;
$l3 = (($l1 === 14)) ? 4 : $l1;
break 2;
} while (false);
F69::run($l1, $l4, $l20);
$l3 = 4;
} while (false);
do {
$t129 = __ltu64($l11, $l12);
if ($t129) { break 1; }
$t130 = ($l11 === -1);
if ($t130) { break 14; }
F68::run($l2, $l13, $l11, $l12, 112, 2001572873);
$t131 = __loadI32($l2);
$l13 = $t131;
$t132 = __loadI64($l2 + 8);
$l12 = $t132;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t133 = __loadI64($l2 + 2008);
__storeI64($l1 + 24, $t133);
$t134 = __loadI64($l2 + 2000);
__storeI64($l1 + 16, $t134);
$t135 = __loadI64($l2 + 1992);
__storeI64($l1 + 8, $t135);
__storeI328($l1 + 32, $l3);
__storeI328($l1, 5);
break 46;
} while (false);
do {
$t136 = ($l7 < 1);
if ($t136) { break 1; }
F61::run(($l2 + 1992) & 0xFFFFFFFF);
} while (false);
F69::run($l1, $l4, $l20);
$t137 = !__ltu64($l11, $l12);
if ($t137) { break 41; }
break 42;
} while (false);
do {
$t138 = ($l7 < 1);
if ($t138) { break 1; }
F61::run(($l2 + 1992) & 0xFFFFFFFF);
} while (false);
F69::run($l1, $l4, $l20);
$t139 = !__ltu64($l11, $l12);
if ($t139) { break 37; }
break 38;
} while (false);
F687::run(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF, 44);
do {
$t140 = __loadI64($l2 + 2032);
$t141 = ($t140 < 1);
if ($t141) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t142 = __loadI64($l2 + 1024);
$l7 = $t142;
$t143 = __loadI32($l2 + 1008);
$l1 = $t143;
$t144 = __loadI64($l2 + 1016);
$l4 = $t144;
$t145 = __ltu64($l4, 2);
if ($t145) { break 11; }
$l3 = 4;
do {
$t146 = ($l4 === 2);
if ($t146) { break 1; }
$t147 = F1652::run(($l1 + 48) & 0xFFFFFFFF);
$l3 = $t147 & 255;
$l3 = (($l3 === 14)) ? 4 : $l3;
} while (false);
F59::run(($l2 + 160) & 0xFFFFFFFF, $l1);
$t148 = __loadI64($l2 + 176);
$l19 = $t148;
$t149 = __loadI64($l2 + 168);
$l20 = $t149;
$t150 = __loadI32($l2 + 164);
$l16 = $t150;
$t151 = __loadI32($l2 + 160);
$l18 = $t151;
F59::run(($l2 + 136) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t152 = __loadI64($l2 + 136);
$l21 = $t152;
$t153 = __loadI64($l2 + 144);
$l22 = $t153;
$t154 = __loadI64($l2 + 152);
$l23 = $t154;
F69::run($l1, $l4, $l7);
__storeI64($l2 + 1408, $l23);
__storeI64($l2 + 1400, $l22);
__storeI64($l2 + 1392, $l21);
F699::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 1392) & 0xFFFFFFFF);
$t155 = __loadI64($l2 + 128);
$l4 = $t155;
$t156 = __loadI64($l2 + 120);
$l7 = $t156;
$t157 = __loadI32($l2 + 116);
$l14 = $t157;
$t158 = __loadI32($l2 + 112);
$l17 = $t158;
do {
$t159 = __loadI64($l2 + 1408);
$t160 = ($t159 < 1);
if ($t160) { break 1; }
F61::run(($l2 + 1392) & 0xFFFFFFFF);
} while (false);
do {
$t161 = __ltu64($l11, $l12);
if ($t161) { break 1; }
$t162 = ($l11 === -1);
if ($t162) { break 13; }
F68::run(($l2 + 96) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t163 = __loadI32($l2 + 96);
$l13 = $t163;
$t164 = __loadI64($l2 + 104);
$l12 = $t164;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI328($l1 + 56, $l3);
__storeI64($l1 + 48, $l4);
__storeI64($l1 + 40, $l7);
__storeI32($l1 + 36, $l14);
__storeI32($l1 + 32, $l17);
__storeI64($l1 + 24, $l19);
__storeI64($l1 + 16, $l20);
__storeI32($l1 + 12, $l16);
__storeI32($l1 + 8, $l18);
__storeI328($l1, 6);
break 43;
} while (false);
F699::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF);
$t165 = __loadI64($l2 + 216);
$l4 = $t165;
$t166 = __loadI64($l2 + 208);
$l7 = $t166;
$t167 = __loadI32($l2 + 204);
$l3 = $t167;
$t168 = __loadI32($l2 + 200);
$l16 = $t168;
do {
$t169 = __loadI64($l2 + 2032);
$t170 = ($t169 < 1);
if ($t170) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
do {
$t171 = __ltu64($l11, $l12);
if ($t171) { break 1; }
$t172 = ($l11 === -1);
if ($t172) { break 13; }
F68::run(($l2 + 184) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t173 = __loadI32($l2 + 184);
$l13 = $t173;
$t174 = __loadI64($l2 + 192);
$l12 = $t174;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI64($l1 + 24, $l4);
__storeI64($l1 + 16, $l7);
__storeI32($l1 + 12, $l3);
__storeI32($l1 + 8, $l16);
__storeI328($l1, 3);
break 42;
} while (false);
F687::run(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF, 44);
do {
$t175 = __loadI64($l2 + 2032);
$t176 = ($t175 < 1);
if ($t176) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t177 = __loadI64($l2 + 1024);
$l7 = $t177;
$t178 = __loadI32($l2 + 1008);
$l1 = $t178;
$l3 = 0;
do {
do {
$t179 = __loadI64($l2 + 1016);
$l4 = $t179;
$t180 = __ltu64(1, $l4);
if ($t180) { break 1; }
do {
$t181 = ($l4 & 0xFFFFFFFF);
if ($t181 === 0) { break 1; } elseif ($t181 === 1) { break 3; } else { break 1; }
} while (false);
F69::run($l1, 0, $l7);
continue 44;
} while (false);
__storeI64($l2 + 1360, 0);
__storeI64($l2 + 1352, 25);
__storeI32($l2 + 1348, 0);
__storeI32($l2 + 1344, 282083);
F59::run(($l2 + 288) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t182 = __loadI64($l2 + 304);
$l19 = $t182;
__storeI64($l2 + 1384, $l19);
$t183 = __loadI64($l2 + 296);
__storeI64($l2 + 1376, $t183);
$t184 = __loadI64($l2 + 288);
__storeI64($l2 + 1368, $t184);
F60::run(($l2 + 264) & 0xFFFFFFFF, ($l2 + 1368) & 0xFFFFFFFF);
$t185 = __loadI64($l2 + 280);
$l20 = $t185;
__storeI64($l2 + 1336, $l20);
$t186 = __loadI64($l2 + 272);
__storeI64($l2 + 1328, $t186);
$t187 = __loadI64($l2 + 264);
__storeI64($l2 + 1320, $t187);
do {
$t188 = ($l19 < 1);
if ($t188) { break 1; }
F61::run(($l2 + 1368) & 0xFFFFFFFF);
} while (false);
$t189 = F58::run(($l2 + 1344) & 0xFFFFFFFF, ($l2 + 1320) & 0xFFFFFFFF);
$l16 = $t189;
do {
$t190 = ($l20 < 1);
if ($t190) { break 1; }
F61::run(($l2 + 1320) & 0xFFFFFFFF);
} while (false);
$t191 = ($l16 > 2);
if ($t191) { break 1; }
$l3 = ($l16 + 1) & 0xFFFFFFFF;
} while (false);
F59::run(($l2 + 240) & 0xFFFFFFFF, $l1);
$t192 = __loadI64($l2 + 256);
$l19 = $t192;
$t193 = __loadI64($l2 + 248);
$l20 = $t193;
$t194 = __loadI32($l2 + 244);
$l16 = $t194;
$t195 = __loadI32($l2 + 240);
$l18 = $t195;
F69::run($l1, $l4, $l7);
do {
$t196 = __ltu64($l11, $l12);
if ($t196) { break 1; }
$t197 = ($l11 === -1);
if ($t197) { break 13; }
F68::run(($l2 + 224) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t198 = __loadI32($l2 + 224);
$l13 = $t198;
$t199 = __loadI64($l2 + 232);
$l12 = $t199;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI328($l1 + 32, $l3);
__storeI64($l1 + 24, $l19);
__storeI64($l1 + 16, $l20);
__storeI32($l1 + 12, $l16);
__storeI32($l1 + 8, $l18);
__storeI328($l1, 4);
break 41;
} while (false);
F59::run(($l2 + 352) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF);
$t200 = __loadI64($l2 + 368);
$l4 = $t200;
$t201 = __loadI64($l2 + 360);
$l7 = $t201;
$t202 = __loadI32($l2 + 356);
$l1 = $t202;
$t203 = __loadI32($l2 + 352);
$l3 = $t203;
do {
$t204 = __loadI64($l2 + 2032);
$t205 = ($t204 < 1);
if ($t205) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1304, $l7);
__storeI32($l2 + 1300, $l1);
__storeI32($l2 + 1296, $l3);
__storeI64($l2 + 1312, $l4);
F60::run(($l2 + 328) & 0xFFFFFFFF, ($l2 + 1296) & 0xFFFFFFFF);
$t206 = __loadI64($l2 + 344);
$l7 = $t206;
__storeI64($l2 + 1984, $l7);
$t207 = __loadI64($l2 + 336);
__storeI64($l2 + 1976, $t207);
$t208 = __loadI64($l2 + 328);
__storeI64($l2 + 1968, $t208);
do {
$t209 = ($l4 < 1);
if ($t209) { break 1; }
F61::run(($l2 + 1296) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1288, 0);
__storeI64($l2 + 1280, 27);
__storeI32($l2 + 1276, 0);
__storeI32($l2 + 1272, 284724);
$t210 = F58::run(($l2 + 1272) & 0xFFFFFFFF, ($l2 + 1968) & 0xFFFFFFFF);
$l1 = $t210;
do {
$t211 = ($l7 < 1);
if ($t211) { break 1; }
F61::run(($l2 + 1968) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t212 = $l1;
if ($t212 === 0) { break 1; } elseif ($t212 === 1) { break 2; } elseif ($t212 === 2) { break 3; } else { break 4; }
} while (false);
$t213 = !__ltu64($l11, $l12);
if ($t213) { break 32; }
$l4 = 18;
$l3 = 272655;
break 35;
} while (false);
$t214 = !__ltu64($l11, $l12);
if ($t214) { break 30; }
$l4 = 17;
$l3 = 272617;
break 34;
} while (false);
$t215 = !__ltu64($l11, $l12);
if ($t215) { break 28; }
$l4 = 24;
$l3 = 272592;
break 33;
} while (false);
$t216 = !__ltu64($l11, $l12);
if ($t216) { break 26; }
$l4 = 11;
$l3 = 272580;
break 32;
} while (false);
F687::run(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF, 44);
do {
$t217 = __loadI64($l2 + 2032);
$t218 = ($t217 < 1);
if ($t218) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t219 = __loadI64($l2 + 1024);
$l7 = $t219;
$t220 = __loadI32($l2 + 1008);
$l1 = $t220;
$t221 = __loadI64($l2 + 1016);
$l19 = $t221;
$t222 = ($l19 === 0);
if ($t222) { break 11; }
F59::run(($l2 + 440) & 0xFFFFFFFF, $l1);
$t223 = __loadI64($l2 + 456);
$l4 = $t223;
__storeI64($l2 + 1960, $l4);
$t224 = __loadI64($l2 + 448);
$l20 = $t224;
__storeI64($l2 + 1952, $l20);
$t225 = __loadI64($l2 + 440);
__storeI64($l2 + 1944, $t225);
do {
do {
do {
$t226 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l20) === 0);
if ($t226) { break 1; }
$t227 = ($l19 === 1);
if ($t227) { break 2; }
__storeI64($l2 + 1240, 0);
__storeI64($l2 + 1232, 25);
__storeI32($l2 + 1228, 0);
__storeI32($l2 + 1224, 282083);
F59::run(($l2 + 416) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t228 = __loadI64($l2 + 416);
$l20 = $t228;
$t229 = __loadI64($l2 + 424);
$l21 = $t229;
$t230 = __loadI64($l2 + 432);
$l4 = $t230;
F69::run($l1, $l19, $l7);
__storeI64($l2 + 1264, $l4);
__storeI64($l2 + 1256, $l21);
__storeI64($l2 + 1248, $l20);
F60::run(($l2 + 392) & 0xFFFFFFFF, ($l2 + 1248) & 0xFFFFFFFF);
$t231 = __loadI64($l2 + 408);
$l7 = $t231;
__storeI64($l2 + 1216, $l7);
$t232 = __loadI64($l2 + 400);
__storeI64($l2 + 1208, $t232);
$t233 = __loadI64($l2 + 392);
__storeI64($l2 + 1200, $t233);
do {
$t234 = ($l4 < 1);
if ($t234) { break 1; }
F61::run(($l2 + 1248) & 0xFFFFFFFF);
} while (false);
$t235 = F58::run(($l2 + 1224) & 0xFFFFFFFF, ($l2 + 1200) & 0xFFFFFFFF);
$l1 = $t235;
do {
$t236 = ($l7 < 1);
if ($t236) { break 1; }
F61::run(($l2 + 1200) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$t237 = ($l1 >= 3);
if ($t237) { break 3; }
$l3 = ($l1 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t238 = ($l4 < 1);
if ($t238) { break 1; }
F61::run(($l2 + 1944) & 0xFFFFFFFF);
} while (false);
F69::run($l1, $l19, $l7);
continue 42;
} while (false);
F69::run($l1, 1, $l7);
$l3 = 0;
} while (false);
do {
$t239 = __ltu64($l11, $l12);
if ($t239) { break 1; }
$t240 = ($l11 === -1);
if ($t240) { break 13; }
F68::run(($l2 + 376) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t241 = __loadI32($l2 + 376);
$l13 = $t241;
$t242 = __loadI64($l2 + 384);
$l12 = $t242;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI328($l1, 11);
$t243 = __loadI64($l2 + 1944);
__storeI64($l1 + 8, $t243);
$t244 = __loadI64($l2 + 1952);
__storeI64($l1 + 16, $t244);
$t245 = __loadI64($l2 + 1960);
__storeI64($l1 + 24, $t245);
__storeI328($l1 + 32, $l3);
break 39;
} while (false);
F687::run(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF, 44);
do {
$t246 = __loadI64($l2 + 2032);
$t247 = ($t246 < 1);
if ($t247) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t248 = __loadI64($l2 + 1024);
$l7 = $t248;
$t249 = __loadI32($l2 + 1008);
$l1 = $t249;
$t250 = __loadI64($l2 + 1016);
$l4 = $t250;
$t251 = __ltu64($l4, 2);
if ($t251) { break 12; }
F1653::run(($l2 + 1896) & 0xFFFFFFFF, $l1);
$t252 = __loadI64($l8);
$l19 = $t252;
__storeI64($l8, 0);
$t253 = __loadI64($l8 + 8);
$l20 = $t253;
__storeI64($l8 + 8, 0);
$t254 = __loadI64($l8 + 16);
$l21 = $t254;
__storeI64($l8 + 16, 0);
$t255 = __loadI64($l2 + 1912);
__storeI64($l2 + 1888, $t255);
$t256 = __loadI64($l2 + 1904);
__storeI64($l2 + 1880, $t256);
$t257 = __loadI64($l2 + 1896);
__storeI64($l2 + 1872, $t257);
__storeI64($l2 + 1896, 0);
__storeI64($l2 + 1904, 0);
__storeI64($l2 + 1912, 0);
__storeI64($l2 + 1848, $l19);
__storeI64($l2 + 1856, $l20);
__storeI64($l2 + 1864, $l21);
F59::run(($l2 + 480) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t258 = __loadI64($l2 + 496);
$l19 = $t258;
__storeI64($l2 + 1840, $l19);
$t259 = __loadI64($l2 + 488);
$l20 = $t259;
__storeI64($l2 + 1832, $l20);
$t260 = __loadI64($l2 + 480);
__storeI64($l2 + 1824, $t260);
do {
do {
$t261 = ($l4 === 2);
if ($t261) { break 1; }
$t262 = F1652::run(($l1 + 48) & 0xFFFFFFFF);
$l3 = $t262;
F69::run($l1, $l4, $l7);
$l1 = $l3 & 255;
$l3 = (($l1 === 14)) ? 4 : $l1;
break 2;
} while (false);
F69::run($l1, 2, $l7);
$l3 = 4;
} while (false);
do {
$t263 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l20) === 0);
if ($t263) { break 1; }
do {
$t264 = __ltu64($l11, $l12);
if ($t264) { break 1; }
$t265 = ($l11 === -1);
if ($t265) { break 15; }
F68::run(($l2 + 464) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t266 = __loadI32($l2 + 464);
$l13 = $t266;
$t267 = __loadI64($l2 + 472);
$l12 = $t267;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI328($l1, 12);
$t268 = __loadI64($l2 + 1872);
__storeI64($l1 + 8, $t268);
$t269 = __loadI64($l2 + 1880);
__storeI64($l1 + 16, $t269);
$t270 = __loadI64($l2 + 1888);
__storeI64($l1 + 24, $t270);
$t271 = __loadI64($l2 + 1848);
__storeI64($l1 + 32, $t271);
$t272 = __loadI64($l2 + 1856);
__storeI64($l1 + 40, $t272);
$t273 = __loadI64($l2 + 1864);
__storeI64($l1 + 48, $t273);
$t274 = __loadI64($l2 + 1824);
__storeI64($l1 + 56, $t274);
$t275 = __loadI64($l2 + 1832);
__storeI64($l1 + 64, $t275);
$t276 = __loadI64($l2 + 1840);
__storeI64($l1 + 72, $t276);
__storeI328($l1 + 80, $l3);
break 39;
} while (false);
do {
$t277 = ($l19 < 1);
if ($t277) { break 1; }
F61::run(($l2 + 1824) & 0xFFFFFFFF);
} while (false);
do {
$t278 = __loadI64($l2 + 1864);
$t279 = ($t278 < 1);
if ($t279) { break 1; }
F61::run(($l2 + 1848) & 0xFFFFFFFF);
} while (false);
$t280 = __loadI64($l2 + 1888);
$t281 = ($t280 < 1);
if ($t281) { continue 39; }
F61::run(($l2 + 1872) & 0xFFFFFFFF);
continue 39;
} while (false);
F687::run(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF, 44);
do {
$t282 = __loadI64($l2 + 2032);
$t283 = ($t282 < 1);
if ($t283) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t284 = __loadI64($l2 + 1024);
$l7 = $t284;
$t285 = __loadI32($l2 + 1008);
$l1 = $t285;
$t286 = __loadI64($l2 + 1016);
$l4 = $t286;
$t287 = __ltu64($l4, 3);
if ($t287) { break 13; }
F1653::run(($l2 + 1776) & 0xFFFFFFFF, $l1);
$t288 = __loadI64($l9);
$l19 = $t288;
__storeI64($l9, 0);
$t289 = __loadI64($l9 + 8);
$l20 = $t289;
__storeI64($l9 + 8, 0);
$t290 = __loadI64($l9 + 16);
$l21 = $t290;
__storeI64($l9 + 16, 0);
$t291 = __loadI64($l2 + 1792);
__storeI64($l2 + 1768, $t291);
$t292 = __loadI64($l2 + 1784);
__storeI64($l2 + 1760, $t292);
$t293 = __loadI64($l2 + 1776);
__storeI64($l2 + 1752, $t293);
__storeI64($l2 + 1776, 0);
__storeI64($l2 + 1784, 0);
__storeI64($l2 + 1792, 0);
__storeI64($l2 + 1728, $l19);
__storeI64($l2 + 1736, $l20);
__storeI64($l2 + 1744, $l21);
F59::run(($l2 + 568) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t294 = __loadI64($l2 + 584);
$l19 = $t294;
__storeI64($l2 + 1720, $l19);
$t295 = __loadI64($l2 + 576);
$l20 = $t295;
__storeI64($l2 + 1712, $l20);
$t296 = __loadI64($l2 + 568);
__storeI64($l2 + 1704, $t296);
F59::run(($l2 + 544) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$t297 = __loadI64($l2 + 560);
__storeI64($l2 + 1192, $t297);
$t298 = __loadI64($l2 + 552);
__storeI64($l2 + 1184, $t298);
$t299 = __loadI64($l2 + 544);
__storeI64($l2 + 1176, $t299);
F699::run(($l2 + 520) & 0xFFFFFFFF, ($l2 + 1176) & 0xFFFFFFFF);
$t300 = __loadI64($l2 + 536);
$l21 = $t300;
__storeI64($l2 + 1696, $l21);
$t301 = __loadI64($l2 + 528);
__storeI64($l2 + 1688, $t301);
$t302 = __loadI64($l2 + 520);
__storeI64($l2 + 1680, $t302);
do {
$t303 = __loadI64($l2 + 1192);
$t304 = ($t303 < 1);
if ($t304) { break 1; }
F61::run(($l2 + 1176) & 0xFFFFFFFF);
} while (false);
do {
do {
$t305 = ($l4 === 3);
if ($t305) { break 1; }
$t306 = F1652::run(($l1 + 72) & 0xFFFFFFFF);
$l3 = $t306;
F69::run($l1, $l4, $l7);
$l1 = $l3 & 255;
$l3 = (($l1 === 14)) ? 4 : $l1;
break 2;
} while (false);
F69::run($l1, 3, $l7);
$l3 = 4;
} while (false);
do {
$t307 = (((($l19 < -6917529027641081856)) ? ((__shru64($l19, 56)) & 31) : $l20) === 0);
if ($t307) { break 1; }
do {
$t308 = __ltu64($l11, $l12);
if ($t308) { break 1; }
$t309 = ($l11 === -1);
if ($t309) { break 16; }
F68::run(($l2 + 504) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t310 = __loadI32($l2 + 504);
$l13 = $t310;
$t311 = __loadI64($l2 + 512);
$l12 = $t311;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI328($l1, 13);
$t312 = __loadI64($l2 + 1752);
__storeI64($l1 + 8, $t312);
$t313 = __loadI64($l2 + 1760);
__storeI64($l1 + 16, $t313);
$t314 = __loadI64($l2 + 1768);
__storeI64($l1 + 24, $t314);
$t315 = __loadI64($l2 + 1728);
__storeI64($l1 + 32, $t315);
$t316 = __loadI64($l2 + 1736);
__storeI64($l1 + 40, $t316);
$t317 = __loadI64($l2 + 1744);
__storeI64($l1 + 48, $t317);
$t318 = __loadI64($l2 + 1704);
__storeI64($l1 + 56, $t318);
$t319 = __loadI64($l2 + 1712);
__storeI64($l1 + 64, $t319);
$t320 = __loadI64($l2 + 1720);
__storeI64($l1 + 72, $t320);
__storeI328($l1 + 104, $l3);
$t321 = __loadI64($l2 + 1696);
__storeI64($l1 + 96, $t321);
$t322 = __loadI64($l2 + 1688);
__storeI64($l1 + 88, $t322);
$t323 = __loadI64($l2 + 1680);
__storeI64($l1 + 80, $t323);
break 38;
} while (false);
do {
$t324 = ($l21 < 1);
if ($t324) { break 1; }
F61::run(($l2 + 1680) & 0xFFFFFFFF);
} while (false);
do {
$t325 = ($l19 < 1);
if ($t325) { break 1; }
F61::run(($l2 + 1704) & 0xFFFFFFFF);
} while (false);
do {
$t326 = __loadI64($l2 + 1744);
$t327 = ($t326 < 1);
if ($t327) { break 1; }
F61::run(($l2 + 1728) & 0xFFFFFFFF);
} while (false);
$t328 = __loadI64($l2 + 1768);
$t329 = ($t328 < 1);
if ($t329) { continue 38; }
F61::run(($l2 + 1752) & 0xFFFFFFFF);
continue 38;
} while (false);
F687::run(($l2 + 1008) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF, 44);
do {
$t330 = __loadI64($l2 + 2032);
$t331 = ($t330 < 1);
if ($t331) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t332 = __loadI64($l2 + 1024);
$l4 = $t332;
$t333 = __loadI32($l2 + 1008);
$l1 = $t333;
$t334 = __loadI64($l2 + 1016);
$l7 = $t334;
$t335 = ($l7 === 0);
if ($t335) { break 14; }
F1653::run(($l2 + 1632) & 0xFFFFFFFF, $l1);
$t336 = __loadI64($l10);
$l19 = $t336;
__storeI64($l10, 0);
$t337 = __loadI64($l10 + 8);
$l20 = $t337;
__storeI64($l10 + 8, 0);
$t338 = __loadI64($l10 + 16);
$l21 = $t338;
__storeI64($l10 + 16, 0);
$t339 = __loadI64($l2 + 1648);
__storeI64($l2 + 1624, $t339);
$t340 = __loadI64($l2 + 1640);
__storeI64($l2 + 1616, $t340);
$t341 = __loadI64($l2 + 1632);
__storeI64($l2 + 1608, $t341);
__storeI64($l2 + 1632, 0);
__storeI64($l2 + 1640, 0);
__storeI64($l2 + 1648, 0);
__storeI64($l2 + 1584, $l19);
__storeI64($l2 + 1592, $l20);
__storeI64($l2 + 1600, $l21);
$t342 = ($l7 === 1);
if ($t342) { break 15; }
__storeI64($l2 + 1144, 0);
__storeI64($l2 + 1136, 27);
__storeI32($l2 + 1132, 0);
__storeI32($l2 + 1128, 284724);
F59::run(($l2 + 632) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t343 = __loadI64($l2 + 632);
$l20 = $t343;
$t344 = __loadI64($l2 + 640);
$l21 = $t344;
$t345 = __loadI64($l2 + 648);
$l19 = $t345;
F69::run($l1, $l7, $l4);
__storeI64($l2 + 1168, $l19);
__storeI64($l2 + 1160, $l21);
__storeI64($l2 + 1152, $l20);
F60::run(($l2 + 608) & 0xFFFFFFFF, ($l2 + 1152) & 0xFFFFFFFF);
$t346 = __loadI64($l2 + 624);
$l4 = $t346;
__storeI64($l2 + 1120, $l4);
$t347 = __loadI64($l2 + 616);
__storeI64($l2 + 1112, $t347);
$t348 = __loadI64($l2 + 608);
__storeI64($l2 + 1104, $t348);
do {
$t349 = ($l19 < 1);
if ($t349) { break 1; }
F61::run(($l2 + 1152) & 0xFFFFFFFF);
} while (false);
$t350 = F58::run(($l2 + 1128) & 0xFFFFFFFF, ($l2 + 1104) & 0xFFFFFFFF);
$l1 = $t350;
do {
$t351 = ($l4 < 1);
if ($t351) { break 1; }
F61::run(($l2 + 1104) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$t352 = ($l1 >= 3);
if ($t352) { break 21; }
$l3 = ($l1 + 1) & 0xFFFFFFFF;
break 21;
} while (false);
F59::run(($l2 + 720) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF);
$t353 = __loadI64($l2 + 736);
$l4 = $t353;
__storeI64($l2 + 1096, $l4);
$t354 = __loadI64($l2 + 728);
__storeI64($l2 + 1088, $t354);
$t355 = __loadI64($l2 + 720);
__storeI64($l2 + 1080, $t355);
F60::run(($l2 + 696) & 0xFFFFFFFF, ($l2 + 1080) & 0xFFFFFFFF);
$t356 = __loadI64($l2 + 712);
$l7 = $t356;
__storeI64($l2 + 1576, $l7);
$t357 = __loadI64($l2 + 704);
__storeI64($l2 + 1568, $t357);
$t358 = __loadI64($l2 + 696);
__storeI64($l2 + 1560, $t358);
do {
$t359 = ($l4 < 1);
if ($t359) { break 1; }
F61::run(($l2 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1072, 0);
__storeI64($l2 + 1064, 20);
__storeI32($l2 + 1060, 0);
__storeI32($l2 + 1056, 297745);
$t360 = F58::run(($l2 + 1056) & 0xFFFFFFFF, ($l2 + 1560) & 0xFFFFFFFF);
$l1 = $t360;
do {
$t361 = ($l7 < 1);
if ($t361) { break 1; }
F61::run(($l2 + 1560) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t362 = $l1;
if ($t362 === 0) { break 1; } elseif ($t362 === 1) { break 2; } elseif ($t362 === 2) { break 3; } else { break 4; }
} while (false);
do {
$t363 = __loadI64($l2 + 2032);
$t364 = ($t363 < 1);
if ($t364) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1552, 0);
__storeI64($l2 + 1544, 2);
__storeI32($l2 + 1540, 0);
__storeI32($l2 + 1536, 306674);
break 20;
} while (false);
do {
$t365 = __loadI64($l2 + 2032);
$t366 = ($t365 < 1);
if ($t366) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1552, 0);
__storeI64($l2 + 1544, 1);
__storeI32($l2 + 1540, 0);
__storeI32($l2 + 1536, 272672);
break 19;
} while (false);
do {
$t367 = __loadI64($l2 + 2032);
$t368 = ($t367 < 1);
if ($t368) { break 1; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 1552, 0);
__storeI64($l2 + 1544, 1);
__storeI32($l2 + 1540, 0);
__storeI32($l2 + 1536, 306681);
break 18;
} while (false);
F699::run(($l2 + 672) & 0xFFFFFFFF, ($l2 + 2016) & 0xFFFFFFFF);
$t369 = __loadI64($l2 + 688);
$l4 = $t369;
__storeI64($l2 + 1552, $l4);
$t370 = __loadI64($l2 + 680);
$l7 = $t370;
__storeI64($l2 + 1544, $l7);
$t371 = __loadI64($l2 + 672);
__storeI64($l2 + 1536, $t371);
$t372 = __loadI64($l2 + 2032);
$t373 = ($t372 > 0);
if ($t373) { break 15; }
break 16;
} while (false);
$t374 = __loadI64($l2 + 2032);
$t375 = ($t374 < 1);
if ($t375) { continue 35; }
F61::run(($l2 + 2016) & 0xFFFFFFFF);
continue 35;
} while (false);
F44::run(1000786436, 583);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l1, $l4, $l7);
continue 33;
} while (false);
F44::run(1000786436, 610);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1000786436, 624);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1000786436, 656);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l1, 0, $l7);
continue 29;
} while (false);
F44::run(1000786436, 725);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l1, $l4, $l7);
continue 27;
} while (false);
F44::run(1000786436, 768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l1, $l4, $l7);
continue 25;
} while (false);
F44::run(1000786436, 819);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l1, 0, $l4);
continue 23;
} while (false);
F69::run($l1, 1, $l4);
$l3 = 0;
break 6;
} while (false);
F61::run(($l2 + 2016) & 0xFFFFFFFF);
} while (false);
$t376 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l7) === 0);
if ($t376) { break 2; }
} while (false);
do {
$t377 = __ltu64($l11, $l12);
if ($t377) { break 1; }
$t378 = ($l11 === -1);
if ($t378) { break 3; }
F68::run(($l2 + 656) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t379 = __loadI32($l2 + 656);
$l13 = $t379;
$t380 = __loadI64($l2 + 664);
$l12 = $t380;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI328($l1, 15);
$t381 = __loadI64($l2 + 1536);
__storeI64($l1 + 8, $t381);
$t382 = __loadI64($l2 + 1544);
__storeI64($l1 + 16, $t382);
$t383 = __loadI64($l2 + 1552);
__storeI64($l1 + 24, $t383);
break 18;
} while (false);
$t384 = ($l4 < 1);
if ($t384) { continue 18; }
F61::run(($l2 + 1536) & 0xFFFFFFFF);
continue 18;
} while (false);
F44::run(1000786436, 886);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t385 = __ltu64($l11, $l12);
if ($t385) { break 1; }
$t386 = ($l11 === -1);
if ($t386) { break 2; }
F68::run(($l2 + 592) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t387 = __loadI32($l2 + 592);
$l13 = $t387;
$t388 = __loadI64($l2 + 600);
$l12 = $t388;
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI328($l1, 14);
$t389 = __loadI64($l2 + 1608);
__storeI64($l1 + 8, $t389);
$t390 = __loadI64($l2 + 1616);
__storeI64($l1 + 16, $t390);
$t391 = __loadI64($l2 + 1624);
__storeI64($l1 + 24, $t391);
$t392 = __loadI64($l2 + 1584);
__storeI64($l1 + 32, $t392);
$t393 = __loadI64($l2 + 1592);
__storeI64($l1 + 40, $t393);
$t394 = __loadI64($l2 + 1600);
__storeI64($l1 + 48, $t394);
__storeI328($l1 + 56, $l3);
break 16;
} while (false);
F44::run(1000786436, 861);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t395 = ($l11 === -1);
if ($t395) { break 1; }
$l4 = 11;
$l3 = 272580;
break 5;
} while (false);
F44::run(1000786436, 685);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t396 = ($l11 === -1);
if ($t396) { break 1; }
$l4 = 24;
$l3 = 272592;
break 4;
} while (false);
F44::run(1000786436, 681);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t397 = ($l11 === -1);
if ($t397) { break 1; }
$l4 = 17;
$l3 = 272617;
break 3;
} while (false);
F44::run(1000786436, 677);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t398 = ($l11 === -1);
if ($t398) { break 2; }
$l4 = 18;
$l3 = 272655;
} while (false);
F68::run(($l2 + 312) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t399 = __loadI32($l2 + 312);
$l13 = $t399;
$t400 = __loadI64($l2 + 320);
$l12 = $t400;
break 2;
} while (false);
F44::run(1000786436, 673);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, $l4);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, $l3);
__storeI328($l1, 0);
break 8;
} while (false);
$t401 = ($l11 === -1);
if ($t401) { break 2; }
F68::run(($l2 + 32) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t402 = __loadI32($l2 + 32);
$l13 = $t402;
$t403 = __loadI64($l2 + 40);
$l12 = $t403;
} while (false);
__storeI328((($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF), 1);
break 6;
} while (false);
F44::run(1000786436, 567);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t404 = ($l11 === -1);
if ($t404) { break 2; }
F68::run(($l2 + 16) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t405 = __loadI32($l2 + 16);
$l13 = $t405;
$t406 = __loadI64($l2 + 24);
$l12 = $t406;
} while (false);
__storeI328((($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF), 2);
break 3;
} while (false);
F44::run(1000786436, 564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 1048, 0);
__storeI64($l2 + 1040, 53);
__storeI32($l2 + 1036, 0);
__storeI32($l2 + 1032, 290736);
$t407 = F58::run(($l2 + 1032) & 0xFFFFFFFF, ($l2 + 2040) & 0xFFFFFFFF);
$l1 = $t407;
do {
$t408 = ($l20 < 1);
if ($t408) { break 1; }
F61::run(($l2 + 2040) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t409 = $l1;
if ($t409 === 0) { break 1; } elseif ($t409 === 1) { break 2; } elseif ($t409 === 2) { break 3; } elseif ($t409 === 3) { break 4; } else { break 5; }
} while (false);
do {
$t410 = __ltu64($l11, $l12);
if ($t410) { break 1; }
$t411 = ($l11 === -1);
if ($t411) { break 6; }
F68::run(($l2 + 792) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t412 = __loadI32($l2 + 792);
$l13 = $t412;
$t413 = __loadI64($l2 + 800);
$l12 = $t413;
} while (false);
__storeI328((($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF), 7);
break 9;
} while (false);
do {
$t414 = __ltu64($l11, $l12);
if ($t414) { break 1; }
$t415 = ($l11 === -1);
if ($t415) { break 6; }
F68::run(($l2 + 808) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t416 = __loadI32($l2 + 808);
$l13 = $t416;
$t417 = __loadI64($l2 + 816);
$l12 = $t417;
} while (false);
__storeI328((($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF), 8);
break 8;
} while (false);
do {
$t418 = __ltu64($l11, $l12);
if ($t418) { break 1; }
$t419 = ($l11 === -1);
if ($t419) { break 6; }
F68::run(($l2 + 824) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t420 = __loadI32($l2 + 824);
$l13 = $t420;
$t421 = __loadI64($l2 + 832);
$l12 = $t421;
} while (false);
__storeI328((($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF), 9);
break 7;
} while (false);
do {
$t422 = __ltu64($l11, $l12);
if ($t422) { break 1; }
$t423 = ($l11 === -1);
if ($t423) { break 6; }
F68::run(($l2 + 840) & 0xFFFFFFFF, $l13, $l11, $l12, 112, 2001572873);
$t424 = __loadI32($l2 + 840);
$l13 = $t424;
$t425 = __loadI64($l2 + 848);
$l12 = $t425;
} while (false);
__storeI328((($l13 + (__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF), 10);
break 6;
} while (false);
$l5 = __add64($l5, (((int)(($l5 === $l4)))));
continue 6;
} while (false);
F44::run(1000786436, 896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1000786436, 899);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1000786436, 902);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1000786436, 905);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 2144) & 0xFFFFFFFF;
}
}
