<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1929 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l14 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
$l16 = 0;
if (((($l10 & 255) > 8))) { goto B38; }
$l15 = 0;
$l17 = (namespace\__loadI64($l13 + 8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B42; }
$l16 = 0;
$l18 = (namespace\__loadI32($l12));
if ((($l18 === 0))) { goto B38; }
$l9 = $l9 & 255;
if ((($l9 === 0))) { goto B52; }
$l15 = 0;
$l16 = 0;
if ((((namespace\__loadI328U((((namespace\__loadI32($l13)) + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 27)) !== $l9))) { goto B38; }
B52:
$l15 = 0;
$l16 = 0;
$t9 = namespace\__loadI64($l1 + 576);
if ((!namespace\__ltu64(($l7 & 65535), $t9))) { goto B38; }
$l15 = 0;
$l16 = 0;
$l7 = (namespace\__loadI32((((namespace\__loadI32($l1 + 568)) + ((($l7 & 65535) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l9 = $l7 >> (16 & 31);
$l19 = $l7 & 65535;
if ((($l9 >= $l19))) { goto B38; }
$l20 = $l9;
$l21 = (\is_int($v64 = $l20 * 5) ? $v64 : namespace\__mul64($l20, 5));
$l22 = (namespace\__loadI64($l1 + 552));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B79; }
$l23 = (\is_int($v64 = $l21 + 4) ? $v64 : namespace\__add64($l21, 4));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B86; }
$l15 = 0;
$l16 = 0;
$l7 = (namespace\__loadI32($l1 + 544));
$l24 = (namespace\__loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI32((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI32($l13));
$l27 = ($l8 & 0xFFFFFFFF);
$l28 = ($l26 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = ($l28 + 20) & 0xFFFFFFFF;
$t21 = namespace\__loadI3216U($l9);
$t22 = namespace\__loadI328U((($l28 + 22) & 0xFFFFFFFF));
if (((F1930::run($l1, $l2, $l3, $l5, $l6, $l24, $l25, $t21, $t22)) & 1)) { goto B38; }
$l29 = $l19;
$l30 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l31 = (namespace\__loadI3216U($l9));
$l32 = (($l14 + 384) & 0xFFFFFFFF) | 1;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l29))) { goto B42; }
if ((($l18 === 0))) { goto B77; }
$l21 = (\is_int($v64 = $l20 * 5) ? $v64 : namespace\__mul64($l20, 5));
$l23 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B126; }
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l9 = (namespace\__loadI32((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l19 = $l9 >> (16 & 31);
$l33 = $l31 & 65535;
if ((($l33 > ($l9 & 65535)))) { continue 1; }
if ((($l33 < $l19))) { continue 1; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l12, $l18);
$l23 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B125; }
$l34 = (\is_int($v64 = $l21 + 3) ? $v64 : namespace\__add64($l21, 3));
if ((!(($l34 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B124; }
$l9 = (namespace\__loadI32((($l7 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l19 = $l9 >> (16 & 31);
$l23 = (namespace\__loadI6432U((($l7 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI6432U((($l7 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l9 = $l9 >> (24 & 31);
if ((($l9 !== 1))) { goto B163; }
$l21 = (F1006::run($l2, $l3, $l21, $l4, $l31));
if (((($l21 & 255) !== 1))) { continue 1; }
$l21 = (($l21 >> 32) & 4294967295);
$t40 = (($l19 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t40 === 0) { goto B162; } elseif ($t40 === 1) { goto B161; } else { continue 1; }
B163:
if ((($l9 !== 2))) { goto B175; }
if (((($l19 & 255) === 1))) { goto B159; }
B175:
if ((($l9 !== 4))) { goto B181; }
if (((($l19 & 255) === 1))) { goto B158; }
B181:
if ((((($l9 + 4294967291) & 0xFFFFFFFF) >= 2))) { continue 1; }
$l33 = $l19 & 255;
if ((($l33 !== 3))) { goto B155; }
$l21 = (\is_int($v64 = $l23 + 2) ? $v64 : namespace\__add64($l23, 2));
$l34 = 0;
$l9 = (int)(($l9 === 6));
if (($l9)) { goto B157; }
$l35 = 0;
goto B156;
B162:
$l10 = ((F719::run($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4)))) + $l31) & 0xFFFFFFFF;
goto B160;
B161:
$t49 = namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4)));
if ((!namespace\__ltu64($l21, ($t49 & 65535)))) { continue 1; }
$l21 = namespace\__add64($l23, ($l21 << (1 & 63)));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l21 + 8) ? $v64 : namespace\__add64($l21, 8)))))) { continue 1; }
$l10 = (namespace\f720($l2, $l3, (\is_int($v64 = $l21 + 6) ? $v64 : namespace\__add64($l21, 6))));
B160:
namespace\__storeI3216((($l28 + 20) & 0xFFFFFFFF), $l10);
if ((($l5 === 0))) { goto B78; }
$t54 = F1931::run($l1, $l2, $l3, $l5, $l6, $l10);
namespace\__storeI328((($l28 + 22) & 0xFFFFFFFF), (int)((($t54 & 65535) === 3)));
goto B78;
B159:
$l21 = (F1006::run($l2, $l3, $l21, $l4, $l31));
if (((($l21 & 255) !== 1))) { continue 1; }
$l21 = (($l21 >> 32) & 4294967295);
$t57 = namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4)));
if ((namespace\__ltu64($l21, ($t57 & 65535)))) { goto B121; }
continue 1;
B158:
$l21 = (F1006::run($l2, $l3, $l21, $l4, $l31));
if (((($l21 & 255) !== 1))) { continue 1; }
$l21 = (($l21 >> 32) & 4294967295);
$t61 = namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4)));
if ((namespace\__ltu64($l21, ($t61 & 65535)))) { goto B122; }
continue 1;
B157:
$l34 = (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4));
if (((($l4 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { continue 1; }
$l35 = (namespace\f720($l2, $l3, $l21)) & 65535;
$l21 = namespace\__add64(($l35 << (1 & 63)), $l34);
B156:
$l36 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { continue 1; }
$l37 = (namespace\f720($l2, $l3, $l21)) & 65535;
if (($l9)) { goto B253; }
$l38 = (\is_int($v64 = $l21 + 4) ? $v64 : namespace\__add64($l21, 4));
if (((($l4 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { continue 1; }
$l39 = namespace\__add64(($l37 << (1 & 63)), $l38);
$l40 = 0;
$l9 = (namespace\f720($l2, $l3, $l36));
$l21 = 0;
goto B252;
B253:
$l38 = namespace\__add64(($l37 << (1 & 63)), $l36);
$l21 = (\is_int($v64 = $l38 + 2) ? $v64 : namespace\__add64($l38, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
$l40 = (namespace\f720($l2, $l3, $l38)) & 65535;
$l38 = namespace\__add64(($l40 << (1 & 63)), $l21);
$l39 = (\is_int($v64 = $l38 + 2) ? $v64 : namespace\__add64($l38, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { continue 1; }
$l9 = (namespace\f720($l2, $l3, $l38));
$l38 = $l36;
B252:
$l36 = $l9 & 65535;
if ((namespace\__ltu64($l4, (namespace\__add64(($l36 << (2 & 63)), $l39))))) { continue 1; }
F1932::run(($l14 + 384) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, $l26, $l17, $l8, 3, $l23, 0, 0, 0, $l34, $l35, $l38, $l37, $l21, $l40);
$l9 = (namespace\__loadI328U($l14 + 384));
namespace\__copy($__bloodpdfEngineM, ($l14 + 121) & 0xFFFFFFFF, $l32, 71);
if ((($l9 !== 1))) { continue 1; }
$l16 = (namespace\__loadI64($l14 + 456));
namespace\__copy($__bloodpdfEngineM, ($l14 + 320) & 0xFFFFFFFF, ($l14 + 128) & 0xFFFFFFFF, 64);
$l15 = 1;
$l16 = (F1933::run($l1, $l2, $l3, $l4, $l5, $l6, $l39, $l36, ($l14 + 320) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13));
goto B38;
B155:
if (((((($l19 + 4294967295) & 0xFFFFFFFF) & 255) >= 2))) { continue 1; }
$l21 = (F1006::run($l2, $l3, $l21, $l4, $l31));
if (((($l21 & 255) !== 1))) { continue 1; }
if ((($l33 === 1))) { goto B303; }
if ((($l9 === 6))) { goto B306; }
$l34 = (\is_int($v64 = $l23 + 8) ? $v64 : namespace\__add64($l23, 8));
if (((($l4 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { continue 1; }
$l41 = (namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4))));
$l33 = (namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 6) ? $v64 : namespace\__add64($l23, 6))));
$l37 = namespace\__add64(($l41 & 65535), $l23);
$l21 = (F1928::run($l2, $l3, $l37, $l4, $l31)) & 65535;
$l38 = 0;
$l39 = 0;
goto B123;
B306:
$l34 = (\is_int($v64 = $l23 + 12) ? $v64 : namespace\__add64($l23, 12));
if (((($l4 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { continue 1; }
$l41 = (namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 6) ? $v64 : namespace\__add64($l23, 6))));
$l38 = namespace\__add64(((namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4)))) & 65535), $l23);
$l39 = namespace\__add64(((namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 8) ? $v64 : namespace\__add64($l23, 8)))) & 65535), $l23);
$l33 = (namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 10) ? $v64 : namespace\__add64($l23, 10))));
$l37 = namespace\__add64(($l41 & 65535), $l23);
$l21 = (F1928::run($l2, $l3, $l37, $l4, $l31)) & 65535;
goto B123;
B303:
$l21 = (($l21 >> 32) & 4294967295);
$l34 = (\is_int($v64 = $l23 + 6) ? $v64 : namespace\__add64($l23, 6));
$l38 = 0;
$l33 = (namespace\f720($l2, $l3, (\is_int($v64 = $l23 + 4) ? $v64 : namespace\__add64($l23, 4))));
$l37 = 0;
$l39 = 0;
goto B123;
B126:
namespace\f48(1383817071, 124);
namespace\__trap();
B125:
namespace\f48(1383817071, 171);
namespace\__trap();
B124:
namespace\f48(1383817071, 179);
namespace\__trap();
B123:
if ((!namespace\__ltu64($l21, ($l33 & 65535)))) { continue 1; }
$l21 = namespace\__add64($l34, ($l21 << (1 & 63)));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2)))))) { continue 1; }
$l33 = (namespace\f720($l2, $l3, $l21));
if (((($l33 & 65535) === 0))) { continue 1; }
$l40 = namespace\__add64(($l33 & 65535), $l23);
$l21 = (\is_int($v64 = $l40 + 2) ? $v64 : namespace\__add64($l40, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
$l36 = (namespace\f720($l2, $l3, $l40)) & 65535;
if ((namespace\__ltu64($l4, (namespace\__add64(($l36 << (1 & 63)), $l21))))) { continue 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === 0))) { continue 2; }
if ((($l18 === 0))) { goto B77; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l12, $l18);
$t104 = namespace\f720($l2, $l3, $l21);
$l34 = namespace\__add64($l40, ($t104 & 65535));
$l35 = 0;
if ((($l9 === 6))) { goto B388; }
$l42 = 0;
goto B387;
B388:
$l35 = (\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B386; }
$l42 = (namespace\f720($l2, $l3, $l34)) & 65535;
$l34 = namespace\__add64(($l42 << (1 & 63)), $l35);
B387:
$l43 = (\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B386; }
$l33 = (namespace\f720($l2, $l3, $l34));
if (((($l33 & 65535) === 0))) { goto B386; }
$l44 = $l33 & 65535;
if ((($l9 === 6))) { goto B410; }
$l45 = (\is_int($v64 = $l34 + 4) ? $v64 : namespace\__add64($l34, 4));
if (((($l4 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B386; }
$l46 = namespace\__add64($l43, ($l44 << (1 & 63)));
$l47 = 0;
$l33 = (namespace\f720($l2, $l3, $l43));
$l34 = 0;
goto B409;
B410:
$l46 = namespace\__add64(($l44 << (1 & 63)), $l34);
$l34 = (\is_int($v64 = $l46 + 2) ? $v64 : namespace\__add64($l46, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B386; }
$l47 = (namespace\f720($l2, $l3, $l46)) & 65535;
$l45 = namespace\__add64(($l47 << (1 & 63)), $l34);
$l46 = (\is_int($v64 = $l45 + 2) ? $v64 : namespace\__add64($l45, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B386; }
$l33 = (namespace\f720($l2, $l3, $l45));
$l45 = $l43;
B409:
$l43 = $l33 & 65535;
if ((namespace\__ltu64($l4, (namespace\__add64(($l43 << (2 & 63)), $l46))))) { goto B386; }
F1932::run(($l14 + 384) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l24, $l25, $l26, $l17, $l8, $l19, $l23, $l38, $l37, $l39, $l35, $l42, $l45, (\is_int($v64 = $l44 + -1) ? $v64 : namespace\__add64($l44, -1)), $l34, $l47);
$l33 = (namespace\__loadI328U($l14 + 384));
namespace\__copy($__bloodpdfEngineM, ($l14 + 50) & 0xFFFFFFFF, $l32, 71);
if ((($l33 === 1))) { goto B385; }
B386:
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
continue 1;
B385:
break;
}
$l16 = (namespace\__loadI64($l14 + 456));
namespace\__copy($__bloodpdfEngineM, ($l14 + 256) & 0xFFFFFFFF, ($l14 + 57) & 0xFFFFFFFF, 64);
$l15 = 1;
$l16 = (F1933::run($l1, $l2, $l3, $l4, $l5, $l6, $l46, $l43, ($l14 + 256) & 0xFFFFFFFF, $l16, $l10, $l11, $l12, $l13));
goto B38;
B122:
$l21 = namespace\__add64($l23, ($l21 << (1 & 63)));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l21 + 8) ? $v64 : namespace\__add64($l21, 8)))))) { continue 1; }
$l35 = namespace\__add64(((namespace\f720($l2, $l3, (\is_int($v64 = $l21 + 6) ? $v64 : namespace\__add64($l21, 6)))) & 65535), $l23);
$l37 = (\is_int($v64 = $l35 + 2) ? $v64 : namespace\__add64($l35, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { continue 1; }
$l38 = (namespace\f720($l2, $l3, $l35)) & 65535;
if ((namespace\__ltu64($l4, (namespace\__add64(($l38 << (1 & 63)), $l37))))) { continue 1; }
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l38))) { continue 2; }
if ((($l18 === 0))) { goto B77; }
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32($l12, $l18);
$l23 = $l21 << (1 & 63);
$l36 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l21 = $l36;
$t130 = namespace\f720($l2, $l3, (\is_int($v64 = $l23 + $l37) ? $v64 : namespace\__add64($l23, $l37)));
$l34 = namespace\__add64($l35, ($t130 & 65535));
$l23 = (\is_int($v64 = $l34 + 4) ? $v64 : namespace\__add64($l34, 4));
if (((($l4 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
$l19 = (namespace\f720($l2, $l3, $l34));
$l39 = (\is_int($v64 = $l34 + 2) ? $v64 : namespace\__add64($l34, 2));
$l9 = (namespace\f720($l2, $l3, $l39));
$l34 = $l9 & 65535;
$l21 = $l36;
if (((($l9 & 65535) < 2))) { continue 1; }
$l21 = $l36;
if ((namespace\__ltu64($l4, (namespace\__add64($l39, ($l34 << (1 & 63))))))) { continue 1; }
namespace\__zero24($l14 + 464);
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l21 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === 0))) { goto B507; }
F1934::run(($l14 + 32) & 0xFFFFFFFF, $l1, $l2, $l3, $l5, $l6, $l24, $l25, $l26, $l17, $l21);
if ((((namespace\__loadI64($l14 + 32)) !== 1))) { goto B508; }
$l21 = (namespace\__loadI64($l14 + 40));
$l9 = (namespace\f720($l2, $l3, $l23));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B521; }
if ((((namespace\__loadI3216U((($l26 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 20)) !== ($l9 & 65535)))) { goto B508; }
namespace\__storeI64((namespace\f69(($l14 + 464) & 0xFFFFFFFF, 8, 2767634143)), $l21);
$l34 = (\is_int($v64 = $l34 + -1) ? $v64 : namespace\__add64($l34, -1));
$l23 = (\is_int($v64 = $l23 + 2) ? $v64 : namespace\__add64($l23, 2));
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
B521:
break;
}
namespace\f48(1383817071, 679);
namespace\__trap();
B508:
$l21 = $l36;
if ((((namespace\__loadI64($l14 + 480)) === 0))) { continue 1; }
namespace\f80((namespace\__loadI6432U($l14 + 464)));
$l21 = $l36;
continue 1;
B507:
break;
}
namespace\__storeI3216((($l28 + 20) & 0xFFFFFFFF), $l19);
$l11 = (namespace\__loadI64($l14 + 472));
$l15 = $l11;
$l33 = (namespace\__loadI32($l14 + 464));
$l10 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B562; }
$l8 = (namespace\__loadI64($l10));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B561; }
$t153 = namespace\__loadI32((($l26 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF) + 12);
$t154 = namespace\__loadI32($l28 + 12);
namespace\__storeI32($l28 + 12, $t153 | $t154);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
B562:
if ((($l5 === 0))) { goto B579; }
$t156 = F1931::run($l1, $l2, $l3, $l5, $l6, $l19);
namespace\__storeI328((($l28 + 22) & 0xFFFFFFFF), (int)((($t156 & 65535) === 3)));
B579:
if ((($l11 !== 1))) { goto B557; }
$l15 = (namespace\__loadI64($l33));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B560; }
$l10 = ($l26 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l10 + 22)))) { goto B557; }
$l10 = (namespace\__loadI32($l10));
$l12 = (namespace\__loadI32($l28));
if ((($l12 !== 1604))) { goto B559; }
$l15 = (F1935::run($l10, 0));
if (((($l15 & 255) !== 1))) { goto B559; }
$l10 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B558;
B561:
namespace\f48(1383817071, 726);
namespace\__trap();
B560:
namespace\f48(1383817071, 757);
namespace\__trap();
B559:
if ((((($l12 + 4294967295) & 0xFFFFFFFF) > 32766))) { goto B557; }
if ((((($l10 + 4294967295) & 0xFFFFFFFF) >= 32767))) { goto B557; }
$l10 = ((($l12 << (15 & 31)) & 0xFFFFFFFF) | $l10) | 2147483648;
B558:
namespace\__storeI32($l28, $l10);
B557:
$l15 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B622; }
$l4 = (namespace\__loadI64((($l33 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l18 = 0;
$l15 = $l16;
$l8 = $l16;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l17 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l17;
$l2 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 28);
$l7 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 28);
$l19 = ($l33 + (((($l21 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l15))) { goto B645; }
$l3 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if (((($l4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B644; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B643; }
$t174 = namespace\__loadI64($l19);
if ((($l15 !== $t174))) { goto B643; }
$l12 = ($l26 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 22)) !== 1))) { goto B656; }
$l1 = (namespace\__loadI32($l12));
if ((((($l1 + 4294965744) & 0xFFFFFFFF) > 751))) { goto B656; }
$l15 = (namespace\__loadI64($l12 + 12));
$l2 = (namespace\__loadI3216U($l12 + 22));
$l10 = ($l26 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
namespace\__storeI328($l10 + 27, (namespace\__loadI328U($l12 + 27)));
namespace\__storeI328($l10 + 26, $l18);
namespace\__storeI328($l10 + 25, (namespace\__loadI328U($l12 + 25)));
namespace\__storeI328($l10 + 24, 1);
namespace\__storeI3216($l10 + 22, $l2);
namespace\__storeI3216($l10 + 20, 65535);
namespace\__storeI64($l10 + 12, $l15);
namespace\__storeI64($l10 + 4, 0);
namespace\__storeI32($l10, $l1);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
B656:
if ((($l21 === 255))) { goto B642; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l15 = $l3;
continue 2;
B645:
if ((((namespace\__loadI64($l14 + 480)) === 0))) { goto B690; }
namespace\f80($l33);
B690:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B78; }
namespace\__storeI64($l13 + 8, $l8);
goto B78;
B644:
$l12 = ($l10 + $l7) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l12));
$l5 = (namespace\__loadI64($l12 + 8));
$l6 = (namespace\__loadI64($l12 + 16));
$l1 = ($l10 + $l2) & 0xFFFFFFFF;
namespace\__storeI32($l1 + 24, (namespace\__loadI32($l12 + 24)));
namespace\__storeI64($l1 + 16, $l6);
namespace\__storeI64($l1 + 8, $l5);
namespace\__storeI64($l1, $l15);
goto B641;
B643:
$l1 = ($l10 + $l7) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l1));
$l5 = (namespace\__loadI64($l1 + 8));
$l6 = (namespace\__loadI64($l1 + 16));
$l9 = (namespace\__loadI3216U($l1 + 24));
$l12 = ($l10 + $l2) & 0xFFFFFFFF;
namespace\__storeI328((($l12 + 26) & 0xFFFFFFFF), $l18);
$l1 = (namespace\__loadI328U((($l1 + 27) & 0xFFFFFFFF)));
namespace\__storeI3216($l12 + 24, $l9);
namespace\__storeI64($l12 + 16, $l6);
namespace\__storeI64($l12 + 8, $l5);
namespace\__storeI64($l12, $l15);
namespace\__storeI328((($l12 + 27) & 0xFFFFFFFF), $l1);
goto B641;
B642:
namespace\f45(1383817071, 915);
namespace\__trap();
B641:
$l10 = ($l10 + 28) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l15 = $l3;
continue 1;
}
break;
}
B622:
namespace\f45(1383817071, 827);
namespace\__trap();
B121:
$l21 = namespace\__add64($l23, ($l21 << (1 & 63)));
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l21 + 8) ? $v64 : namespace\__add64($l21, 8)))))) { continue 1; }
$l21 = namespace\__add64(((namespace\f720($l2, $l3, (\is_int($v64 = $l21 + 6) ? $v64 : namespace\__add64($l21, 6)))) & 65535), $l23);
$l23 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
if (((($l4 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { continue 1; }
$l9 = (namespace\f720($l2, $l3, $l21));
$l21 = $l9 & 65535;
if (((((($l9 + 4294967263) & 0xFFFFFFFF) & 65535) < 65504))) { continue 1; }
$l34 = (\is_int($v64 = $l30 + $l21) ? $v64 : namespace\__add64($l30, $l21));
if (((($l11 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { continue 1; }
if ((namespace\__ltu64($l4, (namespace\__add64(($l21 << (1 & 63)), $l23))))) { continue 1; }
break;
}
$l18 = (namespace\__loadI328U((($l28 + 22) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U($l28 + 27));
$l33 = (namespace\__loadI328U($l28 + 23));
$l31 = (namespace\__loadI32($l28 + 16));
$l24 = (namespace\__loadI32($l28 + 12));
$l9 = (namespace\__loadI32($l28));
$l10 = 0;
$l16 = 0;
if ((($l34 === 0))) { goto B784; }
namespace\f73(($l14 + 8) & 0xFFFFFFFF, 0, 0, 0, 28, $l34, 0, 2767634143);
$l10 = (namespace\__loadI32($l14 + 8));
$l16 = (namespace\__loadI64($l14 + 24));
B784:
namespace\__store24($l14 + 488, $l16, 0, $l10);
$l16 = $l8;
$l10 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 !== 0))) { goto B801; }
$l28 = (($l9 === 3635)) ? 57344 : 0;
$l15 = $l21 << (1 & 63);
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 !== $l16))) { goto B810; }
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = (((((($l27 * 28) & 0xFFFFFFFF)) + $l26) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B807; }
namespace\__storeI32($l14 + 216, (namespace\__loadI32($l10 + 24)));
namespace\__storeI64($l14 + 208, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l14 + 200, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l14 + 192, (namespace\__loadI64($l10)));
$l12 = (namespace\f69(($l14 + 488) & 0xFFFFFFFF, 28, 2767634143));
namespace\__storeI32($l12 + 24, (namespace\__loadI32($l14 + 216)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l14 + 208)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l14 + 200)));
namespace\__storeI64($l12, (namespace\__loadI64($l14 + 192)));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l10 = ($l10 + 28) & 0xFFFFFFFF;
continue 1;
}
B810:
$l12 = (namespace\f720($l2, $l3, (\is_int($v64 = $l23 + $l16) ? $v64 : namespace\__add64($l23, $l16))));
$l7 = $l18;
if ((($l5 === 0))) { goto B845; }
$l7 = (int)((((F1931::run($l1, $l2, $l3, $l5, $l6, $l12)) & 65535) === 3));
B845:
$l10 = (namespace\f69(($l14 + 488) & 0xFFFFFFFF, 28, 2767634143));
namespace\__storeI328($l10 + 27, $l19);
namespace\__storeI328($l10 + 26, 0);
namespace\__storeI3216($l10 + 24, 0);
namespace\__storeI328($l10 + 22, $l7 & 1);
namespace\__storeI3216($l10 + 20, $l12);
namespace\__storeI32($l10 + 16, $l31);
namespace\__storeI64($l10 + 4, 0);
$l12 = (int)(($l16 === 0));
namespace\__storeI328($l10 + 23, $l12 & $l33);
namespace\__storeI32($l10 + 12, ($l12) ? $l24 : 0);
namespace\__storeI32($l10, ($l12) ? $l9 : $l28);
$l16 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
continue 1;
}
B807:
if ((((namespace\__loadI64($l13 + 16)) === 0))) { goto B868; }
namespace\f80($l26);
B868:
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l14 + 504)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l14 + 496)));
namespace\__storeI64($l13, (namespace\__loadI64($l14 + 488)));
$l16 = (\is_int($v64 = $l8 + $l21) ? $v64 : namespace\__add64($l8, $l21));
goto B78;
B801:
namespace\__storeI32($l14 + 248, (namespace\__loadI32($l10 + 24)));
namespace\__storeI64($l14 + 240, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l14 + 232, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l14 + 224, (namespace\__loadI64($l10)));
$l12 = (namespace\f69(($l14 + 488) & 0xFFFFFFFF, 28, 2767634143));
namespace\__storeI32($l12 + 24, (namespace\__loadI32($l14 + 248)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l14 + 240)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l14 + 232)));
namespace\__storeI64($l12, (namespace\__loadI64($l14 + 224)));
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l10 = ($l10 + 28) & 0xFFFFFFFF;
continue 1;
}
B86:
namespace\f48(1383817071, 79);
namespace\__trap();
B79:
namespace\f48(1383817071, 70);
namespace\__trap();
B78:
$l15 = 1;
goto B38;
B77:
$l15 = 0;
B42:
$l16 = 0;
B38:
namespace\__storeI64($l0, $l15);
namespace\__storeI64($l0 + 8, $l16);
$__bloodpdfEngineG0 = ($l14 + 512) & 0xFFFFFFFF;
}
}
