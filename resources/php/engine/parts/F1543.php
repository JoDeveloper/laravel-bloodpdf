<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1543 {
public static function run($l0, $l1, $l2, $l3) {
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
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 56);
namespace\__storeI64($l4 + 48, 0);
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l7 = (F1688::run((($l6 === 0)) ? 1299584 : $l5, $l6));
if (((($l2 & 1) === 0))) { goto B43; }
$l8 = (namespace\__loadI64($l1 + 152));
F1672::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l8);
$l9 = (namespace\__loadI64($l4 + 72));
$l10 = (namespace\__loadI64($l4 + 64));
$l11 = (namespace\__loadI32($l4 + 56));
$l2 = (namespace\__loadI328U($l4 + 48));
if (((namespace\__loadI328U($l1 + 300)))) { goto B59; }
if ((((namespace\__loadI64((($l1 + 200) & 0xFFFFFFFF))) === 0))) { goto B59; }
$l12 = 1;
goto B58;
B59:
if (($l3 & 1)) { goto B57; }
if ((((namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF))) === 0))) { goto B57; }
$l12 = 0;
B58:
$l13 = 0.0;
$l14 = $l2 & 1;
if ((($l14 === 0))) { goto B77; }
$t17 = namespace\__loadF64($l1 + 248);
$t18 = namespace\__loadF64($l1 + 232);
$l13 = namespace\__fdiv(($t17 * (1000.0)), $t18);
B77:
$l15 = 0;
$l16 = 0;
$l17 = $l3 & 1;
$l18 = 0;
$l3 = 0;
$l7 = 0;
$l2 = 0;
$l19 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l16))) { goto B98; }
if (($l17)) { goto B101; }
$t21 = namespace\__loadI64($l1 + 8);
if (((($l16 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B97; }
B101:
$l20 = 0;
if (($l15 & 1)) { goto B96; }
$l15 = 0;
goto B95;
B98:
if ((($l9 === 0))) { goto B114; }
namespace\f80($l11);
B114:
if (((($l2 & 1) === 0))) { goto B119; }
namespace\f94($l0, 1095819, 5);
B119:
if (((($l15 & 1) === 0))) { goto B124; }
namespace\f94($l0, 1094936, 5);
B124:
if (((((int)(((\abs($l19)) > (0.001)))) === 0))) { goto B42; }
namespace\f94($l0, 1094872, 5);
goto B42;
B97:
$l20 = (namespace\__loadI328U((((namespace\__loadI32($l1)) + $l7) & 0xFFFFFFFF)));
if (((($l15 & 1) === $l20))) { goto B95; }
B96:
if (((($l2 & 1) === 0))) { goto B140; }
namespace\f94($l0, 1095819, 5);
B140:
namespace\f94($l0, ($l20) ? 1094915 : 1094936, 5);
$l2 = 0;
$l15 = $l20;
B95:
$l21 = 0.0;
if ((($l12 === 0))) { goto B150; }
$t33 = namespace\__loadI64($l1 + 200);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B150; }
$t35 = namespace\__loadF64($l1 + 232);
$t37 = namespace\__loadF32((((namespace\__loadI32($l1 + 192)) + $l18) & 0xFFFFFFFF));
$l21 = namespace\__fdiv(($t35 * $t37), (1000.0));
B150:
if (((((int)(((\abs(($l21 - $l19))) > (0.001)))) === 0))) { goto B164; }
if (((($l2 & 1) === 0))) { goto B167; }
namespace\f94($l0, 1095819, 5);
B167:
F741::run($l0, $l21);
namespace\f94($l0, 1094873, 4);
$l19 = $l21;
goto B163;
B164:
if (($l2 & 1)) { goto B162; }
B163:
namespace\f94($l0, 1069169, 2);
goto B161;
B162:
namespace\f95($l0, 60);
B161:
$t42 = namespace\__loadI3216U((((namespace\__loadI32($l1 + 144)) + $l3) & 0xFFFFFFFF));
F1701::run($l0, $t42);
namespace\f95($l0, 62);
$l22 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B189; }
$l23 = 0.0;
$l21 = 0.0;
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B195; }
$l21 = (namespace\__loadF64($l5));
B195:
if ((($l14 === 0))) { goto B201; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B41; }
$l23 = ((namespace\__loadI328U((($l11 + $l7) & 0xFFFFFFFF)))) ? $l13 : (0.0);
B201:
$l21 = $l21 + $l23;
if (((((int)(((\abs($l21)) > (0.001)))) === 0))) { goto B189; }
namespace\f95($l0, 32);
F741::run($l0, -$l21);
namespace\f95($l0, 32);
B189:
$l18 = ($l18 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l2 = 1;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l16 = $l22;
continue 1;
}
B57:
if (($l7 & 1)) { goto B227; }
if (($l2 & 1)) { goto B226; }
if ((($l9 === 0))) { goto B232; }
namespace\f80($l11);
B232:
namespace\f95($l0, 60);
$t53 = namespace\__loadI32($l1 + 144);
F1698::run($l0, (($l8 === 0)) ? 1299584 : $t53, $l8);
namespace\f94($l0, 1095060, 5);
goto B42;
B227:
$l23 = 0.0;
if (((($l2 & 1) === 0))) { goto B225; }
B226:
$t55 = namespace\__loadF64($l1 + 248);
$t56 = namespace\__loadF64($l1 + 232);
$l23 = namespace\__fdiv(($t55 * (1000.0)), $t56);
B225:
namespace\f94($l0, 1069169, 2);
$l22 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B40; }
$l24 = 0;
$l7 = $l2 & 1;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l24 & 0xFFFFFFFF);
$l3 = ($l11 + $l18) & 0xFFFFFFFF;
$l2 = ($l5 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l16))) { goto B263; }
$l19 = 0.0;
$l21 = 0.0;
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B270; }
$l21 = (namespace\__loadF64($l2));
B270:
if ((($l7 === 0))) { goto B276; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B39; }
$l19 = ((namespace\__loadI328U($l3))) ? $l23 : (0.0);
B276:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l21 = $l21 + $l19;
if (((((int)(((\abs($l21)) > (0.001)))) === 0))) { continue 1; }
break;
}
if ((!namespace\__ltu64(((\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1))), $l8))) { goto B38; }
if (((($l16 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B38; }
$t67 = namespace\__loadI32($l1 + 144);
F1698::run($l0, ($t67 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l16 - $l24) ? $v64 : namespace\__sub64($l16, $l24)));
namespace\f94($l0, 1094455, 2);
F741::run($l0, -$l21);
namespace\f94($l0, 1069300, 2);
$l24 = $l16;
continue 1;
B263:
break;
}
if ((($l9 === 0))) { goto B306; }
namespace\f80($l11);
B306:
if (((($l8 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B37; }
$t70 = namespace\__loadI32($l1 + 144);
F1698::run($l0, (($l8 === 0)) ? 1299584 : (($t70 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (\is_int($v64 = $l8 - $l24) ? $v64 : namespace\__sub64($l8, $l24)));
namespace\f94($l0, 1095811, 6);
goto B42;
B43:
if (($l7 & 1)) { goto B318; }
F1703::run($l0, ($l1 + 120) & 0xFFFFFFFF);
namespace\f94($l0, 1095061, 4);
goto B42;
B318:
namespace\__zero24($l4 + 24);
namespace\__storeI64($l4 + 16, 0);
$t72 = namespace\__loadI32($l1 + 120);
$l16 = (namespace\__loadI64($l1 + 136));
$l2 = (int)(($l16 < -6917529027641081856));
namespace\__storeI32($l4, ($l2) ? (($l1 + 120) & 0xFFFFFFFF) : $t72);
$t74 = namespace\__loadI64($l1 + 128);
namespace\__storeI64($l4 + 8, ($l2) ? (((($l16 >> 56) & 255)) & 31) : $t74);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (F728::run($l4));
if ((($l1 === 1114112))) { goto B336; }
namespace\__storeI32((namespace\f69(($l4 + 24) & 0xFFFFFFFF, 4, 1719449387)), $l1);
continue 1;
}
B336:
namespace\f94($l0, 1090902, 2);
$l22 = 0;
$l10 = (namespace\__loadI64($l4 + 32));
$l16 = $l10;
$l2 = (namespace\__loadI32($l4 + 24));
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l22;
if ((($l16 === 0))) { goto B356; }
$t81 = namespace\__loadI32($l1);
F1704::run($l0, $t81);
$l22 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B364; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B364; }
$l21 = (namespace\__loadF64($l5));
if (((((int)(((\abs($l21)) > (0.001)))) === 0))) { goto B364; }
namespace\f94($l0, 1094852, 2);
F741::run($l0, -$l21);
namespace\f94($l0, 1090917, 2);
B364:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B356:
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B384; }
namespace\f80($l2);
B384:
namespace\f94($l0, 1095818, 6);
B42:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
B41:
namespace\f48(859724693, 190);
namespace\__trap();
B40:
namespace\f45(859724693, 262);
namespace\__trap();
B39:
namespace\f48(859724693, 283);
namespace\__trap();
B38:
namespace\f48(859724693, 301);
namespace\__trap();
B37:
namespace\f48(859724693, 325);
namespace\__trap();
}
}
