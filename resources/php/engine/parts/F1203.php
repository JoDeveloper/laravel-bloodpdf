<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1203 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l5 = ($__bloodpdfEngineG0 - 6368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0.0;
if ((((namespace\__loadI328U($l0 + 3492)) === 1))) { goto B24; }
$t2 = namespace\__loadI64($l0 + 2872);
$l7 = (namespace\__loadI32($l0 + 3448));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B46; }
$l7 = ((namespace\__loadI32($l0 + 2864)) + ((($l7 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = namespace\__loadF64($l7 + 824);
$l8 = (namespace\__loadF64($l7 + 864));
$l9 = (\ceil((((namespace\__fdiv($t6, $l8)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
$l2 = ($l2 + 176) & 0xFFFFFFFF;
$l10 = (\ceil((((namespace\__fdiv((namespace\__loadF64($l0 + 3432)), $l8)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
$l11 = (namespace\__loadI32($l0 + 2320));
$l12 = (namespace\__loadI64($l0 + 2328));
$l13 = (namespace\__loadI32($l0 + 3080));
$l14 = (namespace\__loadI64($l0 + 3088));
$l15 = (namespace\__loadI64($l0 + 1592));
$l16 = (namespace\__loadI32($l0 + 1584));
$l17 = ($l5 + 1536) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B74; }
$l18 = (namespace\__loadF64((($l2 + 40) & 0xFFFFFFFF)));
if (((((int)(($l18 > (0.5)))) === 0))) { goto B79; }
$l10 = (\ceil((((namespace\__fdiv($l18, $l8)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
B79:
if (((((int)(((\abs(($l9 - $l10))) <= (0.5)))) === 0))) { goto B87; }
$l10 = (namespace\__loadF64($l2));
$l9 = $l10;
goto B86;
B87:
$t20 = namespace\__loadI32((($l2 + 4294967204) & 0xFFFFFFFF));
F554::run(($l5 + 3216) & 0xFFFFFFFF, $l16, $l15, $t20);
if ((($l14 === 0))) { goto B97; }
$t22 = namespace\__loadF64($l13 + 2792);
$t23 = namespace\__loadF64($l13 + 2800);
F1043::run(($l5 + 3216) & 0xFFFFFFFF, $l9, -1.0, 0, $t22, $t23);
B97:
namespace\__copy($__bloodpdfEngineM, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 3216) & 0xFFFFFFFF, 3152);
$l7 = (namespace\__loadI32((($l2 + 4294967208) & 0xFFFFFFFF)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B45; }
$l7 = ($l11 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = (namespace\__loadF64($l7 + 24));
$l10 = (namespace\__loadF64($l7 + 72));
$l18 = (namespace\__loadF64($l7 + 56));
$l20 = (namespace\__loadF64($l7 + 88));
F138::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 3216) & 0xFFFFFFFF, $l9);
$l21 = 0.0;
$l22 = (namespace\__loadF64($l5 + 40));
$t31 = namespace\__loadI328U($l5 + 1768);
$l19 = (((($l9 - $l20) - $l18) - $l22) - $l10) - (($t31) ? $l19 : (0.0));
if ((((namespace\__loadI328U($l5 + 1720)) === 0))) { goto B124; }
F561::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 3216) & 0xFFFFFFFF, $l9);
$l21 = (namespace\__loadF64($l5 + 40));
B124:
$l21 = $l19 - $l21;
if ((((namespace\__loadI328U($l5 + 1552)) === 0))) { goto B133; }
namespace\f562(($l5 + 16) & 0xFFFFFFFF, $l17, $l9);
if ((((namespace\__loadI64($l5 + 16)) !== 1))) { goto B138; }
$t39 = namespace\__loadI328U($l5 + 3125);
$t40 = namespace\__loadI64($l5 + 24);
$l21 = (F563::run($t39, \unpack('e', \pack('q', $t40))[1], $l22, $l18, $l10, $l20));
goto B133;
B138:
$l19 = (namespace\__loadF64($l2));
if ((($l21 < $l19))) { goto B133; }
if ((($l19 != $l19))) { goto B133; }
if ((($l21 == $l19))) { goto B154; }
$l21 = $l19;
goto B133;
B154:
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l21))[1]))))[1];
B133:
$l9 = (F564::run(($l5 + 64) & 0xFFFFFFFF, $l21, $l9, $l22, $l18, $l10, $l20));
namespace\f888(($l5 + 64) & 0xFFFFFFFF);
$l10 = (namespace\__loadF64($l2));
B86:
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 272) & 0xFFFFFFFF;
continue 1;
}
B74:
if ((($l14 === 0))) { goto B24; }
if ((((namespace\__loadI64($l0 + 3096)) !== 0))) { goto B175; }
namespace\__store24($l5 + 32, 0, $l14, $l13);
F767::run(($l5 + 32) & 0xFFFFFFFF, $l14, $l14, 4198832987);
$l13 = (namespace\__loadI32($l5 + 32));
$l3 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l0 + 3080, (namespace\__loadI64($l5 + 48)), $l3, $l13);
B175:
$l6 = 0.0;
$l23 = (namespace\__loadI64($l13 + 2584));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B28; }
$l16 = (namespace\__loadI32($l13 + 2576));
$l24 = ($l4 & 0xFFFFFFFF);
$l2 = ($l16 + ((($l24 * 648) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2 + 639)) !== 1))) { goto B28; }
if ((($l9 <= (0.5)))) { goto B28; }
$l21 = (namespace\__loadF64($l2 + 552));
if ((($l21 <= (0.5)))) { goto B28; }
$l14 = (namespace\__loadI64($l2 + 136));
$l18 = 0.0;
$l3 = 0;
$l7 = 0;
$l10 = 0.0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l3))) { goto B219; }
$t64 = namespace\__loadI64($l2 + 352);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B44; }
$t66 = namespace\__loadI64($l2 + 376);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN)))) { goto B43; }
$t69 = namespace\__loadF64((((namespace\__loadI32($l2 + 128)) + $l7) & 0xFFFFFFFF));
$l20 = $l20 + $t69;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$t71 = namespace\__loadF64((((namespace\__loadI32($l2 + 368)) + $l7) & 0xFFFFFFFF));
$l18 = $l18 + $t71;
$t73 = namespace\__loadF64((((namespace\__loadI32($l2 + 344)) + $l7) & 0xFFFFFFFF));
$l10 = $l10 + $t73;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
B219:
$l6 = 0.0;
if ((($l10 <= (0.5)))) { goto B28; }
if (((((int)(($l9 > $l21))) === 0))) { goto B248; }
$t76 = namespace\__loadF64($l2 + 600);
$l22 = $l10 + ($t76 - $l20);
if ((($l21 > $l22))) { goto B251; }
if ((($l22 != $l22))) { goto B251; }
if ((($l21 == $l22))) { goto B258; }
$l21 = $l22;
goto B251;
B258:
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l21))[1]))))[1];
B251:
$l22 = 1.0;
$l9 = namespace\__fdiv($l9, $l21);
if ((($l9 < (1.0)))) { goto B267; }
if ((($l9 != $l9))) { goto B267; }
$l22 = $l9;
if ((($l9 != (1.0)))) { goto B267; }
$l22 = 1.0;
B267:
$l22 = $l10 * $l22;
goto B247;
B248:
$l22 = namespace\__fdiv(($l9 * $l10), $l21);
$l21 = $l18;
$t83 = namespace\__loadF64($l2 + 560);
$l9 = $l9 - $t83;
if ((($l18 < $l9))) { goto B283; }
$l21 = $l18;
if ((($l9 != $l9))) { goto B283; }
if ((($l18 == $l9))) { goto B291; }
$l21 = $l9;
goto B283;
B291:
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) | (\unpack('q', \pack('e', $l18))[1]))))[1];
B283:
if ((($l22 > $l21))) { goto B247; }
if ((($l21 != $l21))) { goto B247; }
if ((($l22 == $l21))) { goto B303; }
$l22 = $l21;
goto B247;
B303:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B247:
$l19 = $l22 - $l20;
if ((((\abs($l19)) <= (0.1)))) { goto B28; }
$l3 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== $l3))) { goto B319; }
$l21 = 0.0;
goto B316;
B319:
$t92 = namespace\__loadI64($l2 + 352);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN)))) { goto B42; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$t94 = namespace\__loadI64($l2 + 376);
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1))), $t94))) { goto B41; }
$l11 = ((namespace\__loadI32($l2 + 368)) + $l7) & 0xFFFFFFFF;
$l0 = ((namespace\__loadI32($l2 + 344)) + $l7) & 0xFFFFFFFF;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t98 = namespace\__loadF64($l0);
$t99 = namespace\__loadF64($l11);
if (((((int)(((namespace\__fdiv(($l22 * $t98), $l10)) < ($t99 + (-1.0E-6))))) === 0))) { continue 1; }
break;
}
$l21 = (($l22 >= $l18)) ? (((($l10 - $l18) > (0.01))) ? (1.0) : (0.0)) : (0.0);
B316:
$l9 = $l18 * $l21;
$l18 = namespace\__fdiv(($l22 - $l9), ($l10 - $l9));
$l11 = (($l24 * 648) & 0xFFFFFFFF);
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l3))) { goto B350; }
$l7 = ($l16 + $l11) & 0xFFFFFFFF;
$t102 = namespace\__loadI64($l7 + 376);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t102 ^ \PHP_INT_MIN)))) { goto B40; }
$t104 = namespace\__loadI64($l7 + 352);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t104 ^ \PHP_INT_MIN)))) { goto B39; }
$l9 = (namespace\__loadF64((((namespace\__loadI32($l7 + 368)) + $l2) & 0xFFFFFFFF)));
$l10 = (namespace\__loadF64((((namespace\__loadI32($l7 + 344)) + $l2) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l13 + 2592)) !== 0))) { goto B368; }
namespace\__store24($l5 + 32, 0, $l23, $l16);
F995::run(($l5 + 32) & 0xFFFFFFFF, $l23, $l23, 1759813029);
$l16 = (namespace\__loadI32($l5 + 32));
$l23 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l13 + 2576, (namespace\__loadI64($l5 + 48)), $l23, $l16);
B368:
$l7 = ($l16 + $l11) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l7 + 136));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B38; }
$l9 = $l21 * $l9;
$l9 = $l9 + ($l18 * ($l10 - $l9));
$l0 = (namespace\__loadI32($l7 + 128));
if ((((namespace\__loadI64($l7 + 144)) !== 0))) { goto B396; }
namespace\__store24($l5 + 32, 0, $l12, $l0);
F789::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l12, 1759813029);
$l0 = (namespace\__loadI32($l5 + 32));
$l12 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l7 + 128, (namespace\__loadI64($l5 + 48)), $l12, $l0);
B396:
namespace\__storeF64((($l0 + $l2) & 0xFFFFFFFF), $l9);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B350:
$l10 = namespace\__fdiv($l22, $l20);
$l7 = (($l24 * 648) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64((($l16 + $l7) & 0xFFFFFFFF) + 160));
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l3))) { goto B427; }
$l11 = ($l16 + $l7) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l11 + 160));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B37; }
$l11 = (namespace\__loadI32($l11 + 152));
$l9 = (namespace\__loadF64((($l11 + $l2) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l13 + 2592)) !== 0))) { goto B441; }
namespace\__store24($l5 + 32, 0, $l23, $l16);
F995::run(($l5 + 32) & 0xFFFFFFFF, $l23, $l23, 1759813029);
$l16 = (namespace\__loadI32($l5 + 32));
$l23 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l13 + 2576, (namespace\__loadI64($l5 + 48)), $l23, $l16);
$l11 = ($l16 + $l7) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l11 + 160));
$l11 = (namespace\__loadI32($l11 + 152));
B441:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B36; }
$l9 = $l10 * $l9;
$l0 = ($l16 + $l7) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 168)) !== 0))) { goto B468; }
namespace\__store24($l5 + 32, 0, $l12, $l11);
F789::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l12, 1759813029);
$l11 = (namespace\__loadI32($l5 + 32));
$l12 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l0 + 152, (namespace\__loadI64($l5 + 48)), $l12, $l11);
B468:
namespace\__storeF64((($l11 + $l2) & 0xFFFFFFFF), $l9);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B427:
$l17 = (($l24 * 648) & 0xFFFFFFFF);
$l2 = ($l16 + $l17) & 0xFFFFFFFF;
$l9 = (namespace\__loadF64($l2 + 616));
$l10 = (namespace\__loadF64($l2 + 584));
if (((namespace\__loadI328U($l2 + 642)))) { goto B502; }
$l12 = 0;
goto B501;
B502:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l2 = ($l14 & 0xFFFFFFFF);
$l0 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l7 = ((($l2 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l0;
$l14 = $l3;
if ((($l14 === -1))) { goto B500; }
if ((((namespace\__loadI64($l13 + 2592)) !== 0))) { goto B521; }
namespace\__store24($l5 + 32, 0, $l23, $l16);
F995::run(($l5 + 32) & 0xFFFFFFFF, $l23, $l23, 1759813029);
$l16 = (namespace\__loadI32($l5 + 32));
$l23 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l13 + 2576, (namespace\__loadI64($l5 + 48)), $l23, $l16);
B521:
$l2 = ($l16 + $l17) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l2 + 112));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B35; }
$l0 = (namespace\__loadI32($l2 + 104));
if ((((namespace\__loadI64($l2 + 120)) !== 0))) { goto B547; }
namespace\__store24($l5 + 32, 0, $l3, $l0);
F789::run(($l5 + 32) & 0xFFFFFFFF, $l3, $l3, 1759813029);
$l0 = (namespace\__loadI32($l5 + 32));
$l3 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l2 + 104, (namespace\__loadI64($l5 + 48)), $l3, $l0);
B547:
namespace\__storeF64((($l0 + $l7) & 0xFFFFFFFF), $l9);
$t160 = namespace\__loadI64($l2 + 184);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t160 ^ \PHP_INT_MIN)))) { goto B567; }
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$l0 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if (((namespace\__loadI328U((((namespace\__loadI32($l2 + 176)) + $l11) & 0xFFFFFFFF))))) { continue 1; }
B567:
break;
}
$t165 = namespace\__loadI64($l2 + 136);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t165 ^ \PHP_INT_MIN)))) { goto B34; }
$t168 = namespace\__loadF64((((namespace\__loadI32($l2 + 128)) + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $l10 + ($l9 + $t168);
continue 1;
}
B501:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l0 = ($l12 & 0xFFFFFFFF);
$l7 = ($l0 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l0;
$l3 = $l12;
if ((($l14 === $l3))) { goto B500; }
if ((((namespace\__loadI64($l13 + 2592)) !== 0))) { goto B600; }
namespace\__store24($l5 + 32, 0, $l23, $l16);
F995::run(($l5 + 32) & 0xFFFFFFFF, $l23, $l23, 1759813029);
$l16 = (namespace\__loadI32($l5 + 32));
$l23 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l13 + 2576, (namespace\__loadI64($l5 + 48)), $l23, $l16);
B600:
$l2 = ($l16 + $l17) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l2 + 112));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B33; }
$l0 = (namespace\__loadI32($l2 + 104));
if ((((namespace\__loadI64($l2 + 120)) !== 0))) { goto B626; }
namespace\__store24($l5 + 32, 0, $l12, $l0);
F789::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l12, 1759813029);
$l0 = (namespace\__loadI32($l5 + 32));
$l12 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l2 + 104, (namespace\__loadI64($l5 + 48)), $l12, $l0);
B626:
namespace\__storeF64((($l0 + $l7) & 0xFFFFFFFF), $l9);
$t183 = namespace\__loadI64($l2 + 184);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t183 ^ \PHP_INT_MIN)))) { goto B646; }
$l12 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l0 = ($l11 + 1) & 0xFFFFFFFF;
if (((namespace\__loadI328U((((namespace\__loadI32($l2 + 176)) + $l11) & 0xFFFFFFFF))))) { continue 1; }
B646:
break;
}
$l12 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$t188 = namespace\__loadI64($l2 + 136);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t188 ^ \PHP_INT_MIN)))) { goto B32; }
$t191 = namespace\__loadF64((((namespace\__loadI32($l2 + 128)) + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $l10 + ($l9 + $t191);
continue 1;
}
B500:
$l11 = (($l24 * 648) & 0xFFFFFFFF);
$t192 = namespace\__loadF64((($l16 + $l11) & 0xFFFFFFFF) + 600);
$l9 = $l19 + $t192;
$l14 = (namespace\__loadI64($l13 + 2592));
if ((($l14 !== 0))) { goto B673; }
namespace\__store24($l5 + 32, 0, $l23, $l16);
F995::run(($l5 + 32) & 0xFFFFFFFF, $l23, $l23, 1759813029);
$l16 = (namespace\__loadI32($l5 + 32));
$l23 = (namespace\__loadI64($l5 + 40));
$l14 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l13 + 2576, $l14, $l23, $l16);
B673:
$l2 = ($l16 + $l11) & 0xFFFFFFFF;
namespace\__storeF64($l2 + 600, $l9);
$l4 = (namespace\__loadI64($l2 + 328));
$l7 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l3))) { goto B702; }
$l6 = $l19;
goto B28;
B702:
$l2 = ($l16 + $l11) & 0xFFFFFFFF;
$t200 = namespace\__loadI64($l2 + 328);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t200 ^ \PHP_INT_MIN)))) { goto B31; }
$t202 = namespace\__loadI32($l2 + 104);
$l12 = (namespace\__loadI64((($l2 + 112) & 0xFFFFFFFF)));
$t204 = namespace\__loadI32($l2 + 128);
$l15 = (namespace\__loadI64((($l2 + 136) & 0xFFFFFFFF)));
$l2 = ((namespace\__loadI32($l2 + 320)) + $l7) & 0xFFFFFFFF;
$t207 = namespace\__loadI6432U((($l2 + 68) & 0xFFFFFFFF));
$t208 = namespace\__loadI6432U((($l2 + 72) & 0xFFFFFFFF));
F996::run($l5, (($l12 === 0)) ? 1299584 : $t202, $l12, (($l15 === 0)) ? 1299584 : $t204, $l15, $t207, $t208);
$l10 = (namespace\__loadF64($l5 + 8));
$l9 = (namespace\__loadF64($l5));
if ((($l14 !== 0))) { goto B727; }
namespace\__store24($l5 + 32, 0, $l23, $l16);
F995::run(($l5 + 32) & 0xFFFFFFFF, $l23, $l23, 1759813029);
$l16 = (namespace\__loadI32($l5 + 32));
$l23 = (namespace\__loadI64($l5 + 40));
$l14 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l13 + 2576, $l14, $l23, $l16);
B727:
$l2 = ($l16 + $l11) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B30; }
$l0 = (namespace\__loadI32($l2 + 320));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B753; }
namespace\__store24($l5 + 32, 0, $l12, $l0);
F793::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l12, 1759813029);
$l0 = (namespace\__loadI32($l5 + 32));
$l12 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l2 + 320, (namespace\__loadI64($l5 + 48)), $l12, $l0);
B753:
namespace\__storeF64((($l0 + $l7) & 0xFFFFFFFF), $l9);
$l9 = $l10 - $l9;
if (((((int)(($l9 >= (0.0)))) === 0))) { goto B774; }
if ((($l9 != (0.0)))) { goto B773; }
B774:
$l9 = 0.0;
B773:
if ((($l14 !== 0))) { goto B783; }
namespace\__store24($l5 + 32, 0, $l23, $l16);
F995::run(($l5 + 32) & 0xFFFFFFFF, $l23, $l23, 1759813029);
$l16 = (namespace\__loadI32($l5 + 32));
$l23 = (namespace\__loadI64($l5 + 40));
$l14 = (namespace\__loadI64($l5 + 48));
namespace\__store24($l13 + 2576, $l14, $l23, $l16);
B783:
$l2 = ($l16 + $l11) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l2 + 328));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B29; }
$l0 = (namespace\__loadI32($l2 + 320));
if ((((namespace\__loadI64($l2 + 336)) !== 0))) { goto B809; }
namespace\__store24($l5 + 32, 0, $l12, $l0);
F793::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l12, 1759813029);
$l0 = (namespace\__loadI32($l5 + 32));
$l12 = (namespace\__loadI64($l5 + 40));
namespace\__store24($l2 + 320, (namespace\__loadI64($l5 + 48)), $l12, $l0);
B809:
namespace\__storeF64((((($l0 + $l7) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l9);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l7 = ($l7 + 80) & 0xFFFFFFFF;
continue 1;
}
B46:
namespace\f48(2099416493, 8);
namespace\__trap();
B45:
namespace\f48(2099416493, 82);
namespace\__trap();
B44:
namespace\f48(879906514, 68);
namespace\__trap();
B43:
namespace\f48(879906514, 79);
namespace\__trap();
B42:
namespace\f48(879906514, 152);
namespace\__trap();
B41:
namespace\f48(879906514, 162);
namespace\__trap();
B40:
namespace\f48(879906514, 207);
namespace\__trap();
B39:
namespace\f48(879906514, 226);
namespace\__trap();
B38:
namespace\f48(879906514, 214);
namespace\__trap();
B37:
namespace\f48(879906514, 252);
namespace\__trap();
B36:
namespace\f48(879906514, 243);
namespace\__trap();
B35:
namespace\f48(879906514, 294);
namespace\__trap();
B34:
namespace\f48(879906514, 329);
namespace\__trap();
B33:
namespace\f48(879906514, 345);
namespace\__trap();
B32:
namespace\f48(879906514, 379);
namespace\__trap();
B31:
namespace\f48(879906514, 412);
namespace\__trap();
B30:
namespace\f48(879906514, 441);
namespace\__trap();
B29:
namespace\f48(879906514, 452);
namespace\__trap();
B28:
$t237 = namespace\__loadF64($l1 + 16);
namespace\__storeF64($l1 + 16, $l6 + $t237);
B24:
$__bloodpdfEngineG0 = ($l5 + 6368) & 0xFFFFFFFF;
return $l6;
}
}
