<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2648 {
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
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B31; }
F2652::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 32));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B31; }
$l6 = (namespace\__loadI64($l4 + 40));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B31; }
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
if ((namespace\__ltu64($l1, ((\is_int($v64 = $l5 + $l9) ? $v64 : namespace\__add64($l5, $l9)))))) { goto B62; }
if (((($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B67; }
$l20 = ($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = ($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((!(($l7 ^ \PHP_INT_MIN) < (127 ^ \PHP_INT_MIN)))) { goto B72; }
$l22 = 0;
goto B60;
B72:
$l22 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l8 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B61; }
F2653::run(($l4 + 8) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l9, $l19, $l17);
$l22 = (namespace\__loadI64($l4 + 8));
$l23 = (namespace\__loadI64($l4 + 16));
$l24 = (namespace\__loadI64($l4 + 24));
if (((($l23 | $l24) === 0))) { goto B61; }
$l2 = (int)(($l23 === 0));
$l25 = ($l2) ? 0 : $l24;
$l23 = ($l2) ? $l24 : $l23;
$l26 = (\is_int($v64 = $l22 + 64) ? $v64 : namespace\__add64($l22, 64));
$l27 = ($l2) ? $l26 : $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B97; }
$l24 = namespace\__add64((namespace\__ctz64($l23)), $l27);
if (((($l7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B102; }
$l28 = (namespace\__loadI32((($l0 + ((((\is_int($v64 = $l24 + $l11) ? $v64 : namespace\__add64($l24, $l11))) & 0xFFFFFFFF))) & 0xFFFFFFFF))) ^ $l12;
$l2 = (namespace\__loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l29 = $l2 ^ $l13;
if (((($l28 | $l29) === 0))) { goto B30; }
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B113; }
if ((namespace\__ltu64(511, ((\is_int($v64 = $l24 - $l15) ? $v64 : namespace\__sub64($l24, $l15)))))) { goto B113; }
if ((($l2 === $l13))) { goto B119; }
$l15 = ((namespace\__ctz32($l29)) >> (3 & 31));
goto B118;
B119:
$l15 = namespace\__add64($l11, (((namespace\__ctz32($l28)) >> (3 & 31))));
B118:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B113; }
if ((((3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B130; }
$l2 = $l13 >> ((((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
goto B129;
B130:
$l2 = $l12 >> (((((((\is_int($v64 = $l15 - $l11) ? $v64 : namespace\__sub64($l15, $l11))) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) & 31);
B129:
$l28 = $l2 & 255;
if (((($l19 & 255) !== $l28))) { goto B139; }
$l5 = $l15;
goto B138;
B139:
$l28 = (int)((($l17 & 255) === $l28));
$l6 = ($l28) ? $l15 : $l5;
$l17 = ($l28) ? $l17 : $l19;
$l19 = ($l28) ? $l19 : $l2;
$l5 = ($l28) ? $l5 : $l15;
B138:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
continue 3;
B113:
$l15 = $l24;
B102:
$l23 = ((\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1))) & $l23;
if ((($l23 !== 0))) { continue 1; }
$l2 = (int)(($l25 === 0));
$l27 = $l26;
$l23 = $l25;
$l25 = 0;
if ((($l2 === 0))) { continue 1; }
break;
}
B97:
$l22 = (\is_int($v64 = $l22 + 128) ? $v64 : namespace\__add64($l22, 128));
continue 1;
}
B67:
break;
}
namespace\f48(1444250577, 80);
namespace\__trap();
B62:
namespace\f48(1444250577, 73);
namespace\__trap();
B61:
$l16 = $l17;
$l18 = $l19;
B60:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64(((\is_int($v64 = $l9 - $l22) ? $v64 : namespace\__sub64($l9, $l22))), 32))) { goto B188; }
F2654::run(($l4 + 48) & 0xFFFFFFFF, $l20, $l9, $l21, $l9, $l22, $l18, $l16);
$t31 = namespace\__loadI328U($l4 + 64);
$t32 = namespace\__loadI328U($l4 + 65);
$t33 = namespace\__loadI328U($l4 + 67);
$t34 = namespace\__loadI328U($l4 + 66);
$t35 = namespace\__loadI328U($l4 + 68);
$t36 = namespace\__loadI328U($l4 + 69);
$t37 = namespace\__loadI328U($l4 + 71);
$t38 = namespace\__loadI328U($l4 + 70);
$t39 = namespace\__loadI328U($l4 + 76);
$t40 = namespace\__loadI328U($l4 + 77);
$t41 = namespace\__loadI328U($l4 + 79);
$t42 = namespace\__loadI328U($l4 + 78);
$t43 = namespace\__loadI328U($l4 + 72);
$t44 = namespace\__loadI328U($l4 + 73);
$t45 = namespace\__loadI328U($l4 + 75);
$t46 = namespace\__loadI328U($l4 + 74);
$t47 = namespace\__loadI328U($l4 + 48);
$t48 = namespace\__loadI328U($l4 + 49);
$t49 = namespace\__loadI328U($l4 + 51);
$t50 = namespace\__loadI328U($l4 + 50);
$t51 = namespace\__loadI328U($l4 + 52);
$t52 = namespace\__loadI328U($l4 + 53);
$t53 = namespace\__loadI328U($l4 + 55);
$t54 = namespace\__loadI328U($l4 + 54);
$t55 = namespace\__loadI328U($l4 + 60);
$t56 = namespace\__loadI328U($l4 + 61);
$t57 = namespace\__loadI328U($l4 + 63);
$t58 = namespace\__loadI328U($l4 + 62);
$t59 = namespace\__loadI328U($l4 + 56);
$t60 = namespace\__loadI328U($l4 + 57);
$t61 = namespace\__loadI328U($l4 + 59);
$t62 = namespace\__loadI328U($l4 + 58);
$l23 = ((((((((((($t31 & 1) | (($t32 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t33 << (3 & 31)) & 0xFFFFFFFF) | ((($t34 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t35 & 1) | (($t36 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t37 << (3 & 31)) & 0xFFFFFFFF) | ((($t38 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t39 & 1) | (($t40 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t41 << (3 & 31)) & 0xFFFFFFFF) | ((($t42 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t43 & 1) | (($t44 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t45 << (3 & 31)) & 0xFFFFFFFF) | ((($t46 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((($t47 & 1) | (($t48 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t49 << (3 & 31)) & 0xFFFFFFFF) | ((($t50 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) | (((((($t51 & 1) | (($t52 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t53 << (3 & 31)) & 0xFFFFFFFF) | ((($t54 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) & 255) | ((((((($t55 & 1) | (($t56 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t57 << (3 & 31)) & 0xFFFFFFFF) | ((($t58 & 1) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((($t59 & 1) | (($t60 << (1 & 31)) & 0xFFFFFFFF)) & 3) | ((($t61 << (3 & 31)) & 0xFFFFFFFF) | ((($t62 & 1) << (2 & 31)) & 0xFFFFFFFF))) & 15) << (8 & 31)) & 0xFFFFFFFF)))) & 65535);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B187; }
$l24 = namespace\__add64((namespace\__ctz64($l23)), $l22);
if (((($l7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B229; }
if ((((namespace\__loadI32((($l0 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== $l13))) { goto B229; }
if ((((namespace\__loadI32((($l0 + ((((\is_int($v64 = $l24 + $l11) ? $v64 : namespace\__add64($l24, $l11))) & 0xFFFFFFFF))) & 0xFFFFFFFF))) === $l12))) { goto B30; }
B229:
$l23 = ((\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1))) & $l23;
continue 1;
}
B188:
$l24 = (F2647::run($l0, $l1, $l22, $l11, $l13, $l12));
goto B30;
B187:
$l22 = (\is_int($v64 = $l22 + 32) ? $v64 : namespace\__add64($l22, 32));
continue 1;
}
B31:
$l24 = $l1;
B30:
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l24;
}
}
