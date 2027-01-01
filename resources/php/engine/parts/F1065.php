<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1065 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 13552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l1 + 3608);
$t1 = ($t0 <= 255);
if ($t1) { break 1; }
F634::run($l0, 0, 0);
break 2;
} while (false);
$l15 = 0;
do {
$t2 = __loadI64($l1 + 1424);
$l16 = $t2;
$l17 = $l3;
$t3 = !__ltu64($l17, $l16);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1416);
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t5;
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 272);
do {
do {
$t6 = __loadI64($l1 + 264);
$t7 = !__ltu64($l15, $t6);
if ($t7) { break 1; }
do {
$t8 = __loadI32($l1 + 256);
$t9 = __loadI64((((($t8 + (__mul32($l15, 3128))) & 0xFFFFFFFF) + 1336) & 0xFFFFFFFF));
$t10 = (((int)(($t9 === 0))) === 0);
if ($t10) { break 1; }
$l18 = 1;
$l19 = $l15;
break 3;
} while (false);
$l20 = ($l14 + 9856) & 0xFFFFFFFF;
$l21 = ($l14 + 9832) & 0xFFFFFFFF;
$l22 = ($l14 + 9800) & 0xFFFFFFFF;
F500::run(($l14 + 10376) & 0xFFFFFFFF, $l1, $l15);
$t11 = __loadI32($l14 + 11704);
$l23 = $t11;
__storeI64($l14 + 11704, 0);
$t12 = __loadI64($l14 + 11712);
$l24 = $t12;
__storeI64($l14 + 11712, 0);
$t13 = __loadI64($l14 + 11720);
$l25 = $t13;
__storeI64($l14 + 11720, 0);
$l26 = ($l4 + 16) & 0xFFFFFFFF;
$l27 = ($l4 + 24) & 0xFFFFFFFF;
$l28 = (($l14 + 10272) & 0xFFFFFFFF) | 2;
$l29 = (($l14 + 10272) & 0xFFFFFFFF) | 1;
$l30 = ($l14 + 10112) & 0xFFFFFFFF;
$l31 = ($l14 + 10248) & 0xFFFFFFFF;
$l32 = ($l14 + 10216) & 0xFFFFFFFF;
$l33 = ($l14 + 10152) & 0xFFFFFFFF;
$l34 = ($l14 + 10089) & 0xFFFFFFFF;
$l35 = ($l14 + 9904) & 0xFFFFFFFF;
$l19 = ((($l14 + 10296) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l16 = $l24;
$l36 = $l23;
$l37 = 0;
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t14 = ($l16 === 0);
if ($t14) { break 1; }
__copy($__bloodpdfEngineM, ($l14 + 10296) & 0xFFFFFFFF, $l36, 80);
do {
$t15 = ($l25 !== 0);
if ($t15) { break 1; }
F874::run(($l14 + 10296) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI64($l14 + 10312);
$l39 = $t16;
__storeI64($l14 + 10288, $l39);
$t17 = __loadI64($l14 + 10304);
$l40 = $t17;
__storeI64($l14 + 10280, $l40);
$t18 = __loadI64($l14 + 10296);
$l41 = $t18;
__storeI64($l14 + 10272, $l41);
__storeI64($l14 + 10296, 0);
__storeI64($l14 + 10304, 0);
__storeI64($l14 + 10312, 0);
$l42 = ($l41 & 0xFFFFFFFF);
$l43 = (int)(($l39 < -6917529027641081856));
$l18 = ($l43) ? (($l14 + 10272) & 0xFFFFFFFF) : $l42;
do {
do {
do {
$l39 = ($l43) ? ((__shru64($l39, 56)) & 31) : $l40;
$l40 = __add64($l39, -6);
$t19 = !__ltu64(4, $l40);
if ($t19) { break 1; }
$t20 = ($l39 !== 3);
if ($t20) { break 2; }
$l44 = $l27;
$t21 = __loadI648U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t22 = __loadI648U($l18);
$t23 = __loadI648U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t24 = (((($t21 << (8 & 63)) | $t22) | ($t23 << (16 & 63))) !== 7368564);
if ($t24) { break 2; }
break 3;
} while (false);
do {
do {
$t25 = ($l40 & 0xFFFFFFFF);
if ($t25 === 0) { break 1; } elseif ($t25 === 1) { break 3; } elseif ($t25 === 2) { break 3; } elseif ($t25 === 3) { break 3; } elseif ($t25 === 4) { break 2; } else { break 1; }
} while (false);
$l44 = $l27;
$t26 = __loadI6432U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t27 = __loadI6432U($l18);
$l40 = ($t26 << (32 & 63)) | $t27;
$t28 = ($l40 === 7885649516067843938);
if ($t28) { break 3; }
$l44 = $l27;
$t29 = ($l40 !== 8388068008381736296);
if ($t29) { break 2; }
break 3;
} while (false);
do {
$t30 = __loadI328U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$l44 = $t30;
$t31 = ($l44 === 97);
if ($t31) { break 1; }
$t32 = ($l44 !== 105);
if ($t32) { break 2; }
$l44 = $l27;
$t33 = F21::run($l18, 1051705, 10);
$t34 = $t33;
if ($t34) { break 2; }
break 3;
} while (false);
$l44 = $l27;
$t35 = F21::run($l18, 1051694, 10);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
} while (false);
$l44 = $l26;
} while (false);
$t37 = __loadI64($l19);
$l40 = $t37;
__storeI64($l19, 0);
__storeI64($l35, $l40);
$t38 = __loadI64($l19 + 8);
$l40 = $t38;
__storeI64($l19 + 8, 0);
__storeI64($l35 + 8, $l40);
$t39 = __loadI64($l19 + 16);
$l40 = $t39;
__storeI64($l19 + 16, 0);
__storeI64($l35 + 16, $l40);
__storeI328($l14 + 10088, 0);
__storeI328($l14 + 10000, 0);
$t40 = __loadF64($l1 + 3520);
$l45 = $t40;
$t41 = __loadF64($l1 + 3528);
$l46 = $t41;
$t42 = __loadI64($l44);
$l40 = $t42;
$t43 = __loadF64($l14 + 10360);
$l47 = $t43;
$t44 = __loadF64($l14 + 10368);
$l48 = $t44;
$t45 = __loadF64($l14 + 13184);
$l49 = $t45;
$t46 = __loadF64($l14 + 10344);
$l50 = $t46;
$t47 = __loadF64($l14 + 10352);
$l51 = $t47;
__copy($__bloodpdfEngineM, $l34, ($l14 + 9881) & 0xFFFFFFFF, 47);
__storeI64($l33, 0);
__storeI64($l33 + 8, 0);
__storeI64($l33 + 16, 0);
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
__storeI64($l31, 0);
__storeI64($l31 + 8, 0);
__storeI64($l31 + 13, 0);
__storeI64($l14 + 10144, $l40);
__storeI64($l14 + 10136, 1);
__storeF64($l14 + 10208, $l51);
__storeF64($l14 + 10200, $l46);
__storeF64($l14 + 10192, $l45);
__storeF64($l14 + 10184, $l50);
__storeF64($l14 + 10176, $l49);
__storeF64($l14 + 10240, $l48);
__storeF64($l14 + 10232, $l47);
do {
$l39 = __add64($l39, -3);
$t48 = __ltu64(3, $l39);
if ($t48) { break 1; }
do {
do {
do {
do {
do {
$t49 = ($l39 & 0xFFFFFFFF);
if ($t49 === 0) { break 1; } elseif ($t49 === 1) { break 4; } elseif ($t49 === 2) { break 2; } elseif ($t49 === 3) { break 3; } else { break 1; }
} while (false);
$t50 = __loadI648U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t51 = __loadI648U($l18);
$t52 = __loadI648U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t53 = (((($t50 << (8 & 63)) | $t51) | ($t52 << (16 & 63))) === 7368564);
if ($t53) { break 4; }
break 5;
} while (false);
$t54 = __loadI6432U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t55 = __loadI6432U($l18);
$t56 = ((($t54 << (32 & 63)) | $t55) === 8388068008398383474);
if ($t56) { break 3; }
break 4;
} while (false);
$t57 = __loadI6432U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t58 = __loadI6432U($l18);
$t59 = ((($t57 << (32 & 63)) | $t58) === 7885649516067843938);
if ($t59) { break 2; }
break 3;
} while (false);
$t60 = __loadI32($l18);
$t61 = ($t60 !== 1952867692);
if ($t61) { break 2; }
} while (false);
__storeI64($l14 + 9992, 0);
__storeI64($l14 + 9984, 0);
__storeI64($l14 + 9976, 0);
F1979::run($l1, $l6, $l7, ($l14 + 9976) & 0xFFFFFFFF, 0);
$t62 = __loadI64($l14 + 10288);
__storeI64($l21 + 16, $t62);
$t63 = __loadI64($l14 + 10280);
__storeI64($l21 + 8, $t63);
$t64 = __loadI64($l14 + 10272);
__storeI64($l21, $t64);
do {
do {
$t65 = __loadI64($l14 + 9848);
$l39 = $t65;
$t66 = ($l39 > 0);
if ($t66) { break 1; }
$t67 = ($l39 !== -5764607523034234880);
if ($t67) { break 2; }
} while (false);
F73::run($l21);
} while (false);
$t68 = __loadI64($l14 + 9992);
__storeI64($l20 + 16, $t68);
$t69 = __loadI64($l14 + 9984);
__storeI64($l20 + 8, $t69);
$t70 = __loadI64($l14 + 9976);
__storeI64($l20, $t70);
$t71 = __loadI64($l4);
__storeI64($l22, $t71);
$t72 = __loadI64($l4 + 8);
__storeI64($l22 + 8, $t72);
$t73 = __loadI64($l4 + 16);
__storeI64($l22 + 16, $t73);
$t74 = __loadI64($l4 + 24);
__storeI64($l22 + 24, $t74);
__storeI328($l14 + 9792, 1);
do {
$t75 = __loadI328U($l14 + 10000);
$t76 = ($t75 !== 1);
if ($t76) { break 1; }
F1980::run(($l14 + 10000) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, ($l14 + 9792) & 0xFFFFFFFF, 88);
} while (false);
F948::run(($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10000) & 0xFFFFFFFF);
$t77 = __loadI328U($l14 + 6664);
$t78 = ($t77 !== 1);
if ($t78) { break 2; }
$t79 = __loadI64($l14 + 10168);
$t80 = __loadI64($l14 + 10128);
$l39 = $t80;
$t81 = __loadI64($l14 + 10120);
$t82 = ($t79 !== ((($l39 < -6917529027641081856)) ? ((__shru64($l39, 56)) & 31) : $t81));
if ($t82) { break 2; }
$t83 = __loadF64($l14 + 6672);
$l45 = $t83;
do {
$t84 = __loadI328U($l14 + 10000);
$t85 = ($t84 !== 1);
if ($t85) { break 1; }
F1980::run(($l14 + 10000) & 0xFFFFFFFF);
$t86 = __loadI64($l14 + 10128);
$l39 = $t86;
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
do {
$t87 = ($l39 < 1);
if ($t87) { break 1; }
F64::run($l30);
} while (false);
__storeI64($l30 + 16, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30, 0);
$l43 = 1;
break 3;
} while (false);
$t88 = __loadI64(0 + 1298136);
$l16 = $t88;
$l39 = $l16 & 4294967295;
__storeI64(0 + 1298136, ((($l39 === 4294967295)) ? 4294967295 : (__add64($l39, 1))) | ($l16 & -4294967296));
F876::run($l23, ($l23) ? ((($l25 === 0)) ? $l24 : 0) : $l24, $l25);
__storeI6432(0 + 1298136, $l16);
$t89 = __loadI328U($l14 + 11744);
$l19 = $t89;
$l43 = ($l19) ? (($l14 + 13529) & 0xFFFFFFFF) : (($l14 + 13506) & 0xFFFFFFFF);
$t90 = __loadI32($l43 + 7);
$l36 = $t90;
$t91 = __loadF64($l43 + 15);
$l52 = $t91;
__copy($__bloodpdfEngineM, ($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10376) & 0xFFFFFFFF, 3128);
$l18 = (int)((((($l19) ? $l38 : $l37) & 255) !== 1));
$t92 = F139::run($l1, ($l14 + 6664) & 0xFFFFFFFF);
$l19 = $t92;
$t93 = __loadI64($l1 + 1424);
$l16 = $t93;
break 5;
} while (false);
__storeI328($l14 + 10088, 0);
do {
$t94 = __loadI328U($l14 + 10000);
$t95 = ($t94 !== 1);
if ($t95) { break 1; }
F1980::run(($l14 + 10000) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
do {
$t96 = __loadI64($l14 + 10128);
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run($l30);
} while (false);
__storeI64($l30 + 16, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30, 0);
__storeI64($l14 + 9968, 0);
__storeI64($l14 + 9960, 48);
$l43 = 0;
__storeI32($l14 + 9956, 0);
__storeI32($l14 + 9952, 1092043);
F193::run(($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9952) & 0xFFFFFFFF);
F188::run(($l14 + 9952) & 0xFFFFFFFF, 1054295, 12, 2183022735);
$t98 = __loadI32($l14 + 9952);
$t99 = __loadI32($l14 + 9956);
$t100 = __loadI64($l14 + 9960);
$t101 = __loadI64($l14 + 9968);
F492::run($l1, $t98, $t99, $t100, $t101);
$l45 = 0.0;
} while (false);
__storeI328($l14 + 9944, $l43);
__storeI64($l14 + 9936, 0);
__storeF64($l14 + 9928, $l45);
do {
$t102 = __loadI64($l14 + 10288);
$l39 = $t102;
$t103 = __loadI64($l14 + 10280);
$l43 = (int)(($l39 < -6917529027641081856));
$l39 = __add64((($l43) ? ((__shru64($l39, 56)) & 31) : $t103), -3);
$t104 = __ltu64(3, $l39);
if ($t104) { break 1; }
$t105 = __loadI32($l14 + 10272);
$l43 = ($l43) ? (($l14 + 10272) & 0xFFFFFFFF) : $t105;
do {
do {
do {
$t106 = ($l39 & 0xFFFFFFFF);
if ($t106 === 0) { break 1; } elseif ($t106 === 1) { break 4; } elseif ($t106 === 2) { break 4; } elseif ($t106 === 3) { break 2; } else { break 1; }
} while (false);
$t107 = F21::run($l43, 1054172, 3);
$t108 = $t107;
if ($t108) { break 3; }
$l43 = ($l14 + 13529) & 0xFFFFFFFF;
$t109 = __loadI328U($l14 + 10088);
$l38 = $t109;
break 2;
} while (false);
$t110 = F21::run($l43, 1055137, 6);
$t111 = $t110;
if ($t111) { break 2; }
$l43 = ($l14 + 13506) & 0xFFFFFFFF;
$t112 = __loadI328U($l14 + 10088);
$l37 = $t112;
} while (false);
$t113 = __loadI64($l34 + 15);
__storeI64($l43 + 15, $t113);
$t114 = __loadI64($l34 + 8);
__storeI64($l43 + 8, $t114);
$t115 = __loadI64($l34);
__storeI64($l43, $t115);
} while (false);
F950::run(($l14 + 10376) & 0xFFFFFFFF, ($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9928) & 0xFFFFFFFF);
do {
$t116 = __loadI64($l14 + 10288);
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F64::run(($l14 + 10272) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, -1);
$l36 = ($l36 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1091511367, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$t118 = !__ltu64($l17, $l16);
if ($t118) { break 1; }
$t119 = __loadI32($l1 + 1416);
$l43 = $t119;
do {
$t120 = __loadI64($l1 + 1432);
$t121 = ($t120 !== 0);
if ($t121) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l16);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l43);
F528::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$t122 = __loadI32($l14 + 10376);
$l43 = $t122;
$t123 = __loadI64($l14 + 10384);
$l16 = $t123;
$t124 = __loadI64($l14 + 10392);
__storeI64($l1 + 1432, $t124);
__storeI64($l1 + 1424, $l16);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l43);
} while (false);
__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$t125 = __loadI64($l1 + 264);
$t126 = !__ltu64($l19, $t125);
if ($t126) { break 2; }
$t127 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l14 + 3536) & 0xFFFFFFFF, ($t127 + (__mul32($l19, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l14 + 3536) & 0xFFFFFFFF);
$t128 = __loadF64($l4 + 16);
$l45 = $t128;
F142::run(($l14 + 3504) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l45);
F143::run(($l14 + 3472) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF);
F510::run(($l14 + 3440) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l45);
$t129 = __loadI64($l14 + 4976);
__storeI64($l14 + 3432, $t129);
$t130 = __loadI64($l14 + 4968);
__storeI64($l14 + 3424, $t130);
$t131 = __loadI64($l14 + 4960);
__storeI64($l14 + 3416, $t131);
$t132 = __loadI64($l14 + 4912);
__storeI64($l14 + 3392, $t132);
$t133 = __loadI64($l14 + 4920);
__storeI64($l14 + 3400, $t133);
$t134 = __loadI64($l14 + 4928);
__storeI64($l14 + 3408, $t134);
$t135 = __loadI64($l14 + 4888);
__storeI64($l14 + 3368, $t135);
$t136 = __loadI64($l14 + 4896);
__storeI64($l14 + 3376, $t136);
$t137 = __loadI64($l14 + 4904);
__storeI64($l14 + 3384, $t137);
$t138 = __loadI64($l14 + 4952);
__storeI64($l14 + 3360, $t138);
$t139 = __loadI64($l14 + 4944);
__storeI64($l14 + 3352, $t139);
$t140 = __loadI64($l14 + 4936);
__storeI64($l14 + 3344, $t140);
$t141 = __loadF64($l14 + 3480);
$l46 = $t141;
$t142 = __loadF64($l14 + 3496);
$l47 = $t142;
$t143 = __loadF64($l14 + 3528);
$l48 = $t143;
$t144 = __loadF64($l14 + 3512);
$l49 = $t144;
$t145 = __loadF64($l14 + 3488);
$l53 = $t145;
$t146 = __loadF64($l14 + 3472);
$l54 = $t146;
$t147 = __loadF64($l14 + 3504);
$l55 = $t147;
$t148 = __loadF64($l14 + 3520);
$l56 = $t148;
$t149 = __loadF64($l14 + 3464);
$l57 = $t149;
$t150 = __loadI328U($l14 + 5216);
$l33 = $t150;
$t151 = __loadF64($l14 + 3448);
$l58 = $t151;
$t152 = __loadI328U($l14 + 5168);
$l35 = $t152;
$t153 = __loadF64($l14 + 3440);
$l50 = $t153;
$t154 = __loadI328U($l14 + 5144);
$l30 = $t154;
$t155 = __loadF64($l14 + 3456);
$l51 = $t155;
$t156 = __loadI328U($l14 + 5192);
$l31 = $t156;
F814::run(($l14 + 48) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3);
$t157 = __loadI64($l14 + 64);
$l16 = $t157;
__storeI64($l14 + 3336, $l16);
$t158 = __loadI64($l14 + 56);
__storeI64($l14 + 3328, $t158);
$t159 = __loadI64($l14 + 48);
__storeI64($l14 + 3320, $t159);
$t160 = __loadI64($l1 + 1624);
$t161 = !__ltu64($l17, $t160);
if ($t161) { break 3; }
$l59 = ($l55 + $l56) + $l54;
$t162 = __loadI32($l1 + 1616);
$t163 = __loadI328U((((($t162 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t164 = F1119::run(($l14 + 3320) & 0xFFFFFFFF, $t163);
$l42 = $t164;
do {
$t165 = ($l16 < 1);
if ($t165) { break 1; }
F64::run(($l14 + 3320) & 0xFFFFFFFF);
} while (false);
$l60 = ($l31) ? $l51 : (0.0);
$l61 = ($l30) ? $l50 : (0.0);
$l62 = $l59 + $l53;
do {
$t166 = __loadI328U($l14 + 6571);
$l44 = $t166;
$t167 = ($l44 !== 8);
if ($t167) { break 1; }
$l32 = ($l14 + 4984) & 0xFFFFFFFF;
$l59 = 0.0;
$l16 = 0;
$l22 = 1;
$t168 = __loadI328U($l14 + 5000);
$l34 = $t168;
$l44 = 1;
$l43 = 1;
break 7;
} while (false);
$l43 = 1;
$l32 = ($l14 + 4984) & 0xFFFFFFFF;
$l59 = 0.0;
$l16 = 0;
$t169 = __loadI328U($l14 + 5000);
$l34 = $t169;
do {
$l44 = (int)(($l44 === 9));
$t170 = ((($l42 | $l44) & 1) === 0);
if ($t170) { break 1; }
$l22 = 1;
break 7;
} while (false);
$t171 = __loadF64($l4 + 24);
$l50 = $t171;
F511::run(($l14 + 32) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l50);
$l16 = 0;
$l22 = 0;
$t172 = __loadI64($l14 + 32);
$t173 = ($t172 !== 0);
if ($t173) { break 5; }
$t174 = __loadI328U($l14 + 3384);
$t175 = (($t174 & 255) === 0);
if ($t175) { break 5; }
$t176 = __loadI328U($l14 + 3360);
$t177 = (($t176 & 255) === 0);
if ($t177) { break 5; }
$t178 = F255::run(($l14 + 3368) & 0xFFFFFFFF, $l50);
$t179 = F255::run(($l14 + 3344) & 0xFFFFFFFF, $l50);
$t180 = F152::run(0.0, (((($l50 - $t178) - $t179) - $l61) - $l60) - $l62);
$t181 = F1066::run(($l14 + 3536) & 0xFFFFFFFF, $t180, $l50, $l55, $l56, $l54, $l53);
$l50 = $t181;
F500::run(($l14 + 192) & 0xFFFFFFFF, $l1, $l19);
__storeI328($l14 + 1680, 1);
__storeI64($l14 + 1672, 0);
$l59 = $l62 + $l50;
$t182 = __loadI328U($l14 + 3229);
__storeF64($l14 + 1664, ($t182) ? $l59 : $l50);
$t183 = F139::run($l1, ($l14 + 192) & 0xFFFFFFFF);
$l42 = $t183;
$t184 = __loadI64($l1 + 1424);
$l16 = $t184;
$t185 = !__ltu64($l17, $l16);
if ($t185) { break 4; }
$t186 = __loadI32($l1 + 1416);
$l43 = $t186;
do {
$t187 = __loadI64($l1 + 1432);
$t188 = ($t187 !== 0);
if ($t188) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l16);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l43);
F528::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$t189 = __loadI32($l14 + 10376);
$l43 = $t189;
$t190 = __loadI64($l14 + 10384);
$l16 = $t190;
$t191 = __loadI64($l14 + 10392);
__storeI64($l1 + 1432, $t191);
__storeI64($l1 + 1424, $l16);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l43);
} while (false);
__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
$l16 = 1;
$l22 = 0;
$l44 = 0;
$l43 = 0;
break 6;
} while (false);
F48::run(521653692, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l44 = 0;
} while (false);
$l63 = $l48 + $l49;
$l50 = ($l35) ? $l58 : (0.0);
$l51 = ($l33) ? $l57 : (0.0);
__storeF64($l14 + 184, $l59);
__storeI64($l14 + 176, $l16);
do {
do {
$t192 = __loadI328U($l14 + 3432);
$l42 = $t192;
$t193 = $l42;
if ($t193) { break 1; }
$t194 = (($l9 & 1) === 0);
if ($t194) { break 1; }
$t195 = __loadI328U($l14 + 3408);
$t196 = $t195 & 255;
if ($t196) { break 1; }
do {
do {
$t197 = (($l8 & 1) === 0);
if ($t197) { break 1; }
$t198 = (((int)(($l12 >= (0.99)))) === 0);
if ($t198) { break 2; }
$t199 = __loadF64($l4);
$t200 = F152::run(0.0, (($l10 - $t199) - $l51) - $l50);
$l58 = $t200;
break 4;
} while (false);
$t201 = (((int)(($l12 <= (0.01)))) === 0);
if ($t201) { break 1; }
$t202 = __loadF64($l4);
$t203 = F152::run(0.0, ((($l45 + $t202) - $l10) - $l51) - $l50);
$l58 = $t203;
break 3;
} while (false);
$l58 = ($l45 - $l51) - $l50;
break 2;
} while (false);
$t204 = F255::run(($l14 + 3416) & 0xFFFFFFFF, $l45);
$t205 = F255::run(($l14 + 3392) & 0xFFFFFFFF, $l45);
$l58 = ((($l45 - $t204) - $t205) - $l51) - $l50;
} while (false);
$l57 = $l63 + $l47;
do {
do {
$t206 = $l43;
if ($t206) { break 1; }
$l21 = 0;
$t207 = F152::run(0.0, $l59 - $l62);
$l54 = $t207;
break 2;
} while (false);
$t208 = __loadF64($l4 + 24);
$l59 = $t208;
F511::run(($l14 + 16) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l59);
do {
$t209 = __loadI64($l14 + 16);
$t210 = ($t209 === 1);
if ($t210) { break 1; }
$l21 = 1;
$l54 = 0.0;
break 2;
} while (false);
$l21 = 0;
$t211 = __loadI328U($l14 + 6573);
$t212 = __loadI64($l14 + 24);
$t213 = F1141::run($t211, \unpack('e', \pack('q', $t212))[1], $l55, $l56, $l54, $l53);
$t214 = F1066::run(($l14 + 3536) & 0xFFFFFFFF, $t213, $l59, $l55, $l56, $l54, $l53);
$l54 = $t214;
} while (false);
$l53 = $l57 + $l46;
F511::run($l14, $l32, $l45);
do {
do {
do {
$t215 = __loadI64($l14);
$t216 = ($t215 !== 1);
if ($t216) { break 1; }
$t217 = __loadI328U($l14 + 6573);
$t218 = __loadI64($l14 + 8);
$t219 = F512::run($t217, \unpack('e', \pack('q', $t218))[1], $l49, $l48, $l46, $l47);
$l54 = $t219;
break 2;
} while (false);
do {
$t220 = ($l22 === 0);
if ($t220) { break 1; }
$l47 = 0.0;
$l32 = 0;
break 3;
} while (false);
do {
do {
$t221 = ($l42 === 0);
if ($t221) { break 1; }
$t222 = __loadI328U($l14 + 3408);
$t223 = $t222 & 255;
if ($t223) { break 2; }
} while (false);
do {
$t224 = __loadF64($l14 + 6464);
$l55 = $t224;
$t225 = (($l21 | (((int)(($l55 > (0.001)))) ^ 1)) === 0);
if ($t225) { break 1; }
F888::run(($l14 + 10376) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$t226 = __loadF64($l14 + 10384);
$t227 = F152::run(0.0, $l51);
$t228 = F152::run(0.0, $l50);
$l54 = $t227 + $t228;
$t229 = __loadF64($l14 + 10376);
$t230 = F152::run($t229 - $l54, $l58);
$t231 = F157::run($t226 - $l54, $t230);
$l54 = $t231 - $l53;
break 3;
} while (false);
do {
$t232 = __loadI328U($l14 + 6573);
$t233 = ($t232 === 0);
if ($t233) { break 1; }
$t234 = F152::run(0.0, (($l62 + $l54) * $l55) - $l53);
$l54 = $t234;
break 3;
} while (false);
$l54 = $l54 * $l55;
break 2;
} while (false);
$t235 = F152::run(0.0, $l58 - $l53);
$l54 = $t235;
} while (false);
$t236 = F513::run(($l14 + 3536) & 0xFFFFFFFF, $l54, $l45, $l49, $l48, $l46, $l47);
$l47 = $l53 + $t236;
$l32 = 1;
} while (false);
$l46 = $l45;
do {
$t237 = ($l42 === 0);
if ($t237) { break 1; }
$l46 = $l45;
$t238 = (($l44 & ((int)((($l34 & 255) === 0)))) === 0);
if ($t238) { break 1; }
$l46 = $l45;
$t239 = __loadI328U($l14 + 3408);
$t240 = (($t239 & 255) === 0);
if ($t240) { break 1; }
$t241 = F255::run(($l14 + 3416) & 0xFFFFFFFF, $l45);
$t242 = F255::run(($l14 + 3392) & 0xFFFFFFFF, $l45);
$t243 = F152::run(0.0, ($l45 - $t241) - $t242);
$l46 = $t243;
} while (false);
$t244 = __loadI32($l1 + 3612);
$l42 = $t244;
$l44 = ($l42 + 14) & 0xFFFFFFFF;
$t245 = ($l44 < $l42);
if ($t245) { break 2; }
__storeI32($l1 + 3612, $l44);
$t246 = __loadF64($l4 + 24);
$l48 = $t246;
F515::run(($l14 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, $l46, $l48, $l5, $l32, $l47, ($l14 + 176) & 0xFFFFFFFF);
$t247 = __loadI32($l1 + 3612);
$l42 = $t247;
$l44 = ($l42 + 4294967282) & 0xFFFFFFFF;
$t248 = ($l44 > $l42);
if ($t248) { break 3; }
__storeI32($l1 + 3612, $l44);
$t249 = __loadI64($l1 + 1424);
$l16 = $t249;
$t250 = !__ltu64($l17, $l16);
if ($t250) { break 4; }
$t251 = __loadI32($l1 + 1416);
$l42 = $t251;
do {
$t252 = __loadI64($l1 + 1432);
$t253 = ($t252 !== 0);
if ($t253) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l16);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l42);
F528::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
$t254 = __loadI32($l14 + 10376);
$l42 = $t254;
$t255 = __loadI64($l14 + 10384);
$l16 = $t255;
$t256 = __loadI64($l14 + 10392);
__storeI64($l1 + 1432, $t256);
__storeI64($l1 + 1424, $l16);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l42);
} while (false);
__storeI32((($l42 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
do {
$t257 = $l43;
if ($t257) { break 1; }
__storeI32($l14 + 156, $l19);
} while (false);
$t258 = __loadF64($l4);
$t259 = __loadF64($l14 + 88);
$t260 = __loadI328U($l14 + 6628);
$t261 = F1068::run(($l14 + 3416) & 0xFFFFFFFF, ($l14 + 3392) & 0xFFFFFFFF, (int)(($l33 === 0)), (int)(($l35 === 0)), $l51, $l50, $t258, $l45, $t259, $l8, $l9, $l10, $l12, $t260);
$l46 = $t261;
$t262 = __loadF64($l4 + 8);
$t263 = __loadF64($l14 + 96);
$t264 = __loadI328U($l14 + 6610);
$t265 = F1069::run(($l14 + 3368) & 0xFFFFFFFF, ($l14 + 3344) & 0xFFFFFFFF, (int)(($l30 === 0)), (int)(($l31 === 0)), $l61, $l60, $t262, $l48, $t263, $l9, $l11, $l13, $t264);
$l45 = $t265;
F805::run(($l14 + 3536) & 0xFFFFFFFF);
$t266 = __loadF64($l14 + 72);
$t267 = __loadF64($l14 + 80);
F113::run($l1, ($l14 + 72) & 0xFFFFFFFF, $l46 - $t266, $l45 - $t267);
do {
$t268 = $l18 | ((int)(($l36 === 4294967295)));
if ($t268) { break 1; }
$t269 = F147::run(($l14 + 72) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l16 = $t269;
$t270 = __loadI64($l1 + 3088);
$l39 = $t270;
$t271 = !__ltu64($l16, $l39);
if ($t271) { break 6; }
$l45 = $l45 - $l52;
$t272 = __loadI32($l1 + 3080);
$l19 = $t272;
do {
$t273 = __loadI64($l1 + 3096);
$t274 = ($t273 !== 0);
if ($t274) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l39);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l19);
F148::run(($l14 + 10376) & 0xFFFFFFFF, $l39, $l39, 1043307385);
$t275 = __loadI32($l14 + 10376);
$l19 = $t275;
$t276 = __loadI64($l14 + 10384);
$l39 = $t276;
$t277 = __loadI64($l14 + 10392);
__storeI64($l1 + 3096, $t277);
__storeI64($l1 + 3088, $l39);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l19);
} while (false);
$l19 = ($l19 + (__mul32((($l16 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l19 + 352) & 0xFFFFFFFF), $l45);
__storeI32((($l19 + 344) & 0xFFFFFFFF), $l36);
__storeI328((($l19 + 336) & 0xFFFFFFFF), 1);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l14 + 72) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l14 + 13552) & 0xFFFFFFFF;
return;
} while (false);
F45::run(521653692, 507);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(521653692, 526);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 530);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 613);
throw new \RuntimeException('wasm trap: unreachable');
}
}
