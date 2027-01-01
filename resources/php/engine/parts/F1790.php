<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1790 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
namespace\f97(($l2 + 8) & 0xFFFFFFFF, (\is_int($v64 = $l3 + 9) ? $v64 : namespace\__add64($l3, 9)));
namespace\f98(($l2 + 8) & 0xFFFFFFFF, 1050532, 4);
F710::run(($l2 + 8) & 0xFFFFFFFF, 0);
$t2 = namespace\__loadI32($l1);
namespace\f98(($l2 + 8) & 0xFFFFFFFF, ($l4) ? $l1 : $t2, $l3);
namespace\f99(($l2 + 8) & 0xFFFFFFFF, 0);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 8)));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
