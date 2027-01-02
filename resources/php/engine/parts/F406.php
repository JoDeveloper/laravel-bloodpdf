<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F406 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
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
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0;
$l68 = 0;
$l23 = ($__bloodpdfEngineG0 - 1168) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l23;
$l24 = ($l4 + 624) & 0xFFFFFFFF;
$l25 = ($l1 + 32) & 0xFFFFFFFF;
$l26 = ($l1 + 8) & 0xFFFFFFFF;
$l27 = ($l1 + 240) & 0xFFFFFFFF;
$l28 = ($l1 + 120) & 0xFFFFFFFF;
$l29 = ($l1 + 168) & 0xFFFFFFFF;
$l30 = ($l1 + 216) & 0xFFFFFFFF;
$l31 = ((($l23 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B89; }
$l32 = 0;
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B93; }
if (((namespace\__loadI328U($l1 + 273)) & 1)) { goto B93; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B88; }
$l33 = (namespace\__loadI328U((($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF)));
if ((($l33 > 26))) { goto B93; }
if ((((((1 << ($l33 & 31)) & 0xFFFFFFFF) & 100630528) === 0))) { goto B93; }
F407::run($l3, $l2);
namespace\f94($l2, 1095858, 14);
$l32 = 1;
B93:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B87; }
$l34 = ($l6 & 0xFFFFFFFF);
$l33 = ($l4 + ((($l34 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l33) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = (\ord($__bloodpdfEngineM[$addr]));
if ($t11 === 0) { goto B137; } elseif ($t11 === 1) { goto B136; } elseif ($t11 === 2) { goto B135; } elseif ($t11 === 3) { goto B134; } elseif ($t11 === 4) { goto B133; } elseif ($t11 === 5) { goto B132; } elseif ($t11 === 6) { goto B139; } elseif ($t11 === 7) { goto B131; } elseif ($t11 === 8) { goto B139; } elseif ($t11 === 9) { goto B130; } elseif ($t11 === 10) { goto B139; } elseif ($t11 === 11) { goto B129; } elseif ($t11 === 12) { goto B128; } elseif ($t11 === 13) { goto B127; } elseif ($t11 === 14) { goto B138; } elseif ($t11 === 15) { goto B126; } elseif ($t11 === 16) { goto B125; } elseif ($t11 === 17) { goto B124; } elseif ($t11 === 18) { goto B123; } elseif ($t11 === 19) { goto B122; } elseif ($t11 === 20) { goto B121; } elseif ($t11 === 21) { goto B120; } elseif ($t11 === 22) { goto B118; } elseif ($t11 === 23) { goto B119; } elseif ($t11 === 24) { goto B117; } elseif ($t11 === 25) { goto B116; } elseif ($t11 === 26) { goto B115; } else { goto B137; }
B139:
F407::run($l3, $l2);
namespace\f94($l2, 1095802, 2);
F408::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B52;
B138:
$l35 = (namespace\__loadI64((($l33 + 16) & 0xFFFFFFFF)));
if ((($l35 === 0))) { goto B52; }
$l36 = (namespace\__loadI328U($l33 + 32));
F407::run($l3, $l2);
$l37 = (namespace\__loadI32($l33 + 8));
$l34 = ($l37 + 152) & 0xFFFFFFFF;
$l38 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l39 = 0;
if ((($l38 === 0))) { goto B166; }
$l40 = (namespace\__loadI32((($l34 + 128) & 0xFFFFFFFF)));
if ((($l22 === 0))) { goto B177; }
if ((($l40 < 14))) { goto B175; }
if ((($l40 < $l22))) { goto B176; }
goto B175;
B177:
if (((((F1492::run($l10, $l11, $l40)) & 1) === 0))) { goto B175; }
B176:
if ((((namespace\__loadI64($l34)) !== 0))) { goto B174; }
B175:
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
$l34 = ($l34 + 312) & 0xFFFFFFFF;
continue 1;
B174:
break;
}
$l41 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B166; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B86; }
if ((((namespace\__loadI328U((($l4 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF))) !== 3))) { goto B166; }
$l41 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l34 = ($l4 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l34)) !== 19))) { goto B166; }
$l42 = (namespace\__loadF64($l34 + 32));
$l43 = (namespace\__loadF64($l34 + 24));
$l40 = ($l34 + 40) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l23 + 848) & 0xFFFFFFFF, $l40, 64);
if ((((namespace\__loadI328U($l34 + 169)) !== 1))) { goto B166; }
if (((((int)(($l43 > (0.0)))) === 0))) { goto B166; }
if (((((int)(($l42 > (0.0)))) === 0))) { goto B166; }
if (((((namespace\__loadI64($l34 + 112)) ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B166; }
$l44 = ($l34 + 8) & 0xFFFFFFFF;
F1493::run(($l23 + 312) & 0xFFFFFFFF, $l0, $l1, $l44, $l9, ($l34 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l23 + 312)) !== 1))) { goto B166; }
$t41 = namespace\__loadI64($l1 + 128);
$l34 = (namespace\__loadI32($l23 + 352));
if (((($l34 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN)))) { goto B165; }
namespace\f48(503956476, 570);
namespace\__trap();
B166:
$l41 = $l6;
goto B164;
B165:
$l45 = (namespace\__loadI32($l23 + 340));
$l46 = (namespace\__loadI328U($l23 + 336));
namespace\__storeI328($l23 + 216, 0);
$t47 = namespace\__loadI32((((namespace\__loadI32($l1 + 120)) + (($l34 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l34 = (F1494::run($l0, $l1, $t47, ($l23 + 216) & 0xFFFFFFFF));
namespace\f94($l2, 1094942, 2);
$l39 = 1;
if (((F1495::run(($l23 + 848) & 0xFFFFFFFF)) & 1)) { goto B256; }
F1496::run($l2, $l44, $l40, $l9, 8);
namespace\f94($l2, 1094975, 4);
B256:
F1497::run($l2, $l46, $l45);
F414::run($l2, 1221520, $l34);
namespace\f94($l2, 1095760, 8);
F1498::run($l1, $l2, $l37, $l35, $l9, $l10, $l11, $l22);
namespace\f94($l2, 1095794, 5);
F408::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
B164:
$l44 = 1;
$l6 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B272; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B85; }
$l34 = ($l4 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
$l40 = ((namespace\__loadI328U($l34)) + 4294967277) & 0xFFFFFFFF;
if (((($l40 & 255) > 2))) { goto B272; }
$l40 = (($l40 << (2 & 31)) & 0xFFFFFFFF) & 1020;
$t55 = namespace\__loadI32($l40 + 1221652);
$l6 = (namespace\__loadI64((($l34 + $t55) & 0xFFFFFFFF)));
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B272; }
$t58 = namespace\__loadI32($l40 + 1221640);
$t59 = namespace\__loadI32((($l34 + $t58) & 0xFFFFFFFF));
$l40 = (($l6 === 0)) ? 1299584 : $t59;
$l34 = ($l40 + 75) & 0xFFFFFFFF;
$l37 = (namespace\__loadI328U($l40 + 35));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if ((($l6 === 0))) { goto B272; }
$l40 = (namespace\__loadI328U($l34));
$l34 = ($l34 + 40) & 0xFFFFFFFF;
if ((($l40 === ($l37 & 255)))) { continue 1; }
break;
}
$l44 = 0;
B272:
if (($l39)) { goto B63; }
$t65 = namespace\__loadI328U($l1 + 272);
if ((((($l44 & (($l36 | $t65) ^ 4294967295)) & ((int)(($l38 !== 0)))) !== 1))) { goto B312; }
if ((($l21 < 8))) { goto B311; }
B312:
namespace\f94($l2, 1094903, 8);
$t68 = namespace\__loadI32($l33 + 8);
F1498::run($l1, $l2, $t68, $l35, $l9, $l10, $l11, $l22);
namespace\f94($l2, 1094933, 8);
goto B63;
B311:
namespace\f94($l2, 1094912, 8);
$l33 = (namespace\__loadI32($l33 + 8));
F1498::run($l1, $l2, $l33, $l35, $l9, $l10, $l11, $l22);
namespace\f94($l2, 1094933, 8);
$l6 = 0;
namespace\f73($l23, 0, 0, 0, 624, $l35, 0, 1007912953);
namespace\__storeI64($l23 + 832, 0);
namespace\__storeI32($l23 + 828, 0);
namespace\__storeI64($l23 + 840, (namespace\__loadI64($l23 + 16)));
namespace\__storeI6432($l23 + 824, (namespace\__loadI64($l23)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === 0))) { goto B338; }
namespace\__copy($__bloodpdfEngineM, ($l23 + 512) & 0xFFFFFFFF, $l33, 312);
F1499::run(($l23 + 512) & 0xFFFFFFFF);
namespace\__storeI32($l23 + 805, 4278190080);
$l34 = (namespace\f249(($l23 + 824) & 0xFFFFFFFF, 624, 1007912953));
namespace\__storeI328($l34, 25);
namespace\__copy($__bloodpdfEngineM, ($l34 + 8) & 0xFFFFFFFF, ($l23 + 512) & 0xFFFFFFFF, 312);
$t74 = namespace\__loadI64($l23 + 832);
$l6 = (\is_int($v64 = $t74 + 1) ? $v64 : namespace\__add64($t74, 1));
namespace\__storeI64($l23 + 832, $l6);
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l33 = ($l33 + 312) & 0xFFFFFFFF;
continue 1;
}
B338:
$l33 = (namespace\__loadI32($l23 + 824));
$l34 = (F1500::run($l0, $l1, (($l6 === 0)) ? 1299584 : $l33, $l6, 1, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22));
$t77 = namespace\__loadI64($l23 + 840);
F300::run($l33, $l6, $t77);
F1501::run($l2, $l34);
F408::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B63;
B137:
if ((((namespace\__loadI328U($l1 + 272)) === 0))) { goto B52; }
$l33 = (namespace\__loadI32($l33 + 8));
F407::run($l3, $l2);
F1488::run($l1, $l2, $l33);
namespace\__storeI328($l1 + 273, 1);
goto B52;
B136:
if ((((namespace\__loadI328U($l1 + 273)) === 0))) { goto B52; }
F407::run($l3, $l2);
namespace\f94($l2, 1095853, 4);
namespace\__storeI328($l1 + 273, 0);
goto B52;
B135:
namespace\__copy($__bloodpdfEngineM, ($l23 + 24) & 0xFFFFFFFF, $l1, 48);
$t83 = namespace\f69($l27, 48, 1007912953);
namespace\__copy($__bloodpdfEngineM, $t83, ($l23 + 24) & 0xFFFFFFFF, 48);
F407::run($l3, $l2);
namespace\f94($l2, 1094942, 2);
goto B52;
B134:
$l38 = (namespace\__loadI64($l1 + 248));
if ((($l38 === 0))) { goto B54; }
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
namespace\__storeI64($l1 + 248, $l38);
$l33 = ((namespace\__loadI32($l1 + 240)) + (namespace\__mul32((($l38 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI64($l23 + 288, (namespace\__loadI64($l33 + 8)));
namespace\__storeI64($l23 + 296, (namespace\__loadI64($l33 + 16)));
namespace\__storeI64($l23 + 272, (namespace\__loadI64($l33 + 32)));
namespace\__storeI64($l23 + 280, (namespace\__loadI64($l33 + 40)));
$l42 = (namespace\__loadF64($l33 + 24));
$l43 = (namespace\__loadF64($l33));
goto B53;
B133:
$l43 = (namespace\__loadF64($l33 + 16));
$l42 = (namespace\__loadF64($l33 + 8));
F407::run($l3, $l2);
$t95 = F932::run($l0, $l1, $l42, $l43);
F1501::run($l2, $t95);
goto B52;
B132:
$l43 = (namespace\__loadF64($l33 + 8));
F407::run($l3, $l2);
$l35 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l38 = (F1502::run($l4, $l5, $l35, $l7, 0));
if ((($l21 > 7))) { goto B431; }
if (((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B55; }
B431:
namespace\f94($l2, 1094942, 2);
$t100 = F932::run($l0, $l1, $l43, $l43);
F1501::run($l2, $t100);
goto B52;
B131:
$l34 = (namespace\__loadI328U($l33 + 16));
$l43 = (namespace\__loadF64($l33 + 8));
F407::run($l3, $l2);
$l35 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l38 = (F1502::run($l4, $l5, $l35, $l7, 1));
if ((($l21 > 7))) { goto B450; }
if (((($l35 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B56; }
B450:
namespace\f94($l2, 1094942, 2);
$t106 = F1503::run($l0, $l1, $l43, $l43, $l34);
F1501::run($l2, $t106);
goto B52;
B130:
$l40 = (namespace\__loadI328U($l33 + 8));
F407::run($l3, $l2);
if ((($l21 < 8))) { goto B59; }
goto B58;
B129:
$l47 = (namespace\__loadF64($l33 + 48));
$l48 = (namespace\__loadF64($l33 + 40));
$l49 = (namespace\__loadF64($l33 + 8));
$l43 = (namespace\__loadF64($l33 + 32));
$l50 = (namespace\__loadF64($l33 + 16));
$l42 = (namespace\__loadF64($l33 + 24));
F407::run($l3, $l2);
namespace\__storeF64($l23 + 928, -$l42);
namespace\__storeF64($l23 + 920, -$l50);
namespace\__storeF64($l23 + 936, $l43);
namespace\__storeF64($l23 + 912, $l49);
namespace\__storeF64($l23 + 944, $l48 + ($l9 * $l42));
namespace\__storeF64($l23 + 952, ($l9 * ((1.0) - $l43)) - $l47);
F1504::run(($l23 + 312) & 0xFFFFFFFF, $l1, ($l23 + 912) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l1, ($l23 + 312) & 0xFFFFFFFF, 48);
F1505::run($l2, ($l23 + 912) & 0xFFFFFFFF);
goto B52;
B128:
$l42 = (namespace\__loadF64($l33 + 32));
$l43 = (namespace\__loadF64($l33 + 24));
F407::run($l3, $l2);
if (((((int)(($l43 > (0.0)))) === 0))) { goto B497; }
if ((($l42 > (0.0)))) { goto B61; }
B497:
namespace\f94($l2, 1095149, 11);
goto B60;
B127:
$l34 = (namespace\__loadI328U($l33 + 32));
F407::run($l3, $l2);
$t120 = namespace\__loadI32($l33 + 8);
$l38 = (namespace\__loadI64($l33 + 16));
F1506::run($l2, (($l38 === 0)) ? 1299584 : $t120, $l38, $l9);
if ((($l34 === 0))) { goto B62; }
namespace\f94($l2, 1094980, 5);
goto B52;
B126:
if (($addr = $l33 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l23 + 508, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l33 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B52; }
if (($addr = $l33 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B52; }
F1507::run($l0, $l1, $l2, $l3, ($l33 + 8) & 0xFFFFFFFF, ($l33 + 40) & 0xFFFFFFFF, ($l23 + 508) & 0xFFFFFFFF, $l9);
goto B52;
B125:
namespace\__storeI32($l23 + 504, (namespace\__loadI32($l33 + 104)));
if (((((int)(((namespace\__loadF64($l33 + 24)) > (0.0)))) === 0))) { goto B52; }
if (((((int)(((namespace\__loadF64($l33 + 32)) > (0.0)))) === 0))) { goto B52; }
namespace\__storeI64($l23 + 184, 0);
namespace\__storeI64($l23 + 192, 0);
namespace\__storeI64($l23 + 200, 0);
namespace\__storeI64($l23 + 208, 0);
$l34 = ($l33 + 8) & 0xFFFFFFFF;
$t133 = namespace\__loadF64($l33 + 112);
F1508::run($l0, $l1, $l2, $l3, 0, $l34, $l34, ($l33 + 40) & 0xFFFFFFFF, ($l23 + 184) & 0xFFFFFFFF, ($l23 + 504) & 0xFFFFFFFF, $t133, $l9);
goto B52;
B124:
namespace\__storeI32($l23 + 500, (namespace\__loadI32($l33 + 168)));
if (((((int)(((namespace\__loadF64($l33 + 24)) > (0.0)))) === 0))) { goto B52; }
if (((((int)(((namespace\__loadF64($l33 + 32)) > (0.0)))) === 0))) { goto B52; }
$t139 = namespace\__loadF64($l33 + 176);
F1508::run($l0, $l1, $l2, $l3, 1, ($l33 + 8) & 0xFFFFFFFF, ($l33 + 40) & 0xFFFFFFFF, ($l33 + 72) & 0xFFFFFFFF, ($l33 + 136) & 0xFFFFFFFF, ($l23 + 500) & 0xFFFFFFFF, $t139, $l9);
goto B52;
B123:
$l40 = (namespace\__loadI32($l33 + 104));
namespace\__storeI32($l23 + 496, $l40);
$l47 = (namespace\__loadF64($l33 + 32));
$l42 = (namespace\__loadF64($l33 + 24));
$l49 = (namespace\__loadF64($l33 + 16));
$l48 = (namespace\__loadF64($l33 + 8));
$l34 = (namespace\__loadI328U($l33 + 120));
$l43 = (namespace\__loadF64($l33 + 112));
F407::run($l3, $l2);
if ((($l43 <= (0.0)))) { goto B52; }
$l40 = $l40 >> (24 & 31);
if ((($l40 === 0))) { goto B52; }
if ((($l34 === 0))) { goto B52; }
if ((($l34 === 1))) { goto B52; }
if ((($l42 <= (0.0)))) { goto B52; }
if ((($l47 <= (0.0)))) { goto B52; }
$l39 = ($l33 + 8) & 0xFFFFFFFF;
namespace\f94($l2, 1094942, 2);
F1509::run($l0, $l1, $l2, $l40);
F1510::run(($l23 + 312) & 0xFFFFFFFF, ($l33 + 40) & 0xFFFFFFFF, $l42, $l47);
$t153 = $l34;
if ($t153 === 0) { goto B595; } elseif ($t153 === 1) { goto B595; } elseif ($t153 === 2) { goto B595; } elseif ($t153 === 3) { goto B595; } elseif ($t153 === 4) { goto B595; } elseif ($t153 === 5) { goto B594; } elseif ($t153 === 6) { goto B597; } elseif ($t153 === 7) { goto B597; } elseif ($t153 === 8) { goto B596; } elseif ($t153 === 9) { goto B596; } else { goto B595; }
B597:
F1511::run(($l23 + 1100) & 0xFFFFFFFF, ($l23 + 496) & 0xFFFFFFFF);
F1078::run(($l23 + 1096) & 0xFFFFFFFF, ($l23 + 496) & 0xFFFFFFFF);
$l33 = (namespace\__loadI32($l23 + 1100));
$l40 = (namespace\__loadI32($l23 + 1096));
$l34 = (int)(($l34 === 6));
namespace\__storeI32($l23 + 1092, ($l34) ? $l33 : $l40);
namespace\__storeI32($l23 + 1088, ($l34) ? $l40 : $l33);
$l50 = $l43 * (0.5);
if (((((F1495::run(($l23 + 312) & 0xFFFFFFFF)) & 1) === 0))) { goto B611; }
$l51 = $l50 + ($l42 + $l48);
$l48 = $l48 - $l50;
$l52 = $l51 - $l48;
$l42 = $l52 * (0.5);
$l53 = $l9 - ($l49 - $l50);
$l47 = $l9 - ($l50 + ($l47 + $l49));
$l49 = $l53 - $l47;
$l50 = $l49 * (0.5);
if ((($l42 < $l50))) { goto B615; }
if ((($l50 != $l50))) { goto B615; }
if ((($l42 == $l50))) { goto B628; }
$l42 = $l50;
goto B615;
B628:
$l42 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) | (\unpack('q', \pack('e', $l42))[1]))))[1];
B615:
if ((($l43 < $l42))) { goto B636; }
if ((($l42 != $l42))) { goto B636; }
if ((($l43 == $l42))) { goto B641; }
$l43 = $l42;
goto B636;
B641:
$l43 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l42))[1]) | (\unpack('q', \pack('e', $l43))[1]))))[1];
B636:
$l42 = $l43 * (0.5);
F1512::run($l2, ($l23 + 1092) & 0xFFFFFFFF, $l48, $l53 - $l42, $l52, $l42);
$l50 = $l53 - $l43;
F1512::run($l2, ($l23 + 1088) & 0xFFFFFFFF, $l48, $l50, $l52, $l42);
F1512::run($l2, ($l23 + 1092) & 0xFFFFFFFF, $l48, $l47 + $l42, $l52, $l42);
F1512::run($l2, ($l23 + 1088) & 0xFFFFFFFF, $l48, $l47, $l52, $l42);
namespace\f94($l2, 1094942, 2);
$l52 = $l51 - $l43;
$l54 = $l43 + $l47;
F1513::run($l2, $l51, $l53, $l52, $l50, $l52, $l54, $l51, $l47, 1245296, 1245128, 1240992);
F1512::run($l2, ($l23 + 1092) & 0xFFFFFFFF, $l52, $l47, $l42, $l49);
F1512::run($l2, ($l23 + 1088) & 0xFFFFFFFF, $l51 - $l42, $l47, $l42, $l49);
namespace\f94($l2, 1095802, 2);
namespace\f94($l2, 1094942, 2);
$l43 = $l48 + $l43;
F1513::run($l2, $l48, $l53, $l43, $l50, $l43, $l54, $l48, $l47, 1245296, 1245128, 1240992);
F1512::run($l2, ($l23 + 1092) & 0xFFFFFFFF, $l48, $l47, $l42, $l49);
F1512::run($l2, ($l23 + 1088) & 0xFFFFFFFF, $l48 + $l42, $l47, $l42, $l49);
namespace\f94($l2, 1095802, 2);
goto B68;
B611:
$l43 = $l43 * (0.25);
F1514::run(($l23 + 1136) & 0xFFFFFFFF, $l39, $l43);
F1515::run(($l23 + 1024) & 0xFFFFFFFF, ($l23 + 312) & 0xFFFFFFFF, $l43);
F1516::run($l2, ($l23 + 1136) & 0xFFFFFFFF, ($l23 + 1024) & 0xFFFFFFFF, $l50, ($l23 + 1092) & 0xFFFFFFFF, ($l23 + 1088) & 0xFFFFFFFF, $l9);
$l43 = -$l43;
F1514::run(($l23 + 1104) & 0xFFFFFFFF, $l39, $l43);
F1515::run(($l23 + 960) & 0xFFFFFFFF, ($l23 + 312) & 0xFFFFFFFF, $l43);
F1516::run($l2, ($l23 + 1104) & 0xFFFFFFFF, ($l23 + 960) & 0xFFFFFFFF, $l50, ($l23 + 1088) & 0xFFFFFFFF, ($l23 + 1092) & 0xFFFFFFFF, $l9);
goto B68;
B596:
F1511::run(($l23 + 1024) & 0xFFFFFFFF, ($l23 + 496) & 0xFFFFFFFF);
F1078::run(($l23 + 960) & 0xFFFFFFFF, ($l23 + 496) & 0xFFFFFFFF);
$l33 = (namespace\__loadI32($l23 + 1024));
$l40 = (namespace\__loadI32($l23 + 960));
$l34 = (int)(($l34 === 8));
namespace\__storeI32($l23 + 1136, ($l34) ? $l33 : $l40);
namespace\__storeI32($l23 + 1104, ($l34) ? $l40 : $l33);
if (((((F1495::run(($l23 + 312) & 0xFFFFFFFF)) & 1) === 0))) { goto B689; }
$l51 = $l43 * (0.5);
$l52 = $l51 + ($l42 + $l48);
$l42 = $l48 - $l51;
$l53 = $l52 - $l42;
$l48 = $l53 * (0.5);
$l50 = $l9 - ($l49 - $l51);
$l47 = $l9 - ($l51 + ($l47 + $l49));
$l49 = ($l50 - $l47) * (0.5);
if ((($l48 < $l49))) { goto B693; }
if ((($l49 != $l49))) { goto B693; }
if ((($l48 == $l49))) { goto B706; }
$l48 = $l49;
goto B693;
B706:
$l48 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) | (\unpack('q', \pack('e', $l48))[1]))))[1];
B693:
if ((($l43 < $l48))) { goto B714; }
if ((($l48 != $l48))) { goto B714; }
if ((($l43 == $l48))) { goto B719; }
$l43 = $l48;
goto B714;
B719:
$l43 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) | (\unpack('q', \pack('e', $l43))[1]))))[1];
B714:
$l48 = $l50 - $l43;
F1512::run($l2, ($l23 + 1136) & 0xFFFFFFFF, $l42, $l48, $l53, $l43);
F1512::run($l2, ($l23 + 1104) & 0xFFFFFFFF, $l42, $l47, $l53, $l43);
$l49 = $l52 - $l43;
F1513::run($l2, $l49, $l48, $l49, $l47, $l52, $l47, $l52, $l50, 1245296, 1245128, 1241184);
F1517::run($l2, ($l23 + 1136) & 0xFFFFFFFF);
$l48 = $l42 + $l43;
F1513::run($l2, $l42, $l50, $l42, $l47, $l48, $l43 + $l47, $l48, $l50, 1245296, 1245128, 1241184);
goto B68;
B689:
F1516::run($l2, $l39, ($l23 + 312) & 0xFFFFFFFF, $l43, ($l23 + 1136) & 0xFFFFFFFF, ($l23 + 1104) & 0xFFFFFFFF, $l9);
goto B68;
B595:
F1518::run($l2, ($l23 + 496) & 0xFFFFFFFF, $l43);
$l33 = (int)(($l34 === 4));
$l37 = ((int)(($l43 > (1.5)))) & $l33;
if (($l37)) { goto B742; }
if ((($l34 === 3))) { goto B741; }
if ((((int)(($l43 <= (1.5)))) & $l33)) { goto B741; }
goto B70;
B742:
if (((((F1495::run(($l23 + 312) & 0xFFFFFFFF)) & 1) === 0))) { goto B70; }
$l52 = 1.0;
$l51 = 1.0;
$l53 = $l43 + $l43;
$l50 = \floor(((namespace\__fdiv($l42, $l53)) + (0.5)));
if ((($l50 < (1.0)))) { goto B758; }
$l51 = 1.0;
if ((($l50 != $l50))) { goto B758; }
$l51 = $l50;
if ((($l50 != (1.0)))) { goto B758; }
$l51 = 1.0;
B758:
$l50 = \floor(((namespace\__fdiv($l47, $l53)) + (0.5)));
if ((($l50 < (1.0)))) { goto B771; }
if ((($l50 != $l50))) { goto B771; }
$l52 = $l50;
if ((($l50 != (1.0)))) { goto B771; }
$l52 = 1.0;
B771:
$l50 = \abs($l42);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l50))[1])))) { goto B783; }
if ((($l50 == (INF)))) { goto B783; }
$l50 = \abs($l47);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l50))[1])))) { goto B783; }
if ((($l50 == (INF)))) { goto B783; }
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l51))[1])))) { goto B783; }
if ((($l51 == (INF)))) { goto B783; }
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l52))[1])))) { goto B783; }
if ((($l52 > (4096.0)))) { goto B783; }
if ((($l51 > (4096.0)))) { goto B783; }
if ((($l52 == (INF)))) { goto B783; }
namespace\f94($l2, 1095723, 11);
$l35 = namespace\__add64((namespace\__sat_u64($l51)), 1);
if (((((int)(($l35 === 0))) === 0))) { goto B782; }
namespace\f45(733209589, 642);
namespace\__trap();
B783:
F1519::run($l2, 4, $l43);
F1496::run($l2, $l39, ($l23 + 312) & 0xFFFFFFFF, $l9, 8);
namespace\f94($l2, 1095772, 2);
goto B68;
B782:
$l50 = $l9 - $l49;
$l53 = $l42 + $l48;
$l49 = $l9 - ($l47 + $l49);
$l41 = namespace\__sat_u64($l52);
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === $l38))) { goto B823; }
$l43 = $l48 + (namespace\__fdiv(($l42 * (namespace\__u64tof($l38))), $l51));
F411::run($l2, $l43, $l50, 1241280);
F411::run($l2, $l43, $l50, 1245128);
F411::run($l2, $l43, $l49, 1241280);
F411::run($l2, $l43, $l49, 1245128);
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
continue 1;
}
B823:
if (((($l41 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B837; }
$l38 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l38))) { goto B837; }
$l43 = $l50 - (namespace\__fdiv(($l47 * (namespace\__u64tof($l38))), $l52));
F411::run($l2, $l48, $l43, 1241280);
F411::run($l2, $l48, $l43, 1245128);
F411::run($l2, $l53, $l43, 1241280);
F411::run($l2, $l53, $l43, 1245128);
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
continue 1;
}
B837:
namespace\f94($l2, 1095772, 2);
goto B68;
B741:
if (((((F1495::run(($l23 + 312) & 0xFFFFFFFF)) & 1) === 0))) { goto B70; }
$l53 = (($l43 > (0.5))) ? $l43 : (0.5);
$l55 = $l53 + $l53;
$l39 = (int)(($l43 >= (2.25)));
$l33 = (int)(($l34 === 4));
$l56 = ($l33) ? $l43 : (($l39) ? $l55 : ($l53 * (3.0)));
$l52 = $l43 * (0.5);
$l57 = $l42 + $l48;
$l50 = $l52 + $l57;
$l42 = $l48 - $l52;
$l58 = $l47 + $l49;
$l54 = $l58 - $l52;
$l47 = $l9 - ($l52 + $l58);
$l51 = $l9 - ($l49 - $l52);
$l59 = $l52 + $l49;
if ((($l33 === 0))) { goto B874; }
$l60 = $l43;
$l61 = $l43;
goto B72;
B874:
$l62 = $l50 - $l42;
$l63 = $l51 - $l47;
if ((($l39 === 0))) { goto B883; }
$l55 = 2.0;
$l53 = 2.0;
$l60 = $l43 * (3.0);
$l56 = \floor(((namespace\__fdiv(($l43 + $l62), $l60)) + (0.5)));
if ((($l56 < (2.0)))) { goto B888; }
$l53 = 2.0;
if ((($l56 != $l56))) { goto B888; }
$l53 = $l56;
if ((($l56 != (2.0)))) { goto B888; }
$l53 = 2.0;
B888:
$l56 = \floor(((namespace\__fdiv(($l43 + $l63), $l60)) + (0.5)));
if ((($l56 < (2.0)))) { goto B901; }
if ((($l56 != $l56))) { goto B901; }
$l55 = $l56;
if ((($l56 != (2.0)))) { goto B901; }
$l55 = 2.0;
B901:
$l60 = namespace\__fdiv($l63, (($l55 + $l55) + ($l55 + (-1.0))));
$l56 = $l60 + $l60;
$l61 = namespace\__fdiv($l62, (($l53 + $l53) + ($l53 + (-1.0))));
$l62 = $l61 + $l61;
goto B71;
B883:
$l60 = ($l33) ? $l43 : (($l39) ? $l43 : $l55);
$l61 = $l60;
$l64 = $l53 * (6.0);
if (((((int)(($l62 > $l64))) === 0))) { goto B920; }
$l61 = $l60;
$l65 = \floor(((namespace\__fdiv(($l55 + $l62), ($l53 * (5.0)))) + (0.5)));
if (((((int)(($l65 >= (2.0)))) === 0))) { goto B920; }
$l61 = $l53;
$l62 = namespace\__fdiv(($l62 - ($l56 * $l65)), ($l65 + (-1.0)));
if ((($l53 > $l62))) { goto B920; }
$l61 = $l53;
if ((($l62 != $l62))) { goto B920; }
if ((($l53 == $l62))) { goto B935; }
$l61 = $l62;
goto B920;
B935:
$l61 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l53))[1]))))[1];
B920:
if (((((int)(($l63 > $l64))) === 0))) { goto B72; }
$l55 = \floor(((namespace\__fdiv(($l55 + $l63), ($l53 * (5.0)))) + (0.5)));
if (((((int)(($l55 >= (2.0)))) === 0))) { goto B72; }
$l60 = namespace\__fdiv(($l63 - ($l56 * $l55)), ($l55 + (-1.0)));
if ((($l53 > $l60))) { goto B73; }
if ((($l60 != $l60))) { goto B73; }
if ((($l53 != $l60))) { goto B72; }
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) & (\unpack('q', \pack('e', $l53))[1]))))[1];
goto B72;
B594:
if (((((int)(($l43 < (1.5)))) === 0))) { goto B69; }
F1518::run($l2, ($l23 + 496) & 0xFFFFFFFF, $l43);
namespace\f94($l2, 1095738, 7);
F1496::run($l2, $l39, ($l23 + 312) & 0xFFFFFFFF, $l9, 8);
namespace\f94($l2, 1095772, 2);
goto B68;
B122:
if (((((int)(((namespace\__loadF64($l33 + 24)) > (0.0)))) === 0))) { goto B52; }
if ((((namespace\__loadF64($l33 + 32)) > (0.0)))) { goto B64; }
goto B52;
B121:
if (((((int)(((namespace\__loadF64($l33 + 24)) > (0.0)))) === 0))) { goto B52; }
if ((((namespace\__loadF64($l33 + 32)) > (0.0)))) { goto B65; }
goto B52;
B120:
$l43 = (namespace\__loadF64($l33 + 24));
if (((((int)(($l43 > (0.0)))) === 0))) { goto B52; }
$l42 = (namespace\__loadF64($l33 + 32));
if ((($l42 > (0.0)))) { goto B66; }
goto B52;
B119:
$l34 = (namespace\__loadI32($l33 + 40));
namespace\__storeI32($l23 + 308, $l34);
$l51 = (namespace\__loadF64($l33 + 32));
$l43 = (namespace\__loadF64($l33 + 24));
$l50 = (namespace\__loadF64($l33 + 16));
$l42 = (namespace\__loadF64($l33 + 8));
$l40 = (namespace\__loadI328U($l33 + 56));
$l48 = (namespace\__loadF64($l33 + 48));
F407::run($l3, $l2);
if ((($l48 <= (0.0)))) { goto B52; }
$l33 = $l34 >> (24 & 31);
if ((($l33 === 0))) { goto B52; }
if (((((int)(((\abs(($l43 - $l42))) <= (0.001)))) === 0))) { goto B1013; }
if ((((\abs(($l51 - $l50))) <= (0.001)))) { goto B52; }
B1013:
$l47 = $l42;
if ((($l42 < $l43))) { goto B1020; }
$l47 = $l42;
if ((($l43 != $l43))) { goto B1020; }
$l47 = $l43;
if ((($l42 != $l43))) { goto B1020; }
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l43))[1]) | (\unpack('q', \pack('e', $l42))[1]))))[1];
B1020:
$l49 = $l42;
if ((($l42 > $l43))) { goto B1032; }
$l49 = $l42;
if ((($l43 != $l43))) { goto B1032; }
$l49 = $l43;
if ((($l42 != $l43))) { goto B1032; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l43))[1]) & (\unpack('q', \pack('e', $l42))[1]))))[1];
B1032:
namespace\f94($l2, 1094942, 2);
F1509::run($l0, $l1, $l2, $l33);
F1520::run($l2, ($l23 + 308) & 0xFFFFFFFF);
$l52 = $l9 - $l50;
$t249 = $l40;
if ($t249 === 0) { goto B1051; } elseif ($t249 === 1) { goto B1048; } elseif ($t249 === 2) { goto B1049; } elseif ($t249 === 3) { goto B1050; } elseif ($t249 === 4) { goto B1047; } else { goto B1051; }
B1051:
F741::run($l2, $l48);
namespace\f94($l2, 1094863, 3);
F1519::run($l2, 2, $l48);
F1521::run($l2, $l42, $l52, $l43, $l9 - $l51);
goto B74;
B1050:
if ((($l48 < (2.25)))) { goto B76; }
goto B75;
B1049:
if ((($l48 < (2.25)))) { goto B78; }
goto B77;
B1048:
F741::run($l2, (($l48 > (0.5))) ? $l48 : (0.5));
namespace\f94($l2, 1095735, 10);
$l47 = (($l48 > (0.75))) ? $l48 : (0.75);
$l48 = $l9 - $l51;
F1521::run($l2, $l42, $l52 + $l47, $l43, $l48 + $l47);
F1521::run($l2, $l42, $l52 - $l47, $l43, $l48 - $l47);
goto B74;
B1047:
$l43 = \abs($l47);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l43))[1])))) { goto B74; }
if ((($l43 != (INF)))) { goto B79; }
goto B74;
B118:
$l40 = (namespace\__loadI32($l33 + 40));
namespace\__storeI32($l23 + 304, $l40);
$l47 = (namespace\__loadF64($l33 + 32));
$l49 = (namespace\__loadF64($l33 + 24));
$l42 = (namespace\__loadF64($l33 + 16));
$l48 = (namespace\__loadF64($l33 + 8));
$l34 = (namespace\__loadI328U($l33 + 56));
$l43 = (namespace\__loadF64($l33 + 48));
F407::run($l3, $l2);
if ((($l43 <= (0.0)))) { goto B52; }
$l33 = $l40 >> (24 & 31);
if ((($l33 === 0))) { goto B52; }
if ((($l34 < 2))) { goto B52; }
$l50 = $l49 - $l48;
$l51 = $l47 - $l42;
$l52 = sqrt((($l50 * $l50) + ($l51 * $l51)));
if ((($l52 <= (1.0E-6)))) { goto B52; }
if (((((int)(((\abs($l50)) >= (\abs($l51))))) === 0))) { goto B1114; }
$l51 = namespace\__fdiv($l51, $l52);
$l50 = namespace\__fdiv((-$l50), $l52);
if ((($l50 > (0.0)))) { goto B1113; }
goto B1112;
B1114:
$l50 = namespace\__fdiv($l50, $l52);
$l51 = namespace\__fdiv((-$l51), $l52);
if (((((int)(($l51 > (0.0)))) === 0))) { goto B1112; }
B1113:
$l50 = -$l50;
$l51 = -$l51;
B1112:
namespace\f94($l2, 1094942, 2);
F1509::run($l0, $l1, $l2, $l33);
$t268 = $l34;
if ($t268 === 0) { goto B1136; } elseif ($t268 === 1) { goto B1136; } elseif ($t268 === 2) { goto B1136; } elseif ($t268 === 3) { goto B1134; } elseif ($t268 === 4) { goto B1136; } elseif ($t268 === 5) { goto B1135; } elseif ($t268 === 6) { goto B1133; } elseif ($t268 === 7) { goto B1133; } elseif ($t268 === 8) { goto B1139; } elseif ($t268 === 9) { goto B1138; } else { goto B1136; }
B1139:
F1511::run(($l23 + 1024) & 0xFFFFFFFF, ($l23 + 304) & 0xFFFFFFFF);
goto B1137;
B1138:
F1078::run(($l23 + 1024) & 0xFFFFFFFF, ($l23 + 304) & 0xFFFFFFFF);
B1137:
namespace\__storeI32($l23 + 312, (namespace\__loadI32($l23 + 1024)));
F1518::run($l2, ($l23 + 312) & 0xFFFFFFFF, $l43);
namespace\f94($l2, 1095738, 7);
F1521::run($l2, $l48, $l9 - $l42, $l49, $l9 - $l47);
goto B80;
B1136:
F1518::run($l2, ($l23 + 304) & 0xFFFFFFFF, $l43);
F1519::run($l2, $l34, $l43);
F1521::run($l2, $l48, $l9 - $l42, $l49, $l9 - $l47);
goto B80;
B1135:
if (((((int)(($l43 < (1.5)))) === 0))) { goto B81; }
F1518::run($l2, ($l23 + 304) & 0xFFFFFFFF, $l43);
namespace\f94($l2, 1095738, 7);
F1521::run($l2, $l48, $l9 - $l42, $l49, $l9 - $l47);
goto B80;
B1134:
F1518::run($l2, ($l23 + 304) & 0xFFFFFFFF, $l43);
$l50 = (($l43 > (0.5))) ? $l43 : (0.5);
$l51 = $l50 * (3.0);
$l33 = (int)(($l43 >= (2.25)));
if ((($l33 === 0))) { goto B83; }
if ((($l52 > $l51))) { goto B84; }
goto B83;
B1133:
F1511::run(($l23 + 312) & 0xFFFFFFFF, ($l23 + 304) & 0xFFFFFFFF);
F1078::run(($l23 + 1024) & 0xFFFFFFFF, ($l23 + 304) & 0xFFFFFFFF);
$l33 = (namespace\__loadI32($l23 + 312));
$l40 = (namespace\__loadI32($l23 + 1024));
$l34 = (int)(($l34 === 6));
namespace\__storeI32($l23 + 960, ($l34) ? $l33 : $l40);
namespace\__storeI32($l23 + 1136, ($l34) ? $l40 : $l33);
F1518::run($l2, ($l23 + 960) & 0xFFFFFFFF, $l43 * (0.5));
namespace\f94($l2, 1095738, 7);
$l52 = $l43 * (0.25);
$l43 = $l52 * $l51;
$l50 = $l52 * $l50;
F1521::run($l2, $l48 + $l43, $l9 - ($l42 + $l50), $l49 + $l43, $l9 - ($l47 + $l50));
F1520::run($l2, ($l23 + 1136) & 0xFFFFFFFF);
F1521::run($l2, $l48 - $l43, $l9 - ($l42 - $l50), $l49 - $l43, $l9 - ($l47 - $l50));
goto B80;
B117:
F407::run($l3, $l2);
F1522::run($l0, $l1, $l2, ($l33 + 8) & 0xFFFFFFFF, $l9);
goto B52;
B116:
F1523::run($l0, $l1, $l2, $l3, ($l33 + 8) & 0xFFFFFFFF, $l9, $l10, $l11, $l22);
goto B52;
B115:
$l42 = (namespace\__loadF64($l33 + 32));
if (((((int)(($l42 > (0.0)))) === 0))) { goto B52; }
$l43 = (namespace\__loadF64($l33 + 40));
if ((($l43 > (0.0)))) { goto B67; }
goto B52;
B89:
$__bloodpdfEngineG0 = ($l23 + 1168) & 0xFFFFFFFF;
return;
B88:
namespace\f48(503956476, 16);
namespace\__trap();
B87:
namespace\f48(503956476, 33);
namespace\__trap();
B86:
namespace\f48(503956476, 530);
namespace\__trap();
B85:
namespace\f48(503956476, 649);
namespace\__trap();
B84:
$l53 = 2.0;
$l50 = \floor(((namespace\__fdiv(($l52 + $l50), $l51)) + (0.5)));
if ((($l50 < (2.0)))) { goto B1229; }
if ((($l50 != $l50))) { goto B1229; }
$l53 = $l50;
if ((($l50 != (2.0)))) { goto B1229; }
$l53 = 2.0;
B1229:
$l51 = namespace\__fdiv($l52, (($l53 + $l53) + ($l53 + (-1.0))));
$l53 = $l51 + $l51;
goto B82;
B83:
$l54 = $l50 + $l50;
$l53 = ($l33) ? $l54 : $l51;
$l51 = ($l33) ? $l43 : $l54;
if (((((int)(($l52 > ($l50 * (6.0))))) === 0))) { goto B82; }
$l54 = \floor(((namespace\__fdiv(($l52 + $l54), ($l50 * (5.0)))) + (0.5)));
if (((((int)(($l54 >= (2.0)))) === 0))) { goto B82; }
$l51 = namespace\__fdiv(($l52 - ($l53 * $l54)), ($l54 + (-1.0)));
if ((($l50 > $l51))) { goto B1252; }
if ((($l51 != $l51))) { goto B1252; }
if ((($l50 != $l51))) { goto B82; }
$l51 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l51))[1]) & (\unpack('q', \pack('e', $l50))[1]))))[1];
goto B82;
B1252:
$l51 = $l50;
B82:
if (((((int)(($l43 < (2.25)))) === 0))) { goto B1265; }
if (((((int)(((\abs(($l48 - $l49))) < (0.001)))) === 0))) { goto B1268; }
F1517::run($l2, ($l23 + 304) & 0xFFFFFFFF);
$l49 = $l42;
if ((($l42 < $l47))) { goto B1273; }
$l49 = $l42;
if ((($l47 != $l47))) { goto B1273; }
$l49 = $l47;
if ((($l42 != $l47))) { goto B1273; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l42))[1]))))[1];
B1273:
$l49 = $l9 - $l49;
if ((($l42 > $l47))) { goto B1285; }
if ((($l47 != $l47))) { goto B1285; }
if ((($l42 == $l47))) { goto B1290; }
$l42 = $l47;
goto B1285;
B1290:
$l42 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l42))[1]))))[1];
B1285:
F1524::run($l2, $l48 + ($l43 * (-0.5)), $l49, $l9 - $l42, $l43, $l53, $l51);
goto B80;
B1268:
if (((((int)(((\abs(($l42 - $l47))) < (0.001)))) === 0))) { goto B1265; }
F1517::run($l2, ($l23 + 304) & 0xFFFFFFFF);
$l47 = $l48;
if ((($l48 < $l49))) { goto B1305; }
$l47 = $l48;
if ((($l49 != $l49))) { goto B1305; }
$l47 = $l49;
if ((($l48 != $l49))) { goto B1305; }
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) | (\unpack('q', \pack('e', $l48))[1]))))[1];
B1305:
if ((($l48 > $l49))) { goto B1316; }
if ((($l49 != $l49))) { goto B1316; }
if ((($l48 == $l49))) { goto B1321; }
$l48 = $l49;
goto B1316;
B1321:
$l48 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l48))[1]))))[1];
B1316:
F1525::run($l2, $l47, $l48, ($l9 - $l42) + ($l43 * (-0.5)), $l43, $l53, $l51);
goto B80;
B1265:
F1526::run($l2, $l53, $l51);
F1521::run($l2, $l48, $l9 - $l42, $l49, $l9 - $l47);
goto B80;
B81:
$l53 = 1.0;
$l52 = \floor((namespace\__fdiv(((\floor((($l43 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l52 < (1.0)))) { goto B1337; }
if ((($l52 != $l52))) { goto B1337; }
$l53 = $l52;
if ((($l52 != (1.0)))) { goto B1337; }
$l53 = 1.0;
B1337:
$l52 = $l53 * (0.75);
F1518::run($l2, ($l23 + 304) & 0xFFFFFFFF, $l52);
namespace\f94($l2, 1095738, 7);
$l52 = ($l43 - $l52) * (0.5);
$l43 = $l51 * $l52;
$l50 = $l50 * $l52;
F1521::run($l2, $l48 + $l43, $l9 - ($l42 + $l50), $l49 + $l43, $l9 - ($l47 + $l50));
F1521::run($l2, $l48 - $l43, $l9 - ($l42 - $l50), $l49 - $l43, $l9 - ($l47 - $l50));
B80:
namespace\f94($l2, 1095802, 2);
goto B52;
B79:
$l43 = \abs($l49);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l43))[1])))) { goto B74; }
if ((($l43 == (INF)))) { goto B74; }
if ((namespace\__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l48))[1]) & 9223372036854775807)))) { goto B74; }
if (((((int)(($l49 > $l47))) === 0))) { goto B74; }
if ((((\abs($l48)) == (INF)))) { goto B74; }
$l50 = 1.0;
$l43 = \floor((($l48 * (1.3333333333333333)) + (0.5)));
if ((($l43 < (1.0)))) { goto B1372; }
if ((($l43 != $l43))) { goto B1372; }
$l50 = $l43;
if ((($l43 != (1.0)))) { goto B1372; }
$l50 = 1.0;
B1372:
$l43 = $l48 * (3.666667);
$l42 = (($l43 > (3.6))) ? $l43 : (3.6);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l42))[1])))) { goto B74; }
if (((((int)(($l42 <= (1000000000000.0)))) === 0))) { goto B74; }
if ((($l42 == (INF)))) { goto B74; }
$l43 = namespace\__fdiv($l47, $l42);
if (((((int)(((\abs($l43)) < (1000000000000.0)))) === 0))) { goto B74; }
if (((((int)(((\abs((namespace\__fdiv($l49, $l42)))) < (1000000000000.0)))) === 0))) { goto B74; }
$l50 = $l50 * (0.75);
$l48 = $l48 * (1.61);
$l48 = ((($l48 > (1.4))) ? $l48 : (1.4)) * (1.3333);
$l51 = ($l50 + $l48) * (2.5);
F1527::run($l2, $l47, $l52 + ($l51 * (-0.5)), $l49 - $l47, $l51, 1226168);
F741::run($l2, $l50);
namespace\f94($l2, 1095704, 18);
$l38 = namespace\__sat_s64((\floor($l43)));
$l43 = $l42 * ((float)$l38);
F411::run($l2, $l43, $l52, 1245296);
$l50 = $l42 * (0.667);
$l51 = $l42 * (0.333);
$l49 = $l49 + $l42;
$l53 = -$l48;
$l34 = ($l38 & 0xFFFFFFFF);
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l43 < $l49))) === 0))) { goto B1412; }
if ((($l33 > 4095))) { goto B1412; }
$l47 = $l52 + (($l34 & 1) ? $l53 : $l48);
F411::run($l2, $l51 + $l43, $l47, 1245176);
F411::run($l2, $l50 + $l43, $l47, 1245176);
$l43 = $l42 + $l43;
F411::run($l2, $l43, $l52, 1245224);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l34 = $l34 ^ 1;
continue 1;
}
B1412:
namespace\f94($l2, 1095772, 2);
goto B74;
B78:
if (((((int)(((\abs(($l50 - $l51))) < (0.001)))) === 0))) { goto B77; }
$l43 = 1.0;
$l42 = \floor((($l48 * (1.3333333333333333)) + (0.5)));
if ((($l42 < (1.0)))) { goto B1435; }
$l43 = $l42;
if ((($l42 != (1.0)))) { goto B1435; }
$l43 = 1.0;
B1435:
F1517::run($l2, ($l23 + 308) & 0xFFFFFFFF);
$l51 = 0.1;
$l43 = $l43 * (0.75);
$l42 = $l43 + $l43;
if ((($l42 < (0.1)))) { goto B1446; }
if ((($l42 != $l42))) { goto B1446; }
$l51 = $l42;
if ((($l42 != (0.1)))) { goto B1446; }
$l51 = 0.1;
B1446:
$l50 = $l43 * (0.5);
$l52 = $l52 - $l50;
$l38 = \unpack('q', \pack('e', $l43))[1];
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((($l50 + $l47) <= $l49))) === 0))) { goto B74; }
if ((($l33 > 4095))) { goto B74; }
$l48 = $l43;
$l42 = $l49 - $l47;
if ((($l43 < $l42))) { goto B1469; }
$l48 = $l43;
if ((($l42 != $l42))) { goto B1469; }
if ((($l43 == $l42))) { goto B1476; }
$l48 = $l42;
goto B1469;
B1476:
$l48 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l42))[1]) | $l38)))[1];
B1469:
F1527::run($l2, $l47, $l52, $l48, $l43, 1241448);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l47 = $l51 + $l47;
continue 1;
}
B77:
F741::run($l2, $l48);
namespace\f94($l2, 1094863, 3);
F1519::run($l2, 4, $l48);
F1521::run($l2, $l42, $l52, $l43, $l9 - $l51);
goto B74;
B76:
if (((((int)(((\abs(($l50 - $l51))) < (0.001)))) === 0))) { goto B75; }
$l43 = 1.0;
$l42 = \floor((($l48 * (1.3333333333333333)) + (0.5)));
if ((($l42 < (1.0)))) { goto B1499; }
$l43 = $l42;
if ((($l42 != (1.0)))) { goto B1499; }
$l43 = 1.0;
B1499:
$l43 = $l43 * (0.75);
$l48 = $l43 * (3.0);
$l42 = $l43 + $l43;
$l50 = $l49 - $l47;
if (((((int)(($l50 > ($l43 * (6.0))))) === 0))) { goto B1511; }
$l51 = \floor(((namespace\__fdiv(($l50 + $l42), ($l43 * (5.0)))) + (0.5)));
if (((((int)(($l51 >= (2.0)))) === 0))) { goto B1511; }
$l42 = $l43;
$l50 = namespace\__fdiv(($l50 - ($l48 * $l51)), ($l51 + (-1.0)));
if ((($l43 > $l50))) { goto B1511; }
$l42 = $l43;
if ((($l50 != $l50))) { goto B1511; }
if ((($l43 == $l50))) { goto B1525; }
$l42 = $l50;
goto B1511;
B1525:
$l42 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l43))[1]))))[1];
B1511:
F1517::run($l2, ($l23 + 308) & 0xFFFFFFFF);
F1525::run($l2, $l47, $l49, $l52 + ($l43 * (-0.5)), $l43, $l48, $l42);
goto B74;
B75:
F741::run($l2, $l48);
namespace\f94($l2, 1094863, 3);
F1519::run($l2, 3, $l48);
F1521::run($l2, $l42, $l52, $l43, $l9 - $l51);
B74:
namespace\f94($l2, 1095802, 2);
goto B52;
B73:
$l60 = $l53;
B72:
$l62 = $l56;
B71:
$l53 = $l57 - $l52;
$l54 = $l9 - $l54;
$l55 = $l52 + $l48;
$l52 = $l9 - $l59;
if ((($l43 < (2.25)))) { goto B1553; }
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = $l33 & 255;
if ((($l34 > 3))) { goto B68; }
F1528::run($l2, $l33, $l42, $l50, $l51, $l47, $l55, $l53, $l52, $l54);
if ((($l34 > 1))) { goto B1564; }
F1526::run($l2, $l62, $l61);
$l43 = $l9 - (($l33 & 255) ? $l58 : $l49);
F1521::run($l2, $l42, $l43, $l50, $l43);
goto B1563;
B1564:
F1526::run($l2, $l56, $l60);
$l43 = ((($l33 & 255) === 2)) ? $l48 : $l57;
F1521::run($l2, $l43, $l51, $l43, $l47);
B1563:
$l33 = ($l33 + 1) & 0xFFFFFFFF;
namespace\f94($l2, 1095802, 2);
continue 1;
}
B1553:
F1517::run($l2, ($l23 + 496) & 0xFFFFFFFF);
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l33 & 255) > 3))) { goto B68; }
if ((($l40 === 255))) { goto B1587; }
F1528::run($l2, $l33, $l42, $l50, $l51, $l47, $l55, $l53, $l52, $l54);
B1587:
$l39 = $l33 & 255;
if ((($l39 > 1))) { goto B1593; }
$l48 = ($l39) ? $l47 : $l52;
if ((($l34 !== 4))) { goto B1598; }
F1529::run($l2, 1, 1, $l42, $l50, $l48, $l43, $l43, $l43);
goto B1592;
B1598:
F1525::run($l2, $l42, $l50, $l48, $l43, $l62, $l61);
goto B1592;
B1593:
$l48 = (($l39 === 2)) ? $l42 : $l53;
if ((($l34 === 4))) { goto B1608; }
F1524::run($l2, $l48, $l51, $l47, $l43, $l56, $l60);
goto B1592;
B1608:
F1529::run($l2, 0, 1, $l52, $l47, $l48, $l43, $l43, $l43);
B1592:
$l33 = ($l33 + 1) & 0xFFFFFFFF;
if ((($l40 === 255))) { continue 1; }
namespace\f94($l2, 1095802, 2);
continue 1;
}
B70:
if (((F1495::run(($l23 + 312) & 0xFFFFFFFF)) & 1)) { goto B1623; }
if ((((int)(($l34 !== 3))) & ($l37 ^ 1))) { goto B1623; }
$l66 = (namespace\__loadF32($l23 + 356));
$l33 = (int)(($l66 < (0.0)));
$l51 = $l66;
$l66 = (namespace\__loadF32($l23 + 344));
$l40 = (int)(($l66 < (0.0)));
$l52 = $l66;
$l55 = 0.0;
$l56 = 0.0;
$l48 = (namespace\__loadF64($l23 + 312));
$l49 = (namespace\__loadF64($l23 + 320));
$l50 = ($l42 - $l48) - $l49;
if (((((int)(($l50 >= (0.0)))) === 0))) { goto B1639; }
$l56 = $l50;
if ((($l50 != (0.0)))) { goto B1639; }
$l56 = 0.0;
B1639:
$l66 = (namespace\__loadF32($l23 + 352));
$l37 = (int)(($l66 < (0.0)));
$l53 = $l66;
$l66 = (namespace\__loadF32($l23 + 348));
$l44 = (int)(($l66 < (0.0)));
$l54 = $l66;
$l50 = (namespace\__loadF64($l23 + 336));
$l51 = ($l33) ? $l50 : $l51;
$l52 = ($l40) ? $l48 : $l52;
$t360 = namespace\__loadF64($l23 + 328);
$t361 = $l42 - $l50;
$l42 = $t360;
$l60 = $t361 - $l42;
if (((((int)(($l60 >= (0.0)))) === 0))) { goto B1664; }
$l55 = $l60;
if ((($l60 != (0.0)))) { goto B1664; }
$l55 = 0.0;
B1664:
$l53 = ($l37) ? $l42 : $l53;
$l54 = ($l44) ? $l49 : $l54;
$l60 = $l56 + $l55;
$l55 = 0.0;
$l56 = 0.0;
$l61 = ($l47 - $l52) - $l51;
if (((((int)(($l61 >= (0.0)))) === 0))) { goto B1681; }
$l56 = $l61;
if ((($l61 != (0.0)))) { goto B1681; }
$l56 = 0.0;
B1681:
$l56 = $l60 + $l56;
$l47 = ($l47 - $l54) - $l53;
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B1691; }
$l55 = $l47;
if ((($l47 != (0.0)))) { goto B1691; }
$l55 = 0.0;
B1691:
$l47 = ($l52 * $l52) + ($l48 * $l48);
$t368 = ($l56 + $l55) + ((sqrt(($l47 + $l47))) * (0.7853981633974483));
$l47 = ($l54 * $l54) + ($l49 * $l49);
$l42 = ($l53 * $l53) + ($l42 * $l42);
$t369 = ($t368 + ((sqrt(($l47 + $l47))) * (0.7853981633974483))) + ((sqrt(($l42 + $l42))) * (0.7853981633974483));
$l42 = ($l51 * $l51) + ($l50 * $l50);
$l42 = $t369 + ((sqrt(($l42 + $l42))) * (0.7853981633974483));
if ((($l34 !== 3))) { goto B1710; }
if (((((int)(($l43 >= (2.25)))) === 0))) { goto B1709; }
$l47 = 4.0;
$l43 = \floor(((namespace\__fdiv($l42, ($l43 * (3.0)))) + (0.5)));
if ((($l43 < (4.0)))) { goto B1716; }
if ((($l43 != $l43))) { goto B1716; }
$l47 = $l43;
if ((($l43 != (4.0)))) { goto B1716; }
$l47 = 4.0;
B1716:
$l43 = namespace\__fdiv($l42, ($l47 * (3.0)));
$l47 = $l43 + $l43;
goto B1708;
B1710:
$l47 = 4.0;
$l43 = \floor(((namespace\__fdiv($l42, ($l43 + $l43))) + (0.5)));
if ((($l43 < (4.0)))) { goto B1732; }
if ((($l43 != $l43))) { goto B1732; }
$l47 = $l43;
if ((($l43 != (4.0)))) { goto B1732; }
$l47 = 4.0;
B1732:
namespace\f94($l2, 1094573, 7);
F741::run($l2, namespace\__fdiv($l42, $l47));
namespace\f94($l2, 1095739, 6);
goto B1707;
B1709:
$l48 = 4.0;
$l47 = \floor((namespace\__fdiv($l42, ($l43 * (5.0)))));
if ((($l47 < (4.0)))) { goto B1749; }
if ((($l47 != $l47))) { goto B1749; }
$l48 = $l47;
if ((($l47 != (4.0)))) { goto B1749; }
$l48 = 4.0;
B1749:
$l47 = $l43 * (3.0);
$l42 = namespace\__fdiv(($l42 - ($l47 * $l48)), $l48);
if ((($l43 > $l42))) { goto B1708; }
if ((($l42 != $l42))) { goto B1708; }
if ((($l43 == $l42))) { goto B1766; }
$l43 = $l42;
goto B1708;
B1766:
$l43 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l42))[1]) & (\unpack('q', \pack('e', $l43))[1]))))[1];
B1708:
F1526::run($l2, $l47, $l43);
B1707:
F1496::run($l2, $l39, ($l23 + 312) & 0xFFFFFFFF, $l9, 8);
namespace\f94($l2, 1095772, 2);
goto B68;
B1623:
F1519::run($l2, $l34, $l43);
F1496::run($l2, $l39, ($l23 + 312) & 0xFFFFFFFF, $l9, 8);
namespace\f94($l2, 1095772, 2);
goto B68;
B69:
$l47 = 1.0;
$l42 = \floor((namespace\__fdiv(((\floor((($l43 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l42 < (1.0)))) { goto B1786; }
if ((($l42 != $l42))) { goto B1786; }
$l47 = $l42;
if ((($l42 != (1.0)))) { goto B1786; }
$l47 = 1.0;
B1786:
$l42 = $l47 * (0.75);
$l43 = ($l43 - $l42) * (0.5);
F1514::run(($l23 + 1136) & 0xFFFFFFFF, $l39, $l43);
$l47 = -$l43;
F1514::run(($l23 + 1104) & 0xFFFFFFFF, $l39, $l47);
F1518::run($l2, ($l23 + 496) & 0xFFFFFFFF, $l42);
namespace\f94($l2, 1095738, 7);
F1515::run(($l23 + 1024) & 0xFFFFFFFF, ($l23 + 312) & 0xFFFFFFFF, $l43);
F1496::run($l2, ($l23 + 1136) & 0xFFFFFFFF, ($l23 + 1024) & 0xFFFFFFFF, $l9, 8);
namespace\f94($l2, 1095772, 2);
if (((((int)(((namespace\__loadF64($l23 + 1120)) > (0.0)))) === 0))) { goto B68; }
if (((((int)(((namespace\__loadF64($l23 + 1128)) > (0.0)))) === 0))) { goto B68; }
F1515::run(($l23 + 960) & 0xFFFFFFFF, ($l23 + 312) & 0xFFFFFFFF, $l47);
F1496::run($l2, ($l23 + 1104) & 0xFFFFFFFF, ($l23 + 960) & 0xFFFFFFFF, $l9, 8);
namespace\f94($l2, 1095772, 2);
B68:
namespace\f94($l2, 1095802, 2);
goto B52;
B67:
$l47 = (namespace\__loadF64($l33 + 24));
$l48 = (namespace\__loadF64($l33 + 16));
$l40 = (namespace\__loadI32($l33 + 8));
if ((((namespace\__loadI32($l1 + 268)) === 0))) { goto B1826; }
$t396 = namespace\__loadI64($l1 + 224);
$l38 = (\is_int($v64 = $t396 + 1) ? $v64 : namespace\__add64($t396, 1));
$l33 = (namespace\__loadI32($l1 + 216));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
if ((($l38 === 0))) { goto B1834; }
$l34 = (namespace\__loadI32($l33));
$l33 = ($l33 + 4) & 0xFFFFFFFF;
if ((($l34 !== $l40))) { continue 1; }
goto B1826;
}
B1834:
namespace\__storeI32((namespace\f69($l30, 4, 1007912953)), $l40);
B1826:
F407::run($l3, $l2);
namespace\f94($l2, 1094942, 2);
F1530::run($l2, $l42);
namespace\f94($l2, 1094828, 5);
F1530::run($l2, $l43);
namespace\f95($l2, 32);
F1530::run($l2, $l48);
namespace\f95($l2, 32);
F1530::run($l2, ($l9 - $l47) - $l43);
namespace\f94($l2, 1055717, 7);
F738::run($l2, $l40);
namespace\f94($l2, 1095775, 6);
goto B52;
B66:
$l34 = ($l33 + 40) & 0xFFFFFFFF;
$l40 = ($l33 + 8) & 0xFFFFFFFF;
$l38 = (namespace\__loadI64($l33 + 112));
if ((($l38 !== 1))) { goto B1867; }
$t404 = namespace\__loadI32($l33 + 104);
F1507::run($l0, $l1, $l2, $l3, $l40, $l34, ($t404 + 32) & 0xFFFFFFFF, $l9);
goto B52;
B1867:
if ((($l38 === 0))) { goto B52; }
$l51 = (namespace\__loadF64($l33 + 16));
$l50 = (namespace\__loadF64($l33 + 8));
$t408 = namespace\__loadI32($l33 + 104);
$t409 = namespace\__loadI328U($l33 + 154);
F1531::run(($l23 + 1024) & 0xFFFFFFFF, $t408, $l38, $t409, 1.0);
$l38 = (namespace\__loadI64($l23 + 1032));
if ((((1 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1887; }
if (((((int)(((namespace\__loadI64($l23 + 1040)) === 0))) === 0))) { goto B1886; }
goto B52;
B1887:
$l47 = (namespace\__loadF64($l33 + 144));
$l47 = ((namespace\__loadI328U($l33 + 153))) ? ($l42 * $l47) : $l47;
$l48 = (namespace\__loadF64($l33 + 136));
$l53 = ((namespace\__loadI328U($l33 + 152))) ? ($l43 * $l48) : $l48;
$l48 = \abs($l53);
$l49 = $l43 - $l53;
$l52 = \abs($l49);
if ((($l48 > $l52))) { goto B1901; }
if ((($l49 != $l49))) { goto B1901; }
if ((($l48 == $l52))) { goto B1913; }
$l48 = $l52;
goto B1901;
B1913:
$l48 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l52))[1]) & (\unpack('q', \pack('e', $l48))[1]))))[1];
B1901:
$l49 = \abs($l47);
$l52 = $l42 - $l47;
$l54 = \abs($l52);
if ((($l49 > $l54))) { goto B1921; }
if ((($l52 != $l52))) { goto B1921; }
if ((($l49 == $l54))) { goto B1929; }
$l49 = $l54;
goto B1921;
B1929:
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l54))[1]) & (\unpack('q', \pack('e', $l49))[1]))))[1];
B1921:
$l48 = (F945::run($l48, $l49)) + (2.0);
if (((((int)(($l48 <= (0.1)))) === 0))) { goto B1885; }
if ((((namespace\__loadI64($l23 + 1040)) === 0))) { goto B52; }
B1886:
namespace\f80((namespace\__loadI6432U($l23 + 1024)));
goto B52;
B1885:
$l39 = (namespace\__loadI32($l23 + 1024));
$l49 = (namespace\__loadF64($l33 + 128));
$l52 = $l53 + $l50;
$l47 = $l9 - ($l51 + $l47);
$l33 = (F1532::run($l0, $l39, $l38, $l49, $l52, $l47, $l48, 0));
F931::run(($l23 + 1104) & 0xFFFFFFFF, $l39, $l38);
if ((((namespace\__loadI328U($l23 + 1104)) !== 1))) { goto B1960; }
if ((((namespace\__loadI64($l23 + 1040)) === 0))) { goto B1964; }
namespace\f80($l39);
B1964:
$l39 = (namespace\__loadI32($l1 + 128));
namespace\__storeI32((namespace\f69($l28, 4, 3804613169)), $l33);
$l38 = 0;
goto B1959;
B1960:
if ((((namespace\__loadI328U($l23 + 1105)) !== 1))) { goto B1977; }
if ((((namespace\__loadI64($l23 + 1040)) === 0))) { goto B1981; }
namespace\f80($l39);
B1981:
$l39 = (namespace\__loadI32($l1 + 128));
namespace\__storeI32((namespace\f69($l28, 4, 3804613169)), $l33);
$t444 = namespace\__loadI328U($l23 + 1106);
$l38 = ((F932::run($l0, $l1, namespace\__fdiv(((float)$t444), (255.0)), 1.0)) << (32 & 63)) | 1;
goto B1959;
B1977:
namespace\__zero24($l23 + 960);
$l51 = ($l9 - $l51) - $l42;
$l43 = $l43 + $l50;
$l42 = $l42 + $l51;
F1167::run(($l23 + 960) & 0xFFFFFFFF, $l50, $l51, $l43, $l42);
F410::run(($l23 + 960) & 0xFFFFFFFF, 1221568, $l33);
namespace\f94(($l23 + 960) & 0xFFFFFFFF, 1068845, 6);
F1068::run(($l23 + 1136) & 0xFFFFFFFF, 1221592);
$l37 = (namespace\__loadI32($l23 + 960));
$l35 = (namespace\__loadI64($l23 + 968));
$l44 = (namespace\__loadI32($l23 + 1136));
$l41 = (namespace\__loadI64($l23 + 1144));
$l33 = (F409::run($l0, (($l35 === 0)) ? 1299584 : $l37, $l35, (($l41 === 0)) ? 1299584 : $l44, $l41, 0));
if ((((namespace\__loadI64($l23 + 1152)) === 0))) { goto B2016; }
namespace\f80($l44);
B2016:
if ((((namespace\__loadI64($l23 + 976)) === 0))) { goto B2022; }
namespace\f80($l37);
B2022:
$l35 = (namespace\__loadI64($l1 + 176));
namespace\__storeI32((namespace\f69($l29, 4, 3804613169)), $l33);
$l37 = 1;
$l33 = (F1532::run($l0, $l39, $l38, $l49, $l52, $l47, $l48, 1));
if ((((namespace\__loadI64($l23 + 1040)) === 0))) { goto B2035; }
namespace\f80($l39);
B2035:
$l39 = 0;
namespace\__storeI328($l23 + 312, 0);
$l38 = ((F935::run($l0, $l1, $l33, $l50, $l51, $l43, $l42, ($l23 + 312) & 0xFFFFFFFF)) << (32 & 63)) | 1;
$l33 = ($l35 & 0xFFFFFFFF);
goto B1958;
B1959:
$l33 = 0;
$l37 = 0;
B1958:
namespace\__storeI328($l23 + 72, 0);
F1533::run($l0, $l1, $l2, $l3, $l40, $l34, $l9, $l39, ($l38 & 0xFFFFFFFF), (((($l38 >> 32) & 4294967295)) & 0xFFFFFFFF), ($l23 + 72) & 0xFFFFFFFF, $l37, $l33, 8);
goto B52;
B65:
$l40 = ($l33 + 40) & 0xFFFFFFFF;
$l34 = ($l33 + 8) & 0xFFFFFFFF;
$l38 = (namespace\__loadI64((($l33 + 168) & 0xFFFFFFFF)));
if ((($l38 !== 1))) { goto B2057; }
$t463 = namespace\__loadI32($l33 + 160);
F1507::run($l0, $l1, $l2, $l3, $l34, $l40, ($t463 + 32) & 0xFFFFFFFF, $l9);
goto B52;
B2057:
F943::run(($l23 + 312) & 0xFFFFFFFF, $l0, $l1, $l34, $l9, ($l33 + 104) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI328U($l23 + 312)) !== 1))) { goto B2067; }
namespace\__copy($__bloodpdfEngineM, ($l23 + 408) & 0xFFFFFFFF, $l31, 88);
$t466 = namespace\__loadI32($l23 + 488);
$t467 = namespace\__loadI328U($l23 + 480);
$t468 = namespace\__loadI32($l23 + 484);
F1533::run($l0, $l1, $l2, $l3, $l34, $l40, $l9, $t466, $t467, $t468, ($l23 + 408) & 0xFFFFFFFF, 0, 0, 8);
goto B52;
B2067:
if ((($l38 === 0))) { goto B52; }
$t470 = namespace\__loadI32($l33 + 160);
F1507::run($l0, $l1, $l2, $l3, $l34, $l40, ((($t470 + (namespace\__mul32((($l38 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF, $l9);
goto B52;
B64:
$l40 = ($l33 + 104) & 0xFFFFFFFF;
$l39 = ($l33 + 40) & 0xFFFFFFFF;
$l34 = ($l33 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l33 + 112)) !== 1))) { goto B2087; }
$t473 = namespace\__loadI32($l40);
F1507::run($l0, $l1, $l2, $l3, $l34, $l39, ($t473 + 32) & 0xFFFFFFFF, $l9);
goto B52;
B2087:
F1493::run(($l23 + 312) & 0xFFFFFFFF, $l0, $l1, $l34, $l9, $l40);
if ((((namespace\__loadI328U($l23 + 312)) !== 1))) { goto B52; }
namespace\__storeI328($l23 + 128, 0);
$t476 = namespace\__loadI32($l23 + 352);
$t477 = namespace\__loadI328U($l23 + 336);
$t478 = namespace\__loadI32($l23 + 340);
F1533::run($l0, $l1, $l2, $l3, $l34, $l39, $l9, $t476, $t477, $t478, ($l23 + 128) & 0xFFFFFFFF, 0, 0, 4);
goto B52;
B63:
$l6 = $l41;
goto B52;
B62:
namespace\f94($l2, 1094975, 4);
goto B52;
B61:
$l34 = ($l33 + 40) & 0xFFFFFFFF;
F1510::run(($l23 + 312) & 0xFFFFFFFF, $l34, $l43, $l42);
$l42 = (namespace\__loadF64($l23 + 312));
$l43 = (namespace\__loadF64($l23 + 320));
if ((($l42 > $l43))) { goto B2114; }
if ((($l43 != $l43))) { goto B2114; }
if ((($l42 == $l43))) { goto B2123; }
$l42 = $l43;
goto B2114;
B2123:
$l42 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l43))[1]) & (\unpack('q', \pack('e', $l42))[1]))))[1];
B2114:
$l43 = (namespace\__loadF64($l23 + 328));
$l47 = (namespace\__loadF64($l23 + 336));
if ((($l43 > $l47))) { goto B2131; }
if ((($l47 != $l47))) { goto B2131; }
if ((($l43 == $l47))) { goto B2140; }
$l43 = $l47;
goto B2131;
B2140:
$l43 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l43))[1]))))[1];
B2131:
$l33 = ($l33 + 8) & 0xFFFFFFFF;
if ((($l42 > $l43))) { goto B2149; }
if ((($l43 != $l43))) { goto B2149; }
if ((($l42 == $l43))) { goto B2154; }
$l42 = $l43;
goto B2149;
B2154:
$l42 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l43))[1]) & (\unpack('q', \pack('e', $l42))[1]))))[1];
B2149:
F1496::run($l2, $l33, $l34, $l9, (($l42 <= (2.5))) ? 2 : 4);
B60:
namespace\f94($l2, 1094975, 4);
goto B52;
B59:
$l67 = (namespace\__loadI64((($l33 + 24) & 0xFFFFFFFF)));
if ((($l67 === 0))) { goto B58; }
$l39 = (namespace\__loadI32($l33 + 16));
$l33 = (F1500::run($l0, $l1, $l39, $l67, $l40, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22));
namespace\f94($l2, 1094942, 2);
F1501::run($l2, $l33);
$l34 = (($l34 * 624) & 0xFFFFFFFF);
$l33 = ($l24 + $l34) & 0xFFFFFFFF;
$l40 = 1;
$l41 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l38 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l38 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2187; }
$l68 = $l7;
goto B2186;
B2187:
if ((($l5 === $l38))) { goto B2182; }
$t499 = ((namespace\__loadI328U($l33)) + 4294967287) & 0xFFFFFFFF;
if ($t499 === 0) { goto B2196; } elseif ($t499 === 1) { goto B2195; } else { goto B2185; }
B2196:
$l40 = ($l40 + 1) & 0xFFFFFFFF;
if (($l40)) { goto B2185; }
namespace\f45(503956476, 291);
namespace\__trap();
B2195:
$l40 = ($l40 + 4294967295) & 0xFFFFFFFF;
if (($l40)) { goto B2185; }
$l68 = $l38;
B2186:
$l38 = ((($l7 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN))) ? $l7 : $l38;
$l35 = ((($l41 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN))) ? $l38 : $l41;
$l39 = (F1534::run($l39, $l67));
$l38 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l35 === $l38))) { goto B57; }
if ((($l5 === $l38))) { goto B2222; }
$l33 = ($l4 + $l34) & 0xFFFFFFFF;
$l40 = (namespace\__loadI328U((($l33 + 624) & 0xFFFFFFFF)));
$t506 = ($l40 + 4294967282) & 0xFFFFFFFF;
if ($t506 === 0) { goto B2228; } elseif ($t506 === 1) { goto B2221; } elseif ($t506 === 2) { goto B2228; } else { goto B2229; }
B2229:
$t507 = ($l40 + 4294967272) & 0xFFFFFFFF;
if ($t507 === 0) { goto B2227; } elseif ($t507 === 1) { goto B2221; } elseif ($t507 === 2) { goto B2228; } else { goto B2226; }
B2228:
if (((($l39 & 1) === 0))) { goto B2221; }
goto B2225;
B2227:
if ((((namespace\__loadI328U((($l33 + 952) & 0xFFFFFFFF))) === 0))) { goto B2243; }
$t511 = namespace\__loadI32((($l33 + 960) & 0xFFFFFFFF));
$l67 = (namespace\__loadI64((($l33 + 968) & 0xFFFFFFFF)));
if (((F1535::run((($l67 === 0)) ? 1299584 : $t511, $l67)) & 1)) { goto B2225; }
B2243:
if ((((namespace\__loadI328U((($l33 + 1032) & 0xFFFFFFFF))) === 0))) { goto B2254; }
$t517 = namespace\__loadI32((($l33 + 1040) & 0xFFFFFFFF));
$l67 = (namespace\__loadI64((($l33 + 1048) & 0xFFFFFFFF)));
if (((F1535::run((($l67 === 0)) ? 1299584 : $t517, $l67)) & 1)) { goto B2225; }
B2254:
if ((((namespace\__loadI328U((($l33 + 632) & 0xFFFFFFFF))) === 0))) { goto B2265; }
$t523 = namespace\__loadI32((($l33 + 696) & 0xFFFFFFFF));
$l67 = (namespace\__loadI64((($l33 + 704) & 0xFFFFFFFF)));
if (((F1535::run((($l67 === 0)) ? 1299584 : $t523, $l67)) & 1)) { goto B2225; }
B2265:
if ((((namespace\__loadI328U((($l33 + 792) & 0xFFFFFFFF))) === 0))) { goto B2221; }
$t529 = namespace\__loadI32((($l33 + 856) & 0xFFFFFFFF));
$l67 = (namespace\__loadI64((($l33 + 864) & 0xFFFFFFFF)));
if (((F1535::run((($l67 === 0)) ? 1299584 : $t529, $l67)) & 1)) { goto B2225; }
goto B2221;
B2226:
if ((($l40 !== 9))) { goto B2221; }
B2225:
if ((!(($l38 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B57; }
F1536::run($l0, $l1, $l2, $l4, $l5, $l41, $l68, 1.0, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = (\is_int($v64 = $l68 + -1) ? $v64 : namespace\__add64($l68, -1));
goto B57;
B2222:
namespace\f48(1984834427, 5);
namespace\__trap();
B2221:
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
$l34 = ($l34 + 624) & 0xFFFFFFFF;
continue 1;
}
B2185:
$l33 = ($l33 + 624) & 0xFFFFFFFF;
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
continue 1;
}
B2182:
namespace\f48(503956476, 286);
namespace\__trap();
B58:
namespace\f94($l2, 1094942, 2);
B57:
F408::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
goto B52;
B56:
F1536::run($l0, $l1, $l2, $l4, $l5, $l35, $l38, $l43, $l34, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l38;
goto B52;
B55:
F1536::run($l0, $l1, $l2, $l4, $l5, $l35, $l38, $l43, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l38;
goto B52;
B54:
namespace\__storeI64($l23 + 296, 0);
namespace\__storeI64($l23 + 288, 0);
namespace\__storeI64($l23 + 272, 0);
namespace\__storeI64($l23 + 280, 0);
$l43 = 1.0;
$l42 = 1.0;
B53:
namespace\__storeF64($l1, $l43);
namespace\__storeI64($l26, (namespace\__loadI64($l23 + 288)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l23 + 296)));
namespace\__storeF64($l1 + 24, $l42);
namespace\__storeI64($l25, (namespace\__loadI64($l23 + 272)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l23 + 280)));
F407::run($l3, $l2);
namespace\f94($l2, 1095802, 2);
F408::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
B52:
if ((($l32 === 0))) { goto B2348; }
namespace\f94($l2, 1095853, 4);
B2348:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l6 !== 0))) { continue 1; }
break;
}
namespace\f45(503956476, 1212);
namespace\__trap();
}
}
