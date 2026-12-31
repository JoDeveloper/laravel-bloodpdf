<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F118 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l9 = ($__bloodpdfWoff2G0 - 112) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l9;
do {
do {
$t0 = ($l3 < $l4);
if ($t0) { break 1; }
$l10 = ($l6 + 2560) & 0xFFFFFFFF;
$l11 = ($l6 + 2931) & 0xFFFFFFFF;
$l12 = ($l6 + 2690) & 0xFFFFFFFF;
$l13 = ($l6 + 1120) & 0xFFFFFFFF;
$l14 = ($l6 + 936) & 0xFFFFFFFF;
$l15 = ($l6 + 2688) & 0xFFFFFFFF;
$l16 = ($l6 + 2914) & 0xFFFFFFFF;
$l17 = ($l6 + 992) & 0xFFFFFFFF;
$l0 = (($l0 & 2047) + 4294967295) & 0xFFFFFFFF;
$l18 = (32 - (__clz32($l0))) & 0xFFFFFFFF;
$l19 = $l18 & 31;
$l20 = ((4294967295 << ($l18 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$l21 = ((($l9 + 96) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
$l22 = ((($l9 + 72) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t1 = __loadI328U($l6 + 3196);
$l23 = $t1;
$l24 = (int)(($l0 > 16777215));
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = $l23 & 255;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 8; } elseif ($t2 === 5) { break 5; } else { break 1; }
} while (false);
$t3 = __loadI32($l6 + 936);
$l25 = $t3;
do {
do {
$t4 = __loadI32($l6 + 940);
$l26 = $t4;
$t5 = ($l26 <= 1);
if ($t5) { break 1; }
$l0 = $l26;
break 2;
} while (false);
$l0 = 2;
$t6 = __loadI32($l6 + 948);
$l23 = $t6;
$t7 = ($l23 === 0);
if ($t7) { break 12; }
$t8 = __loadI32($l6 + 944);
$l27 = $t8;
$t9 = ($l27 >= $l8);
if ($t9) { break 12; }
__storeI32($l6 + 948, ($l23 + 4294967295) & 0xFFFFFFFF);
__storeI32($l6 + 944, ($l27 + 1) & 0xFFFFFFFF);
$l0 = $l26 | 8;
$t10 = __loadI328U((($l7 + $l27) & 0xFFFFFFFF));
$l25 = (($t10 << ($l26 & 31)) & 0xFFFFFFFF) | $l25;
} while (false);
__storeI32($l6 + 940, ($l0 + 4294967294) & 0xFFFFFFFF);
__storeI32($l6 + 936, $l25 >> (2 & 31));
$l0 = $l25 & 3;
__storeI32($l6 + 2816, $l0);
$l23 = 1;
$t11 = ($l0 === 1);
if ($t11) { break 8; }
__storeI64($l6 + 2868, 137438953472);
__storeI64($l15, 0);
__storeI32($l15 + 8, 0);
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI3216($l16 + 16, 0);
$l23 = 4;
break 8;
} while (false);
$t12 = __loadI32($l6 + 936);
$l25 = $t12;
do {
do {
$t13 = __loadI32($l6 + 940);
$l26 = $t13;
$t14 = ($l26 <= 1);
if ($t14) { break 1; }
$l0 = $l26;
break 2;
} while (false);
$l0 = 2;
$l28 = 1;
$t15 = __loadI32($l6 + 948);
$l23 = $t15;
$t16 = ($l23 === 0);
if ($t16) { break 6; }
$t17 = __loadI32($l6 + 944);
$l27 = $t17;
$t18 = ($l27 >= $l8);
if ($t18) { break 6; }
__storeI32($l6 + 948, ($l23 + 4294967295) & 0xFFFFFFFF);
__storeI32($l6 + 944, ($l27 + 1) & 0xFFFFFFFF);
$l0 = $l26 | 8;
$t19 = __loadI328U((($l7 + $l27) & 0xFFFFFFFF));
$l25 = (($t19 << ($l26 & 31)) & 0xFFFFFFFF) | $l25;
} while (false);
__storeI32($l6 + 2816, 0);
__storeI32($l6 + 940, ($l0 + 4294967294) & 0xFFFFFFFF);
$l23 = 2;
__storeI32($l6 + 936, $l25 >> (2 & 31));
__storeI32($l6 + 2864, $l25 & 3);
break 7;
} while (false);
do {
$t20 = __loadI32($l6 + 2864);
$l29 = $t20;
$l30 = ($l29 + 1) & 0xFFFFFFFF;
$t21 = __loadI32($l6 + 2816);
$l31 = $t21;
$t22 = ($l30 < $l31);
if ($t22) { break 1; }
$t23 = ($l30 >= 721);
if ($t23) { break 1; }
do {
$t24 = ($l31 === $l30);
if ($t24) { break 1; }
$l32 = ($l13 + (($l30 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l33 = ($l13 + (($l31 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l9, 0);
do {
do {
do {
do {
$t25 = $l24;
if ($t25) { break 1; }
$t26 = __loadI32($l6 + 936);
$l23 = $t26;
do {
$t27 = __loadI32($l6 + 940);
$l26 = $t27;
$t28 = ($l26 < $l18);
if ($t28) { break 1; }
$l27 = $l26;
break 4;
} while (false);
$t29 = __loadI32($l6 + 948);
$l0 = ($t29 + 4294967295) & 0xFFFFFFFF;
$t30 = __loadI32($l6 + 944);
$l25 = $t30;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t31 = ($l0 === 4294967295);
if ($t31) { break 3; }
$t32 = ($l25 >= $l8);
if ($t32) { break 3; }
__storeI32($l6 + 948, $l0);
$l27 = ($l26 + 8) & 0xFFFFFFFF;
__storeI32($l6 + 940, $l27);
$l28 = ($l25 + 1) & 0xFFFFFFFF;
__storeI32($l6 + 944, $l28);
$t33 = __loadI328U((($l7 + $l25) & 0xFFFFFFFF));
$l23 = (($t33 << ($l26 & 31)) & 0xFFFFFFFF) | $l23;
__storeI32($l6 + 936, $l23);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l25 = $l28;
$l26 = $l27;
$t34 = ($l27 >= $l18);
if ($t34) { break 4; }
continue 1;
}
} while (false);
$t35 = F50::run($l14, $l18, $l9, $l7, $l8);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$t37 = __loadI32($l9);
$l0 = $t37;
break 3;
} while (false);
$l0 = 2;
__storeI328($l6 + 3196, 2);
__storeI32($l6 + 2816, $l31);
break 14;
} while (false);
__storeI32($l6 + 940, ($l27 - $l18) & 0xFFFFFFFF);
__storeI32($l6 + 936, $l23 >> ($l19 & 31));
$l0 = $l23 & $l20;
} while (false);
do {
$t38 = ($l0 < $l1);
if ($t38) { break 1; }
$l0 = 4294967292;
break 13;
} while (false);
__storeI3216($l33, $l0);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l0 = ($l33 + 2) & 0xFFFFFFFF;
$l33 = $l0;
$t39 = ($l0 !== $l32);
if ($t39) { continue 1; }
break;
}
} while (false);
do {
$t40 = ($l29 >= 721);
if ($t40) { break 1; }
$l23 = 3;
$t41 = ($l29 === 0);
if ($t41) { break 8; }
$l31 = ($l29 << (1 & 31)) & 0xFFFFFFFF;
$l32 = ($l13 + $l31) & 0xFFFFFFFF;
$l28 = 0;
$l27 = $l13;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t42 = ($l28 === $l30);
if ($t42) { break 1; }
$l33 = ($l27 + 2) & 0xFFFFFFFF;
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$l25 = ($l13 + (($l28 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = $l31;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t43 = ($l0 === 0);
if ($t43) { break 3; }
$l0 = ($l0 + 4294967294) & 0xFFFFFFFF;
$t44 = __loadI3216U($l25);
$l26 = $t44;
$l25 = ($l25 + 2) & 0xFFFFFFFF;
$t45 = __loadI3216U($l27);
$t46 = ($l26 !== $t45);
if ($t46) { continue 1; }
break;
}
$l0 = 4294967291;
break 14;
} while (false);
F23::run(($l29 + 2) & 0xFFFFFFFF, $l30, 720, 1188328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l31 = ($l31 + 4294967294) & 0xFFFFFFFF;
$l27 = $l33;
$t47 = ($l33 === $l32);
if ($t47) { break 9; }
continue 1;
}
} while (false);
F23::run(0, $l29, 720, 1188312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l31, $l30, 720, 1188296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t48 = __loadI32($l6 + 2864);
$l25 = $t48;
$t49 = ($l25 !== 3);
if ($t49) { break 1; }
$t50 = __loadI32($l6 + 936);
$l25 = $t50;
do {
do {
$t51 = __loadI32($l6 + 940);
$l0 = $t51;
$t52 = ($l0 === 0);
if ($t52) { break 1; }
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l0 = 2;
$l28 = 3;
$t53 = __loadI32($l6 + 948);
$l27 = $t53;
$t54 = ($l27 === 0);
if ($t54) { break 5; }
$t55 = __loadI32($l6 + 944);
$l26 = $t55;
$t56 = ($l26 >= $l8);
if ($t56) { break 5; }
__storeI32($l6 + 948, ($l27 + 4294967295) & 0xFFFFFFFF);
__storeI32($l6 + 944, ($l26 + 1) & 0xFFFFFFFF);
$t57 = __loadI328U((($l7 + $l26) & 0xFFFFFFFF));
$l25 = $l25 | $t57;
$l0 = 7;
} while (false);
__storeI32($l6 + 940, $l0);
__storeI32($l6 + 936, $l25 >> (1 & 31));
$l25 = (($l25 & 1) + 3) & 0xFFFFFFFF;
__storeI32($l6 + 2864, $l25);
} while (false);
$t58 = ($l25 > 4);
if ($t58) { break 7; }
$l0 = 4294967289;
$t59 = ((($l3 - $l4) & 0xFFFFFFFF) < 256);
if ($t59) { break 8; }
$l28 = ($l2 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
$t60 = $l25;
if ($t60 === 0) { break 1; } elseif ($t60 === 1) { break 2; } elseif ($t60 === 2) { break 3; } elseif ($t60 === 3) { break 4; } else { break 5; }
} while (false);
$t61 = __loadI3216U($l13);
$l26 = $t61;
$l0 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l25 = ($l28 + $l0) & 0xFFFFFFFF;
__storeI328($l25, 0);
__storeI3216((($l25 + 2) & 0xFFFFFFFF), $l26);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t62 = ($l0 !== 1024);
if ($t62) { continue 1; }
break 7;
}
} while (false);
__storeI328($l28 + 4, 1);
__storeI328($l28, 1);
do {
$t63 = __loadI3216U($l6 + 1122);
$l0 = $t63;
$t64 = __loadI3216U($l6 + 1120);
$l25 = $t64;
$t65 = ($l0 > $l25);
if ($t65) { break 1; }
__storeI3216($l28 + 6, $l25);
__storeI3216($l28 + 2, $l0);
$l0 = 2;
break 5;
} while (false);
__storeI3216($l28 + 6, $l0);
__storeI3216($l28 + 2, $l25);
$l0 = 2;
break 4;
} while (false);
__storeI328($l28, 1);
__storeI328($l28 + 8, 1);
__storeI328($l28 + 12, 2);
__storeI328($l28 + 4, 2);
$t66 = __loadI3216U($l6 + 1120);
$l0 = $t66;
__storeI3216($l28 + 10, $l0);
__storeI3216($l28 + 2, $l0);
$t67 = __loadI3216U($l6 + 1124);
$l0 = $t67;
$t68 = __loadI3216U($l6 + 1122);
$l25 = $t68;
__storeI3216($l28 + 14, (($l0 > $l25)) ? $l0 : $l25);
__storeI3216($l28 + 6, (($l0 < $l25)) ? $l0 : $l25);
$l0 = 4;
break 3;
} while (false);
$t69 = __loadI3216U($l6 + 1126);
__storeI3216($l9 + 6, $t69);
$t70 = __loadI3216U($l6 + 1124);
__storeI3216($l9 + 4, $t70);
$t71 = __loadI32($l6 + 1120);
__storeI32($l9, $t71);
$l16 = 0;
$l11 = 2;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l23 = ($l9 + (($l16 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t72 = __loadI3216U($l23);
$l25 = $t72;
$l0 = $l11;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$l27 = ($l9 + $l0) & 0xFFFFFFFF;
$t73 = __loadI3216U($l27);
$l26 = $t73;
$t74 = ($l26 >= ($l25 & 65535));
if ($t74) { break 1; }
__storeI3216($l27, $l25);
__storeI3216($l23, $l26);
$l25 = $l26;
} while (false);
$l0 = ($l0 + 2) & 0xFFFFFFFF;
$t75 = ($l0 !== 8);
if ($t75) { continue 1; }
break;
}
$l11 = ($l11 + 2) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t76 = ($l16 !== 3);
if ($t76) { continue 1; }
break;
}
$l0 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI328((($l28 + $l0) & 0xFFFFFFFF), 2);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t77 = ($l0 !== 16);
if ($t77) { continue 1; }
break;
}
$t78 = __loadI3216U($l9);
__storeI3216($l28 + 2, $t78);
$t79 = __loadI3216U($l9 + 2);
__storeI3216($l28 + 10, $t79);
$t80 = __loadI3216U($l9 + 4);
__storeI3216($l28 + 6, $t80);
$t81 = __loadI3216U($l9 + 6);
__storeI3216($l28 + 14, $t81);
$l0 = 4;
break 2;
} while (false);
$t82 = __loadI3216U($l6 + 1126);
$l0 = $t82;
$t83 = __loadI3216U($l6 + 1124);
$l25 = $t83;
$l11 = (($l0 > $l25)) ? $l0 : $l25;
$l23 = (($l0 < $l25)) ? $l0 : $l25;
$t84 = __loadI3216U($l6 + 1122);
$l27 = $t84;
$t85 = __loadI3216U($l6 + 1120);
$l26 = $t85;
$l25 = 0;
$l0 = $l28;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI3216((($l0 + 2) & 0xFFFFFFFF), $l26);
__storeI328($l0, (($l25 & 1) + 1) & 0xFFFFFFFF);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$t86 = ($l25 !== 7);
if ($t86) { continue 1; }
break;
}
__storeI3216($l28 + 30, $l11);
__storeI3216($l28 + 22, $l27);
__storeI3216($l28 + 14, $l23);
__storeI3216($l28 + 6, $l27);
__storeI328($l28 + 28, 3);
__storeI328($l28 + 12, 3);
$l0 = 8;
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t87 = ($l0 >= 257);
if ($t87) { break 2; }
$l25 = (256 - $l0) & 0xFFFFFFFF;
$t88 = ($l0 > $l25);
if ($t88) { break 3; }
do {
$l25 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$t89 = ($l25 === 0);
if ($t89) { break 1; }
__copy($__bloodpdfWoff2M, ($l28 + $l25) & 0xFFFFFFFF, $l28, $l25);
} while (false);
$l25 = (int)(($l0 === 128));
$l0 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$t90 = $l25;
if ($t90) { break 4; }
continue 1;
}
} while (false);
F32::run(1050693, 19, 1052320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l0, $l25, 1052336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = 256;
break 2;
} while (false);
$t91 = __loadI32($l6 + 2848);
$l18 = $t91;
$t92 = __loadI32($l6 + 2852);
$l16 = $t92;
$t93 = __loadI32($l6 + 2872);
$l23 = $t93;
$t94 = __loadI32($l6 + 2868);
$l27 = $t94;
$t95 = __loadI32($l6 + 2864);
$l25 = $t95;
do {
do {
do {
do {
do {
$t96 = F35::run($l14, $l7, $l8);
$t97 = $t96;
if ($t97) { break 1; }
$t98 = __loadI32($l6 + 2872);
$l23 = $t98;
$t99 = __loadI32($l6 + 2864);
$l25 = $t99;
break 2;
} while (false);
$l0 = 4294967265;
$t100 = __loadI32($l6 + 944);
$l26 = $t100;
$t101 = ($l8 < $l26);
if ($t101) { break 11; }
$t102 = __loadI32($l6 + 948);
$l31 = $t102;
$t103 = ($l31 > (($l8 - $l26) & 0xFFFFFFFF));
if ($t103) { break 11; }
$t104 = __loadI32($l6 + 940);
$l11 = $t104;
$t105 = __loadI32($l6 + 936);
$l28 = $t105;
$t106 = ($l25 >= $l1);
if ($t106) { break 2; }
$t107 = ($l23 === 0);
if ($t107) { break 2; }
$l12 = ($l7 + $l26) & 0xFFFFFFFF;
$l29 = ($l6 + 2560) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
$t108 = ($l31 < 2);
if ($t108) { break 1; }
do {
do {
$t109 = ($l11 <= 16);
if ($t109) { break 1; }
$l30 = $l11;
break 2;
} while (false);
$l30 = ($l11 + 16) & 0xFFFFFFFF;
$l31 = ($l31 + 4294967294) & 0xFFFFFFFF;
$t110 = __loadI3216U($l12);
$l28 = (($t110 << ($l11 & 31)) & 0xFFFFFFFF) | $l28;
$l12 = ($l12 + 2) & 0xFFFFFFFF;
} while (false);
$t111 = __loadI32((($l17 + ((($l28 & 31) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t111;
$l28 = $l28 >> ($l26 & 31);
$l0 = $l26 >> (16 & 31);
$l11 = ($l30 - ($l26 & 255)) & 0xFFFFFFFF;
do {
$t112 = ($l26 < 1048576);
if ($t112) { break 1; }
$l30 = (int)(($l0 === 16));
$l0 = ($l30) ? 2 : 3;
$l21 = $l28 & (((4294967295 << ($l0 & 31)) & 0xFFFFFFFF) ^ 4294967295);
$l26 = 0;
do {
do {
$l30 = ($l30) ? $l16 : 0;
$t113 = ($l18 === $l30);
if ($t113) { break 1; }
$l27 = 0;
$l18 = $l30;
break 2;
} while (false);
do {
$t114 = $l27;
if ($t114) { break 1; }
$l27 = 0;
break 2;
} while (false);
$l26 = ((($l27 + 4294967294) & 0xFFFFFFFF) << ($l0 & 31)) & 0xFFFFFFFF;
} while (false);
$l28 = $l28 >> ($l0 & 31);
$l11 = ($l11 - $l0) & 0xFFFFFFFF;
do {
$l0 = ($l21 + $l26) & 0xFFFFFFFF;
$l21 = ($l0 + 3) & 0xFFFFFFFF;
$l30 = ($l21 - $l27) & 0xFFFFFFFF;
$l33 = ($l30 + $l25) & 0xFFFFFFFF;
$t115 = ($l33 <= $l1);
if ($t115) { break 1; }
$l23 = 1048575;
break 7;
} while (false);
do {
$t116 = $l18;
if ($t116) { break 1; }
$l18 = 0;
break 4;
} while (false);
$l26 = ((($l0 - $l27) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$l10 = $l18 & 15;
$l32 = ($l29 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t117 = __loadI32($l32);
$l27 = $t117;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l0 = $l25;
do {
$l25 = ($l27 + 16) & 0xFFFFFFFF;
$t118 = ($l25 > 719);
if ($t118) { break 1; }
__storeI3216((($l13 + (($l25 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l0);
} while (false);
$l25 = ($l0 + 1) & 0xFFFFFFFF;
$l27 = $l0;
$l26 = ($l26 + 4294967295) & 0xFFFFFFFF;
$t119 = $l26;
if ($t119) { continue 1; }
break;
}
__storeI32($l32, $l0);
$l0 = ($l15 + (($l10 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t120 = __loadI3216U($l0);
__storeI3216($l0, ($t120 + $l30) & 0xFFFFFFFF);
$l23 = ($l23 - (($l30 << (((15 - $l18) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 3;
} while (false);
do {
do {
$t121 = $l0;
if ($t121) { break 1; }
$l0 = $l16;
break 2;
} while (false);
do {
$l26 = ($l29 + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t122 = __loadI32($l26);
$l27 = ($t122 + 16) & 0xFFFFFFFF;
$t123 = ($l27 > 719);
if ($t123) { break 1; }
__storeI3216((($l13 + (($l27 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
} while (false);
__storeI32($l26, $l25);
$l26 = ($l15 + (($l0 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t124 = __loadI3216U($l26);
__storeI3216($l26, ($t124 + 1) & 0xFFFFFFFF);
$l23 = ($l23 - (32768 >> ($l0 & 31))) & 0xFFFFFFFF;
} while (false);
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l27 = 0;
break 3;
} while (false);
__storeI32($l6 + 940, $l11);
__storeI32($l6 + 936, $l28);
__storeI32($l6 + 2868, $l27);
__storeI32($l6 + 2864, $l25);
__storeI32($l6 + 2852, $l16);
__storeI32($l6 + 2872, $l23);
__storeI32($l6 + 2848, $l18);
$t125 = __loadI32($l6 + 948);
$l0 = $t125;
__storeI32($l6 + 948, $l31);
$t126 = __loadI32($l6 + 944);
__storeI32($l6 + 944, ((($l0 - $l31) & 0xFFFFFFFF) + $t126) & 0xFFFFFFFF);
break 5;
} while (false);
$l0 = $l16;
$l27 = $l21;
$l25 = $l33;
} while (false);
$t127 = ($l25 >= $l1);
if ($t127) { break 2; }
$l16 = $l0;
$t128 = $l23;
if ($t128) { continue 1; }
break;
}
} while (false);
$t129 = __loadI32($l6 + 944);
$l26 = $t129;
$t130 = __loadI32($l6 + 948);
$l0 = $t130;
break 3;
} while (false);
$t131 = ($l25 >= $l1);
if ($t131) { break 3; }
$t132 = ($l23 === 0);
if ($t132) { break 3; }
$l31 = ($l6 + 2560) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t133 = __loadI32($l6 + 940);
$l26 = $t133;
$t134 = __loadI32($l6 + 936);
$l27 = $t134;
$l16 = ($l26) ? $l27 : 0;
$t135 = __loadI32((($l17 + ((($l16 & 31) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t135;
$l11 = $l0 & 255;
$t136 = ($l26 < $l11);
if ($t136) { break 1; }
$l28 = $l0 >> (16 & 31);
$t137 = ($l0 < 1048576);
if ($t137) { break 2; }
$l18 = ($l28 + 4294967282) & 0xFFFFFFFF;
$l11 = ($l18 + $l11) & 0xFFFFFFFF;
$t138 = ($l26 >= $l11);
if ($t138) { break 3; }
$l0 = 2;
$t139 = __loadI32($l6 + 948);
$l11 = $t139;
$t140 = ($l11 === 0);
if ($t140) { break 16; }
$t141 = __loadI32($l6 + 944);
$l28 = $t141;
$t142 = ($l28 >= $l8);
if ($t142) { break 16; }
__storeI32($l6 + 948, ($l11 + 4294967295) & 0xFFFFFFFF);
__storeI32($l6 + 940, ($l26 + 8) & 0xFFFFFFFF);
__storeI32($l6 + 944, ($l28 + 1) & 0xFFFFFFFF);
$t143 = __loadI328U((($l7 + $l28) & 0xFFFFFFFF));
__storeI32($l6 + 936, (($t143 << ($l26 & 31)) & 0xFFFFFFFF) | $l27);
break 4;
} while (false);
$l0 = 2;
$t144 = __loadI32($l6 + 948);
$l11 = $t144;
$t145 = ($l11 === 0);
if ($t145) { break 15; }
$t146 = __loadI32($l6 + 944);
$l28 = $t146;
$t147 = ($l28 >= $l8);
if ($t147) { break 15; }
__storeI32($l6 + 948, ($l11 + 4294967295) & 0xFFFFFFFF);
__storeI32($l6 + 940, ($l26 + 8) & 0xFFFFFFFF);
__storeI32($l6 + 944, ($l28 + 1) & 0xFFFFFFFF);
$t148 = __loadI328U((($l7 + $l28) & 0xFFFFFFFF));
__storeI32($l6 + 936, (($t148 << ($l26 & 31)) & 0xFFFFFFFF) | $l27);
break 3;
} while (false);
__storeI32($l6 + 2868, 0);
__storeI32($l6 + 940, ($l26 - $l11) & 0xFFFFFFFF);
__storeI32($l6 + 936, $l27 >> ($l0 & 31));
do {
$t149 = ($l28 === 0);
if ($t149) { break 1; }
do {
$l0 = ($l31 + (($l28 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t150 = __loadI32($l0);
$l26 = ($t150 + 16) & 0xFFFFFFFF;
$t151 = ($l26 > 719);
if ($t151) { break 1; }
__storeI3216((($l13 + (($l26 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
} while (false);
__storeI32($l6 + 2852, $l28);
__storeI32($l0, $l25);
$l23 = ($l23 - (32768 >> ($l28 & 31))) & 0xFFFFFFFF;
__storeI32($l6 + 2872, $l23);
$l0 = ($l15 + (($l28 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t152 = __loadI3216U($l0);
__storeI3216($l0, ($t152 + 1) & 0xFFFFFFFF);
} while (false);
$l25 = ($l25 + 1) & 0xFFFFFFFF;
__storeI32($l6 + 2864, $l25);
break 2;
} while (false);
__storeI32($l6 + 940, ($l26 - $l11) & 0xFFFFFFFF);
__storeI32($l6 + 936, $l27 >> ($l11 & 31));
$l26 = ($l16 >> ($l0 & 31)) & (((4294967295 << ($l18 & 31)) & 0xFFFFFFFF) ^ 4294967295);
do {
do {
do {
do {
$t153 = __loadI32($l6 + 2848);
$t154 = __loadI32($l6 + 2852);
$l27 = (int)(($l28 === 16));
$l28 = ($l27) ? $t154 : 0;
$t155 = ($t153 === $l28);
if ($t155) { break 1; }
__storeI32($l6 + 2848, $l28);
break 2;
} while (false);
$t156 = __loadI32($l6 + 2868);
$l0 = $t156;
$t157 = $l0;
if ($t157) { break 2; }
} while (false);
$l27 = 0;
$l0 = 0;
break 2;
} while (false);
$l27 = ((($l0 + 4294967294) & 0xFFFFFFFF) << ((($l27) ? 2 : 3) & 31)) & 0xFFFFFFFF;
} while (false);
$l26 = ((($l26 + $l27) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
__storeI32($l6 + 2868, $l26);
$l16 = ($l26 - $l0) & 0xFFFFFFFF;
$l11 = ($l25 + $l16) & 0xFFFFFFFF;
$t158 = ($l11 > $l1);
if ($t158) { break 3; }
do {
do {
$t159 = $l28;
if ($t159) { break 1; }
__storeI32($l6 + 2864, $l11);
break 2;
} while (false);
$l18 = $l28 & 15;
$l30 = ($l31 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t160 = __loadI32($l30);
$l26 = $t160;
$l27 = $l16;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l0 = $l25;
do {
$l25 = ($l26 + 16) & 0xFFFFFFFF;
$t161 = ($l25 > 719);
if ($t161) { break 1; }
__storeI3216((($l13 + (($l25 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l0);
} while (false);
$l25 = ($l0 + 1) & 0xFFFFFFFF;
$l26 = $l0;
$l27 = ($l27 + 4294967295) & 0xFFFFFFFF;
$t162 = $l27;
if ($t162) { continue 1; }
break;
}
__storeI32($l30, $l0);
__storeI32($l6 + 2864, $l11);
$l23 = ($l23 - (($l16 << (((15 - $l28) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l6 + 2872, $l23);
$l0 = ($l15 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t163 = __loadI3216U($l0);
__storeI3216($l0, ($t163 + $l16) & 0xFFFFFFFF);
} while (false);
$l25 = $l11;
} while (false);
$t164 = ($l25 >= $l1);
if ($t164) { break 5; }
$t165 = $l23;
if ($t165) { continue 1; }
break 5;
}
} while (false);
__storeI32($l6 + 2872, 1048575);
__storeI32($l6 + 2864, $l1);
break 9;
} while (false);
$l0 = $l31;
} while (false);
__storeI32($l6 + 2872, $l23);
__storeI32($l6 + 948, $l31);
__storeI32($l6 + 940, $l11);
__storeI32($l6 + 936, $l28);
__storeI32($l6 + 944, ((($l0 - $l31) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF);
} while (false);
$t166 = $l23;
if ($t166) { break 6; }
$l0 = 4294967289;
$t167 = __loadI32($l6 + 2876);
$t168 = F52::run(($l2 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 - $l4) & 0xFFFFFFFF, $l13, $t167, $l15);
$l25 = $t168;
$t169 = ($l25 === 0);
if ($t169) { break 7; }
} while (false);
do {
$t170 = ($l5 === 0);
if ($t170) { break 1; }
__storeI32($l5, $l25);
} while (false);
$l0 = 1;
$l28 = 0;
} while (false);
__storeI328($l6 + 3196, $l28);
break 5;
} while (false);
do {
$t171 = __loadI32($l6 + 2816);
$l26 = $t171;
$t172 = ($l26 >= 19);
if ($t172) { break 1; }
$t173 = __loadI32($l6 + 2868);
$l33 = $t173;
$t174 = __loadI32($l6 + 2872);
$l29 = $t174;
do {
$t175 = ($l26 === 18);
if ($t175) { break 1; }
$t176 = __loadI32($l6 + 944);
$l31 = $t176;
$t177 = __loadI32($l6 + 948);
$l30 = $t177;
$t178 = __loadI32($l6 + 936);
$l25 = $t178;
$t179 = __loadI32($l6 + 940);
$l0 = $t179;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t180 = __loadI328U((($l26 + 1188344) & 0xFFFFFFFF));
$l28 = $t180;
do {
do {
$t181 = ($l0 >= 4);
if ($t181) { break 1; }
do {
$t182 = ($l30 === 0);
if ($t182) { break 1; }
$t183 = ($l31 >= $l8);
if ($t183) { break 1; }
$l30 = ($l30 + 4294967295) & 0xFFFFFFFF;
__storeI32($l6 + 948, $l30);
$l27 = ($l31 + 1) & 0xFFFFFFFF;
__storeI32($l6 + 944, $l27);
$t184 = __loadI328U((($l7 + $l31) & 0xFFFFFFFF));
$l25 = (($t184 << ($l0 & 31)) & 0xFFFFFFFF) | $l25;
$l31 = $l27;
$l0 = $l0 | 8;
break 2;
} while (false);
$l27 = ($l0) ? ($l25 & 15) : 0;
$t185 = __loadI328U($l27 + 1188380);
$l23 = $t185;
$t186 = ($l0 >= $l23);
if ($t186) { break 2; }
__storeI328($l6 + 3196, 4);
__storeI32($l6 + 2872, $l29);
__storeI32($l6 + 2868, $l33);
__storeI32($l6 + 2816, $l26);
$l0 = 2;
break 9;
} while (false);
$l27 = $l25 & 15;
$t187 = __loadI328U($l27 + 1188380);
$l23 = $t187;
} while (false);
$l0 = ($l0 - $l23) & 0xFFFFFFFF;
__storeI32($l6 + 940, $l0);
$l25 = $l25 >> ($l23 & 31);
__storeI32($l6 + 936, $l25);
$t188 = __loadI328U($l27 + 1188396);
$l23 = $t188;
__storeI328((($l16 + $l28) & 0xFFFFFFFF), $l23);
do {
$t189 = ((1 << ($l27 & 31)) & 0xFFFFFFFF) & 4369;
if ($t189) { break 1; }
$l27 = ($l15 + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t190 = __loadI3216U($l27);
__storeI3216($l27, ($t190 + 1) & 0xFFFFFFFF);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l29 = ($l29 - (32 >> ($l23 & 31))) & 0xFFFFFFFF;
$t191 = ((($l29 + 4294967263) & 0xFFFFFFFF) < 4294967264);
if ($t191) { break 3; }
} while (false);
$l26 = ($l26 + 1) & 0xFFFFFFFF;
$t192 = ($l26 !== 18);
if ($t192) { continue 1; }
break;
}
} while (false);
do {
$t193 = ($l33 === 1);
if ($t193) { break 1; }
$t194 = ($l29 === 0);
if ($t194) { break 1; }
$l0 = 4294967290;
break 6;
} while (false);
$l0 = 0;
__fill($__bloodpdfWoff2M, $l9, 0, 72);
__storeI32($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
__storeI32($l9 + 104, 0);
__storeI64($l9 + 96, 0);
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t195 = __loadI328U((($l16 + $l0) & 0xFFFFFFFF));
$l25 = $t195;
$t196 = ($l25 > 5);
if ($t196) { break 5; }
$l25 = ((($l9 + 96) & 0xFFFFFFFF) + (($l25 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t197 = __loadI3216U($l25);
__storeI3216($l25, ($t197 + 1) & 0xFFFFFFFF);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t198 = ($l0 !== 18);
if ($t198) { continue 1; }
break;
}
$l25 = 0;
$l0 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t199 = __loadI3216U((($l12 + $l0) & 0xFFFFFFFF));
$t200 = __loadI3216U((($l21 + $l0) & 0xFFFFFFFF));
$l25 = ($t199 ^ $t200) | $l25;
$l0 = ($l0 + 2) & 0xFFFFFFFF;
$t201 = ($l0 !== 10);
if ($t201) { continue 1; }
break;
}
$t202 = $l25 & 65535;
if ($t202) { break 4; }
$l26 = 4294967295;
$l0 = 4;
$l25 = $l12;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t203 = __loadI3216U($l25);
$l26 = ($l26 + $t203) & 0xFFFFFFFF;
__storeI32((((($l9 + 72) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF), $l26);
$l25 = ($l25 + 2) & 0xFFFFFFFF;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t204 = ($l0 !== 24);
if ($t204) { continue 1; }
break;
}
__storeI32($l9 + 72, 17);
$l0 = 0;
$l26 = 0;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
$l27 = ($l0 + 17) & 0xFFFFFFFF;
$t205 = ($l27 >= 18);
if ($t205) { break 1; }
$t206 = __loadI328U((($l11 + $l0) & 0xFFFFFFFF));
$l25 = $t206;
$t207 = ($l25 >= 6);
if ($t207) { break 2; }
$l25 = ((($l9 + 72) & 0xFFFFFFFF) + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t208 = __loadI32($l25);
$t209 = $l25;
$l25 = $t208;
__storeI32($t209, ($l25 + 4294967295) & 0xFFFFFFFF);
$t210 = ($l25 >= 18);
if ($t210) { break 5; }
__storeI32((($l9 + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l27);
$l26 = ($l26 + 1) & 0xFFFFFFFF;
$t211 = ($l26 !== 6);
if ($t211) { break 3; }
$l26 = 0;
$t212 = ($l0 !== 4294967279);
if ($t212) { break 3; }
do {
do {
do {
$t213 = __loadI32($l9 + 72);
$t214 = ($t213 === 0);
if ($t214) { break 1; }
$l32 = 128;
$l29 = 1;
$l31 = 0;
$l23 = 2;
$l30 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t215 = __loadI3216U((($l15 + (($l29 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t215;
$t216 = ($l33 === 0);
if ($t216) { break 1; }
$l34 = (($l31 > 18)) ? $l31 : 18;
$l28 = ($l23 << (2 & 31)) & 0xFFFFFFFF;
$l26 = (32 - $l23) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t217 = ($l31 === $l34);
if ($t217) { break 6; }
$l0 = (($l30 & 240) >> (4 & 31)) | ((($l30 & 15) << (4 & 31)) & 0xFFFFFFFF);
$l0 = (($l0 >> (2 & 31)) & 51) | ((($l0 & 51) << (2 & 31)) & 0xFFFFFFFF);
$l0 = (($l0 >> (1 & 31)) & 85) | ((($l0 & 85) << (1 & 31)) & 0xFFFFFFFF);
$t218 = ($l0 > 32);
if ($t218) { break 15; }
$t219 = ($l26 >= ((32 - $l0) & 0xFFFFFFFF));
if ($t219) { break 15; }
$t220 = __loadI32((($l9 + (($l31 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l27 = (($t220 << (16 & 31)) & 0xFFFFFFFF) | $l29;
$l0 = ($l17 + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l0, $l27);
$l0 = ($l0 + $l28) & 0xFFFFFFFF;
$l25 = ($l25 + $l23) & 0xFFFFFFFF;
$t221 = ($l26 >= $l25);
if ($t221) { continue 1; }
break;
}
$l30 = ($l30 + $l32) & 0xFFFFFFFF;
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l33 = ($l33 + 4294967295) & 0xFFFFFFFF;
$t222 = $l33;
if ($t222) { continue 1; }
break;
}
} while (false);
$t223 = ($l29 === 5);
if ($t223) { break 3; }
$l23 = ($l23 << (1 & 31)) & 0xFFFFFFFF;
$l32 = $l32 >> (1 & 31);
$l29 = ($l29 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l0 = 0;
$t224 = __loadI32($l9);
$l26 = $t224;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l25 = ($l6 + $l0) & 0xFFFFFFFF;
__storeI3216((($l25 + 994) & 0xFFFFFFFF), $l26);
__storeI328((($l25 + 992) & 0xFFFFFFFF), 0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t225 = ($l0 !== 128);
if ($t225) { continue 1; }
break;
}
} while (false);
__storeI64($l15 + 24, 0);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
$l0 = 4294967280;
$l25 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32((($l10 + $l25) & 0xFFFFFFFF), $l0);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l25 = ($l25 + 4) & 0xFFFFFFFF;
$t226 = ($l25 !== 64);
if ($t226) { continue 1; }
break;
}
__storeI64($l13 + 24, -1);
__storeI64($l13 + 16, -1);
__storeI64($l13 + 8, -1);
__storeI64($l13, -1);
__storeI32($l6 + 2864, 0);
__storeI64($l6 + 2868, 140737488355328);
__storeI64($l6 + 2848, 34359738368);
$l23 = 5;
break 8;
} while (false);
F37::run($l34, 18, 1052352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l27, 18, 1052368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l25, 6, 1052384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F37::run($l25, 18, 1052400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l26, 18, 18, 1188364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l6 + 3196, $l23);
continue 1;
}
} while (false);
$l0 = 4294967289;
} while (false);
$__bloodpdfWoff2G0 = ($l9 + 112) & 0xFFFFFFFF;
return $l0;
}
}
