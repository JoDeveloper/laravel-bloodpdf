<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2045 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 8);
$l6 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B13; }
if (((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B21; }
if (((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B21; }
$l7 = (namespace\f695($l1, $l2, $l3));
$l8 = (namespace\f695($l1, $l2, (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2)))) & 65535;
$t5 = (($l7 & 65535) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { goto B20; } elseif ($t5 === 1) { goto B19; } else { goto B18; }
B21:
namespace\__zero24($l0);
goto B17;
B20:
$l3 = namespace\__add64(($l8 << (1 & 63)), $l6);
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B18; }
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B18; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B18; }
$l7 = (namespace\f695($l1, $l2, $l6));
namespace\__storeI3216((namespace\f74(($l5 + 8) & 0xFFFFFFFF, 2, 2025561743)), $l7);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
continue 1;
}
B19:
$l9 = namespace\__add64(((\is_int($v64 = $l8 * 6) ? $v64 : namespace\__mul64($l8, 6))), $l6);
if (((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B18; }
if (((($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B18; }
$l9 = (\is_int($v64 = $l3 + 6) ? $v64 : namespace\__add64($l3, 6));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l8))) { goto B18; }
$l4 = (\is_int($v64 = $l3 * 6) ? $v64 : namespace\__mul64($l3, 6));
$l7 = (namespace\f695($l1, $l2, (\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6))));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l10 = (namespace\f695($l1, $l2, (\is_int($v64 = $l4 + $l9) ? $v64 : namespace\__add64($l4, $l9)))) & 65535;
$l7 = $l7 & 65535;
if ((($l10 < $l7))) { continue 1; }
$t17 = namespace\__loadI64($l5 + 16);
if ((namespace\__ltu64(65536, (namespace\__add64($t17, ((((($l10 - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF))))))) { continue 1; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l7))) { continue 2; }
namespace\__storeI3216((namespace\f74(($l5 + 8) & 0xFFFFFFFF, 2, 2025561743)), $l7);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
B18:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l5 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l5 + 8)));
B17:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B13:
namespace\f45(1012780871, 6);
namespace\__trap();
}
}
