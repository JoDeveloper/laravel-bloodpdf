<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1623 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l6 = ($__bloodpdfEngineG0 - 3408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 424);
namespace\__storeI64($l6 + 416, 0);
namespace\__storeI64($l6 + 384, 0);
namespace\__storeI64($l6 + 392, 0);
namespace\__storeI64($l6 + 400, 0);
namespace\__storeI64($l6 + 408, 0);
namespace\__storeI64($l6 + 352, 0);
namespace\__storeI64($l6 + 360, 0);
namespace\__storeI64($l6 + 368, 0);
namespace\__storeI64($l6 + 376, 0);
if ((($l4 <= 48))) { goto B59; }
namespace\__fill($__bloodpdfEngineM, $l0, 0, 40);
goto B58;
B59:
$l7 = (namespace\__loadI64($l1 + 1624));
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B95; }
$l9 = ($l1 + 1472) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32($l1 + 1616));
$l11 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = ((namespace\__loadI328U($l11 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { goto B102; } elseif ($t5 === 1) { goto B104; } elseif ($t5 === 2) { goto B105; } else { goto B103; }
B105:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 40);
goto B58;
B104:
F536::run(($l6 + 24) & 0xFFFFFFFF, $l9, $l3);
namespace\__storeI64($l6 + 3048, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 3040, (namespace\__loadI64($l6 + 32)));
namespace\__storeI64($l6 + 3032, (namespace\__loadI64($l6 + 24)));
F547::run(($l6 + 8) & 0xFFFFFFFF, $l9, $l3);
$l8 = (namespace\__loadI64($l6 + 8));
if (((($l8 & 255) === 1))) { goto B66; }
if ((((namespace\__loadI64($l1 + 264)) === 0))) { goto B94; }
$t13 = namespace\__loadI32($l1 + 256);
F1539::run($l0, $l2, ($l6 + 3032) & 0xFFFFFFFF, $t13);
if ((((namespace\__loadI64($l6 + 3048)) > 0))) { goto B65; }
goto B58;
B103:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 40);
goto B58;
B102:
$l12 = (namespace\__loadI328U($l11 + 27));
F869::run(($l6 + 328) & 0xFFFFFFFF, $l9, $l3);
$l13 = (namespace\__loadI64($l6 + 344));
namespace\__storeI64($l6 + 2712, $l13);
$l14 = (namespace\__loadI64($l6 + 336));
namespace\__storeI64($l6 + 2704, $l14);
namespace\__storeI32($l6 + 2700, (namespace\__loadI32($l6 + 332)));
$l15 = (namespace\__loadI32($l6 + 328));
namespace\__storeI32($l6 + 2696, $l15);
if (((((F1353::run(($l6 + 2696) & 0xFFFFFFFF)) & 1) === 0))) { goto B155; }
if ((($l13 < 1))) { goto B159; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B159:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 40);
goto B58;
B155:
$l16 = 0;
$l17 = (namespace\__loadI64($l1 + 1424));
$l18 = (int)(!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)));
if (($l18)) { goto B168; }
$l16 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B168:
$l8 = (namespace\__loadI64($l1 + 264));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B93; }
$l19 = (namespace\__loadI32($l1 + 256));
$l20 = ($l19 + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI328U($l20 + 3035));
if ((($l21 === 20))) { goto B183; }
if ((($l4 === 0))) { goto B182; }
if (((((namespace\__loadI328U($l20 + 3036)) & 6) !== 2))) { goto B182; }
B183:
if ((($l13 < 1))) { goto B197; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B197:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 40);
goto B58;
B182:
$l22 = 0.0;
F143::run(($l6 + 2664) & 0xFFFFFFFF, $l20, 0.0);
F144::run(($l6 + 2632) & 0xFFFFFFFF, $l20);
F568::run(($l6 + 3032) & 0xFFFFFFFF, $l20, 0.0);
$l23 = (namespace\__loadF64($l6 + 2688));
$l24 = (namespace\__loadF64($l6 + 2672));
$l25 = $l23 + $l24;
$l26 = (namespace\__loadF64($l6 + 2656));
$l27 = 0.0;
$l28 = (namespace\__loadF64($l6 + 3056));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B217; }
$l27 = $l28;
if ((($l28 != (0.0)))) { goto B217; }
$l27 = 0.0;
B217:
$l28 = $l25 + $l26;
$l25 = (namespace\__loadF64($l6 + 2640));
$l29 = (namespace\__loadF64($l6 + 3040));
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B230; }
$l22 = $l29;
if ((($l29 != (0.0)))) { goto B230; }
$l22 = 0.0;
B230:
$l28 = $l28 + $l25;
$l29 = $l27 + $l22;
$l30 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l14 = (\is_int($v64 = $l30 + -4) ? $v64 : namespace\__add64($l30, -4));
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B243; }
$t48 = ($l14 & 0xFFFFFFFF);
if ($t48 === 0) { goto B249; } elseif ($t48 === 1) { goto B248; } else { goto B249; }
B249:
if ((((namespace\__loadI32(((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15))) !== 1752457581))) { goto B243; }
if ((($l13 < 1))) { goto B256; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B256:
if ((((namespace\__loadI328U($l20 + 1464)) !== 1))) { goto B262; }
$t54 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t55 = namespace\__loadF64($l20 + 1448);
$l22 = (F570::run($t54, $t55, $l24, $l23, $l25, $l26));
goto B261;
B262:
$t57 = F1724::run($l2, $l20);
$t58 = namespace\__loadF64($l20 + 2808);
F1725::run(($l6 + 3032) & 0xFFFFFFFF, $l9, $l3, $l2, $t57, $t58);
$l22 = (namespace\__loadF64($l6 + 3056));
$t60 = namespace\__loadI32($l6 + 3032);
$t61 = namespace\__loadI64($l6 + 3040);
$t62 = namespace\__loadI64($l6 + 3048);
F1727::run($t60, $t61, $t62);
B261:
if ((((namespace\__loadI328U($l20 + 1536)) !== 1))) { goto B282; }
$t65 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t66 = namespace\__loadF64($l20 + 1520);
$l27 = (F570::run($t65, $t66, $l24, $l23, $l25, $l26));
if ((($l22 < $l27))) { goto B282; }
if ((($l27 != $l27))) { goto B282; }
if ((($l22 == $l27))) { goto B294; }
$l22 = $l27;
goto B282;
B294:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
B282:
if ((((namespace\__loadI328U($l20 + 1512)) !== 1))) { goto B302; }
$t73 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t74 = namespace\__loadF64($l20 + 1496);
$l27 = (F570::run($t73, $t74, $l24, $l23, $l25, $l26));
if ((($l22 > $l27))) { goto B302; }
if ((($l27 != $l27))) { goto B302; }
if ((($l22 == $l27))) { goto B314; }
$l22 = $l27;
goto B302;
B314:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B302:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
$l22 = $l29 + ($l28 + $l22);
namespace\__storeF64($l0 + 8, $l22);
namespace\__storeF64($l0, $l22);
goto B58;
B248:
if ((((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15, 1058925, 5)) === 0))) { goto B242; }
if (((($l21 & 30) === 8))) { goto B242; }
goto B67;
B243:
if (((($l21 & 30) !== 8))) { goto B67; }
B242:
if ((($l13 < 1))) { goto B340; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B340:
$l9 = 0;
if (($l18)) { goto B346; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B346:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B92; }
$l31 = 0.0;
$l20 = ($l19 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l6 + 3352) & 0xFFFFFFFF, $l20, 0.0);
F144::run(($l6 + 3320) & 0xFFFFFFFF, $l20);
F568::run(($l6 + 3288) & 0xFFFFFFFF, $l20, 0.0);
$l32 = 0.0;
$l33 = 0.0;
$l12 = (namespace\__loadI328U($l20 + 3079));
if (($l12)) { goto B362; }
$l33 = (namespace\__loadF64($l20 + 2904));
$l32 = (namespace\__loadF64($l6 + 3376));
$l31 = (namespace\__loadF64($l6 + 3360));
B362:
$l34 = (namespace\__loadF64($l6 + 3296));
$l35 = (namespace\__loadF64($l6 + 3312));
F1488::run(($l6 + 3264) & 0xFFFFFFFF, $l1, $l3);
$l9 = (namespace\__loadI32($l6 + 3264));
$l8 = (namespace\__loadI64($l6 + 3272));
F938::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l3, (($l8 === 0)) ? 1299072 : $l9, $l8);
if ((((namespace\__loadI64($l6 + 3280)) === 0))) { goto B384; }
namespace\f85($l9);
B384:
$l9 = ($l6 + 2728) & 0xFFFFFFFF;
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l25 = 0.0;
$l8 = 0;
$l4 = (namespace\__loadI32($l6 + 3032));
$l7 = (namespace\__loadI64($l6 + 3040));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ($l4 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l8))) { goto B401; }
$t102 = namespace\__loadI32($l3);
F940::run(($l6 + 2920) & 0xFFFFFFFF, $l1, $l2, $t102, $l11);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l22 = (namespace\__loadF64($l6 + 2920));
if ((($l25 > $l22))) { continue 1; }
if ((($l22 != $l22))) { continue 1; }
break;
}
$l25 = (($l25 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1]) : $l22;
continue 1;
B401:
break;
}
F583::run(($l6 + 3016) & 0xFFFFFFFF, ($l20 + 2744) & 0xFFFFFFFF);
F583::run(($l6 + 3000) & 0xFFFFFFFF, ($l20 + 2712) & 0xFFFFFFFF);
if ((($l12 === 0))) { goto B426; }
$t107 = namespace\__loadF64($l6 + 3016);
$t108 = namespace\__loadI328U($l6 + 3028);
$l23 = (F939::run($t107, $t108)) * (0.5);
$t110 = namespace\__loadF64($l6 + 3000);
$t111 = namespace\__loadI328U($l6 + 3012);
$l24 = (F939::run($t110, $t111)) * (0.5);
goto B425;
B426:
$l24 = (namespace\__loadF64($l6 + 3328));
$l23 = (namespace\__loadF64($l6 + 3344));
B425:
$l36 = 0;
$l37 = (namespace\__loadI64($l6 + 3248));
if ((($l37 !== 0))) { goto B445; }
F1730::run(($l6 + 3032) & 0xFFFFFFFF);
$l26 = $l24 + ($l23 + ($l32 + $l31));
$l27 = $l26;
if ((($l26 > $l25))) { goto B453; }
$l27 = $l26;
if ((($l25 != $l25))) { goto B453; }
if ((($l26 == $l25))) { goto B459; }
$l27 = $l25;
goto B453;
B459:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
B453:
if (($l5 & 1)) { goto B71; }
if ((((namespace\__loadI328U($l20 + 1464)) !== 1))) { goto B71; }
$t123 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t125 = F678::run((namespace\__loadF64($l20 + 1448)));
$t126 = F570::run($t123, $t125, $l31, $l32, $l24, $l23);
$l25 = $l26 + $t126;
if ((($l27 > $l25))) { goto B73; }
if ((($l25 != $l25))) { goto B73; }
$l22 = $l25;
if ((($l27 != $l25))) { goto B72; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B72;
B445:
$l10 = (namespace\__loadI32($l6 + 3200));
$l3 = ($l10 + 8) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l6 + 3208));
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B493; }
$t133 = namespace\__loadI64($l3);
$l7 = (\is_int($v64 = $l36 + $t133) ? $v64 : namespace\__add64($l36, $t133));
if (((($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B91; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$l36 = $l7;
continue 1;
}
B493:
$l4 = (namespace\__loadI328U($l20 + 3104));
$l3 = 0;
if ((($l12 === 0))) { goto B511; }
if ((namespace\__ltu64(254, ((\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1)))))) { goto B511; }
$t138 = namespace\__loadI32($l6 + 3152);
$l8 = (namespace\__loadI64($l6 + 3160));
$t140 = namespace\__loadI32($l6 + 3176);
$l7 = (namespace\__loadI64($l6 + 3184));
F942::run($l9, $l1, (($l13 === 0)) ? 1299072 : $l10, $l13, (($l8 === 0)) ? 1299072 : $t138, $l8, (($l7 === 0)) ? 1299072 : $t140, $l7, $l20, $l37, $l36, (int)((($l4 & 255) !== 0)));
$l3 = 1;
B511:
namespace\__storeI328($l6 + 2720, $l3);
namespace\__copy($__bloodpdfEngineM, ($l6 + 2920) & 0xFFFFFFFF, ($l6 + 2720) & 0xFFFFFFFF, 80);
if ((($l12 === 0))) { goto B89; }
if (((((namespace\__loadI328U($l6 + 2920)) & 255) === 0))) { goto B89; }
$l14 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
if (((((int)(($l14 === 0))) === 0))) { goto B90; }
namespace\f45(18849389, 292);
namespace\__trap();
B95:
namespace\f48(1626380424, 11);
namespace\__trap();
B94:
namespace\f48(1285996029, 29);
namespace\__trap();
B93:
namespace\f48(1626380424, 69);
namespace\__trap();
B92:
namespace\f48(18849389, 6);
namespace\__trap();
B91:
namespace\f45(18849389, 243);
namespace\__trap();
B90:
$l3 = $l4 & 255;
$l38 = ($l3) ? 0 : $l37;
$l39 = ($l3) ? $l37 : 0;
$l27 = 0.0;
$l3 = (namespace\__loadI32($l6 + 2952));
$l17 = (namespace\__loadI64($l6 + 2960));
$l8 = 0;
$l26 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l14 * $l8) ? $v64 : namespace\__mul64($l14, $l8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l8))) { goto B566; }
namespace\f20(($l6 + 48) & 0xFFFFFFFF, $l8, 0, $l14, 0);
if (((((int)(((namespace\__loadI64($l6 + 56)) === 0))) === 0))) { goto B88; }
$l30 = (namespace\__loadI64($l6 + 48));
$l13 = (\is_int($v64 = $l30 + $l39) ? $v64 : namespace\__add64($l30, $l39));
if (((($l13 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B87; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B86; }
$l22 = (F943::run(($l3 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l27 > $l22))) { goto B582; }
if ((($l22 != $l22))) { goto B582; }
if ((($l27 == $l22))) { goto B589; }
$l27 = $l22;
goto B582;
B589:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B582:
$l13 = (\is_int($v64 = $l7 + $l38) ? $v64 : namespace\__add64($l7, $l38));
if (((($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B85; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B84; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = (\is_int($v64 = $l7 + $l14) ? $v64 : namespace\__add64($l7, $l14));
$l22 = (F943::run(($l3 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l26 > $l22))) { continue 1; }
if ((($l22 != $l22))) { continue 1; }
break;
}
$l26 = (($l26 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1]) : $l22;
continue 1;
B566:
break;
}
$l24 = $l26 * (0.5);
$l23 = $l27 * (0.5);
B89:
$l3 = ((F293::run($l37, 16, 37698779)) & 0xFFFFFFFF);
$l15 = 0;
$l4 = ((($l37 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l9 = (int)(($l4 === 0));
if (($l9)) { goto B623; }
namespace\__fill($__bloodpdfEngineM, $l3, 0, $l4);
B623:
namespace\__store24($l6 + 2896, $l37, $l37, $l3);
$l3 = ((F293::run($l37, 16, 37698779)) & 0xFFFFFFFF);
if (($l9)) { goto B636; }
namespace\__fill($__bloodpdfEngineM, $l3, 0, $l4);
B636:
namespace\__store24($l6 + 2872, $l37, $l37, $l3);
$l8 = (namespace\f268($l37, 8, 37698779));
namespace\__storeI64($l6 + 2864, $l37);
namespace\__storeI64($l6 + 2856, $l37);
namespace\__storeI6432($l6 + 2848, $l8);
namespace\__storeI32($l6 + 2852, 0);
$l8 = (namespace\f268($l37, 8, 37698779));
namespace\__storeI64($l6 + 2840, $l37);
namespace\__storeI64($l6 + 2832, $l37);
namespace\__storeI6432($l6 + 2824, $l8);
namespace\__storeI32($l6 + 2828, 0);
$l8 = (namespace\f268($l37, 8, 37698779));
namespace\__storeI64($l6 + 2816, $l37);
namespace\__storeI64($l6 + 2808, $l37);
namespace\__storeI6432($l6 + 2800, $l8);
namespace\__storeI32($l6 + 2804, 0);
$l22 = $l23 + ($l32 + $l31);
if ((((namespace\__loadI328U($l20 + 3080)) === 0))) { goto B664; }
$l15 = (int)(((namespace\__loadI328U((($l20 + 1464) & 0xFFFFFFFF))) !== 0));
B664:
$l26 = $l24 + $l22;
$l8 = (namespace\__loadI64($l6 + 3064));
$l7 = ((($l8 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l8 : $l37;
$l4 = 8;
$l3 = 0;
$l9 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l8))) { goto B679; }
$l10 = ((namespace\__loadI32($l6 + 3056)) + $l3) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U((($l10 + 16) & 0xFFFFFFFF)));
if ((($l16 === 2))) { goto B686; }
if ((($l16 !== 1))) { goto B684; }
$l22 = (namespace\__loadF64($l10));
if ((($l22 > (0.0)))) { goto B695; }
if (((($l15 & ((int)(($l22 >= (0.0))))) === 0))) { goto B684; }
B695:
$l13 = (namespace\__loadI64($l6 + 2880));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B82; }
$l10 = (namespace\__loadI32($l6 + 2872));
if ((((namespace\__loadI64($l6 + 2888)) !== 0))) { goto B685; }
namespace\__store24($l6 + 3384, 0, $l13, $l10);
F945::run(($l6 + 3384) & 0xFFFFFFFF, $l13, $l13, 37698779);
namespace\__storeI32($l6 + 2876, 0);
namespace\__storeI64($l6 + 2888, (namespace\__loadI64($l6 + 3400)));
namespace\__storeI64($l6 + 2880, (namespace\__loadI64($l6 + 3392)));
$l10 = (namespace\__loadI32($l6 + 3384));
namespace\__storeI32($l6 + 2872, $l10);
goto B685;
B686:
$l22 = (namespace\__loadF64((($l10 + 8) & 0xFFFFFFFF)));
if (((((int)(($l22 > (0.0)))) === 0))) { goto B684; }
$l13 = (namespace\__loadI64($l6 + 2904));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B83; }
$l10 = (namespace\__loadI32($l6 + 2896));
if ((((namespace\__loadI64($l6 + 2912)) !== 0))) { goto B685; }
namespace\__store24($l6 + 3384, 0, $l13, $l10);
F945::run(($l6 + 3384) & 0xFFFFFFFF, $l13, $l13, 37698779);
namespace\__storeI32($l6 + 2900, 0);
namespace\__storeI64($l6 + 2912, (namespace\__loadI64($l6 + 3400)));
namespace\__storeI64($l6 + 2904, (namespace\__loadI64($l6 + 3392)));
$l10 = (namespace\__loadI32($l6 + 3384));
namespace\__storeI32($l6 + 2896, $l10);
B685:
$l10 = ($l10 + $l4) & 0xFFFFFFFF;
namespace\__storeF64($l10, $l22);
namespace\__storeI64((($l10 + 4294967288) & 0xFFFFFFFF), 1);
B684:
$t200 = namespace\__loadI64($l6 + 3088);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t200 ^ \PHP_INT_MIN)))) { goto B758; }
$l10 = ((namespace\__loadI32($l6 + 3080)) + $l3) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l10 + 16) & 0xFFFFFFFF))) !== 1))) { goto B758; }
$l22 = (namespace\__loadF64($l10));
if (((((int)(($l22 > (0.0)))) === 0))) { goto B758; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B81; }
$l16 = ((namespace\__loadI32($l6 + 2848)) + $l9) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l16));
if ((($l27 > $l22))) { goto B773; }
if ((($l27 == $l22))) { goto B780; }
$l27 = $l22;
goto B773;
B780:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B773:
namespace\__storeF64($l16, $l27);
$l16 = ((namespace\__loadI32($l6 + 2824)) + $l9) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l16));
$l22 = (namespace\__loadF64($l10));
if ((($l27 > $l22))) { goto B789; }
if ((($l22 != $l22))) { goto B789; }
if ((($l27 == $l22))) { goto B800; }
$l27 = $l22;
goto B789;
B800:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B789:
namespace\__storeF64($l16, $l27);
B758:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B679:
$t218 = namespace\__loadF64($l6 + 3000);
$t219 = namespace\__loadI328U($l6 + 3012);
$l22 = (F939::run($t218, $t219));
$t221 = namespace\__loadI32($l6 + 3200);
$l8 = (namespace\__loadI64($l6 + 3208));
$t223 = namespace\__loadI32($l6 + 3224);
$l7 = (namespace\__loadI64($l6 + 3232));
$t225 = namespace\__loadF64($l6 + 3016);
$t226 = namespace\__loadI328U($l6 + 3028);
$t227 = F939::run($t225, $t226);
F944::run($l1, $l2, (($l8 === 0)) ? 1299072 : $t221, $l8, (($l7 === 0)) ? 1299072 : $t223, $l7, 0.0, $l33, $l12, $l15, $t227, $l22, ($l6 + 2920) & 0xFFFFFFFF, $l11, ($l6 + 2896) & 0xFFFFFFFF, ($l6 + 2872) & 0xFFFFFFFF, ($l6 + 2848) & 0xFFFFFFFF, ($l6 + 2824) & 0xFFFFFFFF, ($l6 + 2800) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l6 + 2920)) !== 1))) { goto B831; }
F951::run(($l6 + 2920) & 0xFFFFFFFF);
B831:
$l8 = 0;
$l16 = (namespace\__loadI32($l6 + 2800));
$l10 = (namespace\__loadI32($l6 + 2872));
$l39 = (namespace\__loadI64($l6 + 2880));
$l11 = (namespace\__loadI32($l6 + 2896));
$l36 = (namespace\__loadI64($l6 + 2904));
$l2 = (namespace\__loadI32($l6 + 2824));
$l9 = (namespace\__loadI32($l6 + 2848));
$l4 = (namespace\__loadI32($l6 + 3104));
$l14 = (namespace\__loadI64($l6 + 3112));
$l13 = (namespace\__loadI64($l6 + 3248));
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l29 = 0.0;
$l43 = 0.0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ($l4 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = ((($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l14;
$l30 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l8))) { goto B876; }
if ((($l7 !== $l8))) { goto B875; }
$l8 = $l30;
goto B872;
B876:
namespace\f85($l16);
namespace\f85($l2);
namespace\f85($l9);
if ((((namespace\__loadI64($l6 + 2888)) === 0))) { goto B887; }
namespace\f85($l10);
B887:
if ((((namespace\__loadI64($l6 + 2912)) === 0))) { goto B893; }
namespace\f85($l11);
B893:
F1730::run(($l6 + 3032) & 0xFFFFFFFF);
if (((((int)(($l41 > (0.001)))) === 0))) { goto B864; }
$l22 = 0.0;
if (((((int)(($l41 < (100.0)))) === 0))) { goto B903; }
if (((((int)(($l42 > (0.001)))) === 0))) { goto B903; }
if (((((int)(($l41 < (99.999)))) === 0))) { goto B903; }
$l22 = $l42 * (namespace\__fdiv((100.0), ((100.0) - $l41)));
B903:
if ((($l22 > $l40))) { goto B865; }
if ((($l40 != $l40))) { goto B865; }
if ((($l22 == $l40))) { goto B871; }
$l22 = $l40;
goto B865;
B875:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l1 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if (($l1)) { continue 1; }
break;
}
$l7 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
B872:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B80; }
$l1 = ($l7 & 0xFFFFFFFF);
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64((($l9 + $l3) & 0xFFFFFFFF)));
$l27 = $l22;
$l28 = (namespace\__loadF64((($l2 + $l3) & 0xFFFFFFFF)));
if ((($l22 > $l28))) { goto B938; }
$l27 = $l22;
if ((($l28 != $l28))) { goto B938; }
if ((($l22 == $l28))) { goto B946; }
$l27 = $l28;
goto B938;
B946:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B938:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B79; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l1 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$l15 = ($l11 + $l1) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l15)))) { goto B959; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B78; }
$l3 = ($l10 + $l1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B957; }
$l27 = $l22;
$l28 = (namespace\__loadF64($l3 + 8));
if ((($l22 > $l28))) { goto B957; }
$l27 = $l22;
if ((($l28 != $l28))) { goto B957; }
if ((($l22 == $l28))) { goto B958; }
$l27 = $l28;
goto B957;
B959:
$l28 = (100.0) - $l41;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B985; }
if ((($l28 != (0.0)))) { goto B984; }
B985:
$l28 = 0.0;
B984:
$l29 = $l29 + $l27;
$l43 = $l43 + $l22;
$l22 = (namespace\f374((namespace\__loadF64($l15 + 8)), 0.0, $l28));
$l41 = $l41 + $l22;
if (((((int)(($l27 > (0.0)))) === 0))) { continue 1; }
if (((((int)(($l22 > (0.001)))) === 0))) { continue 1; }
$t277 = namespace\__loadF64((($l16 + $l3) & 0xFFFFFFFF));
$l27 = $l27 - $t277;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B1005; }
if ((($l27 != (0.0)))) { goto B1004; }
B1005:
$l27 = 0.0;
B1004:
$l22 = (namespace\__fdiv((100.0), $l22)) * $l27;
if ((($l40 > $l22))) { continue 1; }
if ((($l22 != $l22))) { continue 1; }
$l40 = (($l40 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1]) : $l22;
continue 1;
B958:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B957:
$l42 = $l42 + $l27;
$l29 = $l29 + $l27;
$l43 = $l43 + $l22;
continue 1;
B871:
break;
}
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B865:
if ((($l29 > $l22))) { goto B864; }
if ((($l22 != $l22))) { goto B864; }
if ((($l29 == $l22))) { goto B1038; }
$l29 = $l22;
goto B864;
B1038:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B864:
$l22 = (($l17 === 0)) ? (0.0) : ($l33 * (namespace\__u64tof(((\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1))))));
$l28 = $l26 + ($l43 + $l22);
if ((($l28 > $l25))) { goto B1046; }
if ((($l25 != $l25))) { goto B1046; }
if ((($l28 == $l25))) { goto B1053; }
$l28 = $l25;
goto B1046;
B1053:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1046:
$l27 = $l28;
$l22 = $l26 + ($l22 + $l29);
if ((($l28 > $l22))) { goto B1062; }
$l27 = $l28;
if ((($l22 != $l22))) { goto B1062; }
if ((($l28 == $l22))) { goto B1069; }
$l27 = $l22;
goto B1062;
B1069:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1062:
if (($l5 & 1)) { goto B75; }
if ((((namespace\__loadI328U($l20 + 1464)) !== 1))) { goto B75; }
$t294 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t296 = F678::run((namespace\__loadF64($l20 + 1448)));
$t297 = F570::run($t294, $t296, $l31, $l32, $l24, $l23);
$l27 = $l26 + $t297;
if ((($l28 > $l27))) { goto B77; }
if ((($l27 != $l27))) { goto B77; }
$l22 = $l27;
if ((($l28 != $l27))) { goto B76; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
goto B76;
B88:
namespace\f45(18849389, 326);
namespace\__trap();
B87:
namespace\f45(18849389, 325);
namespace\__trap();
B86:
namespace\f48(18849389, 321);
namespace\__trap();
B85:
namespace\f45(18849389, 338);
namespace\__trap();
B84:
namespace\f48(18849389, 334);
namespace\__trap();
B83:
namespace\f48(18849389, 432);
namespace\__trap();
B82:
namespace\f48(18849389, 468);
namespace\__trap();
B81:
namespace\f48(18849389, 507);
namespace\__trap();
B80:
namespace\f48(18849389, 592);
namespace\__trap();
B79:
namespace\f48(18849389, 603);
namespace\__trap();
B78:
namespace\f48(18849389, 609);
namespace\__trap();
B77:
$l22 = $l28;
B76:
if ((($l22 > $l27))) { goto B1132; }
if ((($l27 != $l27))) { goto B1132; }
if ((($l22 != $l27))) { goto B74; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B74;
B1132:
$l27 = $l22;
goto B74;
B75:
$l22 = $l28;
B74:
if ((((namespace\__loadI328U($l20 + 1536)) !== 1))) { goto B1148; }
$t306 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t307 = namespace\__loadF64($l20 + 1520);
$t308 = F570::run($t306, $t307, $l31, $l32, $l24, $l23);
$l25 = $l26 + $t308;
if ((($l27 < $l25))) { goto B1152; }
if ((($l25 != $l25))) { goto B1152; }
if ((($l27 == $l25))) { goto B1161; }
$l27 = $l25;
goto B1152;
B1161:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
B1152:
$l25 = $l22;
if ((($l22 > $l27))) { goto B1147; }
$l25 = $l22;
if ((($l27 != $l27))) { goto B1147; }
if ((($l22 != $l27))) { goto B1148; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1147;
B1148:
$l25 = $l27;
B1147:
if ((((namespace\__loadI328U($l20 + 1512)) === 1))) { goto B69; }
goto B68;
B73:
$l22 = $l27;
B72:
if ((($l22 > $l25))) { goto B1189; }
if ((($l25 != $l25))) { goto B1189; }
if ((($l22 == $l25))) { goto B1194; }
$l27 = $l25;
goto B70;
B1194:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B70;
B1189:
$l27 = $l22;
goto B70;
B71:
$l22 = $l27;
B70:
if ((((namespace\__loadI328U($l20 + 1536)) !== 1))) { goto B1209; }
$t322 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t323 = namespace\__loadF64($l20 + 1520);
$t324 = F570::run($t322, $t323, $l31, $l32, $l24, $l23);
$l25 = $l26 + $t324;
if ((($l27 < $l25))) { goto B1213; }
if ((($l25 != $l25))) { goto B1213; }
if ((($l27 == $l25))) { goto B1222; }
$l27 = $l25;
goto B1213;
B1222:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
B1213:
$l25 = $l22;
if ((($l22 > $l27))) { goto B1208; }
$l25 = $l22;
if ((($l27 != $l27))) { goto B1208; }
if ((($l22 != $l27))) { goto B1209; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1208;
B1209:
$l25 = $l27;
B1208:
if ((((namespace\__loadI328U($l20 + 1512)) !== 1))) { goto B68; }
B69:
$t333 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t334 = namespace\__loadF64($l20 + 1496);
$t335 = F570::run($t333, $t334, $l31, $l32, $l24, $l23);
$l27 = $l26 + $t335;
if ((($l22 > $l27))) { goto B1248; }
if ((($l27 != $l27))) { goto B1248; }
$l26 = $l27;
if ((($l22 != $l27))) { goto B1247; }
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1247;
B1248:
$l26 = $l22;
B1247:
if ((($l25 > $l27))) { goto B1265; }
if ((($l27 != $l27))) { goto B1265; }
if ((($l25 == $l27))) { goto B1270; }
$l22 = $l26;
$l25 = $l27;
goto B68;
B1270:
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
B1265:
$l22 = $l26;
B68:
$l27 = 0.0;
$l26 = 0.0;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B1283; }
$l26 = $l34;
if ((($l34 != (0.0)))) { goto B1283; }
$l26 = 0.0;
B1283:
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B1291; }
$l27 = $l35;
if ((($l35 != (0.0)))) { goto B1291; }
$l27 = 0.0;
B1291:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
$l27 = $l27 + $l26;
namespace\__storeF64($l0 + 8, $l27 + $l25);
namespace\__storeF64($l0, $l27 + $l22);
goto B58;
B67:
if (($l5 & 1)) { goto B1307; }
if ((((namespace\__loadI328U($l20 + 1464)) !== 1))) { goto B1307; }
$l21 = (namespace\__loadI328U((($l20 + 1536) & 0xFFFFFFFF)));
if ((($l21 === 2))) { goto B1314; }
if ((($l21 !== 3))) { goto B1313; }
if ((((namespace\__loadF64((($l20 + 1528) & 0xFFFFFFFF))) == (0.0)))) { goto B1313; }
B1314:
if ((($l30 !== 3))) { goto B1325; }
if ((((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15, 1057181, 3)) === 0))) { goto B1307; }
B1325:
if (((F1225::run(($l6 + 2696) & 0xFFFFFFFF, $l12)) & 1)) { goto B1307; }
B1313:
if ((($l13 < 1))) { goto B1336; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B1336:
$l22 = (namespace\__loadF64($l20 + 1448));
$l3 = (namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF)));
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
$t362 = F678::run($l22);
$t363 = F570::run($l3, $t362, $l24, $l23, $l25, $l26);
$l22 = $l29 + ($l28 + $t363);
namespace\__storeF64($l0 + 8, $l22);
namespace\__storeF64($l0, $l22);
goto B58;
B1307:
if (((((F1225::run(($l6 + 2696) & 0xFFFFFFFF, $l12)) & 1) === 0))) { goto B1355; }
if ((($l13 < 1))) { goto B1359; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B1359:
F1385::run(($l6 + 1120) & 0xFFFFFFFF, $l9, $l3, 0);
$l22 = (namespace\__loadF64($l20 + 2928));
$l27 = (namespace\__loadF64($l6 + 2616));
$l27 = (($l22 > (0.001))) ? $l22 : ((($l27 > (0.001))) ? $l27 : (2.0));
$l1 = (namespace\__loadI328U($l6 + 2625));
$l3 = (namespace\__loadI328U($l6 + 2624));
$l4 = (namespace\__loadI328U($l6 + 2626));
if ((($l4 !== 1))) { goto B1380; }
if (($l3 & 1)) { goto B1380; }
if (((($l1 & 1) === 0))) { goto B1379; }
B1380:
if (((($l3 & 1) === 0))) { goto B1390; }
$l22 = (namespace\__loadF64($l6 + 2600));
if ((($l22 > (0.0)))) { goto B1378; }
B1390:
$l22 = 225.0;
if (((($l1 & 1) === 0))) { goto B1376; }
$l22 = 225.0;
$l31 = (namespace\__loadF64($l6 + 2608));
if (((((int)(($l31 > (0.0)))) === 0))) { goto B1377; }
$l22 = ($l4) ? ($l27 * $l31) : (225.0);
goto B1377;
B1379:
F1386::run(($l6 + 1120) & 0xFFFFFFFF);
$l22 = 0.0;
$l31 = 0.0;
goto B1374;
B1378:
if (((($l1 & 1) === 0))) { goto B1376; }
$l31 = (namespace\__loadF64($l6 + 2608));
B1377:
if ((($l31 > (0.0)))) { goto B1375; }
B1376:
$l31 = ($l4) ? (namespace\__fdiv($l22, $l27)) : (112.5);
F1386::run(($l6 + 1120) & 0xFFFFFFFF);
goto B1374;
B1375:
F1386::run(($l6 + 1120) & 0xFFFFFFFF);
B1374:
$t384 = F1731::run($l20, $l22, $l31, $l27, 0, 0.0, 0, 0.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF);
F1732::run($l0, $l20, $t384, $l24, $l23, $l25, $l26, $l28 + $l29);
goto B58;
B1355:
if (((((F1228::run(($l6 + 2696) & 0xFFFFFFFF)) & 1) === 0))) { goto B1435; }
$l1 = (namespace\f63(1223776, ($l6 + 2696) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B1441; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B1441:
$t389 = namespace\__loadI32($l20 + 1952);
$t390 = namespace\__loadI64((($l20 + 1960) & 0xFFFFFFFF));
$t391 = namespace\__loadI3216U($l20 + 3012);
$t392 = namespace\__loadI328U($l20 + 3049);
$l4 = (F1172::run($l2, $t389, $t390, $t391, $t392, 100.0));
$l22 = (namespace\__loadF64($l20 + 2808));
$l27 = (($l22 > (0.0))) ? $l22 : (10.0);
$l22 = 64.0;
$t395 = $l1;
if ($t395 === 0) { goto B1460; } elseif ($t395 === 1) { goto B1459; } elseif ($t395 === 2) { goto B1432; } elseif ($t395 === 3) { goto B1458; } elseif ($t395 === 4) { goto B1457; } else { goto B1456; }
B1460:
F726::run(($l6 + 416) & 0xFFFFFFFF, $l9, $l3, 1246512);
if (((namespace\__loadI328U($l6 + 416)))) { goto B1434; }
$l7 = 0;
$l8 = 4;
$l1 = 0;
$l5 = 1050532;
goto B1433;
B1459:
$l3 = (F1365::run($l9, $l3, 1239144, 20));
$t399 = namespace\__loadF64($l20 + 2824);
$t400 = namespace\__loadI328U($l20 + 3102);
$t401 = namespace\__loadI328U($l20 + 3103);
$l22 = (F1183::run($l2, $l4, 1223704, $l27, $t399, $t400, $t401));
$l22 = ((($l22 > (1.0))) ? $l22 : ($l27 * (0.6))) * ((float)$l3);
goto B1432;
B1458:
$l22 = $l27 * (10.0);
goto B1432;
B1457:
$l22 = $l27 * (5.0);
goto B1432;
B1456:
$l22 = 120.0;
goto B1432;
B1435:
$l12 = 0;
$l14 = (\is_int($v64 = $l30 + -2) ? $v64 : namespace\__add64($l30, -2));
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1494; }
$t404 = ($l14 & 0xFFFFFFFF);
if ($t404 === 0) { goto B1498; } elseif ($t404 === 1) { goto B1499; } else { goto B1498; }
B1499:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15, 1057181, 3)))) { goto B1494; }
if ((($l13 < 1))) { goto B1506; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B1506:
F726::run(($l6 + 352) & 0xFFFFFFFF, $l9, $l3, 1225776);
if (((namespace\__loadI328U($l6 + 352)))) { goto B1513; }
$l7 = 0;
$l4 = 0;
$l5 = 1097744;
$l8 = 0;
goto B1512;
B1513:
$l8 = (namespace\__loadI64($l6 + 376));
$l7 = (namespace\__loadI64($l6 + 368));
$l4 = (namespace\__loadI32($l6 + 364));
$l5 = (namespace\__loadI32($l6 + 360));
B1512:
namespace\__storeI64($l6 + 1056, $l7);
namespace\__storeI32($l6 + 1052, $l4);
namespace\__storeI32($l6 + 1048, $l5);
namespace\__storeI64($l6 + 1064, $l8);
F1619::run(($l6 + 312) & 0xFFFFFFFF, $l9, $l3, 1247376);
$l7 = (namespace\__loadI64($l6 + 312));
$l22 = (namespace\__loadF64($l6 + 320));
F1619::run(($l6 + 296) & 0xFFFFFFFF, $l9, $l3, 1240696);
$l13 = (namespace\__loadI64($l6 + 304));
$l14 = (namespace\__loadI64($l6 + 296));
F1733::run(($l6 + 3032) & 0xFFFFFFFF, $l1, ($l6 + 1048) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B1547; }
namespace\f64(($l6 + 1048) & 0xFFFFFFFF);
B1547:
if ((((namespace\__loadI328U($l6 + 3032)) !== 1))) { goto B1552; }
$l27 = (namespace\__loadF64($l6 + 3048));
$l32 = (namespace\__loadF64($l6 + 3040));
$l31 = (namespace\__loadF64($l20 + 2928));
if ((($l31 > (0.001)))) { goto B1560; }
if (((((namespace\__loadI328U($l6 + 3056)) & 255) !== 1))) { goto B1565; }
$l31 = (namespace\__loadF64($l6 + 3064));
goto B1560;
B1565:
$l31 = (($l27 > (0.001))) ? (namespace\__fdiv($l32, $l27)) : (1.0);
B1560:
$t428 = F1731::run($l20, $l32, $l27, $l31, $l7, $l22, $l14, \unpack('e', \pack('q', $l13))[1], ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF);
F1732::run($l0, $l20, $t428, $l24, $l23, $l25, $l26, $l28 + $l29);
goto B58;
B1552:
F1720::run(($l6 + 992) & 0xFFFFFFFF, $l1, $l2, $l3, $l20);
$l27 = (namespace\__loadF64($l6 + 992));
F1734::run(($l6 + 992) & 0xFFFFFFFF);
namespace\f569(($l6 + 280) & 0xFFFFFFFF, ($l20 + 1448) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI64($l6 + 280)) !== 1))) { goto B1585; }
$t432 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t433 = namespace\__loadI64($l6 + 288);
$l22 = (F570::run($t432, \unpack('e', \pack('q', $t433))[1], $l24, $l23, $l25, $l26));
goto B1584;
B1585:
$l22 = ((($l7 & 255) === 0)) ? $l27 : $l22;
B1584:
$t435 = F571::run($l20, $l22, 0.0, $l24, $l23, $l25, $l26);
F1732::run($l0, $l20, $t435, $l24, $l23, $l25, $l26, $l28 + $l29);
goto B58;
B1498:
$l12 = (int)(((namespace\__loadI3216U(((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15))) === 29300));
B1494:
if ((($l13 < 1))) { goto B1604; }
namespace\f64(($l6 + 2696) & 0xFFFFFFFF);
B1604:
if (($l12)) { goto B1614; }
$l15 = (namespace\__loadI328U($l20 + 3035));
if ((($l15 !== 13))) { goto B1613; }
B1614:
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l22 = 0.0;
$l8 = 0;
$l27 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B1627; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1610; }
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l4 + 26) & 0xFFFFFFFF))) !== 1))) { goto B1636; }
F940::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l8 === 0))) { goto B1611; }
$t447 = namespace\__loadF64($l6 + 3032);
$l27 = $l27 + $t447;
$t448 = namespace\__loadF64($l6 + 3040);
$l22 = $l22 + $t448;
B1636:
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B1627:
$l26 = 0.0;
if ((($l8 === 0))) { goto B1655; }
if (((namespace\__loadI328U($l20 + 3079)))) { goto B1655; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l8 === 0))) { goto B1612; }
$l26 = (namespace\__loadF64($l20 + 2904)) * (namespace\__u64tof($l8));
B1655:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + ($l22 + $l26)));
namespace\__storeF64($l0, $l29 + ($l28 + ($l27 + $l26)));
goto B58;
B1613:
$l12 = $l15 & 30;
if ((($l12 !== 4))) { goto B1609; }
if ((((namespace\__loadI328U($l20 + 3070)) > 1))) { goto B1609; }
namespace\__storeI3216($l6 + 990, 1);
$l23 = 0.0;
$l13 = 0;
$l14 = 0;
$l27 = 0.0;
$l26 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = $l23;
$l16 = ((($l6 + 990) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 3))) { goto B1693; }
$t458 = namespace\__loadI328U($l16);
F1735::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $t458);
if ((((namespace\__loadI328U($l6 + 3032)) !== 1))) { goto B1700; }
$l25 = (namespace\__loadF64($l6 + 3040));
if ((($l22 > $l25))) { goto B1692; }
if ((($l25 != $l25))) { goto B1692; }
$l23 = $l25;
if ((($l22 != $l25))) { goto B1691; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1691;
B1700:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
B1693:
$l15 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l16 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B1735; }
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1734; }
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t469 = ((namespace\__loadI328U((($l4 + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t469 === 0) { goto B1743; } elseif ($t469 === 1) { goto B1744; } else { goto B1726; }
B1744:
F536::run(($l6 + 112) & 0xFFFFFFFF, $l9, $l3);
$l8 = (namespace\__loadI64($l6 + 128));
namespace\__storeI64($l6 + 536, $l8);
namespace\__storeI64($l6 + 528, (namespace\__loadI64($l6 + 120)));
namespace\__storeI64($l6 + 520, (namespace\__loadI64($l6 + 112)));
$l11 = (F1489::run(($l6 + 520) & 0xFFFFFFFF));
if ((($l8 < 1))) { goto B1760; }
namespace\f64(($l6 + 520) & 0xFFFFFFFF);
B1760:
if (($l11 & 1)) { goto B1726; }
F1736::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3);
$l25 = (namespace\__loadF64($l6 + 3032));
if ((($l22 > $l25))) { goto B1730; }
if ((($l25 != $l25))) { goto B1730; }
$l23 = $l25;
if ((($l22 != $l25))) { goto B1729; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1729;
B1743:
F869::run(($l6 + 88) & 0xFFFFFFFF, $l9, $l3);
$l13 = (namespace\__loadI64($l6 + 104));
namespace\__storeI64($l6 + 512, $l13);
namespace\__storeI64($l6 + 504, (namespace\__loadI64($l6 + 96)));
namespace\__storeI64($l6 + 496, (namespace\__loadI64($l6 + 88)));
$l11 = (F1353::run(($l6 + 496) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B1790; }
namespace\f64(($l6 + 496) & 0xFFFFFFFF);
B1790:
if (($l11 & 1)) { goto B1726; }
$l11 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1798; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1798:
if ((($l11 >= $l16))) { goto B1733; }
$l11 = ($l19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 3035)) === 20))) { goto B1726; }
if (((((namespace\__loadI328U($l11 + 3036)) & 6) === 2))) { goto B1726; }
F940::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15);
$l12 = (namespace\__loadI328U($l11 + 2040));
if ((($l12 === 9))) { goto B1816; }
$l25 = (namespace\__loadF64($l6 + 3032));
if ((($l12 === 1))) { goto B1823; }
$l24 = (namespace\__loadF64($l6 + 3040));
goto B1815;
B1823:
F143::run(($l6 + 952) & 0xFFFFFFFF, $l11, 0.0);
F144::run(($l6 + 920) & 0xFFFFFFFF, $l11);
F568::run(($l6 + 3032) & 0xFFFFFFFF, $l11, 0.0);
$l31 = (namespace\__loadF64($l6 + 976));
$l32 = (namespace\__loadF64($l6 + 960));
$l43 = (namespace\__loadF64($l6 + 944));
$l23 = ($l31 + $l32) + $l43;
$l24 = 0.0;
$l34 = (namespace\__loadF64($l6 + 3056));
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B1841; }
$l24 = $l34;
if ((($l34 != (0.0)))) { goto B1841; }
$l24 = 0.0;
B1841:
$l34 = (namespace\__loadF64($l6 + 928));
$l35 = $l23 + $l34;
$l23 = (namespace\__loadF64($l6 + 3040));
if (((((int)(($l23 >= (0.0)))) === 0))) { goto B1855; }
if ((($l23 != (0.0)))) { goto B1854; }
B1855:
$l23 = 0.0;
B1854:
$l23 = $l24 + $l23;
$l12 = (namespace\__loadI328U((($l11 + 3037) & 0xFFFFFFFF)));
$t510 = namespace\__loadF64($l11 + 2024);
$t511 = F570::run($l12, $t510, $l32, $l31, $l34, $l43);
$t512 = F571::run($l11, $t511, 0.0, $l32, $l31, $l34, $l43);
$l24 = $l23 + ($l35 + $t512);
if ((((namespace\__loadF64($l11 + 2864)) != (0.0)))) { goto B1874; }
if ((($l25 > $l24))) { goto B1815; }
if ((($l24 != $l24))) { goto B1815; }
if ((($l25 != $l24))) { goto B1873; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
goto B1815;
B1874:
if ((((namespace\__loadI328U($l11 + 1512)) !== 1))) { goto B1887; }
$t520 = namespace\__loadF64($l11 + 1496);
$t521 = F570::run($l12, $t520, $l32, $l31, $l34, $l43);
$l25 = $l23 + ($l35 + $t521);
goto B1815;
B1887:
if (((((F919::run($l11)) & 1) === 0))) { goto B1896; }
$l25 = $l35 + $l23;
goto B1815;
B1896:
F1623::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, 1);
$l25 = (namespace\__loadF64($l6 + 3032));
if ((($l25 < $l24))) { goto B1815; }
if ((($l24 != $l24))) { goto B1815; }
if ((($l25 == $l24))) { goto B1872; }
B1873:
$l25 = $l24;
goto B1815;
B1872:
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) | (\unpack('q', \pack('e', $l25))[1]))))[1];
goto B1815;
B1816:
F1623::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, 1);
$l24 = (namespace\__loadF64($l6 + 3040));
$l25 = (namespace\__loadF64($l6 + 3032));
B1815:
if ((($l22 > $l25))) { goto B1732; }
if ((($l25 != $l25))) { goto B1732; }
$l23 = $l25;
if ((($l22 != $l25))) { goto B1731; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1731;
B1735:
$l25 = 0.0;
if (((($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1936; }
$l25 = (namespace\__loadF64($l20 + 2880)) * (namespace\__u64tof(((\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1)))));
B1936:
$l22 = ((namespace\__loadI328U($l20 + 3071))) ? $l22 : ($l26 + $l25);
$l27 = $l27 + $l25;
if (($l5 & 1)) { goto B1945; }
if (((namespace\__loadI328U((($l20 + 1464) & 0xFFFFFFFF))))) { goto B1945; }
if (((((int)(((namespace\__loadF64($l20 + 2928)) > (0.001)))) === 0))) { goto B1945; }
if ((((namespace\__loadI328U($l20 + 1488)) !== 1))) { goto B1945; }
$t543 = namespace\__loadF64($l20 + 1472);
$l27 = (F1719::run($l20, $t543, -1.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF));
$l22 = $l27;
B1945:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + $l27));
namespace\__storeF64($l0, $l29 + ($l28 + $l22));
goto B58;
B1734:
namespace\f48(1626380424, 849);
namespace\__trap();
B1733:
namespace\f48(1626380424, 954);
namespace\__trap();
B1732:
$l23 = $l22;
B1731:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l14 !== 0))) { goto B1728; }
namespace\f45(1626380424, 1159);
namespace\__trap();
B1730:
$l23 = $l22;
B1729:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l14 === 0))) { goto B1727; }
$l24 = (namespace\__loadF64($l6 + 3040));
B1728:
$l27 = $l27 + $l24;
$l26 = $l26 + $l25;
$l3 = ($l4 + 8) & 0xFFFFFFFF;
$l22 = $l23;
continue 1;
B1727:
namespace\f45(1626380424, 917);
namespace\__trap();
B1726:
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B1692:
$l23 = $l22;
B1691:
$t548 = namespace\__loadF64($l6 + 3048);
$l27 = $l27 + $t548;
$l26 = $l26 + $l25;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B1612:
namespace\f45(1626380424, 752);
namespace\__trap();
B1611:
namespace\f45(1626380424, 725);
namespace\__trap();
B1610:
namespace\f48(1626380424, 690);
namespace\__trap();
B1609:
if ((($l12 !== 6))) { goto B2022; }
F1737::run($l0, $l1, $l2, $l3, $l16, $l20, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF, $l28, $l29, $l5, $l4);
goto B58;
B2022:
if (((($l15 & 30) !== 4))) { goto B2028; }
namespace\__storeI3216($l6 + 918, 1);
$l27 = 0.0;
$l13 = 0;
$l22 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ((($l6 + 918) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 3))) { goto B2039; }
$t552 = namespace\__loadI328U($l16);
F1735::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $t552);
if ((((namespace\__loadI328U($l6 + 3032)) !== 1))) { goto B2046; }
$l26 = (namespace\__loadF64($l6 + 3040));
if ((($l22 > $l26))) { goto B2050; }
if ((($l26 != $l26))) { goto B2050; }
if ((($l22 == $l26))) { goto B2057; }
$l22 = $l26;
goto B2050;
B2057:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B2050:
$l26 = (namespace\__loadF64($l6 + 3048));
if ((($l27 > $l26))) { continue 2; }
if ((($l26 != $l26))) { continue 2; }
$l27 = (($l27 == $l26)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1]) : $l26;
continue 2;
B2046:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
B2039:
break;
}
$l15 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l16 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B2090; }
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2089; }
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t566 = ((namespace\__loadI328U((($l4 + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t566 === 0) { goto B2098; } elseif ($t566 === 1) { goto B2099; } else { goto B2086; }
B2099:
F536::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l3);
$l8 = (namespace\__loadI64($l6 + 176));
namespace\__storeI64($l6 + 488, $l8);
namespace\__storeI64($l6 + 480, (namespace\__loadI64($l6 + 168)));
namespace\__storeI64($l6 + 472, (namespace\__loadI64($l6 + 160)));
$l11 = (F1489::run(($l6 + 472) & 0xFFFFFFFF));
if ((($l8 < 1))) { goto B2115; }
namespace\f64(($l6 + 472) & 0xFFFFFFFF);
B2115:
if (($l11 & 1)) { goto B2086; }
F1736::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3);
$l26 = (namespace\__loadF64($l6 + 3032));
if ((($l22 > $l26))) { goto B2087; }
if ((($l26 != $l26))) { goto B2087; }
if ((($l22 == $l26))) { goto B2129; }
$l22 = $l26;
goto B2087;
B2129:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B2087;
B2098:
F869::run(($l6 + 136) & 0xFFFFFFFF, $l9, $l3);
$l13 = (namespace\__loadI64($l6 + 152));
namespace\__storeI64($l6 + 464, $l13);
namespace\__storeI64($l6 + 456, (namespace\__loadI64($l6 + 144)));
namespace\__storeI64($l6 + 448, (namespace\__loadI64($l6 + 136)));
$l11 = (F1353::run(($l6 + 448) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B2148; }
namespace\f64(($l6 + 448) & 0xFFFFFFFF);
B2148:
if (($l11 & 1)) { goto B2086; }
$l11 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B2156; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2156:
if ((($l11 >= $l16))) { goto B2088; }
$l11 = ($l19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 3035)) === 20))) { goto B2086; }
if (((((namespace\__loadI328U($l11 + 3036)) & 6) === 2))) { goto B2086; }
F940::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15);
$l26 = (namespace\__loadF64($l6 + 3032));
if ((($l22 > $l26))) { goto B2087; }
if ((($l26 != $l26))) { goto B2087; }
if ((($l22 == $l26))) { goto B2179; }
$l22 = $l26;
goto B2087;
B2179:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B2087;
B2090:
if (($l5 & 1)) { goto B2188; }
if (((namespace\__loadI328U((($l20 + 1464) & 0xFFFFFFFF))))) { goto B2188; }
if (((((int)(((namespace\__loadF64($l20 + 2928)) > (0.001)))) === 0))) { goto B2188; }
if ((((namespace\__loadI328U($l20 + 1488)) !== 1))) { goto B2188; }
$t602 = namespace\__loadF64($l20 + 1472);
$l27 = (F1719::run($l20, $t602, -1.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF));
$l22 = $l27;
B2188:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + $l27));
namespace\__storeF64($l0, $l29 + ($l28 + $l22));
goto B58;
B2089:
namespace\f48(1626380424, 1322);
namespace\__trap();
B2088:
namespace\f48(1626380424, 1416);
namespace\__trap();
B2087:
$l26 = (namespace\__loadF64($l6 + 3040));
if ((($l27 > $l26))) { goto B2086; }
if ((($l26 != $l26))) { goto B2086; }
if ((($l27 == $l26))) { goto B2224; }
$l27 = $l26;
goto B2086;
B2224:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B2086:
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B2028:
F1738::run(($l6 + 872) & 0xFFFFFFFF, $l1, $l2, $l3, 1);
namespace\__copy($__bloodpdfEngineM, ($l6 + 832) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 40);
$l22 = (namespace\__loadF64($l6 + 880));
if ((($l22 != (0.0)))) { goto B2238; }
namespace\__storeI328($l6 + 864, 1);
B2238:
$l44 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = ($l11 + 4) & 0xFFFFFFFF;
$l11 = (int)(($l22 > (0.0)));
$t610 = namespace\__loadI328U($l20 + 3055);
$l45 = 44 >> ($t610 & 31);
$l15 = ($l8 & 0xFFFFFFFF);
$l46 = ($l20 + 1960) & 0xFFFFFFFF;
$l43 = 0.0;
$l31 = 0.0;
$l34 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = $l11;
$l47 = (namespace\__loadI328U($l6 + 864));
$l21 = $l47;
$l35 = (namespace\__loadF64($l6 + 856));
$l32 = $l35;
$l27 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (namespace\__loadI32($l4));
if ((($l4 === 4294967295))) { goto B2279; }
$l8 = $l4;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2278; }
$l16 = ($l10 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t617 = ((namespace\__loadI328U((($l16 + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t617 === 0) { goto B2290; } elseif ($t617 === 1) { goto B2291; } else { goto B2280; }
B2291:
F536::run(($l6 + 232) & 0xFFFFFFFF, $l9, $l4);
$l8 = (namespace\__loadI64($l6 + 248));
namespace\__storeI64($l6 + 824, $l8);
$l13 = (namespace\__loadI64($l6 + 240));
namespace\__storeI64($l6 + 816, $l13);
namespace\__storeI32($l6 + 812, (namespace\__loadI32($l6 + 236)));
$l11 = (namespace\__loadI32($l6 + 232));
namespace\__storeI32($l6 + 808, $l11);
$l4 = $l45 & 1;
if (($l4)) { goto B2313; }
if (((((F1489::run(($l6 + 808) & 0xFFFFFFFF)) & 1) === 0))) { goto B2317; }
if ((($l8 < 1))) { goto B2321; }
namespace\f64(($l6 + 808) & 0xFFFFFFFF);
B2321:
if (((($l18 & ((int)(($l27 == (0.0))))) !== 1))) { goto B2326; }
$t627 = namespace\__loadI32($l20 + 1952);
$t628 = namespace\__loadI64($l46);
$t629 = namespace\__loadI3216U($l20 + 3012);
$t630 = namespace\__loadI328U($l20 + 3049);
$t631 = F1172::run($l2, $t627, $t628, $t629, $t630, 100.0);
$t632 = namespace\__loadF64($l20 + 2808);
$t633 = namespace\__loadF64($l20 + 2824);
$t634 = namespace\__loadI328U($l20 + 3102);
$t635 = namespace\__loadI328U($l20 + 3103);
$t636 = F1183::run($l2, $t631, 1244616, $t632, $t633, $t634, $t635);
$t637 = namespace\__loadF64($l20 + 2832);
$l27 = $t636 + $t637;
B2326:
$l4 = ($l16 + 8) & 0xFFFFFFFF;
$l32 = 0.0;
$l21 = 0;
continue 1;
B2317:
namespace\__storeI328($l6 + 864, $l21);
namespace\__storeF64($l6 + 856, $l32);
if (((($l18 & 1) === 0))) { goto B2311; }
$l43 = $l27;
goto B2312;
B2313:
namespace\__storeI328($l6 + 864, $l47);
namespace\__storeF64($l6 + 856, $l35);
B2312:
$l8 = (namespace\__loadI64($l6 + 824));
namespace\__storeI64($l6 + 608, $l8);
namespace\__storeI64($l6 + 600, (namespace\__loadI64($l6 + 816)));
namespace\__storeI64($l6 + 592, (namespace\__loadI64($l6 + 808)));
if ((($l8 > 0))) { goto B2365; }
if ((($l8 !== -5764607523034234880))) { goto B2364; }
B2365:
namespace\f73(($l6 + 592) & 0xFFFFFFFF);
B2364:
namespace\__storeI64($l6 + 800, (namespace\__loadI64($l6 + 608)));
namespace\__storeI64($l6 + 792, (namespace\__loadI64($l6 + 600)));
namespace\__storeI64($l6 + 784, (namespace\__loadI64($l6 + 592)));
if (($l4)) { goto B2309; }
$l27 = $l43;
goto B2310;
B2311:
$l4 = (int)(($l8 < -6917529027641081856));
$l13 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $l13;
$l8 = (F1739::run(($l6 + 808) & 0xFFFFFFFF));
if (((($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2277; }
F701::run(($l6 + 208) & 0xFFFFFFFF, ((($l4) ? (($l6 + 808) & 0xFFFFFFFF) : $l11) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l13 - $l8) ? $v64 : namespace\__sub64($l13, $l8)), 2863797501);
$l8 = (namespace\__loadI64($l6 + 208));
namespace\__storeI64($l6 + 592, $l8);
$l13 = (namespace\__loadI64($l6 + 224));
namespace\__storeI64($l6 + 608, $l13);
$l14 = (namespace\__loadI64($l6 + 216));
namespace\__storeI64($l6 + 600, $l14);
namespace\__storeI64($l6 + 784, $l8);
namespace\__storeI64($l6 + 792, $l14);
namespace\__storeI64($l6 + 800, $l13);
B2310:
$l8 = (namespace\__loadI64($l6 + 800));
$l13 = (namespace\__loadI64($l6 + 792));
$l4 = (namespace\__loadI32($l6 + 784));
$l14 = (F1740::run(($l6 + 784) & 0xFFFFFFFF, 0));
$l11 = (int)(($l8 < -6917529027641081856));
if ((namespace\__ltu64((($l11) ? (((($l8 >> 56) & 255)) & 31) : $l13), $l14))) { goto B2276; }
F701::run(($l6 + 184) & 0xFFFFFFFF, ($l11) ? (($l6 + 784) & 0xFFFFFFFF) : $l4, $l14, 1774442475);
$l14 = (namespace\__loadI64($l6 + 184));
namespace\__storeI64($l6 + 568, $l14);
$l8 = (namespace\__loadI64($l6 + 200));
namespace\__storeI64($l6 + 584, $l8);
$l13 = (namespace\__loadI64($l6 + 192));
namespace\__storeI64($l6 + 576, $l13);
namespace\__storeI64($l6 + 776, $l8);
namespace\__storeI64($l6 + 768, $l13);
namespace\__storeI64($l6 + 760, $l14);
$t661 = namespace\__loadI64($l6 + 800);
$t662 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l13;
$l8 = $t661;
$t663 = namespace\__loadI64($l6 + 792);
$l4 = (int)(namespace\__ltu64($t662, ((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t663)));
$l43 = $l27;
goto B2266;
B2309:
$l8 = (namespace\__loadI64($l6 + 608));
namespace\__storeI64($l6 + 584, $l8);
namespace\__storeI64($l6 + 576, (namespace\__loadI64($l6 + 600)));
namespace\__storeI64($l6 + 568, (namespace\__loadI64($l6 + 592)));
if ((($l8 > 0))) { goto B2268; }
if ((($l8 === -5764607523034234880))) { goto B2268; }
goto B2267;
B2290:
$l11 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B2450; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2450:
if ((($l11 >= $l15))) { goto B2275; }
$l11 = ($l19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI328U($l11 + 3035));
if ((($l12 === 20))) { goto B2460; }
if (((((namespace\__loadI328U($l11 + 3036)) & 6) !== 2))) { goto B2459; }
B2460:
$l4 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
B2459:
break;
}
namespace\__storeI328($l6 + 864, $l21);
namespace\__storeF64($l6 + 856, $l32);
F869::run(($l6 + 256) & 0xFFFFFFFF, $l9, $l4);
$l8 = (namespace\__loadI64($l6 + 272));
namespace\__storeI64($l6 + 712, $l8);
$l13 = (namespace\__loadI64($l6 + 264));
namespace\__storeI64($l6 + 704, $l13);
namespace\__storeI32($l6 + 700, (namespace\__loadI32($l6 + 260)));
$l11 = (namespace\__loadI32($l6 + 256));
namespace\__storeI32($l6 + 696, $l11);
$l21 = (int)(($l8 < -6917529027641081856));
if ((((($l21) ? (((($l8 >> 56) & 255)) & 31) : $l13) !== 2))) { goto B2489; }
if ((((namespace\__loadI3216U((($l21) ? (($l6 + 696) & 0xFFFFFFFF) : $l11))) !== 29282))) { goto B2489; }
if ((($l8 < 1))) { goto B2496; }
namespace\f64(($l6 + 696) & 0xFFFFFFFF);
B2496:
if ((($l31 > $l22))) { goto B2501; }
if ((($l22 != $l22))) { goto B2501; }
if ((($l31 == $l22))) { goto B2506; }
$l31 = $l22;
goto B2501;
B2506:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B2501:
$l11 = 0;
namespace\__storeI328($l6 + 864, 0);
namespace\__storeI64($l6 + 856, 0);
$l43 = 0.0;
goto B2269;
B2489:
if (((((F1202::run($l12)) & 1) === 0))) { goto B2522; }
if ((($l8 < 1))) { goto B2521; }
namespace\f64(($l6 + 696) & 0xFFFFFFFF);
goto B2521;
B2522:
$l11 = (F1165::run(($l6 + 696) & 0xFFFFFFFF, 0));
if ((($l8 < 1))) { goto B2533; }
namespace\f64(($l6 + 696) & 0xFFFFFFFF);
B2533:
if (((($l11 & 1) === 0))) { goto B2520; }
B2521:
F940::run(($l6 + 656) & 0xFFFFFFFF, $l1, $l2, $l4, $l44);
$l43 = 0.0;
$l11 = 1;
F1741::run(($l6 + 832) & 0xFFFFFFFF, ($l6 + 656) & 0xFFFFFFFF);
$t694 = namespace\__loadF64($l6 + 664);
$l22 = (($l18 & 1) ? ((($l27 > (0.0))) ? ($l27 + $l22) : $l22) : $l22) + $t694;
goto B2265;
B2520:
if ((($l31 > $l22))) { goto B2549; }
if ((($l22 != $l22))) { goto B2549; }
if ((($l31 == $l22))) { goto B2554; }
$l31 = $l22;
goto B2549;
B2554:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B2549:
namespace\__storeI328($l6 + 864, 0);
namespace\__storeI64($l6 + 856, 0);
F940::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l4, $l44);
$l22 = (namespace\__loadF64($l6 + 3032));
if ((($l34 > $l22))) { goto B2565; }
if ((($l22 != $l22))) { goto B2565; }
if ((($l34 == $l22))) { goto B2572; }
$l34 = $l22;
goto B2565;
B2572:
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1];
B2565:
$l11 = 0;
$l43 = 0.0;
$l27 = (namespace\__loadF64($l6 + 3040));
if ((($l31 > $l27))) { goto B2269; }
if ((($l27 != $l27))) { goto B2269; }
if ((($l31 == $l27))) { goto B2588; }
$l22 = 0.0;
$l31 = $l27;
goto B2265;
B2588:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
goto B2269;
B2280:
namespace\__storeI328($l6 + 864, $l21);
namespace\__storeF64($l6 + 856, $l32);
$l43 = $l27;
$l11 = $l18;
goto B2265;
B2279:
namespace\__storeI328($l6 + 864, $l21);
namespace\__storeF64($l6 + 856, $l32);
F1738::run(($l6 + 616) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l32 = (namespace\__loadF64($l6 + 624));
if ((($l32 > (0.0)))) { goto B2608; }
if (((((int)(((namespace\__loadF64($l6 + 616)) > (0.0)))) === 0))) { goto B2607; }
B2608:
$l22 = (($l18 & 1) ? ((($l27 > (0.0))) ? ($l27 + $l22) : $l22) : $l22) + $l32;
F1741::run(($l6 + 832) & 0xFFFFFFFF, ($l6 + 616) & 0xFFFFFFFF);
B2607:
$l27 = (namespace\__loadF64($l6 + 832));
if ((($l34 > $l27))) { goto B2620; }
if ((($l27 != $l27))) { goto B2620; }
if ((($l34 == $l27))) { goto B2627; }
$l34 = $l27;
goto B2620;
B2627:
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1];
B2620:
if ((($l31 > $l22))) { goto B2635; }
if ((($l22 != $l22))) { goto B2635; }
if ((($l31 == $l22))) { goto B2640; }
$l31 = $l22;
goto B2635;
B2640:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B2635:
if (($l5 & 1)) { goto B2270; }
if (((namespace\__loadI328U((($l20 + 1464) & 0xFFFFFFFF))))) { goto B2272; }
if (((((int)(((namespace\__loadF64($l20 + 2928)) > (0.001)))) === 0))) { goto B2272; }
if ((((namespace\__loadI328U($l20 + 1488)) !== 1))) { goto B2272; }
$t724 = namespace\__loadF64($l20 + 1472);
$l22 = (F1719::run($l20, $t724, -1.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF));
if ((($l34 > $l22))) { goto B2274; }
if ((($l22 != $l22))) { goto B2274; }
$l32 = $l22;
if ((($l34 != $l22))) { goto B2273; }
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1];
goto B2273;
B2278:
namespace\f48(1626380424, 1586);
namespace\__trap();
B2277:
namespace\f48(1431898750, 3);
namespace\__trap();
B2276:
namespace\f48(887221237, 3);
namespace\__trap();
B2275:
namespace\f48(1626380424, 1801);
namespace\__trap();
B2274:
$l32 = $l34;
B2273:
if ((($l31 > $l22))) { goto B2271; }
if ((($l22 != $l22))) { goto B2271; }
if ((($l31 == $l22))) { goto B2690; }
$l31 = $l22;
goto B2271;
B2690:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
goto B2271;
B2272:
$l32 = $l34;
B2271:
if ((((namespace\__loadI328U($l20 + 1512)) === 1))) { goto B2702; }
$l27 = $l32;
goto B2701;
B2702:
$t734 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t735 = namespace\__loadF64($l20 + 1496);
$l22 = (F570::run($t734, $t735, $l24, $l23, $l25, $l26));
if ((($l32 > $l22))) { goto B2710; }
if ((($l22 != $l22))) { goto B2710; }
$l27 = $l22;
if ((($l32 != $l22))) { goto B2709; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
goto B2709;
B2710:
$l27 = $l32;
B2709:
if ((($l31 > $l22))) { goto B2701; }
if ((($l22 != $l22))) { goto B2701; }
if ((($l31 == $l22))) { goto B2731; }
$l31 = $l22;
goto B2701;
B2731:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B2701:
if ((((namespace\__loadI328U($l20 + 1536)) === 1))) { goto B2739; }
$l34 = $l27;
goto B2270;
B2739:
$t745 = namespace\__loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$t746 = namespace\__loadF64($l20 + 1520);
$l22 = (F570::run($t745, $t746, $l24, $l23, $l25, $l26));
if ((($l27 < $l22))) { goto B2747; }
if ((($l22 != $l22))) { goto B2747; }
$l34 = $l22;
if ((($l27 != $l22))) { goto B2746; }
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B2746;
B2747:
$l34 = $l27;
B2746:
if ((($l31 < $l22))) { goto B2270; }
if ((($l22 != $l22))) { goto B2270; }
if ((($l31 == $l22))) { goto B2768; }
$l31 = $l22;
goto B2270;
B2768:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) | (\unpack('q', \pack('e', $l31))[1]))))[1];
B2270:
$l22 = $l29 + ($l28 + $l34);
if ((((namespace\__loadI328U($l20 + 3035)) !== 2))) { goto B2777; }
namespace\__storeF64($l6 + 832, $l22);
namespace\__storeF64($l6 + 840, $l29 + ($l28 + $l31));
namespace\__copy($__bloodpdfEngineM, $l0, ($l6 + 832) & 0xFFFFFFFF, 40);
goto B58;
B2777:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0, $l22);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + $l31));
goto B58;
B2269:
$l22 = 0.0;
goto B2265;
B2268:
namespace\f73(($l6 + 568) & 0xFFFFFFFF);
B2267:
namespace\__storeI64($l6 + 776, (namespace\__loadI64($l6 + 584)));
namespace\__storeI64($l6 + 768, (namespace\__loadI64($l6 + 576)));
namespace\__storeI64($l6 + 760, (namespace\__loadI64($l6 + 568)));
$l4 = 0;
B2266:
F1539::run(($l6 + 720) & 0xFFFFFFFF, $l2, ($l6 + 760) & 0xFFFFFFFF, $l20);
if ((((namespace\__loadI64($l6 + 776)) < 1))) { goto B2807; }
namespace\f64(($l6 + 760) & 0xFFFFFFFF);
B2807:
$l8 = (namespace\__loadI64($l6 + 800));
$l11 = (int)(($l8 < -6917529027641081856));
$l13 = ((($l8 >> 56) & 255)) & 31;
$l14 = (namespace\__loadI64($l6 + 792));
if ((($l8 < 1))) { goto B2819; }
namespace\f64(($l6 + 784) & 0xFFFFFFFF);
B2819:
$l13 = ($l11) ? $l13 : $l14;
$l8 = (namespace\__loadI64($l6 + 824));
$t765 = namespace\__loadI64($l6 + 816);
$l14 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t765;
if ((($l8 < 1))) { goto B2829; }
namespace\f64(($l6 + 808) & 0xFFFFFFFF);
B2829:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2834; }
namespace\__storeI328($l6 + 752, 0);
namespace\__storeI64($l6 + 736, 0);
B2834:
if ((($l4 === 0))) { goto B2840; }
namespace\__storeI328($l6 + 752, 0);
namespace\__storeI64($l6 + 744, 0);
B2840:
$l27 = (namespace\__loadF64($l6 + 728));
if ((($l27 > (0.0)))) { goto B2847; }
if ((((namespace\__loadF64($l6 + 720)) > (0.0)))) { goto B2847; }
$l32 = $l43;
$l11 = $l18;
goto B2846;
B2847:
$l32 = 0.0;
$l11 = 1;
$l22 = (($l18 & 1) ? ((($l43 > (0.0))) ? ($l43 + $l22) : $l22) : $l22) + $l27;
F1741::run(($l6 + 832) & 0xFFFFFFFF, ($l6 + 720) & 0xFFFFFFFF);
B2846:
if (((($l4 & $l11) === 1))) { goto B2864; }
$l43 = $l32;
goto B2265;
B2864:
$t774 = namespace\__loadI32($l20 + 1952);
$t775 = namespace\__loadI64($l46);
$t776 = namespace\__loadI3216U($l20 + 3012);
$t777 = namespace\__loadI328U($l20 + 3049);
$t778 = F1172::run($l2, $t774, $t775, $t776, $t777, 100.0);
$t779 = namespace\__loadF64($l20 + 2808);
$t780 = namespace\__loadF64($l20 + 2824);
$t781 = namespace\__loadI328U($l20 + 3102);
$t782 = namespace\__loadI328U($l20 + 3103);
$t783 = F1183::run($l2, $t778, 1244616, $t779, $t780, $t781, $t782);
$t784 = namespace\__loadF64($l20 + 2832);
$l43 = $t783 + $t784;
$l11 = 1;
B2265:
$l4 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
B1434:
$l7 = (namespace\__loadI64($l6 + 440));
$l8 = (namespace\__loadI64($l6 + 432));
$l1 = (namespace\__loadI32($l6 + 428));
$l5 = (namespace\__loadI32($l6 + 424));
B1433:
namespace\__storeI64($l6 + 552, $l8);
namespace\__storeI32($l6 + 548, $l1);
namespace\__storeI32($l6 + 544, $l5);
namespace\__storeI64($l6 + 560, $l7);
F884::run(($l6 + 64) & 0xFFFFFFFF, ($l6 + 544) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 80));
$l13 = (namespace\__loadI64($l6 + 72));
$l5 = (namespace\__loadI32($l6 + 68));
$l1 = (namespace\__loadI32($l6 + 64));
if ((($l7 < 1))) { goto B2910; }
namespace\f64(($l6 + 544) & 0xFFFFFFFF);
B2910:
namespace\__storeI64($l6 + 1112, $l8);
namespace\__storeI64($l6 + 1104, $l13);
namespace\__storeI32($l6 + 1100, $l5);
namespace\__storeI32($l6 + 1096, $l1);
$t795 = (namespace\f63(1223728, ($l6 + 1096) & 0xFFFFFFFF));
if ($t795 === 0) { goto B2925; } elseif ($t795 === 1) { goto B2924; } elseif ($t795 === 2) { goto B2923; } elseif ($t795 === 3) { goto B2922; } elseif ($t795 === 4) { goto B2926; } elseif ($t795 === 5) { goto B2926; } elseif ($t795 === 6) { goto B2926; } else { goto B2921; }
B2926:
$l5 = 0;
$l7 = namespace\__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l13), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2920; }
$t797 = ($l7 & 0xFFFFFFFF);
if ($t797 === 0) { goto B2936; } elseif ($t797 === 1) { goto B2935; } else { goto B2936; }
B2936:
$l5 = (int)(((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 1096) & 0xFFFFFFFF) : $l1, 1052175, 5)) === 0));
goto B2920;
B2935:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 1096) & 0xFFFFFFFF) : $l1, 1051758, 6)))) { goto B2920; }
$l1 = 1051765;
$l7 = 6;
if ((($l8 < 1))) { goto B2919; }
namespace\f64(($l6 + 1096) & 0xFFFFFFFF);
goto B2919;
B2925:
$l22 = 0.0;
if ((($l8 < 1))) { goto B1432; }
namespace\f64(($l6 + 1096) & 0xFFFFFFFF);
goto B1432;
B2924:
$l22 = 10.0;
if ((($l8 < 1))) { goto B1432; }
namespace\f64(($l6 + 1096) & 0xFFFFFFFF);
goto B1432;
B2923:
$l22 = 10.0;
if ((($l8 < 1))) { goto B1432; }
namespace\f64(($l6 + 1096) & 0xFFFFFFFF);
goto B1432;
B2922:
$l22 = 24.0;
if ((($l8 < 1))) { goto B1432; }
namespace\f64(($l6 + 1096) & 0xFFFFFFFF);
goto B1432;
B2921:
if ((($l8 < 1))) { goto B2978; }
namespace\f64(($l6 + 1096) & 0xFFFFFFFF);
B2978:
$t807 = F1365::run($l9, $l3, 1244472, 20);
$t808 = namespace\__loadF64($l20 + 2824);
$t809 = namespace\__loadI328U($l20 + 3102);
$t810 = namespace\__loadI328U($l20 + 3103);
$l22 = (F1183::run($l2, $l4, 1223704, $l27, $t808, $t809, $t810));
$l22 = (((float)$t807) + (1.0)) * ((($l22 > (1.0))) ? $l22 : ($l27 * (0.56)));
goto B1432;
B2920:
if ((($l8 < 1))) { goto B2992; }
namespace\f64(($l6 + 1096) & 0xFFFFFFFF);
B2992:
$l1 = ($l5) ? 1052181 : 1054629;
$l7 = ($l5) ? 5 : 6;
B2919:
F726::run(($l6 + 384) & 0xFFFFFFFF, $l9, $l3, 1239312);
if (((namespace\__loadI328U($l6 + 384)))) { goto B3002; }
$l3 = 0;
$l8 = 0;
goto B3001;
B3002:
$l8 = (namespace\__loadI64($l6 + 408));
$l7 = (namespace\__loadI64($l6 + 400));
$l3 = (namespace\__loadI32($l6 + 396));
$l1 = (namespace\__loadI32($l6 + 392));
B3001:
namespace\__storeI64($l6 + 1080, $l7);
namespace\__storeI32($l6 + 1076, $l3);
namespace\__storeI32($l6 + 1072, $l1);
namespace\__storeI64($l6 + 1088, $l8);
$t819 = namespace\__loadF64($l20 + 2824);
$t820 = namespace\__loadI328U($l20 + 3102);
$t821 = namespace\__loadI328U($l20 + 3103);
$l22 = (F1183::run($l2, $l4, ($l6 + 1072) & 0xFFFFFFFF, $l27, $t819, $t820, $t821));
if ((($l8 < 1))) { goto B3028; }
namespace\f64(($l6 + 1072) & 0xFFFFFFFF);
B3028:
$l22 = $l22 + (16.0);
B1432:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI328($l0 + 32, 0);
$l22 = $l29 + ($l28 + $l22);
namespace\__storeF64($l0 + 8, $l22);
namespace\__storeF64($l0, $l22);
goto B58;
B66:
$l3 = 0;
$t824 = namespace\__loadI64($l1 + 1424);
$l8 = (($l8 >> 32) & 4294967295);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t824 ^ \PHP_INT_MIN)))) { goto B3044; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3044:
$t828 = namespace\__loadI64($l1 + 264);
if (((($l3 ^ \PHP_INT_MIN) < ($t828 ^ \PHP_INT_MIN)))) { goto B3053; }
namespace\f48(1285996029, 18);
namespace\__trap();
B3053:
$t830 = namespace\__loadI32($l1 + 256);
F1539::run($l0, $l2, ($l6 + 3032) & 0xFFFFFFFF, ($t830 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l6 + 3048)) < 1))) { goto B58; }
B65:
namespace\f64(($l6 + 3032) & 0xFFFFFFFF);
B58:
$__bloodpdfEngineG0 = ($l6 + 3408) & 0xFFFFFFFF;
}
}
