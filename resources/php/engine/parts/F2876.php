<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2876 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__fill($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, 0, 40);
$l3 = 0;
$l4 = \unpack('q', \pack('e', $l1))[1];
$l5 = ((($l4 >> 52) & 4095)) & 2047;
$l6 = (((1108 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? (namespace\__shru64(((\is_int($v64 = $l5 + -1077) ? $v64 : namespace\__add64($l5, -1077))), 5)) : 0;
$l7 = ($l6 & 0xFFFFFFFF);
$l8 = ((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1289336) & 0xFFFFFFFF;
$l9 = $l4 & 4294967295;
$l10 = 36;
$l11 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B25; }
$t1 = namespace\__loadI6432U((((($l8 + $l10) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l3 = namespace\__add64(((\is_int($v64 = $l9 * $t1) ? $v64 : namespace\__mul64($l9, $t1))), $l3);
namespace\__storeI6432((((($l2 + 40) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF), $l3);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
$l3 = (($l3 >> 32) & 4294967295);
continue 1;
}
B25:
namespace\__storeI6432($l2 + 44, $l3);
$l7 = ((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1289336) & 0xFFFFFFFF;
$l9 = (((($l4 >> 32) & 4294967295)) & 1048575) | 1048576;
$l3 = 0;
$l10 = 28;
$l11 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B45; }
$l8 = ((((($l2 + 40) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t3 = namespace\__loadI6432U($l8);
$t4 = namespace\__loadI6432U((($l7 + $l10) & 0xFFFFFFFF));
$l3 = namespace\__add64(((\is_int($v64 = $l3 + $t3) ? $v64 : namespace\__add64($l3, $t3))), ((\is_int($v64 = $l9 * $t4) ? $v64 : namespace\__mul64($l9, $t4))));
namespace\__storeI6432($l8, $l3);
$l3 = (($l3 >> 32) & 4294967295);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B45:
namespace\__storeI6432($l2 + 40, $l3);
$l11 = namespace\__sub64(($l6 << (5 & 63)), $l5);
$l9 = (F2877::run(($l2 + 40) & 0xFFFFFFFF, (\is_int($v64 = $l11 + 1331) ? $v64 : namespace\__add64($l11, 1331))));
$l3 = (F2877::run(($l2 + 40) & 0xFFFFFFFF, (\is_int($v64 = $l11 + 1267) ? $v64 : namespace\__add64($l11, 1267))));
$l11 = (F2877::run(($l2 + 40) & 0xFFFFFFFF, (\is_int($v64 = $l11 + 1203) ? $v64 : namespace\__add64($l11, 1203))));
if ((($l3 > -1))) { goto B70; }
F2878::run(($l2 + 24) & 0xFFFFFFFF, namespace\__sub64(((($l11 !== 0)) ? -1 : 0), $l3), (\is_int($v64 = 0 - $l11) ? $v64 : namespace\__sub64(0, $l11)));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$t9 = namespace\__loadF64($l2 + 32);
$l1 = -$t9;
$t10 = namespace\__loadF64($l2 + 24);
$l12 = -$t10;
goto B69;
B70:
F2878::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l11);
$l1 = (namespace\__loadF64($l2 + 16));
$l12 = (namespace\__loadF64($l2 + 8));
B69:
namespace\__storeF64($l0 + 16, $l1);
namespace\__storeF64($l0 + 8, $l12);
namespace\__storeI64($l0, $l9 & 3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
