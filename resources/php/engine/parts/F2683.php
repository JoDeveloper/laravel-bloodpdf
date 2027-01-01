<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2683 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
$t0 = !((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l0 = ($l0 + (__mul32((($l1 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t1 = __loadI328U((($l0 + 4294967240) & 0xFFFFFFFF));
$t2 = ($t1 !== 5);
if ($t2) { break 1; }
$t3 = __loadI64((($l0 + 4294967256) & 0xFFFFFFFF));
$l1 = $t3;
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$t5 = __loadI328U((($l0 + 4294967184) & 0xFFFFFFFF));
$t6 = ($t5 !== 5);
if ($t6) { break 1; }
$t7 = __loadI64((($l0 + 4294967200) & 0xFFFFFFFF));
$l2 = (($t7 === $l1)) ? $l1 : 0;
} while (false);
return $l2;
}
}
