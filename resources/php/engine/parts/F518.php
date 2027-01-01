<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F518 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F527::run($l0, $l3);
$l5 = ($l0 + 72) & 0xFFFFFFFF;
$l6 = ($l1 + 48) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32($l1 + 48));
$l7 = (namespace\__loadI64($l1 + 56));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B21; }
$l9 = (namespace\__loadI32($l3));
$l10 = (namespace\f74($l5, 6, 2153415755));
namespace\__storeI328($l10 + 4, 0);
namespace\__storeI32($l10, $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
B21:
if ((((namespace\__loadI64($l2 + 8)) === 0))) { goto B37; }
$t7 = namespace\__loadF64($l1 + 120);
$t8 = namespace\__loadF64($l1 + 128);
$t9 = namespace\__loadI328U($l1 + 157);
F528::run($l0, $t7, $t8, $l2, $t9, 1);
$l8 = (namespace\__loadI64($l0 + 80));
$l11 = (\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7));
$l8 = ((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? 0 : $l11;
$l3 = namespace\__mul32((($l7 & 0xFFFFFFFF)), 6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B37; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l5)) + $l3) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f74($l6, 4, 2153415755)), $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 6) & 0xFFFFFFFF;
continue 1;
}
B37:
if ((((namespace\__loadI328U($l1 + 157)) !== 1))) { goto B66; }
if (((namespace\__loadI328U($l1 + 152)) & 1)) { goto B65; }
B66:
$l8 = (namespace\__loadI64($l0 + 640));
if ((($l8 === 0))) { goto B64; }
$l3 = (namespace\__loadI32($l0 + 632));
$l10 = ($l1 + 24) & 0xFFFFFFFF;
F529::run($l10, $l8);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B64; }
$l9 = (namespace\__loadI328U($l3));
namespace\__storeI328((namespace\f74($l10, 1, 2153415755)), $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
B65:
$l3 = (namespace\__loadI32($l0 + 632));
$l11 = (namespace\__loadI64($l0 + 640));
namespace\__storeI32($l4 + 8, (namespace\__loadI32($l1 + 140)));
namespace\__storeI64($l4, (namespace\__loadI6432U($l1 + 136)));
$l9 = (int)(($l11 === 0));
$l5 = ($l9) ? 1299072 : $l3;
$l10 = ($l1 + 24) & 0xFFFFFFFF;
if (($l9)) { goto B107; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B106; }
$l8 = (\is_int($v64 = $l11 - $l7) ? $v64 : namespace\__sub64($l11, $l7));
$l8 = ((($l8 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l8 : 65535;
$l12 = (\is_int($v64 = $l8 + $l7) ? $v64 : namespace\__add64($l8, $l7));
F530::run($l4, $l10, (int)(!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))), 3);
F371::run($l4, $l10);
namespace\__storeI648((namespace\f74($l10, 1, 1437812315)), $l8);
namespace\__storeI648((namespace\f74($l10, 1, 1437812315)), (($l8 >> 8) & 72057594037927935));
$t33 = namespace\f74($l10, 1, 1437812315);
$l3 = (($l8 & 0xFFFFFFFF)) ^ 65535;
namespace\__storeI328($t33, $l3);
$l9 = $l3 >> (8 & 31);
$l3 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI328((namespace\f74($l10, 1, 1437812315)), $l9);
if (((((int)(($l8 === 0))) === 0))) { goto B133; }
$l7 = $l12;
continue 2;
B133:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
B107:
F530::run($l4, $l10, 3, 10);
F371::run($l4, $l10);
$l11 = 0;
B106:
$t37 = namespace\__loadI32($l1 + 144);
$t38 = namespace\__loadI32($l1 + 148);
$l8 = (F531::run($t37, $t38, $l5, $l11));
$t40 = namespace\f74($l10, 1, 1437812315);
$l7 = $l8 | ((($l8 >> 16) & 281474976710655));
namespace\__storeI648($t40, (($l7 >> 24) & 1099511627775));
namespace\__storeI648((namespace\f74($l10, 1, 1437812315)), (($l7 >> 16) & 281474976710655));
namespace\__storeI648((namespace\f74($l10, 1, 1437812315)), (($l8 >> 8) & 72057594037927935));
namespace\__storeI648((namespace\f74($l10, 1, 1437812315)), $l8);
namespace\__storeI328($l1 + 152, 0);
namespace\__storeI64($l1 + 144, 1);
namespace\__storeI64($l1 + 136, 0);
B64:
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
