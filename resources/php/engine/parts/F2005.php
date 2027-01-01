<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2005 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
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
if (((((int)(($l4 === 0))) === 0))) { goto B12; }
$s0 = 1;
return $s0;
B12:
$l7 = 0;
if ((((127 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B19; }
$l8 = (namespace\__loadI32($l6));
if ((($l8 === 0))) { goto B19; }
$l9 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$t4 = namespace\__loadI64($l3 + 32);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B33; }
$l10 = $l2;
$l11 = (namespace\__loadI32($l3 + 24));
$l12 = ($l9 & 0xFFFFFFFF);
$t8 = (namespace\__loadI328U((($l11 + $l12) & 0xFFFFFFFF)));
if ($t8 === 0) { goto B39; } elseif ($t8 === 1) { goto B40; } elseif ($t8 === 2) { goto B28; } elseif ($t8 === 3) { goto B41; } else { goto B39; }
B41:
$l13 = (namespace\__loadI64($l1 + 56));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B19; }
$l14 = (namespace\__loadI32($l1 + 48));
$l2 = ($l14 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = 1;
if ((($l9 === 0))) { goto B57; }
$l15 = (int)(((namespace\__loadI328U((((($l11 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF))) !== 2));
B57:
$l2 = (namespace\__loadI32($l2));
$l4 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l12 = ($l12 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 4294967295))) { goto B19; }
if ((($l8 === 0))) { goto B19; }
namespace\__storeI32($l6, ($l8 + 4294967295) & 0xFFFFFFFF);
$t17 = namespace\__loadI64($l3 + 8);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B32; }
$t19 = namespace\__loadI32($l3);
if (((((F1604::run($l0, $l1, $l2, ($t19 + $l12) & 0xFFFFFFFF, $l4, $l6)) & 1) === 0))) { goto B77; }
$l7 = (F2005::run($l0, $l1, $l2, $l3, $l9, $l4, $l6));
if ((($l15 | $l7) & 1)) { goto B26; }
B77:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B31; }
$l2 = (namespace\__loadI32((($l14 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI32($l6));
continue 1;
}
B40:
$l4 = (namespace\__loadI64($l0 + 152));
if (((($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B29; }
namespace\f48(1342851385, 33);
namespace\__trap();
B39:
$l13 = (namespace\__loadI64($l0 + 152));
if (((($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B30; }
namespace\f48(1342851385, 67);
namespace\__trap();
B33:
namespace\f48(1342851385, 20);
namespace\__trap();
B32:
namespace\f48(1342851385, 250);
namespace\__trap();
B31:
namespace\f48(1342851385, 278);
namespace\__trap();
B30:
$l15 = (namespace\__loadI32($l0 + 144));
$l2 = ($l15 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = 1;
if ((($l9 === 0))) { goto B123; }
$l16 = (int)(((namespace\__loadI328U((((($l11 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF))) === 0));
B123:
$l2 = (namespace\__loadI32($l2));
$l4 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l14 = ($l13 & 0xFFFFFFFF);
$l11 = ($l12 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 4294967295))) { goto B19; }
if ((($l8 === 0))) { goto B19; }
if ((($l2 >= $l14))) { goto B141; }
$l12 = ($l15 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l12 + 26) & 0xFFFFFFFF))) !== 1))) { goto B144; }
namespace\__storeI32($l6, ($l8 + 4294967295) & 0xFFFFFFFF);
$t40 = namespace\__loadI64($l3 + 8);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN)))) { goto B134; }
$t42 = namespace\__loadI32($l3);
if (((((F1604::run($l0, $l1, $l2, ($t42 + $l11) & 0xFFFFFFFF, $l4, $l6)) & 1) === 0))) { goto B144; }
$l7 = (F2005::run($l0, $l1, $l2, $l3, $l9, $l4, $l6));
if ((($l16 | $l7) & 1)) { goto B26; }
B144:
$l8 = (namespace\__loadI32($l6));
$l2 = (namespace\__loadI32($l12));
continue 1;
B141:
break;
}
namespace\f48(1342851385, 99);
namespace\__trap();
B134:
namespace\f48(1342851385, 120);
namespace\__trap();
B29:
$l8 = (namespace\__loadI32($l0 + 144));
$l2 = (namespace\__loadI32((($l8 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l2 === 4294967295))) { goto B26; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B182; }
$l7 = 0;
if ((((namespace\__loadI328U((((($l8 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) === 1))) { goto B27; }
goto B26;
B182:
namespace\f48(1342851385, 46);
namespace\__trap();
B28:
$t55 = namespace\__loadI64($l1 + 56);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t55 ^ \PHP_INT_MIN)))) { goto B19; }
$l7 = 0;
$l2 = (namespace\__loadI32((((namespace\__loadI32($l1 + 48)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l2 === 4294967295))) { goto B26; }
B27:
$l7 = (F1603::run($l0, $l1, $l2, $l3, $l9, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)), $l6));
B26:
$s0 = $l7;
return $s0;
B19:
return 0;
}
}
