<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1117 {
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
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B88; }
$l30 = 0;
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B92; }
if (((namespace\__loadI328U($l1 + 273)) & 1)) { goto B92; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B87; }
$l31 = (namespace\__loadI328U((($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF)));
if ((($l31 > 26))) { goto B92; }
if ((((((1 << ($l31 & 31)) & 0xFFFFFFFF) & 100630528) === 0))) { goto B92; }
F1119::run($l3, $l2);
namespace\f98($l2, 1094917, 14);
$l30 = 1;
B92:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B86; }
$l32 = ($l6 & 0xFFFFFFFF);
$l31 = ($l4 + ((($l32 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l31) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = (\ord($__bloodpdfEngineM[$addr]));
if ($t11 === 0) { goto B136; } elseif ($t11 === 1) { goto B135; } elseif ($t11 === 2) { goto B134; } elseif ($t11 === 3) { goto B133; } elseif ($t11 === 4) { goto B132; } elseif ($t11 === 5) { goto B131; } elseif ($t11 === 6) { goto B138; } elseif ($t11 === 7) { goto B130; } elseif ($t11 === 8) { goto B138; } elseif ($t11 === 9) { goto B129; } elseif ($t11 === 10) { goto B138; } elseif ($t11 === 11) { goto B128; } elseif ($t11 === 12) { goto B127; } elseif ($t11 === 13) { goto B126; } elseif ($t11 === 14) { goto B137; } elseif ($t11 === 15) { goto B125; } elseif ($t11 === 16) { goto B124; } elseif ($t11 === 17) { goto B123; } elseif ($t11 === 18) { goto B122; } elseif ($t11 === 19) { goto B121; } elseif ($t11 === 20) { goto B120; } elseif ($t11 === 21) { goto B119; } elseif ($t11 === 22) { goto B117; } elseif ($t11 === 23) { goto B118; } elseif ($t11 === 24) { goto B116; } elseif ($t11 === 25) { goto B115; } elseif ($t11 === 26) { goto B114; } else { goto B136; }
B138:
F1119::run($l3, $l2);
namespace\f98($l2, 1094861, 2);
F721::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B50;
B137:
$l33 = (namespace\__loadI64((($l31 + 16) & 0xFFFFFFFF)));
if ((($l33 === 0))) { goto B50; }
$l34 = (namespace\__loadI328U($l31 + 32));
F1119::run($l3, $l2);
$l35 = (namespace\__loadI32($l31 + 8));
$l32 = ($l35 + 152) & 0xFFFFFFFF;
$l36 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l37 = 0;
if ((($l36 === 0))) { goto B165; }
$l38 = (namespace\__loadI32((($l32 + 128) & 0xFFFFFFFF)));
if ((($l22 === 0))) { goto B176; }
if ((($l38 < 14))) { goto B174; }
if ((($l38 < $l22))) { goto B175; }
goto B174;
B176:
if (((((F1416::run($l10, $l11, $l38)) & 1) === 0))) { goto B174; }
B175:
if ((((namespace\__loadI64($l32)) !== 0))) { goto B173; }
B174:
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l32 = ($l32 + 312) & 0xFFFFFFFF;
continue 1;
B173:
break;
}
$l39 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B165; }
if ((!(($l39 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B85; }
if ((((namespace\__loadI328U((($l4 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF))) !== 3))) { goto B165; }
$l39 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l32 = ($l4 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l32)) !== 19))) { goto B165; }
$l40 = (namespace\__loadF64($l32 + 32));
$l41 = (namespace\__loadF64($l32 + 24));
$l38 = ($l32 + 40) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l23 + 768) & 0xFFFFFFFF, $l38, 64);
if ((((namespace\__loadI328U($l32 + 169)) !== 1))) { goto B165; }
if (((((int)(($l41 > (0.0)))) === 0))) { goto B165; }
if (((((int)(($l40 > (0.0)))) === 0))) { goto B165; }
if (((((namespace\__loadI64($l32 + 112)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B165; }
$l42 = ($l32 + 8) & 0xFFFFFFFF;
F1417::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l42, $l9, ($l32 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l23 + 232)) !== 1))) { goto B165; }
$t41 = namespace\__loadI64($l1 + 128);
$l32 = (namespace\__loadI32($l23 + 272));
if (((($l32 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN)))) { goto B164; }
namespace\f48(503956476, 570);
namespace\__trap();
B165:
$l39 = $l6;
goto B163;
B164:
$l43 = (namespace\__loadI32($l23 + 260));
$l44 = (namespace\__loadI328U($l23 + 256));
namespace\__storeI328($l23 + 168, 0);
$t47 = namespace\__loadI32((((namespace\__loadI32($l1 + 120)) + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l32 = (F1418::run($l0, $l1, $t47, ($l23 + 168) & 0xFFFFFFFF));
namespace\f98($l2, 1094001, 2);
$l37 = 1;
if (((F1419::run(($l23 + 768) & 0xFFFFFFFF)) & 1)) { goto B255; }
F1420::run($l2, $l42, $l38, $l9, 8);
namespace\f98($l2, 1094034, 4);
B255:
F1421::run($l2, $l44, $l43);
F1422::run($l2, 1220912, $l32);
namespace\f98($l2, 1094819, 8);
F1423::run($l1, $l2, $l35, $l33, $l9, $l10, $l11, $l22);
namespace\f98($l2, 1094853, 5);
F721::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
B163:
$l42 = 1;
$l6 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B271; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B84; }
$l32 = ($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$l38 = ((namespace\__loadI328U($l32)) + 4294967277) & 0xFFFFFFFF;
if (((($l38 & 255) > 2))) { goto B271; }
$l38 = (($l38 << (2 & 31)) & 0xFFFFFFFF) & 1020;
$t55 = namespace\__loadI32($l38 + 1221044);
$l6 = (namespace\__loadI64((($l32 + $t55) & 0xFFFFFFFF)));
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B271; }
$t58 = namespace\__loadI32($l38 + 1221032);
$t59 = namespace\__loadI32((($l32 + $t58) & 0xFFFFFFFF));
$l38 = (($l6 === 0)) ? 1298688 : $t59;
$l32 = ($l38 + 75) & 0xFFFFFFFF;
$l35 = (namespace\__loadI328U($l38 + 35));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B271; }
$l38 = (namespace\__loadI328U($l32));
$l32 = ($l32 + 40) & 0xFFFFFFFF;
if ((($l38 === ($l35 & 255)))) { continue 1; }
break;
}
$l42 = 0;
B271:
if (($l37)) { goto B61; }
$t65 = namespace\__loadI328U($l1 + 272);
if ((((($l42 & (($l34 | $t65) ^ 4294967295)) & ((int)(($l36 !== 0)))) !== 1))) { goto B311; }
if ((($l21 < 8))) { goto B310; }
B311:
namespace\f98($l2, 1093962, 8);
$t68 = namespace\__loadI32($l31 + 8);
F1423::run($l1, $l2, $t68, $l33, $l9, $l10, $l11, $l22);
namespace\f98($l2, 1093992, 8);
goto B61;
B310:
namespace\f98($l2, 1093971, 8);
$l31 = (namespace\__loadI32($l31 + 8));
F1423::run($l1, $l2, $l31, $l33, $l9, $l10, $l11, $l22);
namespace\f98($l2, 1093992, 8);
$l6 = 0;
namespace\f78($l23, 0, 0, 0, 624, $l33, 0, 1007912953);
namespace\__storeI64($l23 + 752, 0);
namespace\__storeI32($l23 + 748, 0);
namespace\__storeI64($l23 + 760, (namespace\__loadI64($l23 + 16)));
namespace\__storeI6432($l23 + 744, (namespace\__loadI64($l23)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === 0))) { goto B337; }
namespace\__copy($__bloodpdfEngineM, ($l23 + 432) & 0xFFFFFFFF, $l31, 312);
F1424::run(($l23 + 432) & 0xFFFFFFFF);
namespace\__storeI32($l23 + 725, 4278190080);
$l32 = (F280::run(($l23 + 744) & 0xFFFFFFFF, 624, 1007912953));
namespace\__storeI328($l32, 25);
namespace\__copy($__bloodpdfEngineM, ($l32 + 8) & 0xFFFFFFFF, ($l23 + 432) & 0xFFFFFFFF, 312);
$t74 = namespace\__loadI64($l23 + 752);
$l6 = (\is_int($v64 = $t74 + 1) ? $v64 : namespace\__add64($t74, 1));
namespace\__storeI64($l23 + 752, $l6);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l31 = ($l31 + 312) & 0xFFFFFFFF;
continue 1;
}
B337:
$l31 = (namespace\__loadI32($l23 + 744));
$l32 = (F1425::run($l0, $l1, (($l6 === 0)) ? 1298688 : $l31, $l6, 1, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22));
$t77 = namespace\__loadI64($l23 + 760);
F349::run($l31, $l6, $t77);
F1426::run($l2, $l32);
F721::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B61;
B136:
if ((((namespace\__loadI328U($l1 + 272)) === 0))) { goto B50; }
$l31 = (namespace\__loadI32($l31 + 8));
F1119::run($l3, $l2);
F1415::run($l1, $l2, $l31);
namespace\__storeI328($l1 + 273, 1);
goto B50;
B135:
if ((((namespace\__loadI328U($l1 + 273)) === 0))) { goto B50; }
F1119::run($l3, $l2);
namespace\f98($l2, 1094912, 4);
namespace\__storeI328($l1 + 273, 0);
goto B50;
B134:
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
F1119::run($l3, $l2);
namespace\f98($l2, 1094001, 2);
goto B50;
B133:
$l36 = (namespace\__loadI64($l1 + 248));
if (((((int)(($l36 === 0))) === 0))) { goto B52; }
$l45 = 0.0;
$l48 = 1.0;
$l40 = 0.0;
$l41 = 0.0;
$l46 = 0.0;
$l47 = 1.0;
goto B51;
B132:
$l41 = (namespace\__loadF64($l31 + 16));
$l40 = (namespace\__loadF64($l31 + 8));
F1119::run($l3, $l2);
$t94 = F896::run($l0, $l1, $l40, $l41);
F1426::run($l2, $t94);
goto B50;
B131:
$l41 = (namespace\__loadF64($l31 + 8));
F1119::run($l3, $l2);
$l33 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l36 = (F1427::run($l4, $l5, $l33, $l7, 0));
if ((($l21 > 7))) { goto B437; }
if (((($l33 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B53; }
B437:
namespace\f98($l2, 1094001, 2);
$t99 = F896::run($l0, $l1, $l41, $l41);
F1426::run($l2, $t99);
goto B50;
B130:
$l32 = (namespace\__loadI328U($l31 + 16));
$l41 = (namespace\__loadF64($l31 + 8));
F1119::run($l3, $l2);
$l33 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l36 = (F1427::run($l4, $l5, $l33, $l7, 1));
if ((($l21 > 7))) { goto B456; }
if (((($l33 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B54; }
B456:
namespace\f98($l2, 1094001, 2);
$t105 = F1428::run($l0, $l1, $l41, $l41, $l32);
F1426::run($l2, $t105);
goto B50;
B129:
$l38 = (namespace\__loadI328U($l31 + 8));
F1119::run($l3, $l2);
if ((($l21 < 8))) { goto B57; }
goto B56;
B128:
$l45 = (namespace\__loadF64($l31 + 48));
$l46 = (namespace\__loadF64($l31 + 40));
$l47 = (namespace\__loadF64($l31 + 8));
$l48 = (namespace\__loadF64($l31 + 16));
$l41 = (namespace\__loadF64($l31 + 24));
$l40 = (namespace\__loadF64($l31 + 32));
F1119::run($l3, $l2);
namespace\__storeF64($l23 + 856, $l40);
namespace\__storeF64($l23 + 848, -$l41);
namespace\__storeF64($l23 + 840, -$l48);
namespace\__storeF64($l23 + 832, $l47);
namespace\__storeF64($l23 + 864, $l46 + ($l9 * $l41));
namespace\__storeF64($l23 + 872, ($l9 * ((1.0) - $l40)) - $l45);
F1429::run(($l23 + 232) & 0xFFFFFFFF, $l1, ($l23 + 832) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l1, ($l23 + 232) & 0xFFFFFFFF, 48);
F1430::run($l2, ($l23 + 832) & 0xFFFFFFFF);
goto B50;
B127:
$l40 = (namespace\__loadF64($l31 + 32));
$l41 = (namespace\__loadF64($l31 + 24));
F1119::run($l3, $l2);
if (((((int)(($l41 > (0.0)))) === 0))) { goto B503; }
if ((($l40 > (0.0)))) { goto B59; }
B503:
namespace\f98($l2, 1094208, 11);
goto B58;
B126:
$l32 = (namespace\__loadI328U($l31 + 32));
F1119::run($l3, $l2);
$t119 = namespace\__loadI32($l31 + 8);
$l36 = (namespace\__loadI64($l31 + 16));
F1431::run($l2, (($l36 === 0)) ? 1298688 : $t119, $l36, $l9);
if ((($l32 === 0))) { goto B60; }
namespace\f98($l2, 1094039, 5);
goto B50;
B125:
if (($addr = $l31 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l23 + 428, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B50; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B50; }
F1432::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 428) & 0xFFFFFFFF, $l9);
goto B50;
B124:
namespace\__storeI32($l23 + 424, (namespace\__loadI32($l31 + 104)));
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if (((((int)(((namespace\__loadF64($l31 + 32)) > (0.0)))) === 0))) { goto B50; }
namespace\__storeI64($l23 + 136, 0);
namespace\__storeI64($l23 + 144, 0);
namespace\__storeI64($l23 + 152, 0);
namespace\__storeI64($l23 + 160, 0);
$l32 = ($l31 + 8) & 0xFFFFFFFF;
$t132 = namespace\__loadF64($l31 + 112);
F1433::run($l0, $l1, $l2, $l3, 0, $l32, $l32, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 136) & 0xFFFFFFFF, ($l23 + 424) & 0xFFFFFFFF, $t132, $l9);
goto B50;
B123:
namespace\__storeI32($l23 + 420, (namespace\__loadI32($l31 + 168)));
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if (((((int)(((namespace\__loadF64($l31 + 32)) > (0.0)))) === 0))) { goto B50; }
$t138 = namespace\__loadF64($l31 + 176);
F1433::run($l0, $l1, $l2, $l3, 1, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l31 + 72) & 0xFFFFFFFF, ($l31 + 136) & 0xFFFFFFFF, ($l23 + 420) & 0xFFFFFFFF, $t138, $l9);
goto B50;
B122:
$l38 = (namespace\__loadI32($l31 + 104));
namespace\__storeI32($l23 + 416, $l38);
$l47 = (namespace\__loadF64($l31 + 32));
$l45 = (namespace\__loadF64($l31 + 24));
$l48 = (namespace\__loadF64($l31 + 16));
$l40 = (namespace\__loadF64($l31 + 8));
$l32 = (namespace\__loadI328U($l31 + 120));
$l41 = (namespace\__loadF64($l31 + 112));
F1119::run($l3, $l2);
if ((($l41 <= (0.0)))) { goto B50; }
$l38 = $l38 >> (24 & 31);
if ((($l38 === 0))) { goto B50; }
if ((($l32 === 0))) { goto B50; }
if ((($l32 === 1))) { goto B50; }
if ((($l45 <= (0.0)))) { goto B50; }
if ((($l47 <= (0.0)))) { goto B50; }
$l37 = ($l31 + 8) & 0xFFFFFFFF;
namespace\f98($l2, 1094001, 2);
F1434::run($l0, $l1, $l2, $l38);
F1435::run(($l23 + 232) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, $l45, $l47);
$t152 = $l32;
if ($t152 === 0) { goto B601; } elseif ($t152 === 1) { goto B601; } elseif ($t152 === 2) { goto B601; } elseif ($t152 === 3) { goto B601; } elseif ($t152 === 4) { goto B601; } elseif ($t152 === 5) { goto B600; } elseif ($t152 === 6) { goto B603; } elseif ($t152 === 7) { goto B603; } elseif ($t152 === 8) { goto B602; } elseif ($t152 === 9) { goto B602; } else { goto B601; }
B603:
F1436::run(($l23 + 1020) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F1038::run(($l23 + 1016) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l23 + 1020));
$l38 = (namespace\__loadI32($l23 + 1016));
$l32 = (int)(($l32 === 6));
namespace\__storeI32($l23 + 1012, ($l32) ? $l31 : $l38);
namespace\__storeI32($l23 + 1008, ($l32) ? $l38 : $l31);
$l46 = $l41 * (0.5);
if (((((F1419::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B617; }
$l49 = $l46 + ($l45 + $l40);
$l45 = $l40 - $l46;
$l50 = $l49 - $l45;
$l40 = $l50 * (0.5);
$l51 = $l9 - ($l48 - $l46);
$l46 = $l9 - ($l46 + ($l47 + $l48));
$l47 = $l51 - $l46;
$l48 = $l47 * (0.5);
if ((($l40 < $l48))) { goto B621; }
if ((($l48 != $l48))) { goto B621; }
if ((($l40 == $l48))) { goto B634; }
$l40 = $l48;
goto B621;
B634:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
B621:
if ((($l41 < $l40))) { goto B642; }
if ((($l40 != $l40))) { goto B642; }
if ((($l41 == $l40))) { goto B647; }
$l41 = $l40;
goto B642;
B647:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) | (\unpack('q', \pack('e', $l41))[1]))))[1];
B642:
$l40 = $l41 * (0.5);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l45, $l51 - $l40, $l50, $l40);
$l48 = $l51 - $l41;
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l45, $l48, $l50, $l40);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l45, $l46 + $l40, $l50, $l40);
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l45, $l46, $l50, $l40);
namespace\f98($l2, 1094001, 2);
$l50 = $l49 - $l41;
$l52 = $l41 + $l46;
F1438::run($l2, $l49, $l51, $l50, $l48, $l50, $l52, $l49, $l46, 1244352, 1244184, 1240072);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l50, $l46, $l40, $l47);
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l49 - $l40, $l46, $l40, $l47);
namespace\f98($l2, 1094861, 2);
namespace\f98($l2, 1094001, 2);
$l41 = $l45 + $l41;
F1438::run($l2, $l45, $l51, $l41, $l48, $l41, $l52, $l45, $l46, 1244352, 1244184, 1240072);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l45, $l46, $l40, $l47);
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l45 + $l40, $l46, $l40, $l47);
namespace\f98($l2, 1094861, 2);
goto B66;
B617:
$l41 = $l41 * (0.25);
F1439::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
F1440::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1441::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l46, ($l23 + 1012) & 0xFFFFFFFF, ($l23 + 1008) & 0xFFFFFFFF, $l9);
$l41 = -$l41;
F1439::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l41);
F1440::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1441::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l46, ($l23 + 1008) & 0xFFFFFFFF, ($l23 + 1012) & 0xFFFFFFFF, $l9);
goto B66;
B602:
F1436::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F1038::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l23 + 944));
$l38 = (namespace\__loadI32($l23 + 880));
$l32 = (int)(($l32 === 8));
namespace\__storeI32($l23 + 1056, ($l32) ? $l31 : $l38);
namespace\__storeI32($l23 + 1024, ($l32) ? $l38 : $l31);
if (((((F1419::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B695; }
$l50 = $l41 * (0.5);
$l51 = $l50 + ($l45 + $l40);
$l40 = $l40 - $l50;
$l52 = $l51 - $l40;
$l46 = $l52 * (0.5);
$l49 = $l9 - ($l48 - $l50);
$l45 = $l9 - ($l50 + ($l47 + $l48));
$l47 = ($l49 - $l45) * (0.5);
if ((($l46 < $l47))) { goto B699; }
if ((($l47 != $l47))) { goto B699; }
if ((($l46 == $l47))) { goto B712; }
$l46 = $l47;
goto B699;
B712:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l46))[1]))))[1];
B699:
if ((($l41 < $l46))) { goto B720; }
if ((($l46 != $l46))) { goto B720; }
if ((($l41 == $l46))) { goto B725; }
$l41 = $l46;
goto B720;
B725:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l41))[1]))))[1];
B720:
$l46 = $l49 - $l41;
F1437::run($l2, ($l23 + 1056) & 0xFFFFFFFF, $l40, $l46, $l52, $l41);
F1437::run($l2, ($l23 + 1024) & 0xFFFFFFFF, $l40, $l45, $l52, $l41);
$l47 = $l51 - $l41;
F1438::run($l2, $l47, $l46, $l47, $l45, $l51, $l45, $l51, $l49, 1244352, 1244184, 1240264);
F1442::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
$l46 = $l40 + $l41;
F1438::run($l2, $l40, $l49, $l40, $l45, $l46, $l41 + $l45, $l46, $l49, 1244352, 1244184, 1240264);
goto B66;
B695:
F1441::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l41, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 1024) & 0xFFFFFFFF, $l9);
goto B66;
B601:
F1443::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
$l31 = (int)(($l32 === 4));
$l35 = ((int)(($l41 > (1.5)))) & $l31;
if (($l35)) { goto B748; }
if ((($l32 === 3))) { goto B747; }
if ((((int)(($l41 <= (1.5)))) & $l31)) { goto B747; }
goto B68;
B748:
if (((((F1419::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B68; }
$l51 = 1.0;
$l49 = 1.0;
$l46 = $l41 + $l41;
$l41 = \floor(((namespace\__fdiv($l45, $l46)) + (0.5)));
if ((($l41 < (1.0)))) { goto B764; }
$l49 = 1.0;
if ((($l41 != $l41))) { goto B764; }
$l49 = $l41;
if ((($l41 != (1.0)))) { goto B764; }
$l49 = 1.0;
B764:
$l41 = \floor(((namespace\__fdiv($l47, $l46)) + (0.5)));
if ((($l41 < (1.0)))) { goto B777; }
if ((($l41 != $l41))) { goto B777; }
$l51 = $l41;
if ((($l41 != (1.0)))) { goto B777; }
$l51 = 1.0;
B777:
namespace\f98($l2, 1094782, 11);
$l36 = 0;
$l33 = namespace\__add64((namespace\__sat_u64($l49)), 1);
if ((($l33 === 0))) { goto B83; }
$l46 = $l9 - $l48;
$l50 = $l45 + $l40;
$l48 = $l9 - ($l47 + $l48);
$l39 = namespace\__sat_u64($l51);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l36))) { goto B797; }
$l41 = $l40 + (namespace\__fdiv(($l45 * (namespace\__u64tof($l36))), $l49));
F1444::run($l2, $l41, $l46, 1240360);
F1444::run($l2, $l41, $l46, 1244184);
F1444::run($l2, $l41, $l48, 1240360);
F1444::run($l2, $l41, $l48, 1244184);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B797:
if (((($l39 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B811; }
$l36 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l36))) { goto B811; }
$l41 = $l46 - (namespace\__fdiv(($l47 * (namespace\__u64tof($l36))), $l51));
F1444::run($l2, $l40, $l41, 1240360);
F1444::run($l2, $l40, $l41, 1244184);
F1444::run($l2, $l50, $l41, 1240360);
F1444::run($l2, $l50, $l41, 1244184);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B811:
namespace\f98($l2, 1094831, 2);
goto B66;
B747:
if (((((F1419::run(($l23 + 232) & 0xFFFFFFFF)) & 1) === 0))) { goto B68; }
$l51 = (($l41 > (0.5))) ? $l41 : (0.5);
$l53 = $l51 + $l51;
$l37 = (int)(($l41 >= (2.25)));
$l31 = (int)(($l32 === 4));
$l54 = ($l31) ? $l41 : (($l37) ? $l53 : ($l51 * (3.0)));
$l50 = $l41 * (0.5);
$l55 = $l45 + $l40;
$l49 = $l50 + $l55;
$l45 = $l40 - $l50;
$l56 = $l47 + $l48;
$l52 = $l56 - $l50;
$l46 = $l9 - ($l50 + $l56);
$l47 = $l9 - ($l48 - $l50);
$l57 = $l50 + $l48;
if ((($l31 === 0))) { goto B848; }
$l58 = $l41;
$l59 = $l41;
goto B70;
B848:
$l60 = $l49 - $l45;
$l61 = $l47 - $l46;
if ((($l37 === 0))) { goto B857; }
$l53 = 2.0;
$l51 = 2.0;
$l58 = $l41 * (3.0);
$l54 = \floor(((namespace\__fdiv(($l41 + $l60), $l58)) + (0.5)));
if ((($l54 < (2.0)))) { goto B862; }
$l51 = 2.0;
if ((($l54 != $l54))) { goto B862; }
$l51 = $l54;
if ((($l54 != (2.0)))) { goto B862; }
$l51 = 2.0;
B862:
$l54 = \floor(((namespace\__fdiv(($l41 + $l61), $l58)) + (0.5)));
if ((($l54 < (2.0)))) { goto B875; }
if ((($l54 != $l54))) { goto B875; }
$l53 = $l54;
if ((($l54 != (2.0)))) { goto B875; }
$l53 = 2.0;
B875:
$l58 = namespace\__fdiv($l61, (($l53 + $l53) + ($l53 + (-1.0))));
$l54 = $l58 + $l58;
$l59 = namespace\__fdiv($l60, (($l51 + $l51) + ($l51 + (-1.0))));
$l60 = $l59 + $l59;
goto B69;
B857:
$l58 = ($l31) ? $l41 : (($l37) ? $l41 : $l53);
$l59 = $l58;
$l62 = $l51 * (6.0);
if (((((int)(($l60 > $l62))) === 0))) { goto B894; }
$l59 = $l58;
$l63 = \floor(((namespace\__fdiv(($l53 + $l60), ($l51 * (5.0)))) + (0.5)));
if (((((int)(($l63 >= (2.0)))) === 0))) { goto B894; }
$l59 = $l51;
$l60 = namespace\__fdiv(($l60 - ($l54 * $l63)), ($l63 + (-1.0)));
if ((($l51 > $l60))) { goto B894; }
$l59 = $l51;
if ((($l60 != $l60))) { goto B894; }
if ((($l51 == $l60))) { goto B909; }
$l59 = $l60;
goto B894;
B909:
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
B894:
if (((((int)(($l61 > $l62))) === 0))) { goto B70; }
$l53 = \floor(((namespace\__fdiv(($l53 + $l61), ($l51 * (5.0)))) + (0.5)));
if (((((int)(($l53 >= (2.0)))) === 0))) { goto B70; }
$l58 = namespace\__fdiv(($l61 - ($l54 * $l53)), ($l53 + (-1.0)));
if ((($l51 > $l58))) { goto B71; }
if ((($l58 != $l58))) { goto B71; }
if ((($l51 != $l58))) { goto B70; }
$l58 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l58))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
goto B70;
B600:
if (((((int)(($l41 < (1.5)))) === 0))) { goto B67; }
F1443::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
namespace\f98($l2, 1094797, 7);
F1420::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1094831, 2);
goto B66;
B121:
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if ((((namespace\__loadF64($l31 + 32)) > (0.0)))) { goto B62; }
goto B50;
B120:
if (((((int)(((namespace\__loadF64($l31 + 24)) > (0.0)))) === 0))) { goto B50; }
if ((((namespace\__loadF64($l31 + 32)) > (0.0)))) { goto B63; }
goto B50;
B119:
$l41 = (namespace\__loadF64($l31 + 24));
if (((((int)(($l41 > (0.0)))) === 0))) { goto B50; }
$l40 = (namespace\__loadF64($l31 + 32));
if ((($l40 > (0.0)))) { goto B64; }
goto B50;
B118:
$l32 = (namespace\__loadI32($l31 + 40));
namespace\__storeI32($l23 + 228, $l32);
$l50 = (namespace\__loadF64($l31 + 32));
$l41 = (namespace\__loadF64($l31 + 24));
$l48 = (namespace\__loadF64($l31 + 16));
$l45 = (namespace\__loadF64($l31 + 8));
$l38 = (namespace\__loadI328U($l31 + 56));
$l47 = (namespace\__loadF64($l31 + 48));
F1119::run($l3, $l2);
if ((($l47 <= (0.0)))) { goto B50; }
$l31 = $l32 >> (24 & 31);
if ((($l31 === 0))) { goto B50; }
if (((((int)(((\abs(($l41 - $l45))) <= (0.001)))) === 0))) { goto B987; }
if ((((\abs(($l50 - $l48))) <= (0.001)))) { goto B50; }
B987:
$l46 = $l45;
if ((($l45 < $l41))) { goto B994; }
$l46 = $l45;
if ((($l41 != $l41))) { goto B994; }
$l46 = $l41;
if ((($l45 != $l41))) { goto B994; }
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) | (\unpack('q', \pack('e', $l45))[1]))))[1];
B994:
$l49 = $l45;
if ((($l45 > $l41))) { goto B1006; }
$l49 = $l45;
if ((($l41 != $l41))) { goto B1006; }
$l49 = $l41;
if ((($l45 != $l41))) { goto B1006; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l45))[1]))))[1];
B1006:
namespace\f98($l2, 1094001, 2);
F1434::run($l0, $l1, $l2, $l31);
F1445::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l40 = $l9 - $l48;
$t238 = $l38;
if ($t238 === 0) { goto B1025; } elseif ($t238 === 1) { goto B1022; } elseif ($t238 === 2) { goto B1023; } elseif ($t238 === 3) { goto B1024; } elseif ($t238 === 4) { goto B1021; } else { goto B1025; }
B1025:
F729::run($l2, $l47);
namespace\f98($l2, 1093922, 3);
F1446::run($l2, 2, $l47);
F1447::run($l2, $l45, $l40, $l41, $l9 - $l50);
goto B72;
B1024:
if ((($l47 < (2.25)))) { goto B74; }
goto B73;
B1023:
if ((($l47 < (2.25)))) { goto B76; }
goto B75;
B1022:
F729::run($l2, (($l47 > (0.5))) ? $l47 : (0.5));
namespace\f98($l2, 1094794, 10);
$l46 = (($l47 > (0.75))) ? $l47 : (0.75);
$l47 = $l9 - $l50;
F1447::run($l2, $l45, $l40 + $l46, $l41, $l47 + $l46);
F1447::run($l2, $l45, $l40 - $l46, $l41, $l47 - $l46);
goto B72;
B1021:
$l45 = 1.0;
$l41 = \floor((($l47 * (1.3333333333333333)) + (0.5)));
if ((($l41 < (1.0)))) { goto B1052; }
if ((($l41 != $l41))) { goto B1052; }
$l45 = $l41;
if ((($l41 != (1.0)))) { goto B1052; }
$l45 = 1.0;
B1052:
$l41 = $l45 * (0.75);
$l45 = $l47 * (1.61);
$l48 = ((($l45 > (1.4))) ? $l45 : (1.4)) * (1.3333);
$l45 = ($l41 + $l48) * (2.5);
F1448::run($l2, $l46, $l40 + ($l45 * (-0.5)), $l49 - $l46, $l45, 1228464);
F729::run($l2, $l41);
namespace\f98($l2, 1094763, 18);
$l41 = $l47 * (3.666667);
$l47 = (($l41 > (3.6))) ? $l41 : (3.6);
$l36 = namespace\__sat_s64((\floor((namespace\__fdiv($l46, $l47)))));
$l41 = $l47 * ((float)$l36);
F1444::run($l2, $l41, $l40, 1244352);
$l51 = $l47 * (0.667);
$l50 = $l47 * (0.333);
$l46 = $l49 + $l47;
$l49 = -$l48;
$l31 = ($l36 & 0xFFFFFFFF);
goto B77;
B117:
$l38 = (namespace\__loadI32($l31 + 40));
namespace\__storeI32($l23 + 224, $l38);
$l45 = (namespace\__loadF64($l31 + 32));
$l47 = (namespace\__loadF64($l31 + 24));
$l40 = (namespace\__loadF64($l31 + 16));
$l46 = (namespace\__loadF64($l31 + 8));
$l32 = (namespace\__loadI328U($l31 + 56));
$l41 = (namespace\__loadF64($l31 + 48));
F1119::run($l3, $l2);
if ((($l41 <= (0.0)))) { goto B50; }
$l31 = $l38 >> (24 & 31);
if ((($l31 === 0))) { goto B50; }
if ((($l32 < 2))) { goto B50; }
$l48 = $l47 - $l46;
$l49 = $l45 - $l40;
$l50 = sqrt((($l48 * $l48) + ($l49 * $l49)));
if ((($l50 <= (1.0E-6)))) { goto B50; }
if (((((int)(((\abs($l48)) >= (\abs($l49))))) === 0))) { goto B1112; }
$l49 = namespace\__fdiv($l49, $l50);
$l48 = namespace\__fdiv((-$l48), $l50);
if ((($l48 > (0.0)))) { goto B1111; }
goto B1110;
B1112:
$l48 = namespace\__fdiv($l48, $l50);
$l49 = namespace\__fdiv((-$l49), $l50);
if (((((int)(($l49 > (0.0)))) === 0))) { goto B1110; }
B1111:
$l48 = -$l48;
$l49 = -$l49;
B1110:
namespace\f98($l2, 1094001, 2);
F1434::run($l0, $l1, $l2, $l31);
$t258 = $l32;
if ($t258 === 0) { goto B1134; } elseif ($t258 === 1) { goto B1134; } elseif ($t258 === 2) { goto B1134; } elseif ($t258 === 3) { goto B1132; } elseif ($t258 === 4) { goto B1134; } elseif ($t258 === 5) { goto B1133; } elseif ($t258 === 6) { goto B1131; } elseif ($t258 === 7) { goto B1131; } elseif ($t258 === 8) { goto B1137; } elseif ($t258 === 9) { goto B1136; } else { goto B1134; }
B1137:
F1436::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
goto B1135;
B1136:
F1038::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
B1135:
namespace\__storeI32($l23 + 232, (namespace\__loadI32($l23 + 944)));
F1443::run($l2, ($l23 + 232) & 0xFFFFFFFF, $l41);
namespace\f98($l2, 1094797, 7);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B1134:
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
F1446::run($l2, $l32, $l41);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B1133:
if (((((int)(($l41 < (1.5)))) === 0))) { goto B79; }
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
namespace\f98($l2, 1094797, 7);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B1132:
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
$l48 = (($l41 > (0.5))) ? $l41 : (0.5);
$l49 = $l48 * (3.0);
$l31 = (int)(($l41 >= (2.25)));
if ((($l31 === 0))) { goto B81; }
if ((($l50 > $l49))) { goto B82; }
goto B81;
B1131:
F1436::run(($l23 + 232) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
F1038::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
$l31 = (namespace\__loadI32($l23 + 232));
$l38 = (namespace\__loadI32($l23 + 944));
$l32 = (int)(($l32 === 6));
namespace\__storeI32($l23 + 880, ($l32) ? $l31 : $l38);
namespace\__storeI32($l23 + 1056, ($l32) ? $l38 : $l31);
F1443::run($l2, ($l23 + 880) & 0xFFFFFFFF, $l41 * (0.5));
namespace\f98($l2, 1094797, 7);
$l50 = $l41 * (0.25);
$l41 = $l50 * $l49;
$l48 = $l50 * $l48;
F1447::run($l2, $l46 + $l41, $l9 - ($l40 + $l48), $l47 + $l41, $l9 - ($l45 + $l48));
F1445::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
F1447::run($l2, $l46 - $l41, $l9 - ($l40 - $l48), $l47 - $l41, $l9 - ($l45 - $l48));
goto B78;
B116:
F1119::run($l3, $l2);
F1449::run($l0, $l1, $l2, ($l31 + 8) & 0xFFFFFFFF, $l9);
goto B50;
B115:
F1450::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, $l9, $l10, $l11, $l22);
goto B50;
B114:
$l40 = (namespace\__loadF64($l31 + 32));
if (((((int)(($l40 > (0.0)))) === 0))) { goto B50; }
$l41 = (namespace\__loadF64($l31 + 40));
if ((($l41 > (0.0)))) { goto B65; }
goto B50;
B88:
$__bloodpdfEngineG0 = ($l23 + 1088) & 0xFFFFFFFF;
return;
B87:
namespace\f48(503956476, 16);
namespace\__trap();
B86:
namespace\f48(503956476, 33);
namespace\__trap();
B85:
namespace\f48(503956476, 530);
namespace\__trap();
B84:
namespace\f48(503956476, 649);
namespace\__trap();
B83:
namespace\f45(733209589, 597);
namespace\__trap();
B82:
$l51 = 2.0;
$l48 = \floor(((namespace\__fdiv(($l50 + $l48), $l49)) + (0.5)));
if ((($l48 < (2.0)))) { goto B1230; }
if ((($l48 != $l48))) { goto B1230; }
$l51 = $l48;
if ((($l48 != (2.0)))) { goto B1230; }
$l51 = 2.0;
B1230:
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
if ((($l48 > $l49))) { goto B1253; }
if ((($l49 != $l49))) { goto B1253; }
if ((($l48 != $l49))) { goto B80; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l48))[1]))))[1];
goto B80;
B1253:
$l49 = $l48;
B80:
if (((((int)(($l41 < (2.25)))) === 0))) { goto B1266; }
if (((((int)(((\abs(($l46 - $l47))) < (0.001)))) === 0))) { goto B1269; }
F1442::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$l47 = $l40;
if ((($l40 < $l45))) { goto B1274; }
$l47 = $l40;
if ((($l45 != $l45))) { goto B1274; }
$l47 = $l45;
if ((($l40 != $l45))) { goto B1274; }
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
B1274:
$l47 = $l9 - $l47;
if ((($l40 > $l45))) { goto B1286; }
if ((($l45 != $l45))) { goto B1286; }
if ((($l40 == $l45))) { goto B1291; }
$l40 = $l45;
goto B1286;
B1291:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B1286:
F1451::run($l2, $l46 + ($l41 * (-0.5)), $l47, $l9 - $l40, $l41, $l51, $l49);
goto B78;
B1269:
if (((((int)(((\abs(($l40 - $l45))) < (0.001)))) === 0))) { goto B1266; }
F1442::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$l45 = $l46;
if ((($l46 < $l47))) { goto B1306; }
$l45 = $l46;
if ((($l47 != $l47))) { goto B1306; }
$l45 = $l47;
if ((($l46 != $l47))) { goto B1306; }
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l46))[1]))))[1];
B1306:
if ((($l46 > $l47))) { goto B1317; }
if ((($l47 != $l47))) { goto B1317; }
if ((($l46 == $l47))) { goto B1322; }
$l46 = $l47;
goto B1317;
B1322:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
B1317:
F1452::run($l2, $l45, $l46, ($l9 - $l40) + ($l41 * (-0.5)), $l41, $l51, $l49);
goto B78;
B1266:
F1453::run($l2, $l51, $l49);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
goto B78;
B79:
$l51 = 1.0;
$l50 = \floor((namespace\__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l50 < (1.0)))) { goto B1338; }
if ((($l50 != $l50))) { goto B1338; }
$l51 = $l50;
if ((($l50 != (1.0)))) { goto B1338; }
$l51 = 1.0;
B1338:
$l50 = $l51 * (0.75);
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l50);
namespace\f98($l2, 1094797, 7);
$l50 = ($l41 - $l50) * (0.5);
$l41 = $l49 * $l50;
$l48 = $l48 * $l50;
F1447::run($l2, $l46 + $l41, $l9 - ($l40 + $l48), $l47 + $l41, $l9 - ($l45 + $l48));
F1447::run($l2, $l46 - $l41, $l9 - ($l40 - $l48), $l47 - $l41, $l9 - ($l45 - $l48));
B78:
namespace\f98($l2, 1094861, 2);
goto B50;
B77:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l41 < $l46))) === 0))) { goto B1361; }
$l45 = $l40 + (($l31 & 1) ? $l49 : $l48);
F1444::run($l2, $l50 + $l41, $l45, 1244232);
F1444::run($l2, $l51 + $l41, $l45, 1244232);
$l41 = $l47 + $l41;
F1444::run($l2, $l41, $l40, 1244280);
$l31 = $l31 ^ 1;
continue 1;
}
B1361:
namespace\f98($l2, 1094831, 2);
goto B72;
B76:
if (((((int)(((\abs(($l48 - $l50))) < (0.001)))) === 0))) { goto B75; }
$l41 = 1.0;
$l45 = \floor((($l47 * (1.3333333333333333)) + (0.5)));
if ((($l45 < (1.0)))) { goto B1381; }
$l41 = $l45;
if ((($l45 != (1.0)))) { goto B1381; }
$l41 = 1.0;
B1381:
F1442::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l48 = 0.1;
$l41 = $l41 * (0.75);
$l45 = $l41 + $l41;
if ((($l45 < (0.1)))) { goto B1392; }
$l48 = $l45;
if ((($l45 != (0.1)))) { goto B1392; }
$l48 = 0.1;
B1392:
$l47 = $l41 * (0.5);
$l50 = $l40 - $l47;
$l36 = \unpack('q', \pack('e', $l41))[1];
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((($l47 + $l46) <= $l49))) === 0))) { goto B72; }
if ((($l31 > 4095))) { goto B72; }
$l45 = $l41;
$l40 = $l49 - $l46;
if ((($l41 < $l40))) { goto B1413; }
$l45 = $l41;
if ((($l40 != $l40))) { goto B1413; }
if ((($l41 == $l40))) { goto B1420; }
$l45 = $l40;
goto B1413;
B1420:
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) | $l36)))[1];
B1413:
F1448::run($l2, $l46, $l50, $l45, $l41, 1240528);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l46 = $l48 + $l46;
continue 1;
}
B75:
F729::run($l2, $l47);
namespace\f98($l2, 1093922, 3);
F1446::run($l2, 4, $l47);
F1447::run($l2, $l45, $l40, $l41, $l9 - $l50);
goto B72;
B74:
if (((((int)(((\abs(($l48 - $l50))) < (0.001)))) === 0))) { goto B73; }
$l41 = 1.0;
$l45 = \floor((($l47 * (1.3333333333333333)) + (0.5)));
if ((($l45 < (1.0)))) { goto B1443; }
$l41 = $l45;
if ((($l45 != (1.0)))) { goto B1443; }
$l41 = 1.0;
B1443:
$l41 = $l41 * (0.75);
$l47 = $l41 * (3.0);
$l45 = $l41 + $l41;
$l48 = $l49 - $l46;
if (((((int)(($l48 > ($l41 * (6.0))))) === 0))) { goto B1455; }
$l50 = \floor(((namespace\__fdiv(($l48 + $l45), ($l41 * (5.0)))) + (0.5)));
if (((((int)(($l50 >= (2.0)))) === 0))) { goto B1455; }
$l45 = $l41;
$l48 = namespace\__fdiv(($l48 - ($l47 * $l50)), ($l50 + (-1.0)));
if ((($l41 > $l48))) { goto B1455; }
$l45 = $l41;
if ((($l48 != $l48))) { goto B1455; }
if ((($l41 == $l48))) { goto B1469; }
$l45 = $l48;
goto B1455;
B1469:
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
B1455:
F1442::run($l2, ($l23 + 228) & 0xFFFFFFFF);
F1452::run($l2, $l46, $l49, $l40 + ($l41 * (-0.5)), $l41, $l47, $l45);
goto B72;
B73:
F729::run($l2, $l47);
namespace\f98($l2, 1093922, 3);
F1446::run($l2, 3, $l47);
F1447::run($l2, $l45, $l40, $l41, $l9 - $l50);
B72:
namespace\f98($l2, 1094861, 2);
goto B50;
B71:
$l58 = $l51;
B70:
$l60 = $l54;
B69:
$l51 = $l55 - $l50;
$l52 = $l9 - $l52;
$l53 = $l50 + $l40;
$l50 = $l9 - $l57;
if ((($l41 < (2.25)))) { goto B1497; }
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = $l31 & 255;
if ((($l32 > 3))) { goto B66; }
F1454::run($l2, $l31, $l45, $l49, $l47, $l46, $l53, $l51, $l50, $l52);
if ((($l32 > 1))) { goto B1508; }
F1453::run($l2, $l60, $l59);
$l41 = $l9 - (($l31 & 255) ? $l56 : $l48);
F1447::run($l2, $l45, $l41, $l49, $l41);
goto B1507;
B1508:
F1453::run($l2, $l54, $l58);
$l41 = ((($l31 & 255) === 2)) ? $l40 : $l55;
F1447::run($l2, $l41, $l47, $l41, $l46);
B1507:
$l31 = ($l31 + 1) & 0xFFFFFFFF;
namespace\f98($l2, 1094861, 2);
continue 1;
}
B1497:
F1442::run($l2, ($l23 + 416) & 0xFFFFFFFF);
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l31 & 255) > 3))) { goto B66; }
if ((($l38 === 255))) { goto B1531; }
F1454::run($l2, $l31, $l45, $l49, $l47, $l46, $l53, $l51, $l50, $l52);
B1531:
$l37 = $l31 & 255;
if ((($l37 > 1))) { goto B1537; }
$l40 = ($l37) ? $l46 : $l50;
if ((($l32 !== 4))) { goto B1542; }
F1455::run($l2, 1, 1, $l45, $l49, $l40, $l41, $l41, $l41);
goto B1536;
B1542:
F1452::run($l2, $l45, $l49, $l40, $l41, $l60, $l59);
goto B1536;
B1537:
$l40 = (($l37 === 2)) ? $l45 : $l51;
if ((($l32 === 4))) { goto B1552; }
F1451::run($l2, $l40, $l47, $l46, $l41, $l54, $l58);
goto B1536;
B1552:
F1455::run($l2, 0, 1, $l50, $l46, $l40, $l41, $l41, $l41);
B1536:
$l31 = ($l31 + 1) & 0xFFFFFFFF;
if ((($l38 === 255))) { continue 1; }
namespace\f98($l2, 1094861, 2);
continue 1;
}
B68:
if (((F1419::run(($l23 + 232) & 0xFFFFFFFF)) & 1)) { goto B1567; }
if ((((int)(($l32 !== 3))) & ($l35 ^ 1))) { goto B1567; }
$l64 = (namespace\__loadF32($l23 + 276));
$l31 = (int)(($l64 < (0.0)));
$l49 = $l64;
$l64 = (namespace\__loadF32($l23 + 264));
$l38 = (int)(($l64 < (0.0)));
$l50 = $l64;
$l53 = 0.0;
$l54 = 0.0;
$l40 = (namespace\__loadF64($l23 + 232));
$l46 = (namespace\__loadF64($l23 + 240));
$l48 = ($l45 - $l40) - $l46;
if (((((int)(($l48 >= (0.0)))) === 0))) { goto B1583; }
$l54 = $l48;
if ((($l48 != (0.0)))) { goto B1583; }
$l54 = 0.0;
B1583:
$l64 = (namespace\__loadF32($l23 + 272));
$l35 = (int)(($l64 < (0.0)));
$l51 = $l64;
$l64 = (namespace\__loadF32($l23 + 268));
$l42 = (int)(($l64 < (0.0)));
$l52 = $l64;
$l48 = (namespace\__loadF64($l23 + 256));
$l49 = ($l31) ? $l48 : $l49;
$l50 = ($l38) ? $l40 : $l50;
$t335 = namespace\__loadF64($l23 + 248);
$t336 = $l45 - $l48;
$l45 = $t335;
$l58 = $t336 - $l45;
if (((((int)(($l58 >= (0.0)))) === 0))) { goto B1608; }
$l53 = $l58;
if ((($l58 != (0.0)))) { goto B1608; }
$l53 = 0.0;
B1608:
$l51 = ($l35) ? $l45 : $l51;
$l52 = ($l42) ? $l46 : $l52;
$l58 = $l54 + $l53;
$l53 = 0.0;
$l54 = 0.0;
$l59 = ($l47 - $l50) - $l49;
if (((((int)(($l59 >= (0.0)))) === 0))) { goto B1625; }
$l54 = $l59;
if ((($l59 != (0.0)))) { goto B1625; }
$l54 = 0.0;
B1625:
$l54 = $l58 + $l54;
$l47 = ($l47 - $l52) - $l51;
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B1635; }
$l53 = $l47;
if ((($l47 != (0.0)))) { goto B1635; }
$l53 = 0.0;
B1635:
$l40 = ($l50 * $l50) + ($l40 * $l40);
$t343 = ($l54 + $l53) + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l52 * $l52) + ($l46 * $l46);
$t344 = $t343 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l51 * $l51) + ($l45 * $l45);
$t345 = $t344 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l49 * $l49) + ($l48 * $l48);
$l40 = $t345 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
if ((($l32 !== 3))) { goto B1655; }
if (((((int)(($l41 >= (2.25)))) === 0))) { goto B1654; }
$l45 = 4.0;
$l41 = \floor(((namespace\__fdiv($l40, ($l41 * (3.0)))) + (0.5)));
if ((($l41 < (4.0)))) { goto B1661; }
if ((($l41 != $l41))) { goto B1661; }
$l45 = $l41;
if ((($l41 != (4.0)))) { goto B1661; }
$l45 = 4.0;
B1661:
$l41 = namespace\__fdiv($l40, ($l45 * (3.0)));
$l45 = $l41 + $l41;
goto B1653;
B1655:
$l45 = 4.0;
$l41 = \floor(((namespace\__fdiv($l40, ($l41 + $l41))) + (0.5)));
if ((($l41 < (4.0)))) { goto B1677; }
if ((($l41 != $l41))) { goto B1677; }
$l45 = $l41;
if ((($l41 != (4.0)))) { goto B1677; }
$l45 = 4.0;
B1677:
namespace\f98($l2, 1093632, 7);
F729::run($l2, namespace\__fdiv($l40, $l45));
namespace\f98($l2, 1094798, 6);
goto B1652;
B1654:
$l46 = 4.0;
$l45 = \floor((namespace\__fdiv($l40, ($l41 * (5.0)))));
if ((($l45 < (4.0)))) { goto B1694; }
if ((($l45 != $l45))) { goto B1694; }
$l46 = $l45;
if ((($l45 != (4.0)))) { goto B1694; }
$l46 = 4.0;
B1694:
$l45 = $l41 * (3.0);
$l40 = namespace\__fdiv(($l40 - ($l45 * $l46)), $l46);
if ((($l41 > $l40))) { goto B1653; }
if ((($l40 != $l40))) { goto B1653; }
if ((($l41 == $l40))) { goto B1711; }
$l41 = $l40;
goto B1653;
B1711:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
B1653:
F1453::run($l2, $l45, $l41);
B1652:
F1420::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1094831, 2);
goto B66;
B1567:
F1446::run($l2, $l32, $l41);
F1420::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1094831, 2);
goto B66;
B67:
$l45 = 1.0;
$l40 = \floor((namespace\__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l40 < (1.0)))) { goto B1731; }
if ((($l40 != $l40))) { goto B1731; }
$l45 = $l40;
if ((($l40 != (1.0)))) { goto B1731; }
$l45 = 1.0;
B1731:
$l40 = $l45 * (0.75);
$l41 = ($l41 - $l40) * (0.5);
F1439::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
$l45 = -$l41;
F1439::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l45);
F1443::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l40);
namespace\f98($l2, 1094797, 7);
F1440::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1420::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1094831, 2);
if (((((int)(((namespace\__loadF64($l23 + 1040)) > (0.0)))) === 0))) { goto B66; }
if (((((int)(((namespace\__loadF64($l23 + 1048)) > (0.0)))) === 0))) { goto B66; }
F1440::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l45);
F1420::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l9, 8);
namespace\f98($l2, 1094831, 2);
B66:
namespace\f98($l2, 1094861, 2);
goto B50;
B65:
$l45 = (namespace\__loadF64($l31 + 24));
$l46 = (namespace\__loadF64($l31 + 16));
$l38 = (namespace\__loadI32($l31 + 8));
if ((((namespace\__loadI32($l1 + 268)) === 0))) { goto B1771; }
$t372 = namespace\__loadI64($l1 + 224);
$l36 = (\is_int($v64 = $t372 + 1) ? $v64 : namespace\__add64($t372, 1));
$l31 = (namespace\__loadI32($l1 + 216));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
if ((($l36 === 0))) { goto B1779; }
$l32 = (namespace\__loadI32($l31));
$l31 = ($l31 + 4) & 0xFFFFFFFF;
if ((($l32 !== $l38))) { continue 1; }
goto B1771;
}
B1779:
namespace\__storeI32((namespace\f74($l28, 4, 1007912953)), $l38);
B1771:
F1119::run($l3, $l2);
namespace\f98($l2, 1094001, 2);
F1456::run($l2, $l40);
namespace\f98($l2, 1093887, 5);
F1456::run($l2, $l41);
namespace\f99($l2, 32);
F1456::run($l2, $l46);
namespace\f99($l2, 32);
F1456::run($l2, ($l9 - $l45) - $l41);
namespace\f98($l2, 1055362, 7);
F726::run($l2, $l38);
namespace\f98($l2, 1094834, 6);
goto B50;
B64:
$l32 = ($l31 + 40) & 0xFFFFFFFF;
$l38 = ($l31 + 8) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l31 + 112));
if ((($l36 !== 1))) { goto B1812; }
$t380 = namespace\__loadI32($l31 + 104);
F1432::run($l0, $l1, $l2, $l3, $l38, $l32, ($t380 + 32) & 0xFFFFFFFF, $l9);
goto B50;
B1812:
if ((($l36 === 0))) { goto B50; }
$l49 = (namespace\__loadF64($l31 + 16));
$l48 = (namespace\__loadF64($l31 + 8));
$t384 = namespace\__loadI32($l31 + 104);
$t385 = namespace\__loadI328U($l31 + 154);
F1457::run(($l23 + 944) & 0xFFFFFFFF, $t384, $l36, $t385, 1.0);
$l36 = (namespace\__loadI64($l23 + 952));
if ((((1 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1832; }
if (((((int)(((namespace\__loadI64($l23 + 960)) === 0))) === 0))) { goto B1831; }
goto B50;
B1832:
$l45 = (namespace\__loadF64($l31 + 144));
$l45 = ((namespace\__loadI328U($l31 + 153))) ? ($l40 * $l45) : $l45;
$l46 = (namespace\__loadF64($l31 + 136));
$l51 = ((namespace\__loadI328U($l31 + 152))) ? ($l41 * $l46) : $l46;
$l46 = \abs($l51);
$l47 = $l41 - $l51;
$l50 = \abs($l47);
if ((($l46 > $l50))) { goto B1846; }
if ((($l47 != $l47))) { goto B1846; }
if ((($l46 == $l50))) { goto B1858; }
$l46 = $l50;
goto B1846;
B1858:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
B1846:
$l47 = \abs($l45);
$l50 = $l40 - $l45;
$l52 = \abs($l50);
if ((($l47 > $l52))) { goto B1866; }
if ((($l50 != $l50))) { goto B1866; }
if ((($l47 == $l52))) { goto B1874; }
$l47 = $l52;
goto B1866;
B1874:
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l52))[1]) & (\unpack('q', \pack('e', $l47))[1]))))[1];
B1866:
$l46 = (F911::run($l46, $l47)) + (2.0);
if (((((int)(($l46 <= (0.1)))) === 0))) { goto B1830; }
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B50; }
B1831:
namespace\f85((namespace\__loadI6432U($l23 + 944)));
goto B50;
B1830:
$l37 = (namespace\__loadI32($l23 + 944));
$l47 = (namespace\__loadF64($l31 + 128));
$l50 = $l51 + $l48;
$l45 = $l9 - ($l49 + $l45);
$l31 = (F1458::run($l0, $l37, $l36, $l47, $l50, $l45, $l46, 0));
F895::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l36);
if ((((namespace\__loadI328U($l23 + 1024)) !== 1))) { goto B1905; }
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B1909; }
namespace\f85($l37);
B1909:
$l37 = (namespace\__loadI32($l1 + 128));
namespace\__storeI32((namespace\f74($l26, 4, 3804613169)), $l31);
$l36 = 0;
goto B1904;
B1905:
if ((((namespace\__loadI328U($l23 + 1025)) !== 1))) { goto B1922; }
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B1926; }
namespace\f85($l37);
B1926:
$l37 = (namespace\__loadI32($l1 + 128));
namespace\__storeI32((namespace\f74($l26, 4, 3804613169)), $l31);
$t420 = namespace\__loadI328U($l23 + 1026);
$l36 = ((F896::run($l0, $l1, namespace\__fdiv(((float)$t420), (255.0)), 1.0)) << (32 & 63)) | 1;
goto B1904;
B1922:
namespace\__zero24($l23 + 880);
$l49 = ($l9 - $l49) - $l40;
$l41 = $l41 + $l48;
$l40 = $l40 + $l49;
F1121::run(($l23 + 880) & 0xFFFFFFFF, $l48, $l49, $l41, $l40);
F904::run(($l23 + 880) & 0xFFFFFFFF, 1220960, $l31);
namespace\f98(($l23 + 880) & 0xFFFFFFFF, 1068013, 6);
F668::run(($l23 + 1056) & 0xFFFFFFFF, 1220984);
$l31 = (namespace\__loadI32($l23 + 880));
$l33 = (namespace\__loadI64($l23 + 888));
$l42 = (namespace\__loadI32($l23 + 1056));
$l39 = (namespace\__loadI64($l23 + 1064));
$l35 = (F1124::run($l0, (($l33 === 0)) ? 1298688 : $l31, $l33, (($l39 === 0)) ? 1298688 : $l42, $l39, 0));
if ((((namespace\__loadI64($l23 + 1072)) === 0))) { goto B1961; }
namespace\f85($l42);
B1961:
if ((((namespace\__loadI64($l23 + 896)) === 0))) { goto B1967; }
namespace\f85($l31);
B1967:
$l31 = (namespace\__loadI32($l1 + 176));
namespace\__storeI32((namespace\f74($l27, 4, 3804613169)), $l35);
$l35 = 1;
$l42 = (F1458::run($l0, $l37, $l36, $l47, $l50, $l45, $l46, 1));
if ((((namespace\__loadI64($l23 + 960)) === 0))) { goto B1980; }
namespace\f85($l37);
B1980:
$l37 = 0;
namespace\__storeI328($l23 + 232, 0);
$l36 = ((F899::run($l0, $l1, $l42, $l48, $l49, $l41, $l40, ($l23 + 232) & 0xFFFFFFFF)) << (32 & 63)) | 1;
goto B1903;
B1904:
$l31 = 0;
$l35 = 0;
B1903:
namespace\__storeI328($l23 + 24, 0);
F1459::run($l0, $l1, $l2, $l3, $l38, $l32, $l9, $l37, ($l36 & 0xFFFFFFFF), (((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF), ($l23 + 24) & 0xFFFFFFFF, $l35, $l31, 8);
goto B50;
B63:
$l38 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64((($l31 + 168) & 0xFFFFFFFF)));
if ((($l36 !== 1))) { goto B2001; }
$t439 = namespace\__loadI32($l31 + 160);
F1432::run($l0, $l1, $l2, $l3, $l32, $l38, ($t439 + 32) & 0xFFFFFFFF, $l9);
goto B50;
B2001:
F909::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, ($l31 + 104) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI328U($l23 + 232)) !== 1))) { goto B2011; }
namespace\__copy($__bloodpdfEngineM, ($l23 + 328) & 0xFFFFFFFF, $l29, 88);
$t442 = namespace\__loadI32($l23 + 408);
$t443 = namespace\__loadI328U($l23 + 400);
$t444 = namespace\__loadI32($l23 + 404);
F1459::run($l0, $l1, $l2, $l3, $l32, $l38, $l9, $t442, $t443, $t444, ($l23 + 328) & 0xFFFFFFFF, 0, 0, 8);
goto B50;
B2011:
if ((($l36 === 0))) { goto B50; }
$t446 = namespace\__loadI32($l31 + 160);
F1432::run($l0, $l1, $l2, $l3, $l32, $l38, ((($t446 + (namespace\__mul32((($l36 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF, $l9);
goto B50;
B62:
$l38 = ($l31 + 104) & 0xFFFFFFFF;
$l37 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l31 + 112)) !== 1))) { goto B2031; }
$t449 = namespace\__loadI32($l38);
F1432::run($l0, $l1, $l2, $l3, $l32, $l37, ($t449 + 32) & 0xFFFFFFFF, $l9);
goto B50;
B2031:
F1417::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, $l38);
if ((((namespace\__loadI328U($l23 + 232)) !== 1))) { goto B50; }
namespace\__storeI328($l23 + 80, 0);
$t452 = namespace\__loadI32($l23 + 272);
$t453 = namespace\__loadI328U($l23 + 256);
$t454 = namespace\__loadI32($l23 + 260);
F1459::run($l0, $l1, $l2, $l3, $l32, $l37, $l9, $t452, $t453, $t454, ($l23 + 80) & 0xFFFFFFFF, 0, 0, 4);
goto B50;
B61:
$l6 = $l39;
goto B50;
B60:
namespace\f98($l2, 1094034, 4);
goto B50;
B59:
$l32 = ($l31 + 40) & 0xFFFFFFFF;
F1435::run(($l23 + 232) & 0xFFFFFFFF, $l32, $l41, $l40);
$l40 = (namespace\__loadF64($l23 + 232));
$l41 = (namespace\__loadF64($l23 + 240));
if ((($l40 > $l41))) { goto B2058; }
if ((($l41 != $l41))) { goto B2058; }
if ((($l40 == $l41))) { goto B2067; }
$l40 = $l41;
goto B2058;
B2067:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B2058:
$l41 = (namespace\__loadF64($l23 + 248));
$l45 = (namespace\__loadF64($l23 + 256));
if ((($l41 > $l45))) { goto B2075; }
if ((($l45 != $l45))) { goto B2075; }
if ((($l41 == $l45))) { goto B2084; }
$l41 = $l45;
goto B2075;
B2084:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
B2075:
$l31 = ($l31 + 8) & 0xFFFFFFFF;
if ((($l40 > $l41))) { goto B2093; }
if ((($l41 != $l41))) { goto B2093; }
if ((($l40 == $l41))) { goto B2098; }
$l40 = $l41;
goto B2093;
B2098:
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
B2093:
F1420::run($l2, $l31, $l32, $l9, (($l40 <= (2.5))) ? 2 : 4);
B58:
namespace\f98($l2, 1094034, 4);
goto B50;
B57:
$l65 = (namespace\__loadI64((($l31 + 24) & 0xFFFFFFFF)));
if ((($l65 === 0))) { goto B56; }
$l37 = (namespace\__loadI32($l31 + 16));
$l31 = (F1425::run($l0, $l1, $l37, $l65, $l38, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22));
namespace\f98($l2, 1094001, 2);
F1426::run($l2, $l31);
$l32 = (($l32 * 624) & 0xFFFFFFFF);
$l31 = ($l24 + $l32) & 0xFFFFFFFF;
$l38 = 1;
$l39 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l36 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2131; }
$l66 = $l7;
goto B2130;
B2131:
if ((($l5 === $l36))) { goto B2126; }
$t475 = ((namespace\__loadI328U($l31)) + 4294967287) & 0xFFFFFFFF;
if ($t475 === 0) { goto B2140; } elseif ($t475 === 1) { goto B2139; } else { goto B2129; }
B2140:
$l38 = ($l38 + 1) & 0xFFFFFFFF;
if (($l38)) { goto B2129; }
namespace\f45(503956476, 291);
namespace\__trap();
B2139:
$l38 = ($l38 + 4294967295) & 0xFFFFFFFF;
if (($l38)) { goto B2129; }
$l66 = $l36;
B2130:
$l36 = ((($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l7 : $l36;
$l33 = ((($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l39;
$l37 = (F1460::run($l37, $l65));
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l36))) { goto B55; }
if ((($l5 === $l36))) { goto B2166; }
$l31 = ($l4 + $l32) & 0xFFFFFFFF;
$l38 = (namespace\__loadI328U((($l31 + 624) & 0xFFFFFFFF)));
$t482 = ($l38 + 4294967282) & 0xFFFFFFFF;
if ($t482 === 0) { goto B2172; } elseif ($t482 === 1) { goto B2165; } elseif ($t482 === 2) { goto B2172; } else { goto B2173; }
B2173:
$t483 = ($l38 + 4294967272) & 0xFFFFFFFF;
if ($t483 === 0) { goto B2171; } elseif ($t483 === 1) { goto B2165; } elseif ($t483 === 2) { goto B2172; } else { goto B2170; }
B2172:
if (((($l37 & 1) === 0))) { goto B2165; }
goto B2169;
B2171:
if ((((namespace\__loadI328U((($l31 + 952) & 0xFFFFFFFF))) === 0))) { goto B2187; }
$t487 = namespace\__loadI32((($l31 + 960) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 968) & 0xFFFFFFFF)));
if (((F1461::run((($l65 === 0)) ? 1298688 : $t487, $l65)) & 1)) { goto B2169; }
B2187:
if ((((namespace\__loadI328U((($l31 + 1032) & 0xFFFFFFFF))) === 0))) { goto B2198; }
$t493 = namespace\__loadI32((($l31 + 1040) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 1048) & 0xFFFFFFFF)));
if (((F1461::run((($l65 === 0)) ? 1298688 : $t493, $l65)) & 1)) { goto B2169; }
B2198:
if ((((namespace\__loadI328U((($l31 + 632) & 0xFFFFFFFF))) === 0))) { goto B2209; }
$t499 = namespace\__loadI32((($l31 + 696) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 704) & 0xFFFFFFFF)));
if (((F1461::run((($l65 === 0)) ? 1298688 : $t499, $l65)) & 1)) { goto B2169; }
B2209:
if ((((namespace\__loadI328U((($l31 + 792) & 0xFFFFFFFF))) === 0))) { goto B2165; }
$t505 = namespace\__loadI32((($l31 + 856) & 0xFFFFFFFF));
$l65 = (namespace\__loadI64((($l31 + 864) & 0xFFFFFFFF)));
if (((F1461::run((($l65 === 0)) ? 1298688 : $t505, $l65)) & 1)) { goto B2169; }
goto B2165;
B2170:
if ((($l38 !== 9))) { goto B2165; }
B2169:
if ((!(($l36 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN)))) { goto B55; }
F1462::run($l0, $l1, $l2, $l4, $l5, $l39, $l66, 1.0, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = (\is_int($v64 = $l66 + -1) ? $v64 : namespace\__add64($l66, -1));
goto B55;
B2166:
namespace\f48(1984834427, 5);
namespace\__trap();
B2165:
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
$l32 = ($l32 + 624) & 0xFFFFFFFF;
continue 1;
}
B2129:
$l31 = ($l31 + 624) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
continue 1;
}
B2126:
namespace\f48(503956476, 286);
namespace\__trap();
B56:
namespace\f98($l2, 1094001, 2);
B55:
F721::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B50;
B54:
F1462::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, $l32, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l36;
goto B50;
B53:
F1462::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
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
F1119::run($l3, $l2);
namespace\f98($l2, 1094861, 2);
F721::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
B50:
if ((($l30 === 0))) { goto B2298; }
namespace\f98($l2, 1094912, 4);
B2298:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l6 !== 0))) { continue 1; }
break;
}
namespace\f45(503956476, 1212);
namespace\__trap();
}
}
