<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F35 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
$t0 = __loadI32($l0 + 4);
$t1 = $t0;
if ($t1) { break 1; }
$l3 = 0;
$t2 = __loadI32($l0 + 12);
$l4 = $t2;
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 8);
$l5 = $t4;
$t5 = ($l5 >= $l2);
if ($t5) { break 1; }
__storeI32($l0 + 4, 8);
__storeI32($l0 + 12, ($l4 + 4294967295) & 0xFFFFFFFF);
$l3 = 1;
__storeI32($l0 + 8, ($l5 + 1) & 0xFFFFFFFF);
$t6 = __loadI32($l0);
$t7 = __loadI328U((($l1 + $l5) & 0xFFFFFFFF));
__storeI32($l0, $t6 | $t7);
} while (false);
return $l3;
}
}
