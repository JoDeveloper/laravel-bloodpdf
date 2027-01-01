<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F790 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
$t0 = __loadI32($l0 + 72);
$t1 = __loadI32($l1 + 72);
$t2 = ($t0 !== $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 76);
$t4 = __loadI32($l1 + 76);
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 80);
$t7 = __loadI32($l1 + 80);
$t8 = ($t6 !== $t7);
if ($t8) { break 1; }
$t9 = F775::run($l0, $l1);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$t11 = F775::run(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$t13 = F775::run(($l0 + 48) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$l2 = $t13;
} while (false);
return $l2;
}
}
