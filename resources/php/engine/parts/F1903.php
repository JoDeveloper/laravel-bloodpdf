<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1903 {
public static function run($l0, $l1, $l2) {
$l3 = (F1901::run($l1, $l2));
$l2 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l2 < -6917529027641081856));
if ((namespace\__ltu64($l3, (($l4) ? (((($l2 >> 56) & 255)) & 31) : $t2)))) { goto B1; }
namespace\__storeI328($l0, 0);
return;
B1:
$t4 = namespace\__loadI32($l1);
$t6 = ((namespace\__loadI328U((((($l4) ? $l1 : $t4) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967248) & 0xFFFFFFFF;
if ($t6 === 0) { goto B15; } elseif ($t6 === 1) { goto B14; } else { goto B13; }
B15:
namespace\__storeI328($l0 + 8, 0);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 16, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
return;
B14:
namespace\__storeI328($l0 + 8, 1);
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 16, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
return;
B13:
namespace\__storeI328($l0, 0);
}
}
