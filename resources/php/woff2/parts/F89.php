<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F89 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l3 = 0;
do {
do {
do {
$t0 = __loadI32($l0);
$t1 = __loadI32($l0 + 8);
$l3 = $t1;
$t2 = ($l2 <= (($t0 - $l3) & 0xFFFFFFFF));
if ($t2) { break 1; }
F85::run($l0, $l3, $l2);
$t3 = __loadI32($l0 + 8);
$l3 = $t3;
break 2;
} while (false);
$t4 = ($l2 === 0);
if ($t4) { break 2; }
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 4);
__copy($__bloodpdfWoff2M, ($t6 + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
__storeI32($l0 + 8, ($l3 + $l2) & 0xFFFFFFFF);
return 0;
}
}
