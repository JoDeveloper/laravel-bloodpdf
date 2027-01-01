<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F756 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI64($l0 + 216);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B12; }
$l3 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l4 = (($l3 >> 9) & 36028797018963967);
$l5 = (int)(($l1 === 0));
F1963::run($l0, ($l5) ? 0 : ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))));
if (($l5)) { goto B20; }
$l3 = namespace\__sub64($l1, ($l3 & -512));
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
$l6 = (namespace\__loadI64($l0 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B10; }
$l5 = (namespace\__loadI32($l0));
$l7 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B33; }
namespace\__store24($l2 + 8, 0, $l6, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l6, $l6, 3597915761);
$l5 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
namespace\__store24($l0, (namespace\__loadI64($l2 + 24)), $l4, $l5);
B33:
$l5 = ((($l5 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t12 = namespace\__loadI64($l5);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\__storeI64($l5, $l3);
B20:
namespace\__storeI64($l0 + 216, $l1);
$l3 = (namespace\__loadI64($l0 + 104));
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$t15 = namespace\__loadI32($l0 + 96);
$l5 = ((((namespace\__mul32((($l3 & 0xFFFFFFFF)), 12)) + $t15) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l7 = ($l1 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === -1))) { goto B65; }
if ((((namespace\__loadI32($l5)) < $l7))) { goto B65; }
namespace\__storeI64($l0 + 104, $l4);
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
}
B65:
$l1 = (namespace\__loadI64($l0 + 152));
$l4 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$t20 = namespace\__loadI32($l0 + 144);
$l5 = ((((namespace\__mul32((($l1 & 0xFFFFFFFF)), 12)) + $t20) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === -1))) { goto B12; }
if ((((namespace\__loadI32($l5)) < $l7))) { goto B12; }
namespace\__storeI64($l0 + 152, $l4);
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
}
B12:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
B11:
namespace\f45(1798957880, 32);
namespace\__trap();
B10:
namespace\f48(1798957880, 40);
namespace\__trap();
}
}
