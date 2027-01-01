<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1467 {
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
$l25 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 56);
namespace\__storeI64($l4 + 48, 0);
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l7 = (F1614::run((($l6 === 0)) ? 1299072 : $l5, $l6));
if (((($l2 & 1) === 0))) { goto B44; }
$l8 = (namespace\__loadI64($l1 + 152));
F1598::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l8);
$l9 = (namespace\__loadI64($l4 + 72));
$l10 = (namespace\__loadI64($l4 + 64));
$l11 = (namespace\__loadI32($l4 + 56));
$l2 = (namespace\__loadI328U($l4 + 48));
if (((namespace\__loadI328U($l1 + 300)))) { goto B60; }
if ((((namespace\__loadI64((($l1 + 200) & 0xFFFFFFFF))) === 0))) { goto B60; }
$l12 = 1;
goto B59;
B60:
if (($l3 & 1)) { goto B58; }
if ((((namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF))) === 0))) { goto B58; }
$l12 = 0;
B59:
$l13 = 0.0;
$l14 = $l2 & 1;
if ((($l14 === 0))) { goto B78; }
$t17 = namespace\__loadF64($l1 + 248);
$t18 = namespace\__loadF64($l1 + 232);
$l13 = namespace\__fdiv(($t17 * (1000.0)), $t18);
B78:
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
if ((($l8 === $l16))) { goto B99; }
if (($l17)) { goto B102; }
$t21 = namespace\__loadI64($l1 + 8);
if (((($l16 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B98; }
B102:
$l20 = 0;
if (($l15 & 1)) { goto B97; }
$l15 = 0;
goto B96;
B99:
if ((($l9 === 0))) { goto B115; }
namespace\f85($l11);
B115:
if (((($l2 & 1) === 0))) { goto B120; }
namespace\f98($l0, 1095270, 5);
B120:
if (((($l15 & 1) === 0))) { goto B125; }
namespace\f98($l0, 1094387, 5);
B125:
if (((((int)(((\abs($l19)) > (0.001)))) === 0))) { goto B43; }
namespace\f98($l0, 1094323, 5);
goto B43;
B98:
$l20 = (namespace\__loadI328U((((namespace\__loadI32($l1)) + $l7) & 0xFFFFFFFF)));
if (((($l15 & 1) === $l20))) { goto B96; }
B97:
if (((($l2 & 1) === 0))) { goto B141; }
namespace\f98($l0, 1095270, 5);
B141:
namespace\f98($l0, ($l20) ? 1094366 : 1094387, 5);
$l2 = 0;
$l15 = $l20;
B96:
$l21 = 0.0;
if ((($l12 === 0))) { goto B151; }
$t33 = namespace\__loadI64($l1 + 200);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B151; }
$t35 = namespace\__loadF64($l1 + 232);
$t37 = namespace\__loadF32((((namespace\__loadI32($l1 + 192)) + $l18) & 0xFFFFFFFF));
$l21 = namespace\__fdiv(($t35 * $t37), (1000.0));
B151:
if (((((int)(((\abs(($l21 - $l19))) > (0.001)))) === 0))) { goto B165; }
if (((($l2 & 1) === 0))) { goto B168; }
namespace\f98($l0, 1095270, 5);
B168:
F722::run($l0, $l21);
namespace\f98($l0, 1094324, 4);
$l19 = $l21;
goto B164;
B165:
if (($l2 & 1)) { goto B163; }
B164:
namespace\f98($l0, 1068729, 2);
goto B162;
B163:
namespace\f99($l0, 60);
B162:
$t42 = namespace\__loadI3216U((((namespace\__loadI32($l1 + 144)) + $l3) & 0xFFFFFFFF));
F1627::run($l0, $t42);
namespace\f99($l0, 62);
$l22 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B190; }
$l23 = 0.0;
$l21 = 0.0;
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B196; }
$l21 = (namespace\__loadF64($l5));
B196:
if ((($l14 === 0))) { goto B202; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B42; }
$l23 = ((namespace\__loadI328U((($l11 + $l7) & 0xFFFFFFFF)))) ? $l13 : (0.0);
B202:
$l21 = $l21 + $l23;
if (((((int)(((\abs($l21)) > (0.001)))) === 0))) { goto B190; }
namespace\f99($l0, 32);
F722::run($l0, -$l21);
namespace\f99($l0, 32);
B190:
$l18 = ($l18 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l2 = 1;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l16 = $l22;
continue 1;
}
B58:
if (($l7 & 1)) { goto B228; }
if (($l2 & 1)) { goto B227; }
if ((($l9 === 0))) { goto B233; }
namespace\f85($l11);
B233:
namespace\f99($l0, 60);
$t53 = namespace\__loadI32($l1 + 144);
F1624::run($l0, (($l8 === 0)) ? 1299072 : $t53, $l8);
namespace\f98($l0, 1094511, 5);
goto B43;
B228:
$l23 = 0.0;
if (((($l2 & 1) === 0))) { goto B226; }
B227:
$t55 = namespace\__loadF64($l1 + 248);
$t56 = namespace\__loadF64($l1 + 232);
$l23 = namespace\__fdiv(($t55 * (1000.0)), $t56);
B226:
namespace\f98($l0, 1068729, 2);
$l24 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B41; }
$l25 = 0;
$l7 = $l2 & 1;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l25 & 0xFFFFFFFF);
$l3 = ($l11 + $l18) & 0xFFFFFFFF;
$l2 = ($l5 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l22;
if ((($l24 === $l16))) { goto B264; }
$l19 = 0.0;
$l21 = 0.0;
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B272; }
$l21 = (namespace\__loadF64($l2));
B272:
if ((($l7 === 0))) { goto B278; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B40; }
$l19 = ((namespace\__loadI328U($l3))) ? $l23 : (0.0);
B278:
$l22 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l21 = $l21 + $l19;
if (((((int)(((\abs($l21)) > (0.001)))) === 0))) { continue 1; }
break;
}
if ((!(($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B39; }
if (((($l22 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B39; }
$t67 = namespace\__loadI32($l1 + 144);
F1624::run($l0, ($t67 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, (\is_int($v64 = $l22 - $l25) ? $v64 : namespace\__sub64($l22, $l25)));
namespace\f98($l0, 1093906, 2);
F722::run($l0, -$l21);
namespace\f98($l0, 1068860, 2);
$l25 = $l22;
continue 1;
B264:
break;
}
if ((($l9 === 0))) { goto B308; }
namespace\f85($l11);
B308:
if (((($l8 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B38; }
$t70 = namespace\__loadI32($l1 + 144);
F1624::run($l0, (($l8 === 0)) ? 1299072 : (($t70 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (\is_int($v64 = $l8 - $l25) ? $v64 : namespace\__sub64($l8, $l25)));
namespace\f98($l0, 1095262, 6);
goto B43;
B44:
if (($l7 & 1)) { goto B320; }
F1629::run($l0, ($l1 + 120) & 0xFFFFFFFF);
namespace\f98($l0, 1094512, 4);
goto B43;
B320:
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
$l1 = (F713::run($l4));
if ((($l1 === 1114112))) { goto B338; }
namespace\__storeI32((namespace\f74(($l4 + 24) & 0xFFFFFFFF, 4, 1719449387)), $l1);
continue 1;
}
B338:
namespace\f98($l0, 1090353, 2);
$l22 = 0;
$l10 = (namespace\__loadI64($l4 + 32));
$l16 = $l10;
$l2 = (namespace\__loadI32($l4 + 24));
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l22;
if ((($l16 === 0))) { goto B358; }
$t81 = namespace\__loadI32($l1);
F1630::run($l0, $t81);
$l22 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B366; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B366; }
$l21 = (namespace\__loadF64($l5));
if (((((int)(((\abs($l21)) > (0.001)))) === 0))) { goto B366; }
namespace\f98($l0, 1094303, 2);
F722::run($l0, -$l21);
namespace\f98($l0, 1090368, 2);
B366:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B358:
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B386; }
namespace\f85($l2);
B386:
namespace\f98($l0, 1095269, 6);
B43:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
B42:
namespace\f48(859724693, 190);
namespace\__trap();
B41:
namespace\f45(859724693, 262);
namespace\__trap();
B40:
namespace\f48(859724693, 283);
namespace\__trap();
B39:
namespace\f48(859724693, 301);
namespace\__trap();
B38:
namespace\f48(859724693, 325);
namespace\__trap();
}
}
