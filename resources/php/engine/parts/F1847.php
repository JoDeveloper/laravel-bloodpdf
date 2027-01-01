<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1847 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$t0 = F1845::run($l1, $l2);
$l3 = $t0;
$t1 = __loadI64($l1 + 16);
$l2 = $t1;
$t2 = __loadI64($l1 + 8);
$l4 = (int)(($l2 < -6917529027641081856));
$t3 = __ltu64($l3, (($l4) ? ((__shru64($l2, 56)) & 31) : $t2));
if ($t3) { break 1; }
__storeI328($l0, 0);
return;
} while (false);
do {
do {
do {
$t4 = __loadI32($l1);
$t5 = __loadI328U((((($l4) ? $l1 : $t4) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = ($t5 + 4294967248) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } else { break 3; }
} while (false);
__storeI328($l0 + 8, 0);
__storeI328($l0, 1);
__storeI64($l0 + 16, __add64($l3, 1));
return;
} while (false);
__storeI328($l0 + 8, 1);
__storeI328($l0, 1);
__storeI64($l0 + 16, __add64($l3, 1));
return;
} while (false);
__storeI328($l0, 0);
}
}
