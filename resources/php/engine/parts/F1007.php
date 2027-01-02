<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1007 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
if (((($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B12; }
if (((($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B12; }
$t3 = (((namespace\f720($l0, $l1, $l2)) & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t3 === 0) { goto B20; } elseif ($t3 === 1) { goto B19; } else { goto B12; }
B20:
$l8 = (\is_int($v64 = $l2 + 6) ? $v64 : namespace\__add64($l2, 6));
if (((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B12; }
if (((($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B12; }
$l9 = (namespace\f720($l0, $l1, (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2))));
$l10 = (namespace\f720($l0, $l1, $l7));
if (((($l4 & 65535) < ($l9 & 65535)))) { goto B12; }
$l9 = ($l4 - $l9) & 0xFFFFFFFF;
if (((($l9 & 65535) >= ($l10 & 65535)))) { goto B12; }
$l7 = namespace\__add64((($l9 & 65535) << (1 & 63)), $l8);
$l2 = (\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2));
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B12; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B18; }
goto B12;
B19:
$l8 = (namespace\f720($l0, $l1, (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2)))) & 65535;
$l2 = namespace\__add64(((\is_int($v64 = $l8 * 6) ? $v64 : namespace\__mul64($l8, 6))), $l7);
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B12; }
if (((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B12; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B12; }
$l11 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l8 - $l3) ? $v64 : namespace\__sub64($l8, $l3))), 1)), $l3);
namespace\f20($l5, $l11, 0, 6, 0);
if (((((int)(((namespace\__loadI64($l5 + 8)) === 0))) === 0))) { goto B64; }
$t18 = namespace\__loadI64($l5);
$l2 = (\is_int($v64 = $l7 + $t18) ? $v64 : namespace\__add64($l7, $t18));
if (((($l2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B63; }
$l9 = (namespace\f720($l0, $l1, $l2));
$l12 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if (((($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B62; }
$l10 = (namespace\f720($l0, $l1, $l12));
$l13 = $l4 & 65535;
if ((($l13 >= ($l9 & 65535)))) { goto B79; }
$l8 = $l11;
continue 1;
B79:
if ((($l13 > ($l10 & 65535)))) { goto B61; }
$l7 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B18; }
namespace\f45(234056085, 192);
namespace\__trap();
B64:
namespace\f45(234056085, 159);
namespace\__trap();
B63:
namespace\f45(234056085, 155);
namespace\__trap();
B62:
namespace\f45(234056085, 169);
namespace\__trap();
B61:
$l3 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B18:
$l6 = (namespace\f720($l0, $l1, $l7));
B12:
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
}
}
