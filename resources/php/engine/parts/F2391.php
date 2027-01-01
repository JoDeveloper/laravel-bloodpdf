<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2391 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f20(($l4 + 32) & 0xFFFFFFFF, $l3, 0, 3, 0);
if (((((int)(((namespace\__loadI64($l4 + 40)) === 0))) === 0))) { goto B9; }
$t2 = namespace\__loadI64($l4 + 32);
namespace\f97(($l4 + 56) & 0xFFFFFFFF, $t2);
$l5 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
$l5 = ((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l6 = ($l1 + (((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) - (((((((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l3 : $l2) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B18; }
$l1 = (namespace\__loadI32($l6));
if ((($l1 <= 127))) { goto B23; }
if ((($l1 > 2047))) { goto B28; }
namespace\f99(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (6 & 31)) | 4294967232);
$l1 = ($l1 & 63) | 4294967168;
goto B23;
B28:
if ((($l1 > 65535))) { goto B35; }
namespace\f99(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (12 & 31)) | 4294967264);
namespace\f99(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
goto B23;
B35:
namespace\f99(($l4 + 56) & 0xFFFFFFFF, ($l1 >> (18 & 31)) | 4294967280);
namespace\f99(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (12 & 31)) & 63) | 4294967168);
namespace\f99(($l4 + 56) & 0xFFFFFFFF, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
B23:
namespace\f99(($l4 + 56) & 0xFFFFFFFF, $l1);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
B18:
$l7 = (namespace\__loadI32($l4 + 56));
$l5 = (namespace\__loadI64($l4 + 64));
F682::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 1299392 : $l7, $l5);
$l5 = (namespace\__loadI64($l4 + 24));
$l2 = (namespace\__loadI64($l4 + 16));
$l1 = (namespace\__loadI32($l4 + 12));
$l6 = (namespace\__loadI32($l4 + 8));
if ((((namespace\__loadI64($l4 + 72)) === 0))) { goto B67; }
namespace\f85($l7);
B67:
namespace\__storeI32($l0, $l6);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
B9:
namespace\f45(1820125667, 14);
namespace\__trap();
}
}
