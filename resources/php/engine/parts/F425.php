<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F425 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0.0;
$l41 = 0.0;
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
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l23 = ($__bloodpdfEngineG0 - 1088) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l23;
$l24 = ($l4 + 624) & 0xFFFFFFFF;
$l25 = ($l1 + 240) & 0xFFFFFFFF;
$l26 = ($l1 + 120) & 0xFFFFFFFF;
$l27 = ($l1 + 168) & 0xFFFFFFFF;
$l28 = ($l1 + 216) & 0xFFFFFFFF;
$l29 = ($l23 + 240) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B87; }
$l30 = 0;
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B91; }
if (((namespace\__loadI328U($l1 + 273)) & 1)) { goto B91; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B86; }
$l31 = (namespace\__loadI328U((($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF)));
if ((($l31 > 26))) { goto B91; }
if ((((((1 << ($l31 & 31)) & 0xFFFFFFFF) & 100630528) === 0))) { goto B91; }
F426::run($l3, $l2);
namespace\f98($l2, 1095625, 14);
$l30 = 1;
B91:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B85; }
$l32 = ($l6 & 0xFFFFFFFF);
$l31 = ($l4 + ((($l32 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l31) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = (\ord($__bloodpdfEngineM[$addr]));
if ($t11 === 0) { goto B135; } elseif ($t11 === 1) { goto B134; } elseif ($t11 === 2) { goto B133; } elseif ($t11 === 3) { goto B132; } elseif ($t11 === 4) { goto B131; } elseif ($t11 === 5) { goto B130; } elseif ($t11 === 6) { goto B137; } elseif ($t11 === 7) { goto B129; } elseif ($t11 === 8) { goto B137; } elseif ($t11 === 9) { goto B128; } elseif ($t11 === 10) { goto B137; } elseif ($t11 === 11) { goto B127; } elseif ($t11 === 12) { goto B126; } elseif ($t11 === 13) { goto B125; } elseif ($t11 === 14) { goto B136; } elseif ($t11 === 15) { goto B124; } elseif ($t11 === 16) { goto B123; } elseif ($t11 === 17) { goto B122; } elseif ($t11 === 18) { goto B121; } elseif ($t11 === 19) { goto B120; } elseif ($t11 === 20) { goto B119; } elseif ($t11 === 21) { goto B118; } elseif ($t11 === 22) { goto B116; } elseif ($t11 === 23) { goto B117; } elseif ($t11 === 24) { goto B115; } elseif ($t11 === 25) { goto B114; } elseif ($t11 === 26) { goto B113; } else { goto B135; }
B137:
F426::run($l3, $l2);
namespace\f98($l2, 1095569, 2);
F427::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B50;
B136:
$l33 = (namespace\__loadI64((($l31 + 16) & 0xFFFFFFFF)));
if ((($l33 === 0))) { goto B50; }
$l34 = (namespace\__loadI328U($l31 + 32));
F426::run($l3, $l2);
$l35 = (namespace\__loadI32($l31 + 8));
$l32 = ($l35 + 152) & 0xFFFFFFFF;
$l36 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l37 = 0;
if ((($l36 === 0))) { goto B164; }
$l38 = (namespace\__loadI32((($l32 + 128) & 0xFFFFFFFF)));
if ((($l22 === 0))) { goto B175; }
if ((($l38 < 14))) { goto B173; }
if ((($l38 < $l22))) { goto B174; }
goto B173;
B175:
if (((((F1421::run($l10, $l11, $l38)) & 1) === 0))) { goto B173; }
B174:
if ((((namespace\__loadI64($l32)) !== 0))) { goto B172; }
B173:
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l32 = ($l32 + 312) & 0xFFFFFFFF;
continue 1;
B172:
break;
}
$l39 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B164; }
if ((!(($l39 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B84; }
if ((((namespace\__loadI328U((($l4 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF))) !== 3))) { goto B164; }
$l39 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l32 = ($l4 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l32)) !== 19))) { goto B164; }
$l40 = (namespace\__loadF64($l32 + 32));
$l41 = (namespace\__loadF64($l32 + 24));
$l38 = ($l32 + 40) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l23 + 768) & 0xFFFFFFFF, $l38, 64);
if ((((namespace\__loadI328U($l32 + 169)) !== 1))) { goto B164; }
if (((((int)(($l41 > (0.0)))) === 0))) { goto B164; }
if (((((int)(($l40 > (0.0)))) === 0))) { goto B164; }
if (((((namespace\__loadI64($l32 + 112)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B164; }
$l42 = ($l32 + 8) & 0xFFFFFFFF;
F1422::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l42, $l9, ($l32 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l23 + 232)) !== 1))) { goto B164; }
$t41 = namespace\__loadI64($l1 + 128);
$l32 = (namespace\__loadI32($l23 + 272));
if (((($l32 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN)))) { goto B163; }
namespace\f48(503956476, 570);
namespace\__trap();
B164:
$l39 = $l6;
goto B162;
B163:
$l43 = (namespace\__loadI32($l23 + 260));
$l44 = (namespace\__loadI328U($l23 + 256));
namespace\__storeI328($l23 + 168, 0);
$t47 = namespace\__loadI32((((namespace\__loadI32($l1 + 120)) + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l32 = (F1423::run($l0, $l1, $t47, ($l23 + 168) & 0xFFFFFFFF));
namespace\f98($l2, 1094709, 2);
$l37 = 1;
if (((F1424::run(($l23 + 768) & 0xFFFFFFFF)) & 1)) { goto B254; }
F1425::run($l2, $l42, $l38, $l9, 8);
namespace\f98($l2, 1094742, 4);
B254:
F1426::run($l2, $l44, $l43);
F433::run($l2, 1221328, $l32);
namespace\f98($l2, 1095527, 8);
F1427::run($l1, $l2, $l35, $l33, $l9, $l10, $l11, $l22);
namespace\f98($l2, 1095561, 5);
F427::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
B162:
$l42 = 1;
$l6 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B270; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B83; }
$l32 = ($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$l38 = ((namespace\__loadI328U($l32)) + 4294967277) & 0xFFFFFFFF;
if (((($l38 & 255) > 2))) { goto B270; }
$l38 = (($l38 << (2 & 31)) & 0xFFFFFFFF) & 1020;
$t55 = namespace\__loadI32($l38 + 1221460);
$l6 = (namespace\__loadI64((($l32 + $t55) & 0xFFFFFFFF)));
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B270; }
$t58 = namespace\__loadI32($l38 + 1221448);
$t59 = namespace\__loadI32((($l32 + $t58) & 0xFFFFFFFF));
$l38 = (($l6 === 0)) ? 1299392 : $t59;
$l32 = ($l38 + 75) & 0xFFFFFFFF;
$l35 = (namespace\__loadI328U($l38 + 35));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B270; }
$l38 = (namespace\__loadI328U($l32));
$l32 = ($l32 + 40) & 0xFFFFFFFF;
if ((($l38 === ($l35 & 255)))) { continue 1; }
break;
}
$l42 = 0;
B270:
if (($l37)) { goto B61; }
$t65 = namespace\__loadI328U($l1 + 272);
if ((((($l42 & (($l34 | $t65) ^ 4294967295)) & ((int)(($l36 !== 0)))) !== 1))) { goto B310; }
if ((($l21 < 8))) { goto B309; }
B310:
namespace\f98($l2, 1094670, 8);
$t68 = namespace\__loadI32($l31 + 8);
F1427::run($l1, $l2, $t68, $l33, $l9, $l10, $l11, $l22);
namespace\f98($l2, 1094700, 8);
goto B61;
B309:
namespace\f98($l2, 1094679, 8);
$l31 = (namespace\__loadI32($l31 + 8));
F1427::run($l1, $l2, $l31, $l33, $l9, $l10, $l11, $l22);
namespace\f98($l2, 1094700, 8);
$l6 = 0;
namespace\f78($l23, 0, 0, 0, 624, $l33, 0, 1007912953);
namespace\__storeI64($l23 + 752, 0);
namespace\__storeI32($l23 + 748, 0);
namespace\__storeI64($l23 + 760, (namespace\__loadI64($l23 + 16)));
namespace\__storeI6432($l23 + 744, (namespace\__loadI64($l23)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B336; }
namespace\__copy($__bloodpdfEngineM, ($l23 + 432) & 0xFFFFFFFF, $l31, 312);
F1428::run(($l23 + 432) & 0xFFFFFFFF);
namespace\__storeI32($l23 + 725, 4278190080);
$l32 = (namespace\f255(($l23 + 744) & 0xFFFFFFFF, 624, 1007912953));
namespace\__storeI328($l32, 25);
namespace\__copy($__bloodpdfEngineM, ($l32 + 8) & 0xFFFFFFFF, ($l23 + 432) & 0xFFFFFFFF, 312);
$t74 = namespace\__loadI64($l23 + 752);
$l6 = (\is_int($v64 = $t74 + 1) ? $v64 : namespace\__add64($t74, 1));
namespace\__storeI64($l23 + 752, $l6);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l31 = ($l31 + 312) & 0xFFFFFFFF;
continue 1;
}
B336:
$l31 = (namespace\__loadI32($l23 + 744));
$l32 = (F1429::run($l0, $l1, (($l6 === 0)) ? 1299392 : $l31, $l6, 1, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22));
$t77 = namespace\__loadI64($l23 + 760);
F330::run($l31, $l6, $t77);
F1430::run($l2, $l32);
F427::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B61;
B135:
if ((((namespace\__loadI328U($l1 + 272)) === 0))) { goto B50; }
$l31 = (namespace\__loadI32($l31 + 8));
F426::run($l3, $l2);
F1420::run($l1, $l2, $l31);
namespace\__storeI328($l1 + 273, 1);
goto B50;
B134:
if ((((namespace\__loadI328U($l1 + 273)) === 0))) { goto B50; }
F426::run($l3, $l2);
namespace\f98($l2, 1095620, 4);
namespace\__storeI328($l1 + 273, 0);
goto B50;
B133:
$l41 = (namespace\__loadF64($l1));
$l40 = (namespace\__loadF64($l1 + 8));
$l45 = (namespace\__loadF64($l1 + 16));
$l46 = (namespace\__loadF64($l1 + 24));
$l47 = (namespace\__loadF64($l1 + 32));
$l48 = (namespace\__loadF64($l1 + 40));
$l31 = (namespace\f74($l25, 48, 1007912953));
namespace\__storeF64($l31 + 40, $l48);
namespace\__storeF64($l31 + 32, $l47);
namespace\__storeF64($l31 + 24, $l46);
namespace\__storeF64($l31 + 16, $l45);
namespace\__storeF64($l31 + 8, $l40);
namespace\__storeF64($l31, $l41);
F426::run($l3, $l2);
namespace\f98($l2, 1094709, 2);
goto B50;
B132:
$l36 = (namespace\__loadI64($l1 + 248));
if (((((int)(($l36 === 0))) === 0))) { goto B52; }
$l45 = 0.0;
$l48 = 1.0;
$l40 = 0.0;
$l41 = 0.0;
$l46 = 0.0;
$l47 = 1.0;
goto B51;
B131:
$l41 = (namespace\__loadF64($l31 + 16));
$l40 = (namespace\__loadF64($l31 + 8));
F426::run($l3, $l2);
$t94 = F897::run($l0, $l1, $l40, $l41);
F1430::run($l2, $t94);
goto B50;
B130:
$l41 = (namespace\__loadF64($l31 + 8));
F426::run($l3, $l2);
$l33 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l36 = (F1431::run($l4, $l5, $l33, $l7, 0));
if ((($l21 > 7))) { goto B436; }
if (((($l33 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B53; }
B436:
namespace\f98($l2, 1094709, 2);
$t99 = F897::run($l0, $l1, $l41, $l41);
F1430::run($l2, $t99);
goto B50;
B129:
$l32 = (namespace\__loadI328U($l31 + 16));
$l41 = (namespace\__loadF64($l31 + 8));
F426::run($l3, $l2);
$l33 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l36 = (F1431::run($l4, $l5, $l33, $l7, 1));
if ((($l21 > 7))) { goto B455; }
if (((($l33 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B54; }
B455:
namespace\f98($l2, 1094709, 2);
$t105 = F1432::run($l0, $l1, $l41, $l41, $l32);
F1430::run($l2, $t105);
goto B50;
B128:
$l38 = (namespace\__loadI328U($l31 + 8));
F426::run($l3, $l2);
if ((($l21 < 8))) { goto B57; }
goto B56;
B127:
$l45 = (namespace\__loadF64($l31 + 48));
$l46 = (namespace\__loadF64($l31 + 40));
$l47 = (namespace\__loadF64($l31 + 8));
$l48 = (namespace\__loadF64($l31 + 16));
$l41 = (namespace\__loadF64($l31 + 24));
$l40 = (namespace\__loadF64($l31 + 32));
F426::run($l3, $l2);
namespace\__storeF64($l23 + 856, $l40);
namespace\__storeF64($l23 + 848, -$l41);
namespace\__storeF64($l23 + 840, -$l48);
namespace\__storeF64($l23 + 832, $l47);
namespace\__storeF64($l23 + 864, $l46 + ($l9 * $l41));
namespace\__storeF64($l23 + 872, ($l9 * ((1.0) - $l40)) - $l45);
F1433::run(($l23 + 232) & 0xFFFFFFFF, $l1, ($l23 + 832) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l1, ($l23 + 232) & 0xFFFFFFFF, 48);
F1434::run($l2, ($l23 + 832) & 0xFFFFFFFF);
goto B50;
B126:
$l40 = (namespace\__loadF64($l31 + 32));
$l41 = (namespace\__loadF64($l31 + 24));
F426::run($l3, $l2);
if (((((int)(($l41 > (0.0)))) === 0))) { goto B502; }
if ((($l40 > (0.0)))) { goto B59; }
B502:
namespace\f98($l2, 1094916, 11);
goto B58;
B125:
$l32 = (namespace\__loadI328U($l31 + 32));
F426::run($l3, $l2);
$t119 = namespace\__loadI32($l31 + 8);
$l36 = (namespace\__loadI64($l31 + 16));
F1435::run($l2, (($l36 === 0)) ? 1299392 : $t119, $l36, $l9);
if ((($l32 === 0))) { goto B60; }
namespace\f98($l2, 1094747, 5);
goto B50;
B124:
if (($addr = $l31 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l23 + 428, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B50; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B50; }
F1436::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 428) & 0xFFFFFFFF, $l9);
goto B50;
B123:
namespace\__storeI32($l23 + 424, (namespace\__loadI32($l31 + 104)));
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if (((((int)(((namespace\__loadF64($l31 + 32)) > (0.0)))) === 0))) { goto B50; }
namespace\__storeI64($l23 + 136, 0);
namespace\__storeI64($l23 + 144, 0);
namespace\__storeI64($l23 + 152, 0);
namespace\__storeI64($l23 + 160, 0);
$l32 = ($l31 + 8) & 0xFFFFFFFF;
$t132 = namespace\__loadF64($l31 + 112);
F1437::run($l0, $l1, $l2, $l3, 0, $l32, $l32, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 136) & 0xFFFFFFFF, ($l23 + 424) & 0xFFFFFFFF, $t132, $l9);
goto B50;
B122:
namespace\__storeI32($l23 + 420, (namespace\__loadI32($l31 + 168)));
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if (((((int)(((namespace\__loadF64($l31 + 32)) > (0.0)))) === 0))) { goto B50; }
$t138 = namespace\__loadF64($l31 + 176);
F1437::run($l0, $l1, $l2, $l3, 1, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l31 + 72) & 0xFFFFFFFF, ($l31 + 136) & 0xFFFFFFFF, ($l23 + 420) & 0xFFFFFFFF, $t138, $l9);
goto B50;
B121:
$l38 = (namespace\__loadI32($l31 + 104));
namespace\__storeI32($l23 + 416, $l38);
$l45 = (namespace\__loadF64($l31 + 32));
$l40 = (namespace\__loadF64($l31 + 24));
$l47 = (namespace\__loadF64($l31 + 16));
$l46 = (namespace\__loadF64($l31 + 8));
$l32 = (namespace\__loadI328U($l31 + 120));
$l41 = (namespace\__loadF64($l31 + 112));
F426::run($l3, $l2);
if ((($l41 <= (0.0)))) { goto B50; }
$l38 = $l38 >> (24 & 31);
if ((($l38 === 0))) { goto B50; }
if ((($l32 === 0))) { goto B50; }
if ((($l32 === 1))) { goto B50; }
if ((($l40 <= (0.0)))) { goto B50; }
if ((($l45 <= (0.0)))) { goto B50; }
$l37 = ($l31 + 8) & 0xFFFFFFFF;
namespace\f98($l2, 1094709, 2);
F1438::run($l0, $l1, $l2, $l38);
F1439::run(($l23 + 232) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, $l40, $l45);
$t152 = $l32;
if ($t152 === 0) { goto B600; } elseif ($t152 === 1) { goto B600; } elseif ($t152 === 2) { goto B600; } elseif ($t152 === 3) { goto B600; } elseif ($t152 === 4) { goto B600; } elseif ($t152 === 5) { goto B599; } elseif ($t152 === 6) { goto B602; } elseif ($t152 === 7) { goto B602; } elseif ($t152 === 8) { goto B601; } elseif ($t152 === 9) { goto B601; } else { goto B600; }
B602:
F1440::run(($l23 + 1020) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F1044::run(($l23 + 1016) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l23 + 1020));
$l38 = (namespace\__loadI32($l23 + 1016));
$l32 = (int)(($l32 === 6));
namespace\__storeI32($l23 + 1012, ($l32) ? $l31 : $l38);
namespace\__storeI32($l23 + 1008, ($l32) ? $l38 : $l31);
$l48 = $l41 * (0.5);
if (((((F1424::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B616; }
$l49 = $l48 + ($l40 + $l46);
$l46 = $l46 - $l48;
$l50 = $l49 - $l46;
$l40 = $l50 * (0.5);
$l51 = $l9 - ($l47 - $l48);
$l45 = $l9 - ($l48 + ($l45 + $l47));
$l47 = $l51 - $l45;
$l48 = $l47 * (0.5);
if ((($l40 < $l48))) { goto B620; }
if ((($l48 != $l48))) { goto B620; }
if ((($l40 == $l48))) { goto B633; }
$l40 = $l48;
goto B620;
B633:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
B620:
if ((($l41 < $l40))) { goto B641; }
if ((($l40 != $l40))) { goto B641; }
if ((($l41 == $l40))) { goto B646; }
$l41 = $l40;
goto B641;
B646:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) | (\unpack('q', \pack('e', $l41))[1]))))[1];
B641:
$l40 = $l41 * (0.5);
F1441::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l46, $l51 - $l40, $l50, $l40);
$l48 = $l51 - $l41;
F1441::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l46, $l48, $l50, $l40);
F1441::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l46, $l45 + $l40, $l50, $l40);
F1441::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l46, $l45, $l50, $l40);
namespace\f98($l2, 1094709, 2);
$l50 = $l49 - $l41;
$l52 = $l41 + $l45;
F1442::run($l2, $l49, $l51, $l50, $l48, $l50, $l52, $l49, $l45, 1245056, 1244888, 1240776);
F1441::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l50, $l45, $l40, $l47);
F1441::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l49 - $l40, $l45, $l40, $l47);
namespace\f98($l2, 1095569, 2);
namespace\f98($l2, 1094709, 2);
$l41 = $l46 + $l41;
F1442::run($l2, $l46, $l51, $l41, $l48, $l41, $l52, $l46, $l45, 1245056, 1244888, 1240776);
F1441::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l46, $l45, $l40, $l47);
F1441::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l46 + $l40, $l45, $l40, $l47);
namespace\f98($l2, 1095569, 2);
goto B66;
B616:
$l41 = $l41 * (0.25);
F1443::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
F1444::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1445::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l48, ($l23 + 1012) & 0xFFFFFFFF, ($l23 + 1008) & 0xFFFFFFFF, $l9);
$l41 = -$l41;
F1443::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l41);
F1444::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1445::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l48, ($l23 + 1008) & 0xFFFFFFFF, ($l23 + 1012) & 0xFFFFFFFF, $l9);
goto B66;
B601:
F1440::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F1044::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l23 + 944));
$l38 = (namespace\__loadI32($l23 + 880));
$l32 = (int)(($l32 === 8));
namespace\__storeI32($l23 + 1056, ($l32) ? $l31 : $l38);
namespace\__storeI32($l23 + 1024, ($l32) ? $l38 : $l31);
if (((((F1424::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B694; }
$l49 = $l41 * (0.5);
$l50 = $l49 + ($l40 + $l46);
$l40 = $l46 - $l49;
$l51 = $l50 - $l40;
$l46 = $l51 * (0.5);
$l48 = $l9 - ($l47 - $l49);
$l45 = $l9 - ($l49 + ($l45 + $l47));
$l47 = ($l48 - $l45) * (0.5);
if ((($l46 < $l47))) { goto B698; }
if ((($l47 != $l47))) { goto B698; }
if ((($l46 == $l47))) { goto B711; }
$l46 = $l47;
goto B698;
B711:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l46))[1]))))[1];
B698:
if ((($l41 < $l46))) { goto B719; }
if ((($l46 != $l46))) { goto B719; }
if ((($l41 == $l46))) { goto B724; }
$l41 = $l46;
goto B719;
B724:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l41))[1]))))[1];
B719:
$l46 = $l48 - $l41;
F1441::run($l2, ($l23 + 1056) & 0xFFFFFFFF, $l40, $l46, $l51, $l41);
F1441::run($l2, ($l23 + 1024) & 0xFFFFFFFF, $l40, $l45, $l51, $l41);
$l47 = $l50 - $l41;
F1442::run($l2, $l47, $l46, $l47, $l45, $l50, $l45, $l50, $l48, 1245056, 1244888, 1240968);
F1446::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
$l46 = $l40 + $l41;
F1442::run($l2, $l40, $l48, $l40, $l45, $l46, $l41 + $l45, $l46, $l48, 1245056, 1244888, 1240968);
goto B66;
B694:
F1445::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l41, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 1024) & 0xFFFFFFFF, $l9);
goto B66;
B600:
F1447::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
$l31 = (int)(($l32 === 4));
$l35 = ((int)(($l41 > (1.5)))) & $l31;
if (($l35)) { goto B747; }
if ((($l32 === 3))) { goto B746; }
if ((((int)(($l41 <= (1.5)))) & $l31)) { goto B746; }
goto B68;
B747:
if (((((F1424::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B68; }
$l50 = 1.0;
$l49 = 1.0;
$l51 = $l41 + $l41;
$l48 = \floor(((namespace\__fdiv($l40, $l51)) + (0.5)));
if ((($l48 < (1.0)))) { goto B763; }
$l49 = 1.0;
if ((($l48 != $l48))) { goto B763; }
$l49 = $l48;
if ((($l48 != (1.0)))) { goto B763; }
$l49 = 1.0;
B763:
$l48 = \floor(((namespace\__fdiv($l45, $l51)) + (0.5)));
if ((($l48 < (1.0)))) { goto B776; }
if ((($l48 != $l48))) { goto B776; }
$l50 = $l48;
if ((($l48 != (1.0)))) { goto B776; }
$l50 = 1.0;
B776:
$l48 = \abs($l40);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l48))[1])))) { goto B788; }
if ((($l48 == (INF)))) { goto B788; }
$l48 = \abs($l45);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l48))[1])))) { goto B788; }
if ((($l48 == (INF)))) { goto B788; }
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l49))[1])))) { goto B788; }
if ((($l49 == (INF)))) { goto B788; }
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l50))[1])))) { goto B788; }
if ((($l50 > (4096.0)))) { goto B788; }
if ((($l49 > (4096.0)))) { goto B788; }
if ((($l50 == (INF)))) { goto B788; }
namespace\f98($l2, 1095490, 11);
$l33 = namespace\__add64((namespace\__sat_u64($l49)), 1);
if (((((int)(($l33 === 0))) === 0))) { goto B787; }
namespace\f45(733209589, 642);
namespace\__trap();
B788:
F1448::run($l2, 4, $l41);
F1425::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1095539, 2);
goto B66;
B787:
$l48 = $l9 - $l47;
$l51 = $l40 + $l46;
$l47 = $l9 - ($l45 + $l47);
$l39 = namespace\__sat_u64($l50);
$l36 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l36))) { goto B828; }
$l41 = $l46 + (namespace\__fdiv(($l40 * (namespace\__u64tof($l36))), $l49));
F430::run($l2, $l41, $l48, 1241064);
F430::run($l2, $l41, $l48, 1244888);
F430::run($l2, $l41, $l47, 1241064);
F430::run($l2, $l41, $l47, 1244888);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B828:
if (((($l39 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B842; }
$l36 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l36))) { goto B842; }
$l41 = $l48 - (namespace\__fdiv(($l45 * (namespace\__u64tof($l36))), $l50));
F430::run($l2, $l46, $l41, 1241064);
F430::run($l2, $l46, $l41, 1244888);
F430::run($l2, $l51, $l41, 1241064);
F430::run($l2, $l51, $l41, 1244888);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B842:
namespace\f98($l2, 1095539, 2);
goto B66;
B746:
if (((((F1424::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B68; }
$l51 = (($l41 > (0.5))) ? $l41 : (0.5);
$l53 = $l51 + $l51;
$l37 = (int)(($l41 >= (2.25)));
$l31 = (int)(($l32 === 4));
$l54 = ($l31) ? $l41 : (($l37) ? $l53 : ($l51 * (3.0)));
$l50 = $l41 * (0.5);
$l55 = $l40 + $l46;
$l48 = $l50 + $l55;
$l40 = $l46 - $l50;
$l56 = $l45 + $l47;
$l52 = $l56 - $l50;
$l45 = $l9 - ($l50 + $l56);
$l49 = $l9 - ($l47 - $l50);
$l57 = $l50 + $l47;
if ((($l31 === 0))) { goto B879; }
$l58 = $l41;
$l59 = $l41;
goto B70;
B879:
$l60 = $l48 - $l40;
$l61 = $l49 - $l45;
if ((($l37 === 0))) { goto B888; }
$l53 = 2.0;
$l51 = 2.0;
$l58 = $l41 * (3.0);
$l54 = \floor(((namespace\__fdiv(($l41 + $l60), $l58)) + (0.5)));
if ((($l54 < (2.0)))) { goto B893; }
$l51 = 2.0;
if ((($l54 != $l54))) { goto B893; }
$l51 = $l54;
if ((($l54 != (2.0)))) { goto B893; }
$l51 = 2.0;
B893:
$l54 = \floor(((namespace\__fdiv(($l41 + $l61), $l58)) + (0.5)));
if ((($l54 < (2.0)))) { goto B906; }
if ((($l54 != $l54))) { goto B906; }
$l53 = $l54;
if ((($l54 != (2.0)))) { goto B906; }
$l53 = 2.0;
B906:
$l58 = namespace\__fdiv($l61, (($l53 + $l53) + ($l53 + (-1.0))));
$l54 = $l58 + $l58;
$l59 = namespace\__fdiv($l60, (($l51 + $l51) + ($l51 + (-1.0))));
$l60 = $l59 + $l59;
goto B69;
B888:
$l58 = ($l31) ? $l41 : (($l37) ? $l41 : $l53);
$l59 = $l58;
$l62 = $l51 * (6.0);
if (((((int)(($l60 > $l62))) === 0))) { goto B925; }
$l59 = $l58;
$l63 = \floor(((namespace\__fdiv(($l53 + $l60), ($l51 * (5.0)))) + (0.5)));
if (((((int)(($l63 >= (2.0)))) === 0))) { goto B925; }
$l59 = $l51;
$l60 = namespace\__fdiv(($l60 - ($l54 * $l63)), ($l63 + (-1.0)));
if ((($l51 > $l60))) { goto B925; }
$l59 = $l51;
if ((($l60 != $l60))) { goto B925; }
if ((($l51 == $l60))) { goto B940; }
$l59 = $l60;
goto B925;
B940:
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
B925:
if (((((int)(($l61 > $l62))) === 0))) { goto B70; }
$l53 = \floor(((namespace\__fdiv(($l53 + $l61), ($l51 * (5.0)))) + (0.5)));
if (((((int)(($l53 >= (2.0)))) === 0))) { goto B70; }
$l58 = namespace\__fdiv(($l61 - ($l54 * $l53)), ($l53 + (-1.0)));
if ((($l51 > $l58))) { goto B71; }
if ((($l58 != $l58))) { goto B71; }
if ((($l51 != $l58))) { goto B70; }
$l58 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l58))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
goto B70;
B599:
if (((((int)(($l41 < (1.5)))) === 0))) { goto B67; }
F1447::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
namespace\f98($l2, 1095505, 7);
F1425::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1095539, 2);
goto B66;
B120:
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if ((((namespace\__loadF64($l31 + 32)) > (0.0)))) { goto B62; }
goto B50;
B119:
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if ((((namespace\__loadF64($l31 + 32)) > (0.0)))) { goto B63; }
goto B50;
B118:
$l41 = (namespace\__loadF64($l31 + 24));
if (((((int)(($l41 > (0.0)))) === 0))) { goto B50; }
$l40 = (namespace\__loadF64($l31 + 32));
if ((($l40 > (0.0)))) { goto B64; }
goto B50;
B117:
$l32 = (namespace\__loadI32($l31 + 40));
namespace\__storeI32($l23 + 228, $l32);
$l49 = (namespace\__loadF64($l31 + 32));
$l41 = (namespace\__loadF64($l31 + 24));
$l48 = (namespace\__loadF64($l31 + 16));
$l40 = (namespace\__loadF64($l31 + 8));
$l38 = (namespace\__loadI328U($l31 + 56));
$l46 = (namespace\__loadF64($l31 + 48));
F426::run($l3, $l2);
if ((($l46 <= (0.0)))) { goto B50; }
$l31 = $l32 >> (24 & 31);
if ((($l31 === 0))) { goto B50; }
if (((((int)(((\abs(($l41 - $l40))) <= (0.001)))) === 0))) { goto B1018; }
if ((((\abs(($l49 - $l48))) <= (0.001)))) { goto B50; }
B1018:
$l45 = $l40;
if ((($l40 < $l41))) { goto B1025; }
$l45 = $l40;
if ((($l41 != $l41))) { goto B1025; }
$l45 = $l41;
if ((($l40 != $l41))) { goto B1025; }
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
B1025:
$l47 = $l40;
if ((($l40 > $l41))) { goto B1037; }
$l47 = $l40;
if ((($l41 != $l41))) { goto B1037; }
$l47 = $l41;
if ((($l40 != $l41))) { goto B1037; }
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B1037:
namespace\f98($l2, 1094709, 2);
F1438::run($l0, $l1, $l2, $l31);
F1449::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l50 = $l9 - $l48;
$t248 = $l38;
if ($t248 === 0) { goto B1056; } elseif ($t248 === 1) { goto B1053; } elseif ($t248 === 2) { goto B1054; } elseif ($t248 === 3) { goto B1055; } elseif ($t248 === 4) { goto B1052; } else { goto B1056; }
B1056:
F716::run($l2, $l46);
namespace\f98($l2, 1094630, 3);
F1448::run($l2, 2, $l46);
F1450::run($l2, $l40, $l50, $l41, $l9 - $l49);
goto B72;
B1055:
if ((($l46 < (2.25)))) { goto B74; }
goto B73;
B1054:
if ((($l46 < (2.25)))) { goto B76; }
goto B75;
B1053:
F716::run($l2, (($l46 > (0.5))) ? $l46 : (0.5));
namespace\f98($l2, 1095502, 10);
$l45 = (($l46 > (0.75))) ? $l46 : (0.75);
$l46 = $l9 - $l49;
F1450::run($l2, $l40, $l50 + $l45, $l41, $l46 + $l45);
F1450::run($l2, $l40, $l50 - $l45, $l41, $l46 - $l45);
goto B72;
B1052:
$l41 = \abs($l45);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l41))[1])))) { goto B72; }
if ((($l41 != (INF)))) { goto B77; }
goto B72;
B116:
$l38 = (namespace\__loadI32($l31 + 40));
namespace\__storeI32($l23 + 224, $l38);
$l45 = (namespace\__loadF64($l31 + 32));
$l47 = (namespace\__loadF64($l31 + 24));
$l40 = (namespace\__loadF64($l31 + 16));
$l46 = (namespace\__loadF64($l31 + 8));
$l32 = (namespace\__loadI328U($l31 + 56));
$l41 = (namespace\__loadF64($l31 + 48));
F426::run($l3, $l2);
if ((($l41 <= (0.0)))) { goto B50; }
$l31 = $l38 >> (24 & 31);
if ((($l31 === 0))) { goto B50; }
if ((($l32 < 2))) { goto B50; }
$l48 = $l47 - $l46;
$l49 = $l45 - $l40;
$l50 = sqrt((($l48 * $l48) + ($l49 * $l49)));
if ((($l50 <= (1.0E-6)))) { goto B50; }
if (((((int)(((\abs($l48)) >= (\abs($l49))))) === 0))) { goto B1119; }
$l49 = namespace\__fdiv($l49, $l50);
$l48 = namespace\__fdiv((-$l48), $l50);
if ((($l48 > (0.0)))) { goto B1118; }
goto B1117;
B1119:
$l48 = namespace\__fdiv($l48, $l50);
$l49 = namespace\__fdiv((-$l49), $l50);
if (((((int)(($l49 > (0.0)))) === 0))) { goto B1117; }
B1118:
$l48 = -$l48;
$l49 = -$l49;
B1117:
namespace\f98($l2, 1094709, 2);
F1438::run($l0, $l1, $l2, $l31);
$t267 = $l32;
if ($t267 === 0) { goto B1141; } elseif ($t267 === 1) { goto B1141; } elseif ($t267 === 2) { goto B1141; } elseif ($t267 === 3) { goto B1139; } elseif ($t267 === 4) { goto B1141; } elseif ($t267 === 5) { goto B1140; } elseif ($t267 === 6) { goto B1138; } elseif ($t267 === 7) { goto B1138; } elseif ($t267 === 8) { goto B1144; } elseif ($t267 === 9) { goto B1143; } else { goto B1141; }
B1144:
F1440::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
goto B1142;
B1143:
F1044::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
B1142:
namespace\__storeI32($l23 + 232, (namespace\__loadI32($l23 + 944)));
F1447::run($l2, ($l23 + 232) & 0xFFFFFFFF, $l41);
namespace\f98($l2, 1095505, 7);
F1450::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B1141:
F1447::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
F1448::run($l2, $l32, $l41);
F1450::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B1140:
if (((((int)(($l41 < (1.5)))) === 0))) { goto B79; }
F1447::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
namespace\f98($l2, 1095505, 7);
F1450::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B1139:
F1447::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
$l48 = (($l41 > (0.5))) ? $l41 : (0.5);
$l49 = $l48 * (3.0);
$l31 = (int)(($l41 >= (2.25)));
if ((($l31 === 0))) { goto B81; }
if ((($l50 > $l49))) { goto B82; }
goto B81;
B1138:
F1440::run(($l23 + 232) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
F1044::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l23 + 232));
$l38 = (namespace\__loadI32($l23 + 944));
$l32 = (int)(($l32 === 6));
namespace\__storeI32($l23 + 880, ($l32) ? $l31 : $l38);
namespace\__storeI32($l23 + 1056, ($l32) ? $l38 : $l31);
F1447::run($l2, ($l23 + 880) & 0xFFFFFFFF, $l41 * (0.5));
namespace\f98($l2, 1095505, 7);
$l50 = $l41 * (0.25);
$l41 = $l50 * $l49;
$l48 = $l50 * $l48;
F1450::run($l2, $l46 + $l41, $l9 - ($l40 + $l48), $l47 + $l41, $l9 - ($l45 + $l48));
F1449::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
F1450::run($l2, $l46 - $l41, $l9 - ($l40 - $l48), $l47 - $l41, $l9 - ($l45 - $l48));
goto B78;
B115:
F426::run($l3, $l2);
F1451::run($l0, $l1, $l2, ($l31 + 8) & 0xFFFFFFFF, $l9);
goto B50;
B114:
F1452::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, $l9, $l10, $l11, $l22);
goto B50;
B113:
$l40 = (namespace\__loadF64($l31 + 32));
if (((((int)(($l40 > (0.0)))) === 0))) { goto B50; }
$l41 = (namespace\__loadF64($l31 + 40));
if ((($l41 > (0.0)))) { goto B65; }
goto B50;
B87:
$__bloodpdfEngineG0 = ($l23 + 1088) & 0xFFFFFFFF;
return;
B86:
namespace\f48(503956476, 16);
namespace\__trap();
B85:
namespace\f48(503956476, 33);
namespace\__trap();
B84:
namespace\f48(503956476, 530);
namespace\__trap();
B83:
namespace\f48(503956476, 649);
namespace\__trap();
B82:
$l51 = 2.0;
$l48 = \floor(((namespace\__fdiv(($l50 + $l48), $l49)) + (0.5)));
if ((($l48 < (2.0)))) { goto B1234; }
if ((($l48 != $l48))) { goto B1234; }
$l51 = $l48;
if ((($l48 != (2.0)))) { goto B1234; }
$l51 = 2.0;
B1234:
$l49 = namespace\__fdiv($l50, (($l51 + $l51) + ($l51 + (-1.0))));
$l51 = $l49 + $l49;
goto B80;
B81:
$l52 = $l48 + $l48;
$l51 = ($l31) ? $l52 : $l49;
$l49 = ($l31) ? $l41 : $l52;
if (((((int)(($l50 > ($l48 * (6.0))))) === 0))) { goto B80; }
$l52 = \floor(((namespace\__fdiv(($l50 + $l52), ($l48 * (5.0)))) + (0.5)));
if (((((int)(($l52 >= (2.0)))) === 0))) { goto B80; }
$l49 = namespace\__fdiv(($l50 - ($l51 * $l52)), ($l52 + (-1.0)));
if ((($l48 > $l49))) { goto B1257; }
if ((($l49 != $l49))) { goto B1257; }
if ((($l48 != $l49))) { goto B80; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l48))[1]))))[1];
goto B80;
B1257:
$l49 = $l48;
B80:
if (((((int)(($l41 < (2.25)))) === 0))) { goto B1270; }
if (((((int)(((\abs(($l46 - $l47))) < (0.001)))) === 0))) { goto B1273; }
F1446::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$l47 = $l40;
if ((($l40 < $l45))) { goto B1278; }
$l47 = $l40;
if ((($l45 != $l45))) { goto B1278; }
$l47 = $l45;
if ((($l40 != $l45))) { goto B1278; }
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
B1278:
$l47 = $l9 - $l47;
if ((($l40 > $l45))) { goto B1290; }
if ((($l45 != $l45))) { goto B1290; }
if ((($l40 == $l45))) { goto B1295; }
$l40 = $l45;
goto B1290;
B1295:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B1290:
F1453::run($l2, $l46 + ($l41 * (-0.5)), $l47, $l9 - $l40, $l41, $l51, $l49);
goto B78;
B1273:
if (((((int)(((\abs(($l40 - $l45))) < (0.001)))) === 0))) { goto B1270; }
F1446::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$l45 = $l46;
if ((($l46 < $l47))) { goto B1310; }
$l45 = $l46;
if ((($l47 != $l47))) { goto B1310; }
$l45 = $l47;
if ((($l46 != $l47))) { goto B1310; }
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l46))[1]))))[1];
B1310:
if ((($l46 > $l47))) { goto B1321; }
if ((($l47 != $l47))) { goto B1321; }
if ((($l46 == $l47))) { goto B1326; }
$l46 = $l47;
goto B1321;
B1326:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
B1321:
F1454::run($l2, $l45, $l46, ($l9 - $l40) + ($l41 * (-0.5)), $l41, $l51, $l49);
goto B78;
B1270:
F1455::run($l2, $l51, $l49);
F1450::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B79:
$l51 = 1.0;
$l50 = \floor((namespace\__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l50 < (1.0)))) { goto B1342; }
if ((($l50 != $l50))) { goto B1342; }
$l51 = $l50;
if ((($l50 != (1.0)))) { goto B1342; }
$l51 = 1.0;
B1342:
$l50 = $l51 * (0.75);
F1447::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l50);
namespace\f98($l2, 1095505, 7);
$l50 = ($l41 - $l50) * (0.5);
$l41 = $l49 * $l50;
$l48 = $l48 * $l50;
F1450::run($l2, $l46 + $l41, $l9 - ($l40 + $l48), $l47 + $l41, $l9 - ($l45 + $l48));
F1450::run($l2, $l46 - $l41, $l9 - ($l40 - $l48), $l47 - $l41, $l9 - ($l45 - $l48));
B78:
namespace\f98($l2, 1095569, 2);
goto B50;
B77:
$l41 = \abs($l47);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l41))[1])))) { goto B72; }
if ((($l41 == (INF)))) { goto B72; }
if ((namespace\__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l46))[1]) & 9223372036854775807)))) { goto B72; }
if (((((int)(($l47 > $l45))) === 0))) { goto B72; }
if ((((\abs($l46)) == (INF)))) { goto B72; }
$l40 = 1.0;
$l41 = \floor((($l46 * (1.3333333333333333)) + (0.5)));
if ((($l41 < (1.0)))) { goto B1377; }
if ((($l41 != $l41))) { goto B1377; }
$l40 = $l41;
if ((($l41 != (1.0)))) { goto B1377; }
$l40 = 1.0;
B1377:
$l41 = $l40 * (0.75);
$l40 = $l46 * (1.61);
$l48 = ((($l40 > (1.4))) ? $l40 : (1.4)) * (1.3333);
$l40 = ($l41 + $l48) * (2.5);
F1456::run($l2, $l45, $l50 + ($l40 * (-0.5)), $l47 - $l45, $l40, 1228616);
F716::run($l2, $l41);
namespace\f98($l2, 1095471, 18);
$l41 = $l46 * (3.666667);
$l46 = (($l41 > (3.6))) ? $l41 : (3.6);
$l36 = namespace\__sat_s64((\floor((namespace\__fdiv($l45, $l46)))));
$l41 = $l46 * ((float)$l36);
F430::run($l2, $l41, $l50, 1245056);
$l49 = $l46 * (0.667);
$l51 = $l46 * (0.333);
$l45 = $l47 + $l46;
$l47 = -$l48;
$l32 = ($l36 & 0xFFFFFFFF);
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l41 < $l45))) === 0))) { goto B1406; }
if ((($l31 > 4095))) { goto B1406; }
$l40 = $l50 + (($l32 & 1) ? $l47 : $l48);
F430::run($l2, $l51 + $l41, $l40, 1244936);
F430::run($l2, $l49 + $l41, $l40, 1244936);
$l41 = $l46 + $l41;
F430::run($l2, $l41, $l50, 1244984);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l32 = $l32 ^ 1;
continue 1;
}
B1406:
namespace\f98($l2, 1095539, 2);
goto B72;
B76:
if (((((int)(((\abs(($l48 - $l49))) < (0.001)))) === 0))) { goto B75; }
$l41 = 1.0;
$l40 = \floor((($l46 * (1.3333333333333333)) + (0.5)));
if ((($l40 < (1.0)))) { goto B1429; }
$l41 = $l40;
if ((($l40 != (1.0)))) { goto B1429; }
$l41 = 1.0;
B1429:
F1446::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l49 = 0.1;
$l41 = $l41 * (0.75);
$l40 = $l41 + $l41;
if ((($l40 < (0.1)))) { goto B1440; }
$l49 = $l40;
if ((($l40 != (0.1)))) { goto B1440; }
$l49 = 0.1;
B1440:
$l48 = $l41 * (0.5);
$l50 = $l50 - $l48;
$l36 = \unpack('q', \pack('e', $l41))[1];
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((($l48 + $l45) <= $l47))) === 0))) { goto B72; }
if ((($l31 > 4095))) { goto B72; }
$l46 = $l41;
$l40 = $l47 - $l45;
if ((($l41 < $l40))) { goto B1461; }
$l46 = $l41;
if ((($l40 != $l40))) { goto B1461; }
if ((($l41 == $l40))) { goto B1468; }
$l46 = $l40;
goto B1461;
B1468:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) | $l36)))[1];
B1461:
F1456::run($l2, $l45, $l50, $l46, $l41, 1241232);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l45 = $l49 + $l45;
continue 1;
}
B75:
F716::run($l2, $l46);
namespace\f98($l2, 1094630, 3);
F1448::run($l2, 4, $l46);
F1450::run($l2, $l40, $l50, $l41, $l9 - $l49);
goto B72;
B74:
if (((((int)(((\abs(($l48 - $l49))) < (0.001)))) === 0))) { goto B73; }
$l41 = 1.0;
$l40 = \floor((($l46 * (1.3333333333333333)) + (0.5)));
if ((($l40 < (1.0)))) { goto B1491; }
$l41 = $l40;
if ((($l40 != (1.0)))) { goto B1491; }
$l41 = 1.0;
B1491:
$l41 = $l41 * (0.75);
$l46 = $l41 * (3.0);
$l40 = $l41 + $l41;
$l48 = $l47 - $l45;
if (((((int)(($l48 > ($l41 * (6.0))))) === 0))) { goto B1503; }
$l49 = \floor(((namespace\__fdiv(($l48 + $l40), ($l41 * (5.0)))) + (0.5)));
if (((((int)(($l49 >= (2.0)))) === 0))) { goto B1503; }
$l40 = $l41;
$l48 = namespace\__fdiv(($l48 - ($l46 * $l49)), ($l49 + (-1.0)));
if ((($l41 > $l48))) { goto B1503; }
$l40 = $l41;
if ((($l48 != $l48))) { goto B1503; }
if ((($l41 == $l48))) { goto B1517; }
$l40 = $l48;
goto B1503;
B1517:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
B1503:
F1446::run($l2, ($l23 + 228) & 0xFFFFFFFF);
F1454::run($l2, $l45, $l47, $l50 + ($l41 * (-0.5)), $l41, $l46, $l40);
goto B72;
B73:
F716::run($l2, $l46);
namespace\f98($l2, 1094630, 3);
F1448::run($l2, 3, $l46);
F1450::run($l2, $l40, $l50, $l41, $l9 - $l49);
B72:
namespace\f98($l2, 1095569, 2);
goto B50;
B71:
$l58 = $l51;
B70:
$l60 = $l54;
B69:
$l51 = $l55 - $l50;
$l52 = $l9 - $l52;
$l53 = $l50 + $l46;
$l50 = $l9 - $l57;
if ((($l41 < (2.25)))) { goto B1545; }
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = $l31 & 255;
if ((($l32 > 3))) { goto B66; }
F1457::run($l2, $l31, $l40, $l48, $l49, $l45, $l53, $l51, $l50, $l52);
if ((($l32 > 1))) { goto B1556; }
F1455::run($l2, $l60, $l59);
$l41 = $l9 - (($l31 & 255) ? $l56 : $l47);
F1450::run($l2, $l40, $l41, $l48, $l41);
goto B1555;
B1556:
F1455::run($l2, $l54, $l58);
$l41 = ((($l31 & 255) === 2)) ? $l46 : $l55;
F1450::run($l2, $l41, $l49, $l41, $l45);
B1555:
$l31 = ($l31 + 1) & 0xFFFFFFFF;
namespace\f98($l2, 1095569, 2);
continue 1;
}
B1545:
F1446::run($l2, ($l23 + 416) & 0xFFFFFFFF);
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l31 & 255) > 3))) { goto B66; }
if ((($l38 === 255))) { goto B1579; }
F1457::run($l2, $l31, $l40, $l48, $l49, $l45, $l53, $l51, $l50, $l52);
B1579:
$l37 = $l31 & 255;
if ((($l37 > 1))) { goto B1585; }
$l46 = ($l37) ? $l45 : $l50;
if ((($l32 !== 4))) { goto B1590; }
F1458::run($l2, 1, 1, $l40, $l48, $l46, $l41, $l41, $l41);
goto B1584;
B1590:
F1454::run($l2, $l40, $l48, $l46, $l41, $l60, $l59);
goto B1584;
B1585:
$l46 = (($l37 === 2)) ? $l40 : $l51;
if ((($l32 === 4))) { goto B1600; }
F1453::run($l2, $l46, $l49, $l45, $l41, $l54, $l58);
goto B1584;
B1600:
F1458::run($l2, 0, 1, $l50, $l45, $l46, $l41, $l41, $l41);
B1584:
$l31 = ($l31 + 1) & 0xFFFFFFFF;
if ((($l38 === 255))) { continue 1; }
namespace\f98($l2, 1095569, 2);
continue 1;
}
B68:
if (((F1424::run(($l23 + 232) & 0xFFFFFFFF)) & 1)) { goto B1615; }
if ((((int)(($l32 !== 3))) & ($l35 ^ 1))) { goto B1615; }
$l64 = (namespace\__loadF32($l23 + 276));
$l31 = (int)(($l64 < (0.0)));
$l49 = $l64;
$l64 = (namespace\__loadF32($l23 + 264));
$l38 = (int)(($l64 < (0.0)));
$l50 = $l64;
$l53 = 0.0;
$l54 = 0.0;
$l46 = (namespace\__loadF64($l23 + 232));
$l47 = (namespace\__loadF64($l23 + 240));
$l48 = ($l40 - $l46) - $l47;
if (((((int)(($l48 >= (0.0)))) === 0))) { goto B1631; }
$l54 = $l48;
if ((($l48 != (0.0)))) { goto B1631; }
$l54 = 0.0;
B1631:
$l64 = (namespace\__loadF32($l23 + 272));
$l35 = (int)(($l64 < (0.0)));
$l51 = $l64;
$l64 = (namespace\__loadF32($l23 + 268));
$l42 = (int)(($l64 < (0.0)));
$l52 = $l64;
$l48 = (namespace\__loadF64($l23 + 256));
$l49 = ($l31) ? $l48 : $l49;
$l50 = ($l38) ? $l46 : $l50;
$t353 = namespace\__loadF64($l23 + 248);
$t354 = $l40 - $l48;
$l40 = $t353;
$l58 = $t354 - $l40;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B1656; }
$l53 = $l58;
if ((($l58 != (0.0)))) { goto B1656; }
$l53 = 0.0;
B1656:
$l51 = ($l35) ? $l40 : $l51;
$l52 = ($l42) ? $l47 : $l52;
$l58 = $l54 + $l53;
$l53 = 0.0;
$l54 = 0.0;
$l59 = ($l45 - $l50) - $l49;
if (((((int)(($l59 >= (0.0)))) === 0))) { goto B1673; }
$l54 = $l59;
if ((($l59 != (0.0)))) { goto B1673; }
$l54 = 0.0;
B1673:
$l54 = $l58 + $l54;
$l45 = ($l45 - $l52) - $l51;
if (((((int)(($l45 >= (0.0)))) === 0))) { goto B1683; }
$l53 = $l45;
if ((($l45 != (0.0)))) { goto B1683; }
$l53 = 0.0;
B1683:
$l45 = ($l50 * $l50) + ($l46 * $l46);
$t361 = ($l54 + $l53) + ((sqrt(($l45 + $l45))) * (0.7853981633974483));
$l45 = ($l52 * $l52) + ($l47 * $l47);
$l40 = ($l51 * $l51) + ($l40 * $l40);
$t362 = ($t361 + ((sqrt(($l45 + $l45))) * (0.7853981633974483))) + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l49 * $l49) + ($l48 * $l48);
$l40 = $t362 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
if ((($l32 !== 3))) { goto B1702; }
if (((((int)(($l41 >= (2.25)))) === 0))) { goto B1701; }
$l45 = 4.0;
$l41 = \floor(((namespace\__fdiv($l40, ($l41 * (3.0)))) + (0.5)));
if ((($l41 < (4.0)))) { goto B1708; }
if ((($l41 != $l41))) { goto B1708; }
$l45 = $l41;
if ((($l41 != (4.0)))) { goto B1708; }
$l45 = 4.0;
B1708:
$l41 = namespace\__fdiv($l40, ($l45 * (3.0)));
$l45 = $l41 + $l41;
goto B1700;
B1702:
$l45 = 4.0;
$l41 = \floor(((namespace\__fdiv($l40, ($l41 + $l41))) + (0.5)));
if ((($l41 < (4.0)))) { goto B1724; }
if ((($l41 != $l41))) { goto B1724; }
$l45 = $l41;
if ((($l41 != (4.0)))) { goto B1724; }
$l45 = 4.0;
B1724:
namespace\f98($l2, 1094340, 7);
F716::run($l2, namespace\__fdiv($l40, $l45));
namespace\f98($l2, 1095506, 6);
goto B1699;
B1701:
$l46 = 4.0;
$l45 = \floor((namespace\__fdiv($l40, ($l41 * (5.0)))));
if ((($l45 < (4.0)))) { goto B1741; }
if ((($l45 != $l45))) { goto B1741; }
$l46 = $l45;
if ((($l45 != (4.0)))) { goto B1741; }
$l46 = 4.0;
B1741:
$l45 = $l41 * (3.0);
$l40 = namespace\__fdiv(($l40 - ($l45 * $l46)), $l46);
if ((($l41 > $l40))) { goto B1700; }
if ((($l40 != $l40))) { goto B1700; }
if ((($l41 == $l40))) { goto B1758; }
$l41 = $l40;
goto B1700;
B1758:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
B1700:
F1455::run($l2, $l45, $l41);
B1699:
F1425::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1095539, 2);
goto B66;
B1615:
F1448::run($l2, $l32, $l41);
F1425::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1095539, 2);
goto B66;
B67:
$l45 = 1.0;
$l40 = \floor((namespace\__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l40 < (1.0)))) { goto B1778; }
if ((($l40 != $l40))) { goto B1778; }
$l45 = $l40;
if ((($l40 != (1.0)))) { goto B1778; }
$l45 = 1.0;
B1778:
$l40 = $l45 * (0.75);
$l41 = ($l41 - $l40) * (0.5);
F1443::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
$l45 = -$l41;
F1443::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l45);
F1447::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l40);
namespace\f98($l2, 1095505, 7);
F1444::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1425::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1095539, 2);
if (((((int)(((namespace\__loadF64($l23 + 1040)) > (0.0)))) === 0))) { goto B66; }
if (((((int)(((namespace\__loadF64($l23 + 1048)) > (0.0)))) === 0))) { goto B66; }
F1444::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l45);
F1425::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1095539, 2);
B66:
namespace\f98($l2, 1095569, 2);
goto B50;
B65:
$l45 = (namespace\__loadF64($l31 + 24));
$l46 = (namespace\__loadF64($l31 + 16));
$l38 = (namespace\__loadI32($l31 + 8));
if ((((namespace\__loadI32($l1 + 268)) === 0))) { goto B1818; }
$t389 = namespace\__loadI64($l1 + 224);
$l36 = (\is_int($v64 = $t389 + 1) ? $v64 : namespace\__add64($t389, 1));
$l31 = (namespace\__loadI32($l1 + 216));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
if ((($l36 === 0))) { goto B1826; }
$l32 = (namespace\__loadI32($l31));
$l31 = ($l31 + 4) & 0xFFFFFFFF;
if ((($l32 !== $l38))) { continue 1; }
goto B1818;
}
B1826:
namespace\__storeI32((namespace\f74($l28, 4, 1007912953)), $l38);
B1818:
F426::run($l3, $l2);
namespace\f98($l2, 1094709, 2);
F1459::run($l2, $l40);
namespace\f98($l2, 1094595, 5);
F1459::run($l2, $l41);
namespace\f99($l2, 32);
F1459::run($l2, $l46);
namespace\f99($l2, 32);
F1459::run($l2, ($l9 - $l45) - $l41);
namespace\f98($l2, 1055603, 7);
F713::run($l2, $l38);
namespace\f98($l2, 1095542, 6);
goto B50;
B64:
$l32 = ($l31 + 40) & 0xFFFFFFFF;
$l38 = ($l31 + 8) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l31 + 112));
if ((($l36 !== 1))) { goto B1859; }
$t397 = namespace\__loadI32($l31 + 104);
F1436::run($l0, $l1, $l2, $l3, $l38, $l32, ($t397 + 32) & 0xFFFFFFFF, $l9);
goto B50;
B1859:
if ((($l36 === 0))) { goto B50; }
$l49 = (namespace\__loadF64($l31 + 16));
$l48 = (namespace\__loadF64($l31 + 8));
$t401 = namespace\__loadI32($l31 + 104);
$t402 = namespace\__loadI328U($l31 + 154);
F1460::run(($l23 + 944) & 0xFFFFFFFF, $t401, $l36, $t402, 1.0);
$l36 = (namespace\__loadI64($l23 + 952));
if ((((1 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1879; }
if (((((int)(((namespace\__loadI64($l23 + 960)) === 0))) === 0))) { goto B1878; }
goto B50;
B1879:
$l45 = (namespace\__loadF64($l31 + 144));
$l45 = ((namespace\__loadI328U($l31 + 153))) ? ($l40 * $l45) : $l45;
$l46 = (namespace\__loadF64($l31 + 136));
$l51 = ((namespace\__loadI328U($l31 + 152))) ? ($l41 * $l46) : $l46;
$l46 = \abs($l51);
$l47 = $l41 - $l51;
$l50 = \abs($l47);
if ((($l46 > $l50))) { goto B1893; }
if ((($l47 != $l47))) { goto B1893; }
if ((($l46 == $l50))) { goto B1905; }
$l46 = $l50;
goto B1893;
B1905:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
B1893:
$l47 = \abs($l45);
$l50 = $l40 - $l45;
$l52 = \abs($l50);
if ((($l47 > $l52))) { goto B1913; }
if ((($l50 != $l50))) { goto B1913; }
if ((($l47 == $l52))) { goto B1921; }
$l47 = $l52;
goto B1913;
B1921:
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l52))[1]) & (\unpack('q', \pack('e', $l47))[1]))))[1];
B1913:
$l46 = (F910::run($l46, $l47)) + (2.0);
if (((((int)(($l46 <= (0.1)))) === 0))) { goto B1877; }
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B50; }
B1878:
namespace\f85((namespace\__loadI6432U($l23 + 944)));
goto B50;
B1877:
$l37 = (namespace\__loadI32($l23 + 944));
$l47 = (namespace\__loadF64($l31 + 128));
$l50 = $l51 + $l48;
$l45 = $l9 - ($l49 + $l45);
$l31 = (F1461::run($l0, $l37, $l36, $l47, $l50, $l45, $l46, 0));
F896::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l36);
if ((((namespace\__loadI328U($l23 + 1024)) !== 1))) { goto B1952; }
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B1956; }
namespace\f85($l37);
B1956:
$l37 = (namespace\__loadI32($l1 + 128));
namespace\__storeI32((namespace\f74($l26, 4, 3804613169)), $l31);
$l36 = 0;
goto B1951;
B1952:
if ((((namespace\__loadI328U($l23 + 1025)) !== 1))) { goto B1969; }
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B1973; }
namespace\f85($l37);
B1973:
$l37 = (namespace\__loadI32($l1 + 128));
namespace\__storeI32((namespace\f74($l26, 4, 3804613169)), $l31);
$t437 = namespace\__loadI328U($l23 + 1026);
$l36 = ((F897::run($l0, $l1, namespace\__fdiv(((float)$t437), (255.0)), 1.0)) << (32 & 63)) | 1;
goto B1951;
B1969:
namespace\__zero24($l23 + 880);
$l49 = ($l9 - $l49) - $l40;
$l41 = $l41 + $l48;
$l40 = $l40 + $l49;
F1129::run(($l23 + 880) & 0xFFFFFFFF, $l48, $l49, $l41, $l40);
F429::run(($l23 + 880) & 0xFFFFFFFF, 1221376, $l31);
namespace\f98(($l23 + 880) & 0xFFFFFFFF, 1068615, 6);
F1035::run(($l23 + 1056) & 0xFFFFFFFF, 1221400);
$l31 = (namespace\__loadI32($l23 + 880));
$l33 = (namespace\__loadI64($l23 + 888));
$l42 = (namespace\__loadI32($l23 + 1056));
$l39 = (namespace\__loadI64($l23 + 1064));
$l35 = (F428::run($l0, (($l33 === 0)) ? 1299392 : $l31, $l33, (($l39 === 0)) ? 1299392 : $l42, $l39, 0));
if ((((namespace\__loadI64($l23 + 1072)) === 0))) { goto B2008; }
namespace\f85($l42);
B2008:
if ((((namespace\__loadI64($l23 + 896)) === 0))) { goto B2014; }
namespace\f85($l31);
B2014:
$l31 = (namespace\__loadI32($l1 + 176));
namespace\__storeI32((namespace\f74($l27, 4, 3804613169)), $l35);
$l35 = 1;
$l42 = (F1461::run($l0, $l37, $l36, $l47, $l50, $l45, $l46, 1));
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B2027; }
namespace\f85($l37);
B2027:
$l37 = 0;
namespace\__storeI328($l23 + 232, 0);
$l36 = ((F900::run($l0, $l1, $l42, $l48, $l49, $l41, $l40, ($l23 + 232) & 0xFFFFFFFF)) << (32 & 63)) | 1;
goto B1950;
B1951:
$l31 = 0;
$l35 = 0;
B1950:
namespace\__storeI328($l23 + 24, 0);
F1462::run($l0, $l1, $l2, $l3, $l38, $l32, $l9, $l37, ($l36 & 0xFFFFFFFF), (((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF), ($l23 + 24) & 0xFFFFFFFF, $l35, $l31, 8);
goto B50;
B63:
$l38 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64((($l31 + 168) & 0xFFFFFFFF)));
if ((($l36 !== 1))) { goto B2048; }
$t456 = namespace\__loadI32($l31 + 160);
F1436::run($l0, $l1, $l2, $l3, $l32, $l38, ($t456 + 32) & 0xFFFFFFFF, $l9);
goto B50;
B2048:
F908::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, ($l31 + 104) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI328U($l23 + 232)) !== 1))) { goto B2058; }
namespace\__copy($__bloodpdfEngineM, ($l23 + 328) & 0xFFFFFFFF, $l29, 88);
$t459 = namespace\__loadI32($l23 + 408);
$t460 = namespace\__loadI328U($l23 + 400);
$t461 = namespace\__loadI32($l23 + 404);
F1462::run($l0, $l1, $l2, $l3, $l32, $l38, $l9, $t459, $t460, $t461, ($l23 + 328) & 0xFFFFFFFF, 0, 0, 8);
goto B50;
B2058:
if ((($l36 === 0))) { goto B50; }
$t463 = namespace\__loadI32($l31 + 160);
F1436::run($l0, $l1, $l2, $l3, $l32, $l38, ((($t463 + (namespace\__mul32((($l36 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF, $l9);
goto B50;
B62:
$l38 = ($l31 + 104) & 0xFFFFFFFF;
$l37 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l31 + 112)) !== 1))) { goto B2078; }
$t466 = namespace\__loadI32($l38);
F1436::run($l0, $l1, $l2, $l3, $l32, $l37, ($t466 + 32) & 0xFFFFFFFF, $l9);
goto B50;
B2078:
F1422::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, $l38);
if ((((namespace\__loadI328U($l23 + 232)) !== 1))) { goto B50; }
namespace\__storeI328($l23 + 80, 0);
$t469 = namespace\__loadI32($l23 + 272);
$t470 = namespace\__loadI328U($l23 + 256);
$t471 = namespace\__loadI32($l23 + 260);
F1462::run($l0, $l1, $l2, $l3, $l32, $l37, $l9, $t469, $t470, $t471, ($l23 + 80) & 0xFFFFFFFF, 0, 0, 4);
goto B50;
B61:
$l6 = $l39;
goto B50;
B60:
namespace\f98($l2, 1094742, 4);
goto B50;
B59:
$l32 = ($l31 + 40) & 0xFFFFFFFF;
F1439::run(($l23 + 232) & 0xFFFFFFFF, $l32, $l41, $l40);
$l40 = (namespace\__loadF64($l23 + 232));
$l41 = (namespace\__loadF64($l23 + 240));
if ((($l40 > $l41))) { goto B2105; }
if ((($l41 != $l41))) { goto B2105; }
if ((($l40 == $l41))) { goto B2114; }
$l40 = $l41;
goto B2105;
B2114:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B2105:
$l41 = (namespace\__loadF64($l23 + 248));
$l45 = (namespace\__loadF64($l23 + 256));
if ((($l41 > $l45))) { goto B2122; }
if ((($l45 != $l45))) { goto B2122; }
if ((($l41 == $l45))) { goto B2131; }
$l41 = $l45;
goto B2122;
B2131:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
B2122:
$l31 = ($l31 + 8) & 0xFFFFFFFF;
if ((($l40 > $l41))) { goto B2140; }
if ((($l41 != $l41))) { goto B2140; }
if ((($l40 == $l41))) { goto B2145; }
$l40 = $l41;
goto B2140;
B2145:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B2140:
F1425::run($l2, $l31, $l32, $l9, (($l40 <= (2.5))) ? 2 : 4);
B58:
namespace\f98($l2, 1094742, 4);
goto B50;
B57:
$l65 = (namespace\__loadI64((($l31 + 24) & 0xFFFFFFFF)));
if ((($l65 === 0))) { goto B56; }
$l37 = (namespace\__loadI32($l31 + 16));
$l31 = (F1429::run($l0, $l1, $l37, $l65, $l38, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22));
namespace\f98($l2, 1094709, 2);
F1430::run($l2, $l31);
$l32 = (($l32 * 624) & 0xFFFFFFFF);
$l31 = ($l24 + $l32) & 0xFFFFFFFF;
$l38 = 1;
$l39 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l36 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2178; }
$l66 = $l7;
goto B2177;
B2178:
if ((($l5 === $l36))) { goto B2173; }
$t492 = ((namespace\__loadI328U($l31)) + 4294967287) & 0xFFFFFFFF;
if ($t492 === 0) { goto B2187; } elseif ($t492 === 1) { goto B2186; } else { goto B2176; }
B2187:
$l38 = ($l38 + 1) & 0xFFFFFFFF;
if (($l38)) { goto B2176; }
namespace\f45(503956476, 291);
namespace\__trap();
B2186:
$l38 = ($l38 + 4294967295) & 0xFFFFFFFF;
if (($l38)) { goto B2176; }
$l66 = $l36;
B2177:
$l36 = ((($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l7 : $l36;
$l33 = ((($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l39;
$l37 = (F1463::run($l37, $l65));
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l36))) { goto B55; }
if ((($l5 === $l36))) { goto B2213; }
$l31 = ($l4 + $l32) & 0xFFFFFFFF;
$l38 = (namespace\__loadI328U((($l31 + 624) & 0xFFFFFFFF)));
$t499 = ($l38 + 4294967282) & 0xFFFFFFFF;
if ($t499 === 0) { goto B2219; } elseif ($t499 === 1) { goto B2212; } elseif ($t499 === 2) { goto B2219; } else { goto B2220; }
B2220:
$t500 = ($l38 + 4294967272) & 0xFFFFFFFF;
if ($t500 === 0) { goto B2218; } elseif ($t500 === 1) { goto B2212; } elseif ($t500 === 2) { goto B2219; } else { goto B2217; }
B2219:
if (((($l37 & 1) === 0))) { goto B2212; }
goto B2216;
B2218:
if ((((namespace\__loadI328U((($l31 + 952) & 0xFFFFFFFF))) === 0))) { goto B2234; }
$t504 = namespace\__loadI32((($l31 + 960) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 968) & 0xFFFFFFFF)));
if (((F1464::run((($l65 === 0)) ? 1299392 : $t504, $l65)) & 1)) { goto B2216; }
B2234:
if ((((namespace\__loadI328U((($l31 + 1032) & 0xFFFFFFFF))) === 0))) { goto B2245; }
$t510 = namespace\__loadI32((($l31 + 1040) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 1048) & 0xFFFFFFFF)));
if (((F1464::run((($l65 === 0)) ? 1299392 : $t510, $l65)) & 1)) { goto B2216; }
B2245:
if ((((namespace\__loadI328U((($l31 + 632) & 0xFFFFFFFF))) === 0))) { goto B2256; }
$t516 = namespace\__loadI32((($l31 + 696) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 704) & 0xFFFFFFFF)));
if (((F1464::run((($l65 === 0)) ? 1299392 : $t516, $l65)) & 1)) { goto B2216; }
B2256:
if ((((namespace\__loadI328U((($l31 + 792) & 0xFFFFFFFF))) === 0))) { goto B2212; }
$t522 = namespace\__loadI32((($l31 + 856) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 864) & 0xFFFFFFFF)));
if (((F1464::run((($l65 === 0)) ? 1299392 : $t522, $l65)) & 1)) { goto B2216; }
goto B2212;
B2217:
if ((($l38 !== 9))) { goto B2212; }
B2216:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B55; }
F1465::run($l0, $l1, $l2, $l4, $l5, $l39, $l66, 1.0, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = (\is_int($v64 = $l66 + -1) ? $v64 : namespace\__add64($l66, -1));
goto B55;
B2213:
namespace\f48(1984834427, 5);
namespace\__trap();
B2212:
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
$l32 = ($l32 + 624) & 0xFFFFFFFF;
continue 1;
}
B2176:
$l31 = ($l31 + 624) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B2173:
namespace\f48(503956476, 286);
namespace\__trap();
B56:
namespace\f98($l2, 1094709, 2);
B55:
F427::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B50;
B54:
F1465::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, $l32, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l36;
goto B50;
B53:
F1465::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l36;
goto B50;
B52:
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
namespace\__storeI64($l1 + 248, $l36);
$l31 = ((namespace\__loadI32($l1 + 240)) + (namespace\__mul32((($l36 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l41 = (namespace\__loadF64($l31 + 40));
$l40 = (namespace\__loadF64($l31 + 32));
$l45 = (namespace\__loadF64($l31 + 16));
$l46 = (namespace\__loadF64($l31 + 8));
$l47 = (namespace\__loadF64($l31 + 24));
$l48 = (namespace\__loadF64($l31));
B51:
namespace\__storeF64($l1 + 32, $l40);
namespace\__storeF64($l1 + 8, $l46);
namespace\__storeF64($l1 + 24, $l47);
namespace\__storeF64($l1, $l48);
namespace\__storeF64($l1 + 40, $l41);
namespace\__storeF64($l1 + 16, $l45);
F426::run($l3, $l2);
namespace\f98($l2, 1095569, 2);
F427::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
B50:
if ((($l30 === 0))) { goto B2345; }
namespace\f98($l2, 1095620, 4);
B2345:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l6 !== 0))) { continue 1; }
break;
}
namespace\f45(503956476, 1212);
namespace\__trap();
}
}
