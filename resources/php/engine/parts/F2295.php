<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2295 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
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
$l5 = (namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF)));
if ((!((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B28; }
$l6 = (namespace\__loadI64($l0 + 32));
if ((($l6 === 0))) { goto B28; }
$l7 = (\is_int($v64 = $l5 + 4294967294) ? $v64 : namespace\__add64($l5, 4294967294));
$l8 = (\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2));
$l9 = (($l4 & 0xFFFFFFFF)) >> (25 & 31);
$l10 = (namespace\__loadI32($l0));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l4 & $l8;
$l13 = ($l10 + ((((($l7 & $l12) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = (namespace\__loadI328U($l13));
$l15 = (namespace\__loadI328U($l13 + 1));
$l16 = (namespace\__loadI328U($l13 + 2));
$l17 = (namespace\__loadI328U($l13 + 3));
$l18 = (namespace\__loadI328U($l13 + 4));
$l19 = (namespace\__loadI328U($l13 + 5));
$l20 = (namespace\__loadI328U($l13 + 6));
$l21 = (namespace\__loadI328U($l13 + 7));
$l22 = (namespace\__loadI328U($l13 + 8));
$l23 = (namespace\__loadI328U($l13 + 9));
$l24 = (namespace\__loadI328U($l13 + 10));
$l25 = (namespace\__loadI328U($l13 + 11));
$l26 = (namespace\__loadI328U($l13 + 12));
$l27 = (namespace\__loadI328U($l13 + 13));
$l28 = (namespace\__loadI328U($l13 + 14));
$l29 = (namespace\__loadI328U($l13 + 15));
$l13 = (namespace\f584((0 - ((int)(($l14 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l9)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l9)))) & 0xFFFFFFFF));
$l13 = ((($l11 === 0)) ? (($l13 + 4294967295) & 0xFFFFFFFF) : 4294967295) & $l13;
$l5 = $l12 << (3 & 63);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B83; }
$l4 = namespace\__add64($l5, ((namespace\__ctz32($l13))));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B28; }
$l30 = (namespace\__loadI32((((namespace\__loadI32($l0 + 24)) + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l4 = $l30;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B91; }
if ((((namespace\__loadI32((($l1 + (($l30 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === $l3))) { goto B27; }
B91:
$l13 = (($l13 + 4294967295) & 0xFFFFFFFF) & $l13;
continue 1;
}
B83:
if (((namespace\f584((0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF)))) { goto B28; }
$l11 = (\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2));
$l4 = (\is_int($v64 = $l12 + $l11) ? $v64 : namespace\__add64($l12, $l11));
continue 1;
}
B28:
$l4 = -1;
B27:
return $l4;
}
}
