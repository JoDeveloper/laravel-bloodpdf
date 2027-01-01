<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2641 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if ((((99999999 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B5; }
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0 + 16, 0);
$l1 = (F2152::run(($l1 & 0xFFFFFFFF)));
$t2 = $l1 | 3472328296227680304;
$l1 = (namespace\__ctz64($l1)) & 56;
namespace\__storeI64($l0, namespace\__shru64($t2, $l1));
namespace\__storeI64($l0 + 24, namespace\__sub64(8, ((($l1 >> 3) & 2305843009213693951))));
return;
B5:
$l2 = namespace\__divu64($l1, 100000000);
$l1 = (F2154::run(((namespace\__add64(((\is_int($v64 = $l2 * 4194967296) ? $v64 : namespace\__mul64($l2, 4194967296))), $l1)) & 0xFFFFFFFF)));
$l3 = ($l2 & 0xFFFFFFFF);
if ((($l3 > 99999999))) { goto B21; }
namespace\__storeI64($l0 + 16, 0);
$l4 = (F2152::run($l3));
$l2 = (namespace\__ctz64($l4)) & 56;
namespace\__storeI64($l0 + 8, namespace\__shru64($l1, $l2));
namespace\__storeI64($l0 + 24, namespace\__sub64(16, ((($l2 >> 3) & 2305843009213693951))));
namespace\__storeI64($l0, (($l1 << (8 & 63)) << (($l2 ^ 56) & 63)) | (namespace\__shru64(($l4 | 3472328296227680304), $l2)));
return;
B21:
namespace\__storeI64($l0 + 24, 17);
namespace\__storeI64($l0 + 16, (($l1 >> 56) & 255));
$l5 = namespace\__divu($l3, 100000000);
$t6 = F2154::run(((namespace\__mul32($l5, 4194967296)) + $l3) & 0xFFFFFFFF);
$t7 = $l1 << (8 & 63);
$l1 = $t6;
namespace\__storeI64($l0 + 8, $t7 | ((($l1 >> 56) & 255)));
namespace\__storeI64($l0, ($l1 << (8 & 63)) | ((($l5 + 48) & 0xFFFFFFFF)));
}
}
