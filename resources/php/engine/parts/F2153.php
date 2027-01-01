<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2153 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l1 = (namespace\__loadI6416U((((((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 1262392) & 0xFFFFFFFF)));
$l4 = (($l1 >> 10) & 18014398509481983);
$l5 = $l2 << ($l4 & 63);
$l1 = $l1 & 1023;
$l1 = ((($l1 ^ \PHP_INT_MIN) < (617 ^ \PHP_INT_MIN))) ? $l1 : 0;
$l6 = ((($l1 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64((($l6 + 1267008) & 0xFFFFFFFF)));
namespace\f20(($l3 + 16) & 0xFFFFFFFF, $l5, 0, $l7, 0);
$t2 = namespace\__loadI64((($l6 + 1267016) & 0xFFFFFFFF));
namespace\f20($l3, $l5, 0, $t2, 0);
namespace\__storeI64($l0, (\is_int($v64 = 292 - $l1) ? $v64 : namespace\__sub64(292, $l1)));
namespace\__storeI64($l0 + 24, namespace\__add64((($l2 ^ -1) & 1), (namespace\__shru64($l7, ((\is_int($v64 = 7 - $l4) ? $v64 : namespace\__sub64(7, $l4)))))));
$t3 = namespace\__loadI64($l3 + 24);
$l2 = (namespace\__loadI64($l3 + 16));
$t5 = namespace\__loadI64($l3 + 8);
$l1 = (\is_int($v64 = $l2 + $t5) ? $v64 : namespace\__add64($l2, $t5));
$l2 = namespace\__add64($t3, (((int)((($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))))));
namespace\__storeI64($l0 + 8, (($l2 >> 6) & 288230376151711743));
namespace\__storeI64($l0 + 16, ($l2 << (58 & 63)) | ((($l1 >> 6) & 288230376151711743)));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
