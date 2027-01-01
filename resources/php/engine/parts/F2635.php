<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2635 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = ((99999999 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
__storeI64($l0 + 8, 0);
__storeI64($l0 + 16, 0);
$t1 = F2149::run(($l1 & 0xFFFFFFFF));
$l1 = $t1;
$t2 = $l1 | 3472328296227680304;
$l1 = (__ctz64($l1)) & 56;
__storeI64($l0, __shru64($t2, $l1));
__storeI64($l0 + 24, __sub64(8, ((($l1 >> 3) & 2305843009213693951))));
return;
} while (false);
$l2 = __divu64($l1, 100000000);
$t3 = F2151::run(((__add64(((\is_int($v64 = $l2 * 4194967296) ? $v64 : __mul64($l2, 4194967296))), $l1)) & 0xFFFFFFFF));
$l1 = $t3;
do {
$l3 = ($l2 & 0xFFFFFFFF);
$t4 = ($l3 > 99999999);
if ($t4) { break 1; }
__storeI64($l0 + 16, 0);
$t5 = F2149::run($l3);
$l4 = $t5;
$l2 = (__ctz64($l4)) & 56;
__storeI64($l0 + 8, __shru64($l1, $l2));
__storeI64($l0 + 24, __sub64(16, ((($l2 >> 3) & 2305843009213693951))));
__storeI64($l0, (($l1 << (8 & 63)) << (($l2 ^ 56) & 63)) | (__shru64(($l4 | 3472328296227680304), $l2)));
return;
} while (false);
__storeI64($l0 + 24, 17);
__storeI64($l0 + 16, (($l1 >> 56) & 255));
$l5 = __divu($l3, 100000000);
$t6 = F2151::run(((__mul32($l5, 4194967296)) + $l3) & 0xFFFFFFFF);
$t7 = $l1 << (8 & 63);
$l1 = $t6;
__storeI64($l0 + 8, $t7 | ((($l1 >> 56) & 255)));
__storeI64($l0, ($l1 << (8 & 63)) | ((($l5 + 48) & 0xFFFFFFFF)));
}
}
