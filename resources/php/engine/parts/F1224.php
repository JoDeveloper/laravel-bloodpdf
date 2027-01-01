<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1224 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = (($l2 & 65535) <= 599);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t3 = !__ltu64($l1, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 24);
$l1 = ($t4 + (__mul32($l1, 1624))) & 0xFFFFFFFF;
$t5 = __loadI3216U($l1 + 1606);
$l3 = $t5;
$t6 = __loadI3216U($l1 + 1604);
$l1 = $t6;
$l3 = (int)((((($l3 > $l1)) ? $l3 : $l1) < 600));
} while (false);
return $l3;
}
}
