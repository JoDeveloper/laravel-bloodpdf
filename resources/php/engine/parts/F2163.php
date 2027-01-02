<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2163 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 4648));
$t1 = namespace\__loadI32($l0 + 4640);
$l4 = ((((((($l3 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $t1) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 2440));
$l6 = (namespace\__loadI64($l0 + 2432));
$l7 = (namespace\__loadI32($l0 + 2424));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B18; }
$l8 = (namespace\__loadI32($l4));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B17; }
$l9 = (namespace\__loadI32((($l4 + 4) & 0xFFFFFFFF)));
if ((($l5 !== 0))) { goto B29; }
namespace\__store24($l2 + 8, 0, $l6, $l7);
namespace\f579(($l2 + 8) & 0xFFFFFFFF, $l6, $l6, 4192556905);
$l7 = (namespace\__loadI32($l2 + 8));
$l6 = (namespace\__loadI64($l2 + 16));
$l5 = (namespace\__loadI64($l2 + 24));
namespace\__store24($l0 + 2424, $l5, $l6, $l7);
B29:
namespace\__storeI32((($l7 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
namespace\__storeI64($l0 + 4648, $l3);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
B18:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B17:
namespace\f48(2096278452, 17);
namespace\__trap();
}
}
