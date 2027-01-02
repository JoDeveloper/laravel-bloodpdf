<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F267 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI32($l1 + 64);
$l4 = (namespace\__loadI64($l1 + 72));
$l5 = (($l4 === 0)) ? 1299584 : $t0;
F729::run(($l3 + 28) & 0xFFFFFFFF, $l5, $l4, 1129270354);
$l6 = 0;
if ((((namespace\__loadI328U($l3 + 28)) !== 1))) { goto B26; }
$l7 = (namespace\__loadI32($l3 + 44));
$l8 = (namespace\__loadI6432U($l3 + 40));
F729::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l4, 1129333068);
if ((((namespace\__loadI328U($l3 + 8)) !== 1))) { goto B26; }
$l9 = (\is_int($v64 = $l7 + $l8) ? $v64 : namespace\__add64($l7, $l8));
$l4 = (namespace\__loadI64($l1 + 48));
if (((($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B26; }
$l10 = (namespace\__loadI6432U($l3 + 20));
$l5 = (namespace\__loadI32($l3 + 24));
$l11 = (\is_int($v64 = $l10 + $l5) ? $v64 : namespace\__add64($l10, $l5));
if (((($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B26; }
if ((($l7 < 14))) { goto B26; }
if ((($l5 < 14))) { goto B26; }
if ((((namespace\__loadI3216U($l1 + 768)) === 0))) { goto B26; }
$t17 = namespace\__loadI32($l1 + 40);
$l1 = (($l4 === 0)) ? 1299584 : $t17;
if (((namespace\f720($l1, $l4, $l8)) & 65535)) { goto B26; }
if (((((namespace\f720($l1, $l4, $l10)) & 65535) > 1))) { goto B26; }
if (((((namespace\f720($l1, $l4, (\is_int($v64 = $l10 + 4) ? $v64 : namespace\__add64($l10, 4)))) & 65535) === 0))) { goto B26; }
$l5 = (F737::run($l1, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : namespace\__add64($l8, 4))));
$l7 = (namespace\f720($l1, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2))));
$l12 = (F737::run($l1, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : namespace\__add64($l8, 8))));
$l13 = (namespace\f720($l1, $l4, (\is_int($v64 = $l8 + 12) ? $v64 : namespace\__add64($l8, 12))));
$l14 = (namespace\f720($l1, $l4, (\is_int($v64 = $l10 + 12) ? $v64 : namespace\__add64($l10, 12))));
$l15 = (namespace\f720($l1, $l4, (\is_int($v64 = $l10 + 2) ? $v64 : namespace\__add64($l10, 2))));
$l16 = (F737::run($l1, $l4, (\is_int($v64 = $l10 + 8) ? $v64 : namespace\__add64($l10, 8))));
$l17 = $l7 & 65535;
$l18 = (\is_int($v64 = $l5 + $l8) ? $v64 : namespace\__add64($l5, $l8));
if ((namespace\__ltu64($l9, (namespace\__add64(((\is_int($v64 = $l17 * 6) ? $v64 : namespace\__mul64($l17, 6))), $l18))))) { goto B26; }
$l19 = $l13 & 65535;
$l8 = (\is_int($v64 = $l12 + $l8) ? $v64 : namespace\__add64($l12, $l8));
if ((namespace\__ltu64($l9, (namespace\__add64(($l19 << (2 & 63)), $l8))))) { goto B26; }
$l20 = $l15 & 65535;
$l21 = $l14 & 65535;
$l9 = (\is_int($v64 = $l20 + $l21) ? $v64 : namespace\__add64($l20, $l21));
if ((namespace\__ltu64(((namespace\f720($l1, $l4, (\is_int($v64 = $l10 + 6) ? $v64 : namespace\__add64($l10, 6)))) & 65535), $l9))) { goto B26; }
$l4 = (\is_int($v64 = $l16 + $l10) ? $v64 : namespace\__add64($l16, $l10));
if ((namespace\__ltu64($l11, (namespace\__add64(($l9 << (2 & 63)), $l4))))) { goto B26; }
namespace\__storeI64($l0 + 56, $l20);
namespace\__storeI64($l0 + 48, namespace\__add64($l4, ($l21 << (2 & 63))));
namespace\__storeI64($l0 + 40, $l19);
namespace\__storeI64($l0 + 32, $l8);
namespace\__storeI64($l0 + 24, $l17);
namespace\__storeI64($l0 + 16, $l18);
namespace\__storeI64($l0 + 8, $l2);
$l6 = 1;
B26:
namespace\__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
