<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1164 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l0 + 24) & 0xFFFFFFFF;
$l4 = (((namespace\__loadI64($l0 + 224)) >> 13) & 2251799813685247);
$l5 = (namespace\__loadI64($l0 + 32));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B7; }
namespace\f78($l2, 0, 0, 0, 2, (($l5 === 0)) ? 256 : 8192, 0, 3564409411);
$l5 = (namespace\__loadI64($l2));
$l6 = (namespace\__loadI64($l2 + 16));
$l7 = (namespace\f74($l3, 24, 3564409411));
namespace\__storeI64($l7 + 16, $l6);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI32($l7 + 4, 0);
namespace\__storeI6432($l7, $l5);
$l5 = (namespace\__loadI64($l0 + 32));
B7:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B29; }
$l3 = (namespace\__loadI32($l3));
$l7 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B35; }
namespace\__store24($l2 + 24, 0, $l5, $l3);
F1319::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l5, 3564409411);
$l3 = (namespace\__loadI32($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__store24($l0 + 24, (namespace\__loadI64($l2 + 40)), $l4, $l3);
B35:
F1320::run(($l3 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1);
$t14 = namespace\__loadI64($l0 + 224);
$l4 = (\is_int($v64 = $t14 + 1) ? $v64 : namespace\__add64($t14, 1));
if ((($l4 === 0))) { goto B28; }
namespace\__storeI64($l0 + 224, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
B29:
namespace\f48(1782204705, 29);
namespace\__trap();
B28:
namespace\f45(1782204705, 34);
namespace\__trap();
}
}
