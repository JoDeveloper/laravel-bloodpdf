<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2099 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 8));
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B8; }
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
if ((($l1 === 0))) { goto B7; }
if ((($l1 === $l3))) { goto B16; }
$l4 = (namespace\__loadI64($l0 + 16));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B16; }
$t6 = namespace\__loadI6432U($l0);
$l5 = $l4 << (1 & 63);
namespace\f78(($l2 + 8) & 0xFFFFFFFF, $t6, $l3, $l4, 8, (($l4 < 1)) ? $l1 : (((($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l5), 0, 1164100693);
$l4 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI6432($l0, $l4);
B16:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
namespace\__storeI64((namespace\f74($l0, 8, 3176791905)), 0);
$l3 = (namespace\__loadI64($l0 + 8));
continue 1;
}
B8:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B7:
namespace\f45(1588395952, 6);
namespace\__trap();
}
}
