<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1699 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l1 = 0;
do {
$t0 = __loadI64((($l0 + 32) & 0xFFFFFFFF));
$t1 = ($t0 !== 0);
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 56) & 0xFFFFFFFF));
$t3 = ($t2 !== 0);
if ($t3) { break 1; }
$t4 = __loadI64((($l0 + 80) & 0xFFFFFFFF));
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 104) & 0xFFFFFFFF));
$l1 = (int)(($t6 === 0));
} while (false);
return $l1;
}
}
