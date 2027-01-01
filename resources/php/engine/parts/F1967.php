<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1967 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$l6 = ($l0 + ((($l2 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1 = namespace\__loadI32($l6 + 48);
$l7 = (namespace\__loadI64((($l6 + 56) & 0xFFFFFFFF)));
$l8 = (($l7 === 0)) ? 1299072 : $t1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B17; }
$t4 = namespace\__loadI32($l8);
F1967::run($l0, $l1, $t4, $l3, $l4);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
B17:
if ((($l2 === 0))) { goto B29; }
$l7 = (namespace\__loadI64((($l6 + 40) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l6 + 32) & 0xFFFFFFFF));
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t7) === 0))) { goto B29; }
$l7 = (namespace\__loadI64($l6 + 40));
namespace\__storeI64($l5 + 24, $l7);
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l6 + 32)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l6 + 24)));
if ((($l7 > 0))) { goto B45; }
if ((($l7 !== -5764607523034234880))) { goto B44; }
B45:
namespace\f73(($l5 + 8) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 24));
B44:
$t15 = namespace\__loadI32($l5 + 8);
$t16 = namespace\__loadI32($l5 + 12);
$t17 = namespace\__loadI64($l5 + 16);
$l8 = (namespace\__loadI32($l3));
F384::run($l4, $t15, $t16, $t17, $l7, $l8);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B8; }
namespace\__storeI32($l3, $l8);
B29:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B9:
namespace\f48(1257146304, 2);
namespace\__trap();
B8:
namespace\f45(1257146304, 41);
namespace\__trap();
}
}
