<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2763 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
F2767::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 32));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
$l6 = (namespace\__loadI64($l4 + 40));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
$l7 = (\is_int($v64 = $l1 - $l3) ? $v64 : namespace\__sub64($l1, $l3));
$l8 = (\is_int($v64 = $l7 + -127) ? $v64 : namespace\__add64($l7, -127));
$l9 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l10 = (\is_int($v64 = $l1 - $l9) ? $v64 : namespace\__sub64($l1, $l9));
$l11 = (\is_int($v64 = $l3 + -4) ? $v64 : namespace\__add64($l3, -4));
$l12 = (namespace\__loadI32((($l2 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l13 = (namespace\__loadI32($l2));
$l14 = 0;
$l15 = 0;
$l16 = (namespace\__loadI328U((($l2 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l17 = $l16;
$l18 = (namespace\__loadI328U((($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l19 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l1, ((\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9)))))) { goto B73; }
if (((($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B78; }
$l20 = ($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = ($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((!(($l7 ^ \PHP_INT_MIN) < (127 ^ \PHP_INT_MIN)))) { goto B83; }
$l22 = 0;
goto B71;
B83:
$l22 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l8 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B72; }
F2768::run(($l4 + 8) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l9, $l19, $l17);
$l22 = (namespace\__loadI64($l4 + 8));
$l23 = (namespace\__loadI64($l4 + 16));
$l24 = (namespace\__loadI64($l4 + 24));
if (((($l23 | $l24) === 0))) { goto B72; }
$l2 = (int)(($l23 === 0));
$l25 = ($l2) ? 0 : $l24;
$l23 = ($l2) ? $l24 : $l23;
$l26 = (\is_int($v64 = $l22 + 64) ? $v64 : namespace\__add64($l22, 64));
$l27 = ($l2) ? $l26 : $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B108; }
$l24 = namespace\__add64((namespace\__ctz64($l23)), $l27);
if (((($l7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B113; }
$l28 = (namespace\__loadI32((($l0 + ((((\is_int($v64 = $l24 + $l11) ? $v64 : namespace\__add64($l24, $l11))) & 0xFFFFFFFF))) & 0xFFFFFFFF))) ^ $l12;
$l2 = (namespace\__loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l29 = $l2 ^ $l13;
if (((($l28 | $l29) === 0))) { goto B41; }
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B124; }
if ((namespace\__ltu64(511, ((\is_int($v64 = $l24 - $l15) ? $v64 : namespace\__sub64($l24, $l15)))))) { goto B124; }
if ((($l2 === $l13))) { goto B130; }
$l15 = ((namespace\__ctz32($l29)) >> (3 & 31));
goto B129;
B130:
$l15 = namespace\__add64($l11, (((namespace\__ctz32($l28)) >> (3 & 31))));
B129:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B124; }
if ((((3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B141; }
$l2 = $l13 >> ((((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
goto B140;
B141:
$l2 = $l12 >> (((((((\is_int($v64 = $l15 - $l11) ? $v64 : namespace\__sub64($l15, $l11))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
B140:
$l28 = $l2 & 255;
if (((($l19 & 255) !== $l28))) { goto B150; }
$l5 = $l15;
goto B149;
B150:
$l28 = (int)((($l17 & 255) === $l28));
$l6 = ($l28) ? $l15 : $l5;
$l17 = ($l28) ? $l17 : $l19;
$l19 = ($l28) ? $l19 : $l2;
$l5 = ($l28) ? $l5 : $l15;
B149:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
continue 3;
B124:
$l15 = $l24;
B113:
$l23 = ((\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1))) & $l23;
if ((($l23 !== 0))) { continue 1; }
$l2 = (int)(($l25 === 0));
$l27 = $l26;
$l23 = $l25;
$l25 = 0;
if ((($l2 === 0))) { continue 1; }
break;
}
B108:
$l22 = (\is_int($v64 = $l22 + 128) ? $v64 : namespace\__add64($l22, 128));
continue 1;
}
B78:
break;
}
namespace\f48(1444250577, 80);
namespace\__trap();
B73:
namespace\f48(1444250577, 73);
namespace\__trap();
B72:
$l16 = $l17;
$l18 = $l19;
B71:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64(((\is_int($v64 = $l9 - $l22) ? $v64 : namespace\__sub64($l9, $l22))), 32))) { goto B199; }
F2769::run(($l4 + 48) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l18, $l16);
$l2 = (namespace\__loadI328U($l4 + 79));
$l28 = (namespace\__loadI328U($l4 + 78));
$l29 = (namespace\__loadI328U($l4 + 77));
$l19 = (namespace\__loadI328U($l4 + 76));
$l17 = (namespace\__loadI328U($l4 + 75));
$l30 = (namespace\__loadI328U($l4 + 74));
$l31 = (namespace\__loadI328U($l4 + 73));
$l32 = (namespace\__loadI328U($l4 + 72));
$l33 = (namespace\__loadI328U($l4 + 71));
$l34 = (namespace\__loadI328U($l4 + 70));
$l35 = (namespace\__loadI328U($l4 + 69));
$l36 = (namespace\__loadI328U($l4 + 68));
$l37 = (namespace\__loadI328U($l4 + 67));
$l38 = (namespace\__loadI328U($l4 + 66));
$l39 = (namespace\__loadI328U($l4 + 65));
$l40 = (namespace\__loadI328U($l4 + 64));
$t47 = namespace\__loadI328U($l4 + 48);
$t48 = namespace\__loadI328U($l4 + 49);
$t49 = namespace\__loadI328U($l4 + 50);
$t50 = namespace\__loadI328U($l4 + 51);
$t51 = namespace\__loadI328U($l4 + 52);
$t52 = namespace\__loadI328U($l4 + 53);
$t53 = namespace\__loadI328U($l4 + 54);
$t54 = namespace\__loadI328U($l4 + 55);
$t55 = namespace\__loadI328U($l4 + 56);
$t56 = namespace\__loadI328U($l4 + 57);
$t57 = namespace\__loadI328U($l4 + 58);
$t58 = namespace\__loadI328U($l4 + 59);
$t59 = namespace\__loadI328U($l4 + 60);
$t60 = namespace\__loadI328U($l4 + 61);
$t61 = namespace\__loadI328U($l4 + 62);
$t62 = namespace\__loadI328U($l4 + 63);
$t63 = namespace\f584((0 - ($t47 & 1)) & 0xFFFFFFFF, (0 - ($t48 & 1)) & 0xFFFFFFFF, (0 - ($t49 & 1)) & 0xFFFFFFFF, (0 - ($t50 & 1)) & 0xFFFFFFFF, (0 - ($t51 & 1)) & 0xFFFFFFFF, (0 - ($t52 & 1)) & 0xFFFFFFFF, (0 - ($t53 & 1)) & 0xFFFFFFFF, (0 - ($t54 & 1)) & 0xFFFFFFFF, (0 - ($t55 & 1)) & 0xFFFFFFFF, (0 - ($t56 & 1)) & 0xFFFFFFFF, (0 - ($t57 & 1)) & 0xFFFFFFFF, (0 - ($t58 & 1)) & 0xFFFFFFFF, (0 - ($t59 & 1)) & 0xFFFFFFFF, (0 - ($t60 & 1)) & 0xFFFFFFFF, (0 - ($t61 & 1)) & 0xFFFFFFFF, (0 - ($t62 & 1)) & 0xFFFFFFFF);
$t64 = namespace\f584((0 - ($l40 & 1)) & 0xFFFFFFFF, (0 - ($l39 & 1)) & 0xFFFFFFFF, (0 - ($l38 & 1)) & 0xFFFFFFFF, (0 - ($l37 & 1)) & 0xFFFFFFFF, (0 - ($l36 & 1)) & 0xFFFFFFFF, (0 - ($l35 & 1)) & 0xFFFFFFFF, (0 - ($l34 & 1)) & 0xFFFFFFFF, (0 - ($l33 & 1)) & 0xFFFFFFFF, (0 - ($l32 & 1)) & 0xFFFFFFFF, (0 - ($l31 & 1)) & 0xFFFFFFFF, (0 - ($l30 & 1)) & 0xFFFFFFFF, (0 - ($l17 & 1)) & 0xFFFFFFFF, (0 - ($l19 & 1)) & 0xFFFFFFFF, (0 - ($l29 & 1)) & 0xFFFFFFFF, (0 - ($l28 & 1)) & 0xFFFFFFFF, (0 - ($l2 & 1)) & 0xFFFFFFFF);
$l23 = ($t63 | (($t64 << (16 & 31)) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B198; }
$l24 = namespace\__add64((namespace\__ctz64($l23)), $l22);
if (((($l7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B258; }
if ((((namespace\__loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== $l13))) { goto B258; }
if ((((namespace\__loadI32((($l0 + ((((\is_int($v64 = $l24 + $l11) ? $v64 : namespace\__add64($l24, $l11))) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === $l12))) { goto B41; }
B258:
$l23 = ((\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1))) & $l23;
continue 1;
}
B199:
$l24 = (F2762::run($l0, $l1, $l22, $l11, $l13, $l12));
goto B41;
B198:
$l22 = (\is_int($v64 = $l22 + 32) ? $v64 : namespace\__add64($l22, 32));
continue 1;
}
B42:
$l24 = $l1;
B41:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l24;
}
}
