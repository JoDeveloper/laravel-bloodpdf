<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1890 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (namespace\__loadI64($l0 + 8));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B5; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B10; }
F1888::run(($l12 + 32) & 0xFFFFFFFF, (\is_int($v64 = $l13 - $l8) ? $v64 : namespace\__sub64($l13, $l8)), $l9, $l10, $l11);
F1889::run($l0, ($l12 + 32) & 0xFFFFFFFF);
F1000::run($l1, 0);
$l13 = (namespace\__loadI64($l0 + 8));
continue 1;
}
B10:
$l5 = 65536;
$l11 = ((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l6;
if ((namespace\__ltu64((namespace\__divu64(65536, $l13)), $l11))) { goto B26; }
if ((($l11 === 0))) { goto B25; }
$l5 = (\is_int($v64 = $l13 * $l11) ? $v64 : namespace\__mul64($l13, $l11));
B26:
$l11 = (namespace\f266($l5, 1, 3895699521));
namespace\__storeI64($l12 + 24, $l5);
namespace\__storeI64($l12 + 16, $l5);
namespace\__storeI32($l12 + 12, 0);
namespace\__storeI6432($l12 + 8, $l11);
goto B24;
B25:
namespace\__zero24($l12 + 8);
B24:
$l0 = ($l3 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B47; }
$t8 = namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF));
$t9 = namespace\__loadI64((($l0 + 4294967288) & 0xFFFFFFFF));
$t10 = namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF));
$t11 = namespace\__loadI64($l0);
F1891::run(($l12 + 8) & 0xFFFFFFFF, $l13, $t8, $t9, $t10, $t11);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l0 = ($l0 + 56) & 0xFFFFFFFF;
continue 1;
}
B47:
if ((((namespace\__loadI64($l2 + 16)) === 0))) { goto B62; }
namespace\f80((namespace\__loadI6432U($l2)));
B62:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l12 + 24)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l2, (namespace\__loadI64($l12 + 8)));
B5:
$__bloodpdfEngineG0 = ($l12 + 96) & 0xFFFFFFFF;
return $l13;
}
}
