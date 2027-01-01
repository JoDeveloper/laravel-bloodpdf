<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2187 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l3 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 32)) === 0))) { goto B10; }
namespace\__storeI64($l3 + 32, 0);
B10:
namespace\__storeI328((namespace\f74($l5, 1, 3886146825)), 120);
namespace\__storeI328((namespace\f74($l5, 1, 3886146825)), ($l2 & 1) ? 1 : 4294967196);
$l6 = (namespace\__loadI64($l5));
namespace\__storeI64($l5, 0);
$l7 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l5 + 8, 0);
$l8 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 16, 0);
namespace\__storeI64($l4 + 8, $l6);
namespace\__storeI64($l4 + 16, $l7);
namespace\__storeI64($l4 + 24, $l8);
if ((($l1 !== 0))) { goto B34; }
namespace\__storeI328((namespace\f74(($l4 + 8) & 0xFFFFFFFF, 1, 3457761073)), 3);
namespace\__storeI328((namespace\f74(($l4 + 8) & 0xFFFFFFFF, 1, 3457761073)), 0);
goto B33;
B34:
if ((((7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B43; }
F2423::run($l0, $l1, ($l4 + 8) & 0xFFFFFFFF);
goto B33;
B43:
F529::run(($l4 + 8) & 0xFFFFFFFF, namespace\__add64(((($l1 >> 1) & 9223372036854775807)), 64));
namespace\__storeI32($l4 + 40, 0);
$l6 = 0;
namespace\__storeI64($l4 + 32, 0);
$l9 = (namespace\__loadI64($l4 + 16));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B55; }
$l7 = (\is_int($v64 = $l6 + 64000) ? $v64 : namespace\__add64($l6, 64000));
$l8 = ((($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l7 : $l1;
F2342::run(($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l6) ? $v64 : namespace\__sub64($l8, $l6)), (int)(!(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))), ($l4 + 32) & 0xFFFFFFFF, $l3, ($l4 + 8) & 0xFFFFFFFF);
$l6 = $l8;
continue 1;
}
B55:
F371::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 16));
$l7 = (\is_int($v64 = $l6 - $l9) ? $v64 : namespace\__sub64($l6, $l9));
if (((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B32; }
if ((!namespace\__ltu64((namespace\__add64((namespace\__add64($l1, (namespace\__mul64((namespace\__divu64($l1, 65535)), 5)))), 5)), $l7))) { goto B33; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B75; }
namespace\__storeI64($l4 + 16, $l9);
B75:
F2423::run($l0, $l1, ($l4 + 8) & 0xFFFFFFFF);
B33:
$l0 = (F1681::run($l0, $l1));
namespace\__storeI328((namespace\f74(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825)), $l0 >> (24 & 31));
namespace\__storeI328((namespace\f74(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825)), $l0 >> (16 & 31));
namespace\__storeI328((namespace\f74(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825)), $l0 >> (8 & 31));
namespace\__storeI328((namespace\f74(($l4 + 8) & 0xFFFFFFFF, 1, 3886146825)), $l0);
if ((((namespace\__loadI64($l3 + 40)) === 0))) { goto B92; }
namespace\f85((namespace\__loadI6432U($l5)));
B92:
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l5, (namespace\__loadI64($l4 + 8)));
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
B32:
namespace\f45(1728880536, 84);
namespace\__trap();
}
}
