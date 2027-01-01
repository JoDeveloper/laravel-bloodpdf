<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2679 {
public static function run($l0, $l1, $l2, $l3) {
if ((namespace\__ltu64(((\is_int($v64 = 352 - $l1) ? $v64 : namespace\__sub64(352, $l1))), $l3))) { goto B2; }
if ((($l3 !== 8))) { goto B5; }
namespace\__storeI64((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
return;
B5:
if ((((3 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
if ((!((350 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B1; }
namespace\f48(1704382179, 45);
namespace\__trap();
B11:
namespace\__storeI6432((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
namespace\__storeI6432((((($l0 + ((((\is_int($v64 = $l3 + $l1) ? $v64 : namespace\__add64($l3, $l1))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), namespace\__shru64($l2, ((($l3 << (3 & 63)) & 56) ^ 32)));
return;
B2:
F49::run(1704382179);
namespace\__trap();
B1:
$l0 = ($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI6416($l0, $l2);
if ((($l1 === 350))) { goto B28; }
namespace\__storeI648((($l0 + 2) & 0xFFFFFFFF), (($l2 >> 16) & 281474976710655));
return;
B28:
namespace\f48(1704382179, 50);
namespace\__trap();
}
}
