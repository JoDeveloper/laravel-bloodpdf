<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2749 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (((($l1 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B9; }
if (((((int)(($l2 === 0))) === 0))) { goto B9; }
F2811::run($l3, (\is_int($v64 = $l1 + -1075) ? $v64 : namespace\__add64($l1, -1075)));
$l1 = (namespace\__loadI64($l3 + 8));
$l2 = (namespace\__loadI64($l3));
goto B8;
B9:
F2199::run(($l3 + 32) & 0xFFFFFFFF, $l1, (($l1 === 0)) ? $l2 : ($l2 | 4503599627370496));
$l4 = (namespace\__loadI64($l3 + 40));
$l1 = (namespace\__loadI64($l3 + 32));
$l2 = (namespace\__loadI64($l3 + 56));
$l5 = (namespace\__loadI64($l3 + 48));
$l6 = (\is_int($v64 = $l2 + $l5) ? $v64 : namespace\__add64($l2, $l5));
if ((!namespace\__ltu64($l6, ($l2 << (1 & 63))))) { goto B26; }
$l2 = namespace\__add64($l4, (((int)((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))))));
$l4 = namespace\__rotl64((namespace\__mul64($l2, -3689348814741910323)), 63);
if ((namespace\__ltu64(1844674407370955161, $l4))) { goto B34; }
$l2 = namespace\__rotl64((namespace\__mul64($l2, -4078282918271054303)), 56);
$l7 = (int)((($l2 ^ \PHP_INT_MIN) < (184467440738 ^ \PHP_INT_MIN)));
F2812::run(($l3 + 16) & 0xFFFFFFFF, ($l7) ? $l2 : $l4, namespace\__add64((($l7) ? 9 : 2), $l1));
$l1 = (namespace\__loadI64($l3 + 24));
$l2 = (namespace\__loadI64($l3 + 16));
goto B8;
B34:
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
goto B8;
B26:
$l2 = namespace\__add64((F2201::run($l5)), ((\is_int($v64 = $l4 * 10) ? $v64 : namespace\__mul64($l4, 10))));
B8:
namespace\__storeI64($l0, $l2);
namespace\__storeI64($l0 + 8, $l1);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
