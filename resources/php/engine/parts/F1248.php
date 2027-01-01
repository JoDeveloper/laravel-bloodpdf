<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1248 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = $l1 & 255;
if ($t0 === 0) { goto B40; } elseif ($t0 === 1) { goto B39; } elseif ($t0 === 2) { goto B38; } elseif ($t0 === 3) { goto B37; } elseif ($t0 === 4) { goto B35; } else { goto B36; }
B40:
F2039::run(($l11 + 8) & 0xFFFFFFFF, $l10);
$l9 = (\is_int($v64 = $l8 + $l4) ? $v64 : namespace\__add64($l8, $l4));
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B34; }
if (((($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B34; }
$t3 = namespace\__loadI32($l11 + 8);
$t4 = namespace\__loadI64($l11 + 16);
F1634::run($t3, $t4, ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l8);
$l12 = 0;
goto B19;
B39:
$l6 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l13 = (\is_int($v64 = 0 - $l9) ? $v64 : namespace\__sub64(0, $l9));
$l12 = 0;
$l14 = (0 - (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l10 + 16));
$l17 = (namespace\__loadI32($l10));
$l6 = (namespace\__loadI64($l10 + 8));
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B19; }
$l2 = 0;
if (((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B75; }
if ((!namespace\__ltu64(((\is_int($v64 = $l13 + $l4) ? $v64 : namespace\__add64($l13, $l4))), $l6))) { goto B33; }
$l2 = (namespace\__loadI328U((((($l17 + $l14) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF)));
B75:
if ((($l3 === $l4))) { goto B32; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B31; }
$l2 = ((namespace\__loadI328U((($l15 + $l1) & 0xFFFFFFFF))) + $l2) & 0xFFFFFFFF;
if ((($l16 !== 0))) { goto B89; }
namespace\__store24($l11 + 24, 0, $l6, $l17);
F1958::run(($l11 + 24) & 0xFFFFFFFF, $l6, $l6, 759633081);
$l17 = (namespace\__loadI32($l11 + 24));
$l6 = (namespace\__loadI64($l11 + 32));
$l16 = (namespace\__loadI64($l11 + 40));
namespace\__store24($l10, $l16, $l6, $l17);
B89:
namespace\__storeI328((($l17 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B38:
$l9 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
$l3 = ((($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? 0 : $l9;
$l14 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l10 + 16));
$l9 = (namespace\__loadI64($l10 + 8));
$l17 = (namespace\__loadI32($l10));
$l12 = 0;
$l15 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B19; }
$l2 = 0;
if ((($l15 === 0))) { goto B132; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B30; }
$l2 = (namespace\__loadI328U((($l5 + $l1) & 0xFFFFFFFF)));
B132:
if ((($l3 === $l4))) { goto B29; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B28; }
$l2 = ((namespace\__loadI328U((($l14 + $l1) & 0xFFFFFFFF))) + $l2) & 0xFFFFFFFF;
if ((($l16 !== 0))) { goto B146; }
namespace\__store24($l11 + 24, 0, $l9, $l17);
F1958::run(($l11 + 24) & 0xFFFFFFFF, $l9, $l9, 759633081);
$l17 = (namespace\__loadI32($l11 + 24));
$l9 = (namespace\__loadI64($l11 + 32));
$l16 = (namespace\__loadI64($l11 + 40));
namespace\__store24($l10, $l16, $l9, $l17);
B146:
namespace\__storeI328((($l17 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B37:
$l16 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
$l16 = ((($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
$l18 = (\is_int($v64 = 0 - $l9) ? $v64 : namespace\__sub64(0, $l9));
$l12 = 0;
$l19 = (0 - (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l10 + 16));
$l15 = (namespace\__loadI32($l10));
$l3 = (namespace\__loadI64($l10 + 8));
$l14 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B19; }
$l17 = 0;
$l2 = 0;
if (((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B192; }
if ((!namespace\__ltu64(((\is_int($v64 = $l18 + $l4) ? $v64 : namespace\__add64($l18, $l4))), $l3))) { goto B27; }
$l2 = (namespace\__loadI328U((((($l15 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF)));
B192:
if ((($l14 === 0))) { goto B200; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B26; }
$l17 = (namespace\__loadI328U((($l5 + $l1) & 0xFFFFFFFF)));
B200:
if ((($l16 === $l4))) { goto B25; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B24; }
$l2 = ((namespace\__loadI328U((($l20 + $l1) & 0xFFFFFFFF))) + ((($l17 + $l2) & 0xFFFFFFFF) >> (1 & 31))) & 0xFFFFFFFF;
if ((($l13 !== 0))) { goto B214; }
namespace\__store24($l11 + 24, 0, $l3, $l15);
F1958::run(($l11 + 24) & 0xFFFFFFFF, $l3, $l3, 759633081);
$l15 = (namespace\__loadI32($l11 + 24));
$l3 = (namespace\__loadI64($l11 + 32));
$l13 = (namespace\__loadI64($l11 + 40));
namespace\__store24($l10, $l13, $l3, $l15);
B214:
namespace\__storeI328((($l15 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B36:
namespace\__store24($l0 + 8, 0, 32, 1058190);
$l12 = 1;
goto B19;
B35:
$l16 = (\is_int($v64 = $l3 - $l4) ? $v64 : namespace\__sub64($l3, $l4));
$l16 = ((($l3 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
$l18 = (\is_int($v64 = 0 - $l9) ? $v64 : namespace\__sub64(0, $l9));
$l1 = ($l9 & 0xFFFFFFFF);
$l21 = ($l5 - $l1) & 0xFFFFFFFF;
$l12 = 0;
$l22 = (0 - $l1) & 0xFFFFFFFF;
$l23 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l10 + 16));
$l24 = (namespace\__loadI32($l10));
$l3 = (namespace\__loadI64($l10 + 8));
$l25 = $l7 & 1;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B19; }
$l17 = 0;
$l2 = 0;
$l14 = (int)((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
if (($l14)) { goto B269; }
if ((!namespace\__ltu64(((\is_int($v64 = $l18 + $l4) ? $v64 : namespace\__add64($l18, $l4))), $l3))) { goto B23; }
$l2 = (namespace\__loadI328U((((($l24 + $l22) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF)));
B269:
if (($l25)) { goto B279; }
$l15 = 0;
goto B278;
B279:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
$l15 = (namespace\__loadI328U((($l5 + $l1) & 0xFFFFFFFF)));
if (($l14)) { goto B278; }
$l17 = (namespace\__loadI328U((($l21 + $l1) & 0xFFFFFFFF)));
B278:
if ((($l16 === $l4))) { goto B21; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B20; }
$t64 = namespace\__loadI328U((($l23 + $l1) & 0xFFFFFFFF));
$l20 = $l15 & 255;
$l19 = $l2 & 255;
$l7 = $l17 & 255;
$l14 = ((($l20 + $l19) & 0xFFFFFFFF) - $l7) & 0xFFFFFFFF;
$l20 = ($l14 - $l20) & 0xFFFFFFFF;
$t65 = $l20;
$l20 = (($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) >> (31 & 31)) & 0xFFFFFFFF;
$l20 = (($t65 ^ $l20) - $l20) & 0xFFFFFFFF;
$l7 = ($l14 - $l7) & 0xFFFFFFFF;
$t66 = $l7;
$l7 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) >> (31 & 31)) & 0xFFFFFFFF;
$l7 = (($t66 ^ $l7) - $l7) & 0xFFFFFFFF;
$l17 = (($l20 > $l7)) ? $l17 : $l15;
$l15 = ($l14 - $l19) & 0xFFFFFFFF;
$t67 = $l15;
$l15 = (($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) >> (31 & 31)) & 0xFFFFFFFF;
$l15 = (($t67 ^ $l15) - $l15) & 0xFFFFFFFF;
$l2 = ($t64 + ((($l15 > $l20)) ? $l17 : ((($l15 > $l7)) ? $l17 : $l2))) & 0xFFFFFFFF;
if ((($l13 !== 0))) { goto B317; }
namespace\__store24($l11 + 24, 0, $l3, $l24);
F1958::run(($l11 + 24) & 0xFFFFFFFF, $l3, $l3, 759633081);
$l24 = (namespace\__loadI32($l11 + 24));
$l3 = (namespace\__loadI64($l11 + 32));
$l13 = (namespace\__loadI64($l11 + 40));
namespace\__store24($l10, $l13, $l3, $l24);
B317:
namespace\__storeI328((($l24 + $l1) & 0xFFFFFFFF), $l2);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B34:
namespace\f48(379816540, 8);
namespace\__trap();
B33:
namespace\f48(379816540, 27);
namespace\__trap();
B32:
namespace\f48(379816540, 38);
namespace\__trap();
B31:
namespace\f48(379816540, 33);
namespace\__trap();
B30:
namespace\f48(379816540, 54);
namespace\__trap();
B29:
namespace\f48(379816540, 63);
namespace\__trap();
B28:
namespace\f48(379816540, 58);
namespace\__trap();
B27:
namespace\f48(379816540, 82);
namespace\__trap();
B26:
namespace\f48(379816540, 92);
namespace\__trap();
B25:
namespace\f48(379816540, 108);
namespace\__trap();
B24:
namespace\f48(379816540, 103);
namespace\__trap();
B23:
namespace\f48(379816540, 126);
namespace\__trap();
B22:
namespace\f48(379816540, 135);
namespace\__trap();
B21:
namespace\f48(379816540, 157);
namespace\__trap();
B20:
namespace\f48(379816540, 152);
namespace\__trap();
B19:
namespace\__storeI328($l0, $l12);
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
}
}
